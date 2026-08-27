<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Reset Password - SHANKZ</title>

<link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI', sans-serif;
}

body{
    width:100%;
    min-height:100vh;
    background:
    linear-gradient(
        90deg,
        rgba(32,0,61,1),
        rgba(80,42,131,1)
    );
}

/* ================= NAVBAR ================= */

header{
    background:#ececec;
    padding:15px 60px;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.nav-left{
    display:flex;
    align-items:center;
    gap:40px;
}

.logo img{
    width:220px;
}

.nav-links{
    display:flex;
    list-style:none;
    gap:45px;
}

.nav-links a{
    text-decoration:none;
    color:black;
    font-family:'Calistoga', cursive;
    font-size:15px;
    letter-spacing:1px;
}

.nav-right{
    display:flex;
    align-items:center;
    gap:20px;
}

.search-box{
    width:320px;
    height:40px;
    background:#d8d8d8;
    border-radius:30px;
    padding:0 20px;
}

.search-box input{
    width:100%;
    height:100%;
    border:none;
    outline:none;
    background:transparent;
    font-size:15px;
}

.login-btn{
    background:black;
    color:white;
    border:none;
    padding:12px 28px;
    border-radius:30px;
    font-weight:bold;
    cursor:pointer;
}

/* ================= CARD ================= */

.wrapper{

    width:100%;
    min-height:85vh;

    display:flex;
    justify-content:center;
    align-items:center;
}

.container{

    width:900px;
    background:#ececec;

    border-radius:20px;

    padding:18px;

    display:flex;
    gap:20px;

    box-shadow:0 10px 30px rgba(0,0,0,0.4);
}

/* LEFT */

.left{
    width:45%;
}

.left img{
    width:100%;
    height:100%;
    object-fit:cover;
    border-radius:15px;
}

/* RIGHT */

.right{

    width:55%;

    background:#5b3b8a;

    border-radius:15px;

    padding:50px 40px;

    color:white;
}

.right h1{

    text-align:center;

    margin-bottom:35px;

    font-size:42px;
}

/* INPUT */

.input-group{
    margin-bottom:20px;
}

.input-group label{

    display:block;

    margin-bottom:10px;

    font-size:14px;
}

.input-box{

    width:100%;
    height:50px;

    background:#ddd;

    border-radius:30px;

    display:flex;
    align-items:center;

    padding:0 20px;
}

.input-box span{
    color:black;
    font-size:18px;
}

.input-box input{

    width:100%;

    border:none;
    outline:none;

    background:transparent;

    margin-left:12px;

    font-size:15px;
}

/* BUTTON */

.btn{

    width:100%;
    height:50px;

    border:none;

    border-radius:30px;

    background:#d4d4d4;

    font-size:20px;
    font-weight:bold;

    margin-top:15px;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{
    background:#bfbfbf;
}

/* ERROR */

.error{

    background:rgba(255,0,0,0.2);

    border:1px solid red;

    padding:12px;

    border-radius:10px;

    margin-bottom:20px;
}

/* LOGIN */

.back-login{

    text-align:center;

    margin-top:25px;
}

.back-login a{

    color:white;

    font-weight:bold;
}

</style>

</head>
<body>

<!-- NAVBAR -->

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
                    <a href="#">GAME</a>
                </li>

                <li>
                    <a href="#">PROMO</a>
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

<!-- CARD -->

<div class="wrapper">

    <div class="container">

        <!-- LEFT -->

        <div class="left">

            <img
                src="/image/hero_shankz.jpeg"
                alt="image"
            >

        </div>

        <!-- RIGHT -->

        <div class="right">

            <h1>New Password</h1>

            @if($errors->any())

                <div class="error">

                    @foreach($errors->all() as $error)

                        <p>{{ $error }}</p>

                    @endforeach

                </div>

            @endif

            <form method="POST" action="/reset-password">

                @csrf

                <input
                    type="hidden"
                    name="token"
                    value="{{ $token }}"
                >

                <!-- EMAIL -->

                <div class="input-group">

                    <label>Email</label>

                    <div class="input-box">

                        <span>✉️</span>

                        <input
                            type="email"
                            name="email"
                            placeholder="Masukkan Email"
                            required
                        >

                    </div>

                </div>

                <!-- PASSWORD -->

                <div class="input-group">

                    <label>Enter New Password</label>

                    <div class="input-box">

                        <span>🔒</span>

                        <input
                            type="password"
                            name="password"
                            placeholder="Masukkan Password Baru"
                            required
                        >

                    </div>

                </div>

                <!-- CONFIRM -->

                <div class="input-group">

                    <label>Confirm Password</label>

                    <div class="input-box">

                        <span>🔒</span>

                        <input
                            type="password"
                            name="password_confirmation"
                            placeholder="Konfirmasi Password"
                            required
                        >

                    </div>

                </div>

                <button class="btn" type="submit">

                    Submit

                </button>

            </form>

            <div class="back-login">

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