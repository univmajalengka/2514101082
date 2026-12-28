<?php

// Website Wisata Alam Indonesia
// Ubah teks, harga, foto, dan ID video YouTube sesuai tempat wisata Anda.

$kegiatan = [

    [
        "judul" => "Kegiatan Bermain Balon Tiup Busa di Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Bermain Balon Tiup Busa di Alun-Alun Majalengka.jpeg"
    ],

    [
        "judul" => "Kegiatan Berjalan Santai di Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Berjalan Santai di Alun-Alun Majalengka.jpeg"
    ],

    [
        "judul" => "Kegiatan Bermain Sepeda di Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Bermain Sepeda di Alun-Alun Majalengka.jpeg"
    ],

    [
        "judul" => "Kegiatan Mengobrol dengan Teman di Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Mengobrol dengan Teman di Alun-Alun Majalengka.jpeg"
    ],

    [
        "judul" => "Kegiatan Menikmati Suasana Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Menikmati Suasana Alun-Alun Majalengka.jpeg"
    ],

    [
        "judul" => "Kegiatan Menikmati Kuliner di Alun-Alun Majalengka",
        "foto" => "images/Kegiatan Menikmati Kuliner Makaroni di Alun-Alun Majalengka.jpeg"
    ]

];


$paket = [

    [
        "nama" => "Paket Wisata Alun-Alun Majalengka By City Tour",
        "harga" => "Rp275.000",
        "isi" => [
            "Nikmati keindahan dan suasana nyaman Alun-Alun Majalengka sebagai ruang terbuka untuk bersantai, beraktivitas, dan menghabiskan waktu bersama keluarga maupun teman."
        ]
    ],

    [
        "nama" => "Paket Wisata Alun-Alun Majalengka By Online Tour",
        "harga" => "Rp350.000",
        "isi" => [
            "Temukan berbagai aktivitas menarik di Alun-Alun Majalengka, mulai dari bermain, menikmati kuliner, hingga menghabiskan waktu bersama orang-orang terdekat."
        ]
    ],

    [
        "nama" => "Paket Wisata Alun-Alun Majalengka By Group Tour",
        "harga" => "Rp300.000",
        "isi" => [
            "Nikmati pengalaman berwisata yang menyenangkan tanpa harus mengeluarkan banyak biaya. Cocok untuk kamu yang ingin bersantai, menikmati suasana kota, dan mengisi waktu luang."
        ]
    ]

];

?>

<!DOCTYPE html>
<html lang="id">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Wisata - Alun-Alun Majalengka</title>


    <style>

        /* ========================================
           PENGATURAN DASAR
        ======================================== */

        :root {
            --green: #176b50;
            --dark: #17372d;
            --cream: #f6f8f3;
            --orange: #f2a541;
        }

        * {
            box-sizing: border-box;
            scroll-behavior: smooth;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            color: #26352e;
            background: #fff;
            line-height: 1.6;
        }


        /* ========================================
           HEADER DAN NAVIGASI
        ======================================== */

        header {
            position: sticky;
            top: 0;
            z-index: 10;
            background: rgba(255, 255, 255, .96);
            box-shadow: 0 2px 14px #0000000d;
        }

        .nav {
            max-width: 1160px;
            margin: auto;
            padding: 15px 24px;

            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
        }

        .logo {
            font-size: 22px;
            font-weight: 800;
            color: var(--green);
            text-decoration: none;
            white-space: nowrap;
        }

        nav {
            display: flex;
            gap: 23px;
            flex-wrap: wrap;
        }

        nav a {
            color: #34463c;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
        }

        nav a:hover {
            color: var(--green);
        }


        /* ========================================
           BERANDA / HERO
        ======================================== */

        .hero {
            min-height: 570px;

            display: flex;
            align-items: center;

            background:
            linear-gradient(
                90deg,
                rgba(10, 35, 26, .78),
                rgba(10, 35, 26, .12)
               ),
            url("images/Alun-Alun Majalengka.jpeg") center / cover;
           
            color: white;
        }

        .hero-inner {
            max-width: 1160px;
            width: 100%;
            margin: auto;
            padding: 85px 24px;
        }

        .eyebrow {
            color: #f7c36f;
            text-transform: uppercase;
            letter-spacing: 3px;
            font-size: 12px;
            font-weight: bold;
        }

        .hero h1 {
            font-size: clamp(40px, 6vw, 68px);
            line-height: 1.08;
            max-width: 650px;
            margin: 16px 0;
        }

        .hero p {
            max-width: 540px;
            color: #f0f4ef;
            font-size: 17px;
        }

        .btn {
            display: inline-block;
            margin-top: 18px;
            background: var(--orange);
            color: #24372d;
            padding: 13px 23px;
            border-radius: 30px;
            text-decoration: none;
            font-weight: 800;
        }


        /* ========================================
           PENGATURAN SECTION
        ======================================== */

        section {
            padding: 76px 24px;
        }

        .container {
            max-width: 1160px;
            margin: auto;
        }

        .section-head {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 38px;
        }

        .section-head span {
            color: var(--green);
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .section-head h2 {
            font-size: 34px;
            color: var(--dark);
            margin: 8px 0;
        }

        .section-head p {
            color: #6b7770;
            margin: 0;
        }


        /* ========================================
           TENTANG DESTINASI
        ======================================== */

        .about-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 42px;
            align-items: center;
        }

        .about-photo {
            width: 100%;
            height: 370px;
            object-fit: cover;
            border-radius: 18px;
        }

        .about-copy h2 {
            font-size: 34px;
            color: var(--dark);
            line-height: 1.2;
        }

        .about-copy p {
            color: #647169;
        }


        /* ========================================
           FASILITAS WISATA
        ======================================== */

        .features {
            background: var(--cream);
        }

        .feature-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .feature {
            background: white;
            padding: 25px;
            border-radius: 15px;
            border: 1px solid #e9eee8;
        }

        .feature .symbol {
            font-size: 28px;
        }

        .feature h3 {
            margin: 8px 0;
            color: var(--dark);
        }

        .feature p {
            margin: 0;
            color: #6b7770;
            font-size: 14px;
        }


        /* ========================================
           PAKET WISATA
        ======================================== */

        .packages {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .package {
            border: 1px solid #e5ebe5;
            border-radius: 17px;
            padding: 27px;
            background: white;
            box-shadow: 0 10px 28px #163d2b0a;
        }

        .package.featured {
            border: 2px solid var(--green);
            transform: translateY(-7px);
        }

        .package h3 {
            color: var(--dark);
            font-size: 21px;
        }

        .price {
            font-size: 28px;
            font-weight: 800;
            color: var(--green);
            margin: 12px 0;
        }

        .package ul {
            padding-left: 20px;
            color: #66736b;
        }


        /* ========================================
           GALLERY KEGIATAN
        ======================================== */

        .gallery {
            background: var(--cream);
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
        }

        .photo-card {
            position: relative;
            overflow: hidden;
            border-radius: 15px;
            background: #ddd;
        }

        .photo-card img {
            width: 100%;
            height: 245px;
            display: block;
            object-fit: cover;
            transition: transform .35s;
        }

        .photo-card:hover img {
            transform: scale(1.06);
        }

        .photo-caption {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 35px 17px 15px;
            color: white;
            font-weight: 800;

            background: linear-gradient(
                transparent,
                rgba(0, 0, 0, .75)
            );
        }

        /* ========================================
           VIDEO WISATA
        ======================================== */

        .video-wrap {
            max-width: 850px;
            margin: auto;
            aspect-ratio: 16 / 9;
            border-radius: 18px;
            overflow: hidden;
            background: #e8eee9;
        }

        .video-wrap iframe {
            width: 100%;
            height: 100%;
            border: 0;
        }

        .video-note {
            text-align: center;
            color: #718078;
            font-size: 13px;
            margin-top: 12px;
        }


        /* ========================================
           KONTAK
        ======================================== */

        .cta {
            background: var(--dark);
            color: white;
            text-align: center;
        }

        .cta h2 {
            font-size: 32px;
            margin: 0 0 8px;
        }

        .cta p {
            color: #d5e0d9;
        }


        /* ========================================
           FOOTER
        ======================================== */

        footer {
            background: #10291f;
            color: #d5e0d9;
            padding: 25px;
            text-align: center;
            font-size: 13px;
        }


        /* ========================================
           RESPONSIVE TABLET
        ======================================== */

        @media (max-width: 800px) {

            .nav {
                align-items: flex-start;
                flex-direction: column;
                gap: 10px;
            }

            nav {
                gap: 13px;
            }

            .hero {
                min-height: 520px;
            }

            .about-grid {
                grid-template-columns: 1fr;
            }

            .feature-grid,
            .packages {
                grid-template-columns: 1fr 1fr;
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
            }

            .package.featured {
                transform: none;
            }

        }


        /* ========================================
           RESPONSIVE HP
        ======================================== */

        @media (max-width: 540px) {

            nav {
                gap: 10px 15px;
            }

            nav a {
                font-size: 12px;
            }

            .hero-inner {
                padding: 65px 22px;
            }

            .feature-grid,
            .packages,
            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .photo-card img {
                height: 230px;
            }

            section {
                padding: 58px 20px;
            }

            .section-head h2,
            .about-copy h2 {
                font-size: 29px;
            }

        }

    </style>

</head>


<body>

    <!-- ========================================
         HEADER DAN NAVIGASI
    ======================================== -->

    <header>

        <div class="nav">

            <a class="logo" href="#beranda">
                Alun-Alun Majalengka
            </a>

            <nav aria-label="Navigasi utama">
            
                <a href="#beranda">Beranda</a>
            
                <a href="#fasilitas">Fasilitas Wisata</a>
            
                <a href="#paket">Paket Wisata</a>
            
                <a href="#gallery">Gallery</a>
            
                <a href="#video">Video Wisata</a>
            
                <!-- Menu Daftar Pesanan -->
                <a href="data_pesanan.php">Daftar Pesanan</a>
            
            </nav>

        </div>

    </header>


    <main>


        <!-- ========================================
             BERANDA
        ======================================== -->

        <section class="hero" id="beranda">

            <div class="hero-inner">

                <h1>
                    Alun-Alun Majalengka
                </h1>

                <p>
                    Nikmati keindahan, kenyamanan, dan suasana ikonik di pusat Kota Majalengka.
                </p>

                <a class="btn" href="#paket">
                    Lihat Paket Wisata
                </a>

            </div>

        </section>


        <!-- ========================================
             TENTANG DESTINASI
        ======================================== -->

        <section>

            <div class="container about-grid">

                <img
                    class="about-photo"
                    src="images/Poster.jpeg"
                    alt=""
                >

                <div class="about-copy">

                    <div
                        class="eyebrow"
                        style="color:var(--green)"
                    >
                        Tentang Wisata
                    </div>

                    <h2>
                        Alun-Alun Majalengka
                    </h2>

                    <p>
                        Alun-Alun Majalengka merupakan ruang terbuka publik yang menjadi tempat masyarakat untuk bersantai, beraktivitas, dan menghabiskan waktu bersama. Nikmati suasana yang nyaman, berbagai fasilitas, serta beragam aktivitas bersama keluarga dan teman di pusat Kota Majalengka.
                    </p>

                    <a class="btn" href="#gallery">
                        Jelajahi Kegiatan
                    </a>

                </div>

            </div>

        </section>


        <!-- ========================================
             FASILITAS WISATA
        ======================================== -->

        <section class="features" id="fasilitas">

            <div class="container">

                <div class="section-head">

                    <span>Fasilitas wisata</span>

                    <h2>Semua yang Anda Butuhkan</h2>

                    <p>
                        Fasilitas untuk membuat kunjungan
                        lebih nyaman dan menyenangkan.
                    </p>

                </div>


                <div class="feature-grid">

                    <article class="feature">

                        <div class="symbol">🌱</div>

                        <h3 area-label="Rumput Sintetis">
                            Rumput Sintetis
                        </h3>

                        <p>
                            Area yang nyaman untuk bermain, bersantai, dan melakukan berbagai aktivitas ringan.
                        </p>

                    </article>


                    <article class="feature">

                        <div class="symbol">🛝</div>

                        <h3>Area Bermain Anak</h3>

                        <p>
                            Tempat bermain yang dapat digunakan anak-anak untuk bersenang-senang dan beraktivitas.
                        </p>

                    </article>


                    <article class="feature">

                        <div class="symbol">🪑</div>

                        <h3>Area Tempat Duduk</h3>

                        <p>
                            Tempat untuk beristirahat dan bersantai sambil menikmati suasana Alun-Alun Majalengka.
                        </p>

                    </article>


                    <article class="feature">

                        <div class="symbol">🏟️</div>

                        <h3>Tribun Penonton</h3>

                        <p>
                            Area tempat duduk untuk menyaksikan berbagai kegiatan atau aktivitas yang berlangsung di sekitar alun-alun.
                        </p>

                    </article>

                </div>

            </div>

        </section>


        <!-- ========================================
             PAKET WISATA
        ======================================== -->

        <section id="paket">

            <div class="container">

                <div class="section-head">

                    <span>Paket wisata</span>

                    <h2>Pilih Pengalaman Wisatamu!</h2>

                    <p>
                        Temukan paket wisata menarik di Alun-Alun Majalengka. Pilih pengalaman liburan yang sesuai dengan kebutuhanmu, baik untuk perjalanan bersama keluarga, pasangan, teman, maupun rombongan.
                    </p>

                </div>


                <div class="packages">

                    <?php foreach ($paket as $index => $item): ?>

                        <article class="package <?= $index === 1 ? 'featured' : '' ?>">

                            <h3>
                                <?= htmlspecialchars($item["nama"]) ?>
                            </h3>

                            <div class="price">

                                <?= htmlspecialchars($item["harga"]) ?>

                                <small style="font-size:13px;color:#78847d">
                                    / orang
                                </small>

                            </div>

                            <ul>

                                <?php foreach ($item["isi"] as $fasilitas): ?>

                                    <li>
                                        <?= htmlspecialchars($fasilitas) ?>
                                    </li>

                                <?php endforeach; ?>

                            </ul>

                            <a class="btn" href="#kontak">
                                Pesan Sekarang
                            </a>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>


        <!-- ========================================
             GALLERY KEGIATAN
        ======================================== -->

        <section class="gallery" id="gallery">

            <div class="container">

                <div class="section-head">

                    <span>Gallery kegiatan</span>

                </div>


                <div class="gallery-grid">

                    <?php foreach ($kegiatan as $item): ?>

                        <article class="photo-card">

                            <img
                                src="<?= htmlspecialchars($item["foto"]) ?>"
                                alt="<?= htmlspecialchars($item["judul"]) ?>"
                                loading="lazy"
                            >

                            <div class="photo-caption">

                                <?= htmlspecialchars($item["judul"]) ?>

                            </div>

                        </article>

                    <?php endforeach; ?>

                </div>

            </div>

        </section>

        <!-- ========================================
             VIDEO WISATA
        ======================================== -->

        <section id="video">

            <div class="container">

                <div class="section-head">

                    <span>Video wisata</span>

                    <h2>Lihat Suasana Wisata</h2>

                    <p>
                        Saksikan gambaran pengalaman berlibur
                        sebelum Anda berkunjung.
                    </p>

                </div>

                <div class="video-wrap">
                    <iframe
                        src="https://www.youtube.com/embed/HE2ORYjTYA4"
                        title="Video Wisata Alun-Alun Majalengka"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin"
                        allowfullscreen>
                    </iframe>
                </div>

            </div>

        </section>

        <!-- ========================================
             KONTAK
        ======================================== -->
        <section class="cta" id="kontak">
        
            <div class="container">
        
                <h2>Siap Menjelajahi Alun-Alun Majalengka?</h2>
        
                <p>
                    Nikmati suasana yang menyenangkan bersama keluarga, pasangan,
                    dan teman. Rencanakan kunjungan Anda sekarang!
                </p>
        
                <a class="btn" href="pemesanan.php">
                    Pesan Sekarang
                </a>
        
            </div>
        
        </section>

    </main>

    <!-- ========================================
         FOOTER
    ======================================== -->

    <footer>

        © <?= date("Y") ?> Alun-Alun Majalengka. Semua hak dilindungi.

    </footer>

</body>

</html>