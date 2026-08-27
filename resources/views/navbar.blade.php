<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>SHANKZ</title>

<style>
/* RESET */
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
}

/* HEADER */
header {
    background: #eaeaea;
    padding: 12px 60px;
    position: sticky;
    top: 0;
    z-index: 1000;
}

/* NAVBAR */
.navbar {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

/* LEFT */
.nav-left {
    display: flex;
    align-items: center;
    gap: 30px; /* lebih natural */
}

/* HAPUS WIDTH LOGO */
.logo {
    display: flex;
    align-items: center;
}

/* LOGO */
.logo img {
    height: 80px;   /* tinggi besar */
    width: auto;    /* biar panjang mengikuti asli */
    display: block;
}

/* MENU */
.menu {
    display: flex;
    gap: 40px;
    margin-left: 40px;
}

.menu a {
    text-decoration: none;
    color: black;
    font-weight: 700;
    font-size: 16px;
    letter-spacing: 1px;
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
    font-size: 14px;
}

/* SEARCH ICON IMAGE */
.search-icon {
    width: 16px;
    height: 16px;
    object-fit: contain;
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
    padding: 10px 28px;
    border-radius: 50px;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
    text-decoration: none;
}

.login-btn:hover {
    background: #333;
}
</style>

</head>
<body>

<header>
    <div class="navbar">

        <!-- LEFT -->
        <div class="nav-left">
            <div class="logo">
                <img src="{{ asset('image/logo_shankz.png') }}">
            </div>

            <nav class="menu">
                <a href="/">HOME</a>
                <a href="/#games">GAME</a>
                <a href="/#promo">PROMO</a>
            </nav>
        </div>

        <!-- RIGHT -->
        <div class="nav-right">

            <div class="search-box">
                <input type="text" placeholder="Cari game...">
                <img src="{{ asset('image/search.png') }}" class="search-icon">
            </div>

            @guest

            <a href="/login" class="login-btn">
                LOGIN
            </a>

            @endguest

            @auth

            <a href="/logout" class="login-btn">
                LOGOUT
            </a>

            @endauth

        </div>

    </div>
</header>

<script>

    let logoutTimer;

    function resetTimer()
    {
        clearTimeout(logoutTimer);

        logoutTimer = setTimeout(function()
        {
            alert('Session berakhir karena tidak ada aktivitas selama 5 menit.');

            window.location.href = "/logout";

        }, 300000); // 300000 ms = 5 menit
    }

    // Aktivitas yang dianggap aktif
    window.onload = resetTimer;
    document.onmousemove = resetTimer;
    document.onkeypress = resetTimer;
    document.onclick = resetTimer;
    document.onscroll = resetTimer;

</script>



</body>
</html>
