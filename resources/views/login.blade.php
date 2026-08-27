<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Login - SHANKZ</title>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

body {
    background: linear-gradient(to right, #1a0933, #4b2c82);
}

/* ================= NAVBAR ================= */

header {
    background: #eaeaea;
    padding: 12px 60px;
    position: sticky;
    top: 0;
    z-index: 1000;
}

.navbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
}

/* LEFT */

.nav-left {
    display: flex;
    align-items: center;
    gap: 30px;
}

/* LOGO */

.logo {
    display: flex;
    align-items: center;
}

.logo img {
    height: 80px;
    width: auto;
    display: block;
}

/* MENU */

.nav-links {
    display: flex;
    gap: 40px;
    list-style: none;
    margin-left: 40px;
}

.nav-links li a {
    font-family: 'Calistoga', cursive;
    text-decoration: none;
    color: black;
    font-size: 16px;
    font-weight: bold;
    letter-spacing: 1px;
    transition: 0.3s;
}

.nav-links li a:hover {
    color: #5b3b8a;
}

/* RIGHT */

.nav-right {
    display: flex;
    align-items: center;
    gap: 20px;
}

/* SEARCH */

.search-box {
    display: flex;
    align-items: center;
    background: #d9d9d9;
    border-radius: 50px;
    padding: 8px 15px;
    width: 300px;
}

.search-box input {
    border: none;
    background: transparent;
    outline: none;
    width: 100%;
}

/* ICON SEARCH */

.search-icon {
    width: 16px;
    height: 16px;
    opacity: 0.6;
    cursor: pointer;
    transition: 0.3s;
}

.search-icon:hover {
    opacity: 1;
}

/* LOGIN BUTTON */

.login-btn {
    background: black;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

.login-btn:hover {
    background: #333;
}

/* ================= LOGIN ================= */

.wrapper {
    height: calc(100vh - 80px);
    display: flex;
    align-items: center;
    justify-content: center;
}

.container {
    display: flex;
    background: #eaeaea;
    padding: 20px;
    border-radius: 20px;
    width: 850px;
    gap: 20px;
    box-shadow: 0 15px 40px rgba(0,0,0,0.3);
}

/* LEFT IMAGE */

.left {
    width: 45%;
}

.left img {
    width: 100%;
    height: 100%;
    border-radius: 15px;
    object-fit: cover;
}

/* RIGHT FORM */

.right {
    width: 55%;
    background: #5b3b8a;
    padding: 35px 30px;
    border-radius: 15px;
    color: white;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.right h2 {
    text-align: center;
    margin-bottom: 25px;
}

/* INPUT GROUP */

.input-group {
    position: relative;
    margin-bottom: 18px;
}

/* INPUT FIELD */

.input-field {
    display: flex;
    align-items: center;
    background: #ddd;
    border-radius: 25px;
    padding: 0 15px;
    height: 45px;
    border: 2px solid transparent;
    transition: 0.3s;
}

/* ICON */

.input-icon {
    width: 18px;
    margin-right: 10px;
}

/* INPUT */

.input-field input {
    border: none;
    outline: none;
    background: transparent;
    width: 100%;
    height: 100%;
}

/* ERROR REALTIME */

.input-field.input-error {
    border: 2px solid #ff6b6b;
    background: #fff5f5;
}

.input-field.input-success {
    border: 2px solid #00d26a;
}

.error-text {
    font-size: 13px;
    color: #ff6b6b;
    margin-top: 5px;
    margin-left: 10px;
    display: block;
}

/* GLOBAL ERROR */

.error-global {
    background: rgba(255, 77, 77, 0.2);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    color: red;
}

/* CAPTCHA */

.captcha-wrapper {
    display: flex;
    justify-content: center;
    margin: 15px 0;
}

.g-recaptcha {
    transform: scale(0.9);
    transform-origin: center;
}

/* BUTTON */

.btn {
    width: 100%;
    padding: 14px;
    border-radius: 25px;
    border: none;
    background: #cfcfcf;
    font-weight: bold;
    margin-top: 10px;
    cursor: pointer;
    transition: 0.3s;
}

.btn:hover {
    background: #bdbdbd;
}

/* TEXT */

.signup-text {
    text-align: center;
    margin-top: 18px;
}

.signup-text a {
    color: #fff;
    font-weight: bold;
}

/* RESPONSIVE */

@media(max-width:900px){

    .container{
        flex-direction: column;
        width: 95%;
    }

    .left,
    .right{
        width: 100%;
    }

}

/* TOGGLE PASSWORD */

.toggle-password{
    cursor:pointer;
    color:#555;
    font-size:18px;
}

/* CAPTCHA ERROR */

.captcha-error{
    display:block;
    text-align:center;
    color:#ff6b6b;
    font-size:15px;
    margin-top:-10px;
    margin-bottom:20px;
}

</style>
</head>

<body>

<header>

    <div class="navbar">

        <div class="nav-left">

            <div class="logo">
                <img src="image/logo_shankz.png">
            </div>

            <ul class="nav-links">

                <li>
                    <a href="/">HOME</a>
                </li>

                <li>
                    <a href="/#games">GAME</a>
                </li>

                <li>
                    <a href="/voucher">PROMO</a>
                </li>

            </ul>

        </div>

        <div class="nav-right">

            <div class="search-box">

                <input 
                    type="text"
                    placeholder="Cari game..."
                >

                <img 
                    src="image/search.png"
                    class="search-icon"
                >

            </div>

            <button class="login-btn">
                LOGIN
            </button>

        </div>

    </div>

</header>

<div class="wrapper">

    <div class="container">

        <!-- IMAGE -->

        <div class="left">

            <img src="image/hero_shankz.jpeg">

        </div>

        <!-- FORM -->

        <div class="right">

            <h2>Login</h2>

            <!-- ERROR CAPTCHA -->

                <small 
                    class="captcha-error"
                    id="captchaError"
                ></small>

            <form method="POST" action="/login">

                @csrf

                @if(session('error'))

                <div class="error-global">

                    {{ session('error') }}

                </div>

                @endif

                <!-- USERNAME / EMAIL -->

                <div class="input-group">

                    <div 
                        class="input-field @error('login') input-error @enderror"
                        id="loginField"
                    >

                        <img 
                            src="image/user.png"
                            class="input-icon"
                        >

                        <input 
                            type="text" 
                            name="login"
                            id="login"
                            placeholder="Masukkan Username atau Email"
                            value="{{ old('login') }}"
                            required
                        >

                    </div>

                    <small 
                        class="error-text"
                        id="loginError"
                    ></small>

                    @error('login')

                    <small class="error-text">

                        {{ $message }}

                    </small>

                    @enderror

                </div>

                <!-- PASSWORD -->

                <div class="input-group">

                    <div 
                        class="input-field @error('password') input-error @enderror"
                        id="passwordField"
                    >

                        <img 
                            src="image/locked-computer.png"
                            class="input-icon"
                        >

                        <input 
                            type="password" 
                            name="password"
                            id="password"
                            placeholder="Masukkan Password"
                            required
                        >

                        <!-- ICON MATA -->
                        <i 
                            class="fa-solid fa-eye toggle-password"
                            onclick="togglePassword()"
                        ></i>

                    </div>

                    <small 
                        class="error-text"
                        id="passwordError"
                    ></small>

                    @error('password')

                    <small class="error-text">

                        {{ $message }}

                    </small>

                    @enderror

                </div>

                <!-- CAPTCHA -->

                <div class="captcha-wrapper">

                    <div 
                        class="g-recaptcha"
                        data-sitekey="{{ config('services.recaptcha.site_key') }}"
                    ></div>

                </div>

                <!-- BUTTON -->

                <button class="btn" type="submit">

                    Login

                </button>


                </form>

                <div
                    style="
                        text-align:center;
                        margin-top:15px;
                    "
                >

                    <a
                        href="/forgot-password"
                        style="
                            color:white;
                            text-decoration:none;
                            font-size:14px;
                        "
                    >

                        Lupa Password?

                    </a>

                </div>

                <div class="signup-text">

                    Don't have account?

                <a href="/sign_up">

                    Sign Up

                </a>

            </div>

        </div>

    </div>

</div>

<script>

/* LOGIN */

const login =
document.getElementById('login');

const loginField =
document.getElementById('loginField');

const loginError =
document.getElementById('loginError');

login.addEventListener('input', function(){

    const value = login.value;

    /* JIKA EMAIL */

    if(value.includes("@")){

        const emailRegex =
        /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if(!emailRegex.test(value)){

            loginError.innerText =
            "Format email tidak valid";

            loginField.classList.add('input-error');

            loginField.classList.remove('input-success');

        }

        else{

            loginError.innerText = "";

            loginField.classList.remove('input-error');

            loginField.classList.add('input-success');

        }

    }

    /* JIKA USERNAME */

    else{

        if(value.length < 3){

            loginError.innerText =
            "Username minimal 3 karakter";

            loginField.classList.add('input-error');

            loginField.classList.remove('input-success');

        }

        else if(!/[A-Za-z]/.test(value)){

            loginError.innerText =
            "Username wajib memiliki huruf";

            loginField.classList.add('input-error');

            loginField.classList.remove('input-success');

        }

        else if(!/\d/.test(value)){

            loginError.innerText =
            "Username wajib memiliki angka";

            loginField.classList.add('input-error');

            loginField.classList.remove('input-success');

        }

        else{

            loginError.innerText = "";

            loginField.classList.remove('input-error');

            loginField.classList.add('input-success');

        }

    }

});


/* PASSWORD */

const password =
document.getElementById('password');

const passwordField =
document.getElementById('passwordField');

const passwordError =
document.getElementById('passwordError');

password.addEventListener('input', function(){

    const value = password.value;

    if(value.length < 8){

        passwordError.innerText =
        "Password minimal 8 karakter";

        passwordField.classList.add('input-error');
        passwordField.classList.remove('input-success');

    }

    else if(!/[A-Z]/.test(value)){

        passwordError.innerText =
        "Password wajib memiliki huruf besar";

        passwordField.classList.add('input-error');
        passwordField.classList.remove('input-success');

    }

    else if(!/[a-z]/.test(value)){

        passwordError.innerText =
        "Password wajib memiliki huruf kecil";

        passwordField.classList.add('input-error');
        passwordField.classList.remove('input-success');

    }

    else if(!/\d/.test(value)){

        passwordError.innerText =
        "Password wajib memiliki angka";

        passwordField.classList.add('input-error');
        passwordField.classList.remove('input-success');

    }

    else if(!/[\W_]/.test(value)){

        passwordError.innerText =
        "Password wajib memiliki simbol";

        passwordField.classList.add('input-error');
        passwordField.classList.remove('input-success');

    }

    else{

        passwordError.innerText = "";

        passwordField.classList.remove('input-error');
        passwordField.classList.add('input-success');

    }

});


/* SHOW HIDE PASSWORD */

function togglePassword(){

    const input =
    document.getElementById('password');

    const icon =
    document.querySelector('.toggle-password');

    if(input.type === "password"){

        input.type = "text";

        icon.classList.remove("fa-eye");
        icon.classList.add("fa-eye-slash");

    }

    else{

        input.type = "password";

        icon.classList.remove("fa-eye-slash");
        icon.classList.add("fa-eye");

    }

}


/* CAPTCHA VALIDATION */

document.querySelector("form")
.addEventListener("submit", function(e){

    const response =
    grecaptcha.getResponse();

    let captchaError =
    document.getElementById("captchaError");

    if(response.length === 0){

        e.preventDefault();

        captchaError.innerText =
        "Verifikasi captcha diperlukan sebelum login";

    }

    else{

        captchaError.innerText = "";

    }

});

</script>

</body>
</html>