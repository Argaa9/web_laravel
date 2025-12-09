@include('layouts.header')

<!-- HERO SECTION -->
<section class="about-hero">
    <div class="about-hero-inner">

        <h1 class="about-title">Profil Perusahaan</h1>

        <div class="logo-wrapper">
            <img src="{{ asset('img/logo.png') }}" class="about-logo" alt="Logo">
        </div>

        <p class="about-description">
            SKL Andi Jaya adalah perusahaan yang bergerak di bidang produksi jersey,
            konveksi, printing, dan bordir. Kami berkomitmen menghadirkan layanan terbaik 
            dengan kualitas premium, tenaga ahli profesional, dan proses produksi yang cepat serta presisi.
        </p>

    </div>
</section>

<!-- VISI MISI -->
<section class="about-section">
    <h2 class="section-title">Visi & Misi</h2>

    <div class="card">
        <h3>Visi</h3>
        <p>
            Menjadi perusahaan produksi apparel dan percetakan terbaik di Indonesia 
            dengan mengedepankan kualitas, inovasi, dan kepuasan pelanggan.
        </p>
    </div>

    <div class="card">
        <h3>Misi</h3>
        <ul>
            <li>Menghasilkan produk berkualitas tinggi dan presisi.</li>
            <li>Mengutamakan pelayanan cepat, ramah, dan profesional.</li>
            <li>Mengembangkan teknologi modern dalam proses produksi.</li>
            <li>Memberikan harga terbaik tanpa mengurangi kualitas.</li>
        </ul>
    </div>
</section>

<!-- STRUKTUR ORGANISASI -->
<section class="about-section">
    <h2 class="section-title">Struktur Organisasi</h2>

    <div class="image-center">
        <img src="{{ asset('img/struktur.png') }}" class="structure-img" alt="Struktur Organisasi">
    </div>
</section>

<!-- FITUR PERUSAHAAN -->
<section class="about-section">
    <h2 class="section-title">Produk Perusahaan</h2>

    <!-- PRODUK JERSEY -->
    <div class="product-card">
        <h3 class="product-title">PRODUKSI JERSEY</h3>
        <ul>
            <li>Jersey Sepak Bola</li>
            <li>Jersey Futsal</li>
            <li>Jersey Volly</li>
            <li>Jersey Badminton</li>
            <li>Jersey Sepeda</li>
            <li>Kaos</li>
            <li>Jumper</li>
            <li>Printing Lembur</li>
            <li>Sablon</li>
        </ul>
        <button class="card-btn">Katalog</button>
    </div>

    <!-- PRODUKSI LOGAM -->
    <div class="product-card">
        <h3 class="product-title">PRODUKSI LOGAM</h3>
        <ul>
            <li>Anting TNI, Polri, PNS dan Satpam</li>
            <li>Pin Maritim</li>
            <li>Pin TNI POLRI</li>
            <li>Pin PNS, POS, POL PP, PDH Satpam</li>
            <li>Brevet TNI, PNS Polri</li>
        </ul>
        <button class="card-btn">Katalog</button>
    </div>

    <!-- PRODUKSI KONVEKSI -->
    <div class="product-card">
        <h3 class="product-title">PRODUKSI KONVEKSI</h3>
        <ul>
            <li>Jaket</li>
            <li>Kemeja</li>
            <li>Seragam Kaos Polo</li>
            <li>Kaos Muslim</li>
            <li>Toga</li>
        </ul>
        <button class="card-btn">Katalog</button>
    </div>

    <!-- PRODUKSI PRINTING -->
    <div class="product-card">
        <h3 class="product-title">PRODUKSI PRINTING</h3>
        <ul>
            <li>X-Banner</li>
            <li>Sticker A3</li>
            <li>One Way</li>
            <li>Roll Banner</li>
            <li>Nota</li>
            <li>Striker A5</li>
            <li>Kartu Nama</li>
            <li>Map</li>
            <li>Plakat Akrilik</li>
            <li>Gantungan Kunci</li>
        </ul>
        <button class="card-btn">Katalog</button>
    </div>

    <!-- PRODUKSI BORDIR -->
    <div class="product-card">
        <h3 class="product-title">PRODUKSI BORDIR</h3>
        <ul>
            <li>Bordir Nama</li>
            <li>Bordir Logo</li>
            <li>Bordir Badge</li>
            <li>Bordir Pangkat</li>
        </ul>
        <button class="card-btn">Katalog</button>
    </div>

</section>



@include('layouts.footer')