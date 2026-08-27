<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Forgot Password - SHANKZ</title>

<link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet">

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

/* LOGIN BUTTON */

.login-btn {
    background: black;
    color: white;
    border: none;
    padding: 10px 25px;
    border-radius: 50px;
    font-weight: bold;
    cursor: pointer;
}

/* ================= FORGOT PASSWORD ================= */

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

/* SUCCESS */

.success {
    background: rgba(0, 255, 128, 0.2);
    color: #00ff95;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
}

/* ERROR */

.error {
    background: rgba(255, 77, 77, 0.2);
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    color: red;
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

</style>
</head>

<body>

<header>

    <div class="navbar">

        <div class="nav-left">

            <div class="logo">
                <img src="/image/logo_shankz.png">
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

            <img src="/image/hero_shankz.jpeg">

        </div>

        <!-- FORM -->

        <div class="right">

            <h2>Forgot Password</h2>

            @if(session('success'))

            <div class="success">

                {{ session('success') }}

            </div>

            @endif

            @error('email')

            <div class="error">

                {{ $message }}

            </div>

            @enderror

            <form method="POST" action="/forgot-password">

                @csrf

                <!-- EMAIL -->

                <div class="input-group">

                    <div class="input-field">

                        <img 
                            src="/image/user.png"
                            class="input-icon"
                        >

                        <input 
                            type="email" 
                            name="email"
                            placeholder="Masukkan Email"
                            required
                        >

                    </div>

                </div>

                <!-- BUTTON -->

                <button class="btn" type="submit">

                    Send Reset Link

                </button>

            </form>

            <div class="signup-text">

                Back to

                <a href="/login">

                    Login

                </a>

            </div>

        </div>

    </div>

</div>

</body>
</html>