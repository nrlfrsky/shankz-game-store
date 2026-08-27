@extends('layouts')

@section('content')

<div class="container">

    <!-- ===================================================== -->
    <!-- HERO SECTION / BANNER UTAMA -->
    <!-- ===================================================== -->
    <div class="hero">

        <!-- Gambar banner utama -->
        <img 
            src="{{ asset('image/banner.jpeg') }}"
            class="hero-img"
        >

        <!-- Teks promosi utama -->
        <div class="hero-text">

            <h2>
                Level Up Tanpa Batas Bersama SHANKZ!
            </h2>

            <p>
                Nikmati proses instan, harga termurah,
                dan jaminan 100% aman untuk game favoritmu
                seperti MLBB, FF, PUBG, dan Roblox.
                Dengan sistem otomatis 24 jam dan metode
                pembayaran lengkap, kami siap dukung
                perjalananmu menuju Rank tertinggi.
            </p>

        </div>

    </div>

    <!-- Garis pemisah antar section -->
    <div class="divider"></div>

    <!-- ===================================================== -->
    <!-- FLASH DEAL SECTION -->
    <!-- ===================================================== -->
    <h2 class="title">
        FLASH DEAL ⚡
    </h2>

    <div class="cards" id="promo">

        <!-- Promo Mobile Legends -->
        <div class="card">

            <img
                src="{{ asset('image/Promo/Mobile Legend.png') }}"
            >

            <div class="overlay">

                <!-- Harga lama -->
                <div class="old">
                    Rp. 1.710.000
                </div>

                <!-- Jumlah diamond -->
                <div>
                    6000 Diamond
                </div>

                <!-- Harga promo -->
                <div class="price">
                    Rp. 1.600.000
                </div>

            </div>

        </div>

        <!-- Promo PUBG -->
        <div class="card">

            <img
                src="{{ asset('image/Promo/PUBG.png') }}"
            >

            <div class="overlay">

                <div class="old">
                    Rp. 850.000
                </div>

                <div>
                    4100 UC
                </div>

                <div class="price">
                    Rp. 800.000
                </div>

            </div>

        </div>

        <!-- Promo Free Fire -->
        <div class="card">

            <img
                src="{{ asset('image/Promo/Free Fire.png') }}"
            >

            <div class="overlay">

                <div class="old">
                    Rp. 320.000
                </div>

                <div>
                    2180 Diamond
                </div>

                <div class="price">
                    Rp. 298.000
                </div>

            </div>

        </div>

        <!-- Promo Roblox -->
        <div class="card">

            <img
                src="{{ asset('image/Promo/Roblox.png') }}"
            >

            <div class="overlay">

                <div class="old">
                    Rp. 819.000
                </div>

                <div>
                    4500 Robux
                </div>

                <div class="price">
                    Rp. 798.000
                </div>

            </div>

        </div>

    </div>

    <!-- ===================================================== -->
    <!-- DAFTAR GAME -->
    <!-- ===================================================== -->
    <h2 class="title">
        GAMES
    </h2>

    <div class="games" id="games">

        <!-- Mobile Legends -->
        <a href="/mobile_legend" class="game">

            <img
                src="{{ asset('image/Mobile Legend/Logo Mobile Legend.png') }}"
                alt="Mobile Legend"
            >

            <span>
                Mobile Legends: Bang Bang
            </span>

        </a>

        <!-- PUBG -->
        <a href="/pubg" class="game">

            <img
                src="{{ asset('image/PUBG/Logo PUBG.png') }}"
                alt="PUBG"
            >

            <span>
                PlayerUnknown's Battlegrounds
            </span>

        </a>

        <!-- Free Fire -->
        <a href="/freefire" class="game">

            <img
                src="{{ asset('image/Free Fire/Logo Free Fire.png') }}"
                alt="Free Fire"
            >

            <span>
                Free Fire
            </span>

        </a>

        <!-- Roblox -->
        <a href="/roblox" class="game">

            <img
                src="{{ asset('image/Roblox/Logo Roblox.png') }}"
                alt="Roblox"
            >

            <span>
                ROBLOX
            </span>

        </a>

    </div>

</div>

<style>

/* =====================================================
   BODY
   Mengatur background utama website
===================================================== */
body{
    background:
    radial-gradient(
    circle at top,
    #6a1bbd,
    #14002b 70%
    );

    font-family:'Segoe UI',sans-serif;
    color:white;
    overflow-x:hidden;
}

/* =====================================================
   CONTAINER
   Pembungkus seluruh isi halaman
===================================================== */
.container{
    width:90%;
    max-width:1400px;
    margin:auto;
    padding-top:40px;
    padding-bottom:80px;
}

/* =====================================================
   HERO SECTION
===================================================== */
.hero{
    text-align:center;
}

/* Banner utama */
.hero-img{
    width:100%;
    max-width:1200px;
    height:350px;
    object-fit:cover;
    border-radius:25px;
    box-shadow:
    0 20px 60px rgba(0,0,0,0.6);
}

/* Area teks hero */
.hero-text{
    margin-top:25px;
}

/* Judul hero */
.hero-text h2{
    font-size:42px;
    font-weight:800;
    margin-bottom:15px;
}

/* Deskripsi hero */
.hero-text p{
    margin-top:10px;
    color:#ddd;
    max-width:900px;
    margin-left:auto;
    margin-right:auto;
    font-size:20px;
    line-height:1.8;
}

/* =====================================================
   DIVIDER
===================================================== */
.divider{
    margin:50px 0;
    height:8px;

    background:
    linear-gradient(
    to right,
    white,
    transparent
    );

    border-radius:5px;
}

/* =====================================================
   JUDUL SECTION
===================================================== */
.title{
    font-size:42px;
    font-weight:800;
    margin-bottom:30px;
}

/* =====================================================
   FLASH DEAL CARDS
===================================================== */
.cards{
    display:flex;
    gap:30px;
    flex-wrap:wrap;
    margin-bottom:70px;
}

/* Card promo */
.card{
    position:relative;
    width:280px;
    border-radius:25px;
    overflow:hidden;
    transition:0.3s;
}

/* Efek hover */
.card:hover{
    transform:translateY(-10px);
}

/* Gambar promo */
.card img{
    width:100%;
    height:350px;
    object-fit:cover;
}

/* Overlay informasi promo */
.overlay{
    position:absolute;
    bottom:0;
    width:100%;
    padding:18px;

    background:
    rgba(0,0,0,0.7);

    font-size:18px;
}

/* Harga lama */
.old{
    text-decoration:line-through;
    color:#aaa;
    margin-bottom:8px;
}

/* Harga promo */
.price{
    color:orange;
    font-weight:bold;
    margin-top:8px;
    font-size:22px;
}

/* =====================================================
   GRID DAFTAR GAME
===================================================== */
.games{
    display:grid;
    grid-template-columns:
    repeat(2,1fr);
    gap:30px;
    margin-top:20px;
}

/* Card game */
.game{
    display:flex;
    align-items:center;
    gap:25px;

    background:#5b5b5b;

    padding:25px 30px;
    border-radius:25px;
    text-decoration:none;
    transition:0.3s;
    min-height:170px;
}

/* Hover game */
.game:hover{
    transform:translateY(-8px);
    background:#6a6a6a;
}

/* Logo game */
.game img{
    width:110px;
    height:110px;
    object-fit:cover;
    border-radius:20px;
    flex-shrink:0;

    box-shadow:
    0 10px 25px rgba(0,0,0,0.4);
}

/* Nama game */
.game span{
    color:white;
    font-size:30px;
    font-weight:700;
    line-height:1.4;
}

/* =====================================================
   RESPONSIVE TABLET
===================================================== */
@media(max-width:1000px){

    .games{
        grid-template-columns:1fr;
    }

    .cards{
        justify-content:center;
    }

}

/* =====================================================
   RESPONSIVE MOBILE
===================================================== */
@media(max-width:768px){

    .hero-img{
        height:220px;
    }

    .hero-text h2{
        font-size:28px;
    }

    .hero-text p{
        font-size:16px;
    }

    .title{
        font-size:30px;
    }

    .game{
        padding:20px;
    }

    .game img{
        width:85px;
        height:85px;
    }

    .game span{
        font-size:20px;
    }

}

</style>

@endsection