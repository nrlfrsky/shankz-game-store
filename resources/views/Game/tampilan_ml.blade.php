@extends('layouts')

@section('content')

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:'Poppins',sans-serif;
}

html,body{
    width:100%;
    overflow-x:hidden;
    background:black;
    color:white;
}

.container{
    width:100%;
    min-height:100vh;

    background:
    linear-gradient(
    to bottom right,
    rgba(130,90,255,0.9),
    rgba(25,0,60,0.98));

    padding:50px 0 100px;
}

.content{
    width:85%;
    margin:auto;
}

/* HERO */

.hero{
    width:100%;
    height:240px;

    border-radius:18px;

    overflow:hidden;

    position:relative;

    display:flex;
    align-items:center;

    padding:40px;

    gap:35px;

    background:
    linear-gradient(
    rgba(0,0,0,0.45),
    rgba(0,0,0,0.45)),
    url('{{ asset("image/Mobile Legend/Banner Mobile Legend.png") }}');

    background-size:cover;
    background-position:center;

    box-shadow:0 20px 50px rgba(0,0,0,0.5);
}

.hero-logo{
    width:140px;
    height:140px;

    border-radius:18px;

    object-fit:cover;
}

.hero h1{
    font-size:60px;
    font-weight:900;

    line-height:1.1;

    text-shadow:
    4px 4px 0 rgba(0,0,0,0.6);
}

/* SECTION TITLE */

.section-title{
    width:100%;

    background:#625f64;

    padding:15px 18px;

    border-radius:10px;

    margin-top:50px;
    margin-bottom:40px;

    font-size:24px;
    font-weight:700;
}

/* GRID */

.diamond-grid{
    display:grid;

    grid-template-columns:
    repeat(3,1fr);

    gap:38px;
}

/* CARD */

.diamond-card{
    background:#625f64;

    border-radius:14px;

    padding:28px;

    min-height:120px;

    position:relative;

    cursor:pointer;

    transition:0.25s;

    display:flex;
    flex-direction:column;
    justify-content:center;
}

.diamond-card:hover{
    transform:translateY(-5px);

    background:#6f6b71;
}

.diamond-card.active{
    border:4px solid #5da3ff;
}

/* CARD TEXT */

.diamond-card h3{
    font-size:30px;
    font-weight:700;

    margin-bottom:10px;

    display:flex;
    align-items:center;

    gap:10px;
}

.diamond-card p{
    font-size:18px;
    color:#f1f1f1;
}

/* DIAMOND */

.diamond-logo{
    width:26px;
    height:26px;

    object-fit:contain;
}

/* DISCOUNT */

.discount{
    position:absolute;

    top:0;
    left:0;

    background:#ff9d57;

    padding:6px 12px;

    font-size:12px;
    font-weight:700;

    border-radius:14px 0 14px 0;
}

/* PAYMENT */

.payment-section{
    margin-top:80px;
}

.line{
    width:100%;
    height:12px;

    background:#6a666d;

    border-radius:20px;

    margin-bottom:25px;
}

.payment-title{
    font-size:22px;
    font-weight:700;

    margin-bottom:20px;
}

/* PAYMENT METHOD */

.payment-method{
    width:100%;

    background:#625f64;

    border-radius:12px;

    padding:16px 18px;

    display:flex;
    align-items:center;

    gap:14px;

    margin-bottom:16px;

    cursor:pointer;

    transition:0.25s;
}

.payment-method:hover{
    background:#706b71;
}

.payment-method.active{
    border:3px solid #5da3ff;
}

.payment-method img{
    width:28px;
    height:28px;

    object-fit:contain;

    background:white;

    border-radius:6px;

    padding:2px;
}

.payment-method span{
    font-size:18px;
    font-weight:600;
}

/* BOTTOM */

.bottom-section{
    margin-top:45px;

    display:flex;
    gap:40px;

    align-items:flex-start;
}

/* FORM */

.form-area{
    flex:1;
}

.input-row{
    display:flex;

    gap:30px;

    margin-bottom:28px;
}

.input-group{
    flex:1;
}

.input-group label,
.full-input label{
    display:block;

    margin-bottom:14px;

    font-size:20px;
    font-weight:700;
}

/* INPUT */

.input-group input,
.full-input input{
    width:100%;

    height:65px;

    border:none;
    outline:none;

    background:#625f64;

    border-radius:14px;

    padding:18px;

    color:white;

    font-size:18px;
}

/* FULL INPUT */

.full-input{
    width:100%;
}

/* DETAIL */

.detail-box{
    width:400px;

    background:#625f64;

    border-radius:16px;

    padding:25px;

    min-height:260px;

    display:flex;
    flex-direction:column;
    justify-content:space-between;
}

.detail-box h3{
    font-size:28px;
    font-weight:700;

    margin-bottom:25px;
}

/* DETAIL ITEM */

.detail-item{
    display:flex;
    justify-content:space-between;

    margin-bottom:16px;

    font-size:18px;
}

.total{
    margin-top:20px;

    padding-top:16px;

    border-top:2px solid rgba(255,255,255,0.2);

    font-size:22px;
    font-weight:700;
}

/* BUTTON */

.pay-btn{
    width:100%;

    height:60px;

    border:none;

    border-radius:16px;

    background:#cc3a24;

    color:white;

    font-size:28px;
    font-weight:700;

    cursor:pointer;

    margin-top:25px;

    transition:0.25s;
}

.pay-btn:hover{
    background:#e3462e;
}

/* RESPONSIVE */

@media(max-width:1200px){

    .diamond-grid{
        grid-template-columns:
        repeat(2,1fr);
    }

}

@media(max-width:900px){

    .diamond-grid{
        grid-template-columns:1fr;
    }

    .bottom-section{
        flex-direction:column;
    }

    .detail-box{
        width:100%;
    }

    .hero{
        flex-direction:column;
        height:auto;

        text-align:center;
    }

    .hero h1{
        font-size:42px;
    }

    .input-row{
        flex-direction:column;
    }

}

</style>

<div class="container">

    <div class="content">

        <!-- HERO -->

        <div class="hero">

            <img
                src="{{ asset('image/Mobile Legend/Logo Mobile Legend.png') }}"
                class="hero-logo"
            >

            <h1>
                Mobile Legends
            </h1>

        </div>

        <!-- TITLE -->

        <div class="section-title">
            Diamond
        </div>

        <!-- GRID -->

        <div class="diamond-grid">

            <div class="diamond-card">
                <h3>
                    5 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 1.494</p>
            </div>

            <div class="diamond-card">
                <h3>
                    11 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 2.836</p>
            </div>

            <div class="diamond-card">
                <h3>
                    36 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 9.999</p>
            </div>

            <div class="diamond-card">
                <h3>
                    70 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 20.911</p>
            </div>

            <div class="diamond-card">
                <h3>
                    85 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 22.999</p>
            </div>

            <div class="diamond-card">
                <h3>
                    172 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 41.471</p>
            </div>

            <div class="diamond-card">
                <h3>
                    336 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 85.088</p>
            </div>

            <div class="diamond-card">
                <h3>
                    494 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 125.762</p>
            </div>

            <div class="diamond-card">
                <h3>
                    570 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 141.813</p>
            </div>

            <div class="diamond-card">
                <h3>
                    716 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 209.739</p>
            </div>

            <div class="diamond-card">
                <h3>
                    875 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 229.999</p>
            </div>

            <div class="diamond-card">
                <h3>
                    966 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 252.999</p>
            </div>

            <div class="diamond-card">

                <span class="discount">
                    DISKON
                </span>

                <h3>
                    6000 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>

                <p>
                    <del>Rp 1.700.000</del>
                    Rp 1.600.000
                </p>

            </div>

            <div class="diamond-card">
                <h3>
                    9288 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 2.065.901</p>
            </div>

            <div class="diamond-card">
                <h3>
                    7502 Diamonds
                    <img
                        class="diamond-logo"
                        src="{{ asset('image/Mobile Legend/Diamond Mobile Legend.png') }}"
                    >
                </h3>
                <p>Rp 2.093.325</p>
            </div>

        </div>

        <!-- PAYMENT -->

        <div class="payment-section">

            <div class="line"></div>

            <div class="payment-title">
                Pilih Pembayaran
            </div>

            <div class="payment-method">

                <img src="{{ asset('image/Pembayaran/QRIS.jpg') }}">

                <span>QRIS</span>

            </div>

            <div class="payment-method">

                <img src="{{ asset('image/Pembayaran/Shopee Pay.jpg') }}">

                <span>ShopeePay</span>

            </div>

            <div class="payment-method">

                <img src="{{ asset('image/Pembayaran/Dana.jpg') }}">

                <span>Dana</span>

            </div>

            <div class="payment-method">

                <img src="{{ asset('image/Pembayaran/Gopay.png') }}">

                <span>Gopay</span>

            </div>

        </div>

        <!-- BOTTOM -->

        <div class="bottom-section">

            <!-- FORM -->

            <div class="form-area">

                <div class="input-row">

                    <div class="input-group">

                        <label>
                            Masukkan Game ID
                        </label>

                        <input
                            type="text"
                            id="gameId"
                            placeholder="Contoh : 123456789"
                        >

                    </div>

                    <div class="input-group">

                        <label>
                            Masukkan Kode Promo
                        </label>

                        <input
                            type="text"
                            id="promoCode"
                            placeholder="Contoh : ML10"
                        >

                    </div>

                </div>

                <div class="full-input">

                    <label>
                        Masukkan Server ID
                    </label>

                    <input
                        type="text"
                        id="serverId"
                        placeholder="Contoh : 9876"
                    >

                </div>

            </div>

            <!-- DETAIL -->

            <form
                class="detail-box"
                action="{{ route('orders.store') }}"
                method="POST"
            >

                @csrf

                <div>

                    <h3>
                        Detail Pembayaran
                    </h3>

                    <div class="detail-item">
                        <span>Diamond</span>
                        <span id="detailDiamond">-</span>
                    </div>

                    <div class="detail-item">
                        <span>Harga</span>
                        <span id="detailPrice">-</span>
                    </div>

                    <div class="detail-item">
                        <span>Pembayaran</span>
                        <span id="detailPayment">-</span>
                    </div>

                    <div class="detail-item">
                        <span>Promo</span>
                        <span id="detailPromo">-</span>
                    </div>

                    <div class="detail-item total">
                        <span>Total</span>
                        <span id="detailTotal">-</span>
                    </div>

                </div>

                <input type="hidden" name="game" value="Mobile Legends">

                <input type="hidden" id="inputDiamond" name="diamond">

                <input type="hidden" id="inputPrice" name="price">

                <input type="hidden" id="inputPayment" name="payment">

                <input type="hidden" id="inputPromo" name="promo">

                <input type="hidden" id="inputTotal" name="total">

                <input type="hidden" id="inputGameId" name="game_id">

                <input type="hidden" id="inputServerId" name="server_id">

                <button
                    type="submit"
                    class="pay-btn"
                    onclick="return payNow()"
                >
                    Bayar
                </button>

            </form>

        </div>

    </div>

</div>

<script>

let selectedDiamond = "";
let selectedPrice = "";
let selectedPayment = "";

/* SELECT DIAMOND */

const diamondCards =
document.querySelectorAll('.diamond-card');

diamondCards.forEach(card => {

    card.addEventListener('click', function(){

        diamondCards.forEach(c => {
            c.classList.remove('active');
        });

        this.classList.add('active');

        selectedDiamond =
        this.querySelector('h3').innerText;

        selectedPrice =
        this.querySelector('p').innerText;

        updateDetail();

    });

});

/* SELECT PAYMENT */

const paymentMethods =
document.querySelectorAll('.payment-method');

paymentMethods.forEach(method => {

    method.addEventListener('click', function(){

        paymentMethods.forEach(m => {
            m.classList.remove('active');
        });

        this.classList.add('active');

        selectedPayment =
        this.querySelector('span').innerText;

        updateDetail();

    });

});

/* PROMO */

document
.getElementById('promoCode')
.addEventListener('input', updateDetail);

/* UPDATE DETAIL */

function updateDetail(){

    let promo =
    document.getElementById('promoCode')
    .value
    .toUpperCase();

    let promoText = "-";

    let total = selectedPrice;

    let displayPrice = selectedPrice;

    if(selectedPrice.includes("Rp 1.700.000")){

        displayPrice =
        "<del>Rp 1.700.000</del> Rp 1.600.000";

        total = "Rp 1.600.000";
    }

    if(promo === "ML10"){
        promoText = "10%";
    }

    if(promo === "ML20"){
        promoText = "20%";
    }

    document.getElementById('detailDiamond')
    .innerText =
    selectedDiamond || "-";

    document.getElementById('detailPrice')
    .innerHTML =
    displayPrice || "-";

    document.getElementById('detailPayment')
    .innerText =
    selectedPayment || "-";

    document.getElementById('detailPromo')
    .innerText =
    promoText;

    document.getElementById('detailTotal')
    .innerText =
    total || "-";
}

/* BAYAR */

function payNow(){

    const gameId =
    document.getElementById('gameId').value;

    const serverId =
    document.getElementById('serverId').value;

    const diamond =
    document.getElementById('detailDiamond').innerText;

    const payment =
    document.getElementById('detailPayment').innerText;

    const total =
    document.getElementById('detailTotal').innerText;

    const promo =
    document.getElementById('detailPromo').innerText;

    const price =
    document.getElementById('detailPrice').innerText;

    if(gameId === ""){

        alert("Masukkan Game ID terlebih dahulu!");

        return false;
    }

    if(serverId === ""){

        alert("Masukkan Server ID terlebih dahulu!");

        return false;
    }

    if(diamond === "-"){

        alert("Pilih Diamond terlebih dahulu!");

        return false;
    }

    if(payment === "-"){

        alert("Pilih metode pembayaran terlebih dahulu!");

        return false;
    }

    document.getElementById('inputDiamond').value =
    diamond;

    document.getElementById('inputPrice').value =
    price;

    document.getElementById('inputPayment').value =
    payment;

    document.getElementById('inputPromo').value =
    promo;

    document.getElementById('inputTotal').value =
    total;

    document.getElementById('inputGameId').value =
    gameId;

    document.getElementById('inputServerId').value =
    serverId;

    return true;

}

</script>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>

    Swal.fire({

        icon: 'success',

        title: 'Berhasil',

        text: 'Transaksi berhasil !',

        confirmButtonColor: '#5e35b1'

    });

</script>

@endif

@endsection