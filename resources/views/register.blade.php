<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Register - SHANKZ</title>

<link href="https://fonts.googleapis.com/css2?family=Calistoga&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Segoe UI',sans-serif;
}

body{
    background:
    linear-gradient(
    to right,
    #1a0933,
    #4b2c82
    );
}

/* ================= NAVBAR ================= */

header{
    background:#eaeaea;
    padding:12px 60px;
}

.navbar{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

/* LEFT */

.nav-left{
    display:flex;
    align-items:center;
    gap:30px;
}

/* LOGO */

.logo img{
    height:80px;
    width:auto;
}

/* MENU */

.nav-links{
    display:flex;
    gap:40px;
    list-style:none;
    margin-left:40px;
}

.nav-links li a{
    font-family:'Calistoga',cursive;
    text-decoration:none;
    color:black;
    font-size:16px;
    font-weight:bold;
}

/* RIGHT */

.nav-right{
    display:flex;
    align-items:center;
    gap:20px;
}

/* SEARCH */

.search-box{
    display:flex;
    align-items:center;
    background:#d9d9d9;
    border-radius:50px;
    padding:8px 15px;
    width:300px;
}

.search-box input{
    border:none;
    background:transparent;
    outline:none;
    width:100%;
}

.search-icon{
    width:16px;
}

/* LOGIN BUTTON */

.login-btn{
    background:black;
    color:white;
    border:none;
    padding:10px 25px;
    border-radius:50px;
    font-weight:bold;
    cursor:pointer;
}

/* ================= REGISTER ================= */

.wrapper{
    min-height:calc(100vh - 80px);
    display:flex;
    justify-content:center;
    align-items:center;
    padding:30px;
}

.container{
    display:flex;
    width:850px;
    background:#eaeaea;
    padding:20px;
    border-radius:20px;
    gap:20px;
    box-shadow:
    0 15px 40px rgba(0,0,0,0.3);
}

/* LEFT */

.left{
    width:45%;
}

.left img{
    width:100%;
    height:100%;
    border-radius:15px;
    object-fit:cover;
}

/* RIGHT */

.right{
    width:55%;
    background:#5b3b8a;
    border-radius:15px;
    padding:30px;
    color:white;
}

.right h2{
    text-align:center;
    margin-bottom:25px;
}

/* INPUT GROUP */

.input-group{
    margin-bottom:18px;
}

/* INPUT WRAPPER */

.input-field{
    display:flex;
    align-items:center;
    background:#ddd;
    border-radius:25px;
    padding:0 15px;
    height:45px;
    border:2px solid transparent;
    transition:0.3s;
}

/* ICON */

.input-icon{
    width:18px;
    margin-right:10px;
}

/* INPUT */

.input-field input{
    border:none;
    outline:none;
    background:transparent;
    width:100%;
    height:100%;
}

/* ERROR */

.input-field.input-error{
    border:2px solid #ff6b6b;
    background:#fff5f5;
}

.input-field.input-success{
    border:2px solid #00d26a;
}

.error-text{
    display:block;
    margin-top:5px;
    margin-left:10px;
    font-size:13px;
    color:#ff6b6b;
}

/* GLOBAL ERROR */

.error-global{
    background:
    rgba(255,77,77,0.2);

    padding:10px;

    border-radius:10px;

    margin-bottom:15px;

    text-align:center;

    color:red;
}

/* BUTTON */

.btn{
    width:100%;
    padding:12px;
    border-radius:20px;
    border:none;
    font-weight:bold;
    cursor:pointer;
    margin-top:10px;
    transition:0.3s;
}

.btn:hover{
    background:#cfcfcf;
}

/* LOGIN TEXT */

.login-text{
    text-align:center;
    margin-top:15px;
}

.login-text a{
    color:white;
    font-weight:bold;
}

/* RESPONSIVE */

@media(max-width:900px){

    .container{
        flex-direction:column;
        width:95%;
    }

    .left,
    .right{
        width:100%;
    }

}

/* TOGGLE PASSWORD */

.toggle-password{
    cursor:pointer;
    color:#555;
    font-size:18px;
}

</style>
</head>

<body>

<header>

<div class="navbar">

    <!-- LEFT -->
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

    <!-- RIGHT -->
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

        <button 
            class="login-btn"
            onclick="window.location='/login'"
        >

            LOGIN

        </button>

    </div>

</div>

</header>

<div class="wrapper">

<div class="container">

    <!-- LEFT -->
    <div class="left">

        <img src="image/hero_shankz.jpeg">

    </div>

    <!-- RIGHT -->
    <div class="right">

        <h2>
            Sign Up
        </h2>

        <form method="POST" action="/register">

        @csrf

        @if ($errors->any())

        <div class="error-global">

            Semua field harus diisi dengan benar!

        </div>

        @endif

        <!-- USERNAME -->

        <div class="input-group">

            <div 
                class="input-field"
                id="usernameField"
            >

                <img 
                    src="image/user.png"
                    class="input-icon"
                >

                <input 
                    type="text" 
                    name="username"
                    id="username"
                    placeholder="Username"
                    value="{{ old('username') }}"
                    required
                >

            </div>

            <small 
                class="error-text"
                id="usernameError"
            ></small>

            @error('username')

            <small class="error-text">

                {{ $message }}

            </small>

            @enderror

        </div>

        <!-- EMAIL -->

        <div class="input-group">

            <div 
                class="input-field"
                id="emailField"
            >

                <img 
                    src="image/email.png"
                    class="input-icon"
                >

                <input 
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Email"
                    value="{{ old('email') }}"
                    required
                >

            </div>

            <small 
                class="error-text"
                id="emailError"
            ></small>

            @error('email')

            <small class="error-text">

                {{ $message }}

            </small>

            @enderror

        </div>

        <!-- PASSWORD -->

        <div class="input-group">

            <div 
                class="input-field"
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
                    placeholder="Password"
                    required
                >

                <!-- ICON MATA -->
                <i 
                    class="fa-solid fa-eye toggle-password"
                    onclick="togglePassword('password', this)"
                ></i>

            </div>

            <small 
                class="error-text"
                id="passwordError"
            ></small>

        </div>

       <!-- CONFIRM PASSWORD -->

        <div class="input-group">

            <div 
                class="input-field"
                id="confirmField"
            >

                <img 
                    src="image/locked-computer.png"
                    class="input-icon"
                >

                <input 
                    type="password"
                    name="password_confirmation"
                    id="confirmPassword"
                    placeholder="Confirm Password"
                    required
                >

                <!-- ICON MATA -->
                <i 
                    class="fa-solid fa-eye toggle-password"
                    onclick="togglePassword('confirmPassword', this)"
                ></i>

            </div>

            <small 
                class="error-text"
                id="confirmError"
            ></small>

        </div>

        <!-- BUTTON -->

        <button class="btn" type="submit">

            Sign Up

        </button>

        </form>

        <!-- LOGIN -->

        <div class="login-text">

            Already have account?

            <a href="/login">

                Login

            </a>

        </div>

    </div>

</div>

</div>

<script>

/* USERNAME */

const username =
document.getElementById('username');

const usernameField =
document.getElementById('usernameField');

const usernameError =
document.getElementById('usernameError');

username.addEventListener('input', function(){

    const value = username.value;

    if(value.length < 3){

        usernameError.innerText =
        "Username minimal 3 karakter";

        usernameField.classList.add('input-error');
        usernameField.classList.remove('input-success');

    }

    else if(!/[A-Za-z]/.test(value)){

        usernameError.innerText =
        "Username wajib memiliki huruf";

        usernameField.classList.add('input-error');
        usernameField.classList.remove('input-success');

    }

    else if(!/\d/.test(value)){

        usernameError.innerText =
        "Username wajib memiliki angka";

        usernameField.classList.add('input-error');
        usernameField.classList.remove('input-success');

    }

    else{

        usernameError.innerText = "";

        usernameField.classList.remove('input-error');
        usernameField.classList.add('input-success');

    }

});


/* EMAIL */

const email =
document.getElementById('email');

const emailField =
document.getElementById('emailField');

const emailError =
document.getElementById('emailError');

email.addEventListener('input', function(){

    const value = email.value;

    if(value === ""){

        emailError.innerText =
        "Email wajib diisi";

        emailField.classList.add('input-error');
        emailField.classList.remove('input-success');

    }

    else if(!value.includes("@")){

        emailError.innerText =
        "Email harus memiliki tanda @";

        emailField.classList.add('input-error');
        emailField.classList.remove('input-success');

    }

    else if(!value.includes(".")){

        emailError.innerText =
        "Email harus memiliki domain";

        emailField.classList.add('input-error');
        emailField.classList.remove('input-success');

    }

    else{

        emailError.innerText = "";

        emailField.classList.remove('input-error');
        emailField.classList.add('input-success');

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


/* CONFIRM PASSWORD */

const confirmPassword =
document.getElementById('confirmPassword');

const confirmField =
document.getElementById('confirmField');

const confirmError =
document.getElementById('confirmError');

confirmPassword.addEventListener('input', function(){

    if(confirmPassword.value === ""){

        confirmError.innerText =
        "Confirm password wajib diisi";

        confirmField.classList.add('input-error');
        confirmField.classList.remove('input-success');

    }

    else if(confirmPassword.value !== password.value){

        confirmError.innerText =
        "Password tidak sama";

        confirmField.classList.add('input-error');
        confirmField.classList.remove('input-success');

    }

    else{

        confirmError.innerText = "";

        confirmField.classList.remove('input-error');
        confirmField.classList.add('input-success');

    }

});

/* SHOW HIDE PASSWORD */

function togglePassword(id, icon){

    const input =
    document.getElementById(id);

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

</script>

</body>
</html>