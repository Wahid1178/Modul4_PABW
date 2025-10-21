@extends('layouts.app')

@section('content')
<div class="banner">
    <img src="{{ asset('img/padang.jpg') }}" alt="RuangPadang Banner">
    <div class="banner-text">
        <h1>Selamat Datang di <span class="highlight">RuangPadang</span></h1>
        <p>Eksplor wisata, kuliner, dan budaya khas Minangkabau.</p>
        <a href="#" class="btn_home">Jelajahi Sekarang</a>
    </div>
</div>

<section class="features">
    <div class="card">
          <img src="{{ asset('img/padang1.jpg') }}" alt="RuangPadang Banner">
        <h3> Wisata Alam</h3>
        <p>Temukan pesona alam Sumatera Barat yang memukau mata dan hati.</p>
    </div>
    <div class="card">
    <img src="{{ asset('img/rendangg.jpeg') }}" alt="RuangPadang Banner">
        <h3>Kuliner Minang</h3>
        <p>Nikmati kekayaan rasa dari hidangan tradisional yang legendaris.</p>
    </div>
   
</section>

<style>
.banner {
    position: relative;
    text-align: center;
    color: white;
}
.banner img {
    width: 100%;
    height: 450px;
    object-fit: cover;
    filter: brightness(70%);
}
.banner-text {
    position: absolute;
    top: 50%;
    left: 50%;
    transform: translate(-50%, -50%);
}
.banner-text h1 { font-size: 48px; margin-bottom: 10px; }
.banner-text p { font-size: 18px; margin-bottom: 20px; }
.btn_home {
    background: #007b8b;
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    text-decoration: none;
}
.btn_home:hover { background: #007b8b }

.features {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 20px;
    margin-top: 40px;
}
.card {
    background: #f8f9fa;
    border-radius: 10px;
    padding: 20px;
    box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    text-align: center;
}
.card h3 { color: #007b8b margin-bottom: 10px; }
.card p { color: #007b8b }
.highlight { color: #007b8b }
</style>
@endsection