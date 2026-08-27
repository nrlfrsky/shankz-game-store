<?php

namespace App\Http\Controllers;

// =====================================================
// IMPORT CLASS DAN FACADE
// =====================================================

use App\Helpers\ActivityHelper;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Password;

// =====================================================
// AUTH CONTROLLER
// Fungsi:
// - Registrasi akun
// - Login pengguna
// - Logout pengguna
// - Forgot Password
// - Reset Password
// - Validasi CAPTCHA
// - Rate Limiter Login
// - Activity Logging
// =====================================================

class AuthController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    | Menampilkan halaman login pengguna
    |--------------------------------------------------------------------------
    */

    public function showLogin()
    {
        // Mencatat aktivitas membuka halaman login
        ActivityHelper::log('Membuka halaman login');

        return view('login');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN REGISTER
    |--------------------------------------------------------------------------
    | Menampilkan halaman registrasi akun baru
    |--------------------------------------------------------------------------
    */

    public function showRegister()
    {
        // Mencatat aktivitas membuka halaman register
        ActivityHelper::log('Membuka halaman register');

        return view('register');
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTER USER
    |--------------------------------------------------------------------------
    | Membuat akun pengguna baru
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        // =================================================
        // VALIDASI INPUT REGISTER
        // =================================================

        $request->validate([

            'username' => [
                'required',
                'min:5',
                'max:20',
                'unique:users,username',
                'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])[a-zA-Z0-9]+$/'
            ],

            'email' => [
                'required',
                'email',
                'regex:/^[a-zA-Z0-9._%+-]+@gmail\.com$/',
                'unique:users,email'
            ],

            'password' => [
                'required',
                'min:8',
                'confirmed',
                'regex:/^(?=.*[a-zA-Z])(?=.*[0-9])(?=.*[\W_]).+$/'
            ]

        ]);

        // =================================================
        // MENYIMPAN DATA USER BARU
        // =================================================

        $user = User::create([

            'username' => strtolower($request->username),

            'email' => strtolower($request->email),

            'password' => Hash::make($request->password),

            // Default role user
            'role_id' => 1

        ]);

        // Login sementara untuk kebutuhan log
        Auth::login($user);

        // Menyimpan log aktivitas
        ActivityHelper::log(
            'Register akun baru dengan username '.$user->username
        );

        // Logout kembali
        Auth::logout();

        return redirect('/login')
            ->with('success', 'Register berhasil!');
    }

    /*
    |--------------------------------------------------------------------------
    | LOGIN USER
    |--------------------------------------------------------------------------
    | Autentikasi pengguna menggunakan
    | username atau email
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        // =================================================
        // VALIDASI INPUT LOGIN
        // =================================================

        $request->validate([

            'login' => 'required',

            'password' => 'required',

            'g-recaptcha-response' => 'required'

        ]);

        // =================================================
        // VALIDASI GOOGLE RECAPTCHA
        // =================================================

        $captcha = Http::withoutVerifying()
            ->asForm()
            ->post(
                'https://www.google.com/recaptcha/api/siteverify',
                [
                    'secret' => env('RECAPTCHA_SECRET_KEY'),

                    'response' => $request->input('g-recaptcha-response'),

                    'remoteip' => $request->ip(),
                ]
            );

        // Jika koneksi ke server captcha gagal
        if (!$captcha->successful())
        {
            return back()->with(
                'error',
                'Gagal terhubung ke server CAPTCHA'
            );
        }

        // Jika captcha tidak valid
        if (!$captcha->json('success'))
        {
            ActivityHelper::log(
                'Captcha login gagal untuk '.$request->login
            );

            return back()->with(
                'error',
                'CAPTCHA tidak valid'
            );
        }

        // =================================================
        // RATE LIMITER
        // Mencegah brute force login
        // Maksimal 5 percobaan
        // =================================================

        $key = Str::lower(
            $request->input('login')
        ).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($key, 5))
        {
            ActivityHelper::log(
                'Terlalu banyak percobaan login untuk '.$request->login
            );

            return back()->with(
                'error',
                'Terlalu banyak percobaan login. Coba lagi nanti.'
            );
        }

        // =================================================
        // PROSES LOGIN
        // =================================================

        $login = strtolower($request->login);

        $password = $request->password;

        // Menentukan apakah login menggunakan
        // email atau username
        $field = filter_var(
            $login,
            FILTER_VALIDATE_EMAIL
        ) ? 'email' : 'username';

        if (Auth::attempt([
            $field => $login,
            'password' => $password
        ]))
        // DB::select("SELECT * FROM tabel_tidak_ada");
        {
            // Menghapus hit rate limiter
            RateLimiter::clear($key);

            // Regenerasi session
            $request->session()->regenerate();

            $user = Auth::user();

            // Menyimpan log login berhasil
            ActivityHelper::log(
                'Login berhasil ke sistem'
            );

            // =============================================
            // REDIRECT BERDASARKAN ROLE
            // =============================================

            switch($user->role_id)
            {
                // User biasa
                case 1:
                    return redirect('/');

                // Admin
                case 2:
                    return redirect('/admin/dashboard');

                // Super Admin
                case 3:
                    return redirect('/superadmin/dashboard');

                default:

                    Auth::logout();

                    return redirect('/login')
                        ->with(
                            'error',
                            'Role tidak dikenali'
                        );
            }
        }

        // =================================================
        // LOGIN GAGAL
        // =================================================

        ActivityHelper::log(
            'Login gagal menggunakan '.$request->login
        );

        // Menambah jumlah percobaan login
        RateLimiter::hit($key, 3600);

        return back()
            ->with(
                'error',
                'Username/Email atau password salah'
            )
            ->withInput();
    }

    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    | Mengakhiri sesi login pengguna
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        ActivityHelper::log(
            'Logout dari sistem'
        );

        Auth::logout();

        // Menghapus session lama
        $request->session()->invalidate();

        // Membuat CSRF token baru
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN LUPA PASSWORD
    |--------------------------------------------------------------------------
    */

    public function showForgotPassword()
    {
        ActivityHelper::log(
            'Membuka halaman lupa password'
        );

        return view(
            'Lupa_password.lupa_password'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | KIRIM LINK RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function sendResetLink(Request $request)
    {
        // Validasi email
        $request->validate([
            'email' => 'required|email'
        ]);

        // Mengirim email reset password
        $status = Password::sendResetLink(
            $request->only('email')
        );

        ActivityHelper::log(
            'Meminta reset password'
        );

        return back()->with(
            'success',
            __($status)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function showResetPassword($token)
    {
        ActivityHelper::log(
            'Membuka halaman reset password'
        );

        return view(
            'Lupa_password.reset_password',
            ['token' => $token]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROSES RESET PASSWORD
    |--------------------------------------------------------------------------
    */

    public function resetPassword(Request $request)
    {
        // Validasi input reset password
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);

        $status = Password::reset(

            $request->only(
                'email',
                'password',
                'password_confirmation',
                'token'
            ),

            function ($user, $password) {

                // Update password baru
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->save();

                // Membuat remember token baru
                $user->setRememberToken(
                    Str::random(60)
                );

                // Login sementara untuk log
                Auth::login($user);

                ActivityHelper::log(
                    'Reset password berhasil'
                );

                // Logout kembali
                Auth::logout();
            }
        );

        return $status === Password::PASSWORD_RESET

            ? redirect('/login')->with(
                'success',
                'Password berhasil direset'
            )

            : back()->withErrors([
                'email' => [__($status)],
            ]);
    }
}