<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Undangan Pernikahan Romeo & Juliet</title>
    <!-- Menambahkan Font Google untuk kesan elegan -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Merriweather:light,italic,bold&family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    
    <style>
        /* --- Reset & Global Styles --- */
        :root {
            --primary-color: #8D6E63; /* Coklat elegan */
            --accent-color: #D4AF37;  /* Emas maroko */
            --bg-color: #FAFAFA;     /* Putih tulang soft */
            --text-dark: #333;
            --text-light: #757575;
            --font-heading: 'Great Vibes', cursive;
            --font-serif: 'Merriweather', serif;
            --font-sans: 'Poppins', sans-serif;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: var(--font-sans);
            background-color: var(--bg-color);
            color: var(--text-dark);
            line-height: 1.6;
            overflow-x: hidden;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 0 auto;
            padding: 40px 0;
        }

        /* --- Helper Classes --- */
        .section-title {
            font-family: var(--font-heading);
            font-size: 3.5rem;
            color: var(--primary-color);
            text-align: center;
            margin-bottom: 10px;
        }

        .section-subtitle {
            font-family: var(--font-serif);
            font-style: italic;
            text-align: center;
            color: var(--text-light);
            margin-bottom: 50px;
        }

        .btn {
            display: inline-block;
            padding: 12px 30px;
            background-color: var(--accent-color);
            color: white;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .btn:hover {
            background-color: transparent;
            color: var(--accent-color);
            border-color: var(--accent-color);
        }

        /* =========================================
           1. Hero / Welcome Section
           ========================================= */
        .hero {
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            text-align: center;
            /* Ganti URL gambar background di sini */
            background-image: linear-gradient(rgba(0, 0, 0, 0.4), rgba(0, 0, 0, 0.6)), 
                              url('https://images.unsplash.com/photo-1519741497674-611481863552?q=80&w=2070');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            position: relative;
        }

        .hero-content {
            z-index: 1;
            padding: 20px;
        }

        .hero-pretitle {
            font-family: var(--font-serif);
            font-style: italic;
            font-size: 1.2rem;
            margin-bottom: 10px;
            letter-spacing: 2px;
        }

        .hero-names {
            font-family: var(--font-heading);
            font-size: 6.5rem;
            line-height: 1;
            margin-bottom: 20px;
        }

        .hero-date {
            font-family: var(--font-sans);
            font-weight: 300;
            font-size: 1.5rem;
            letter-spacing: 3px;
            text-transform: uppercase;
            margin-bottom: 30px;
        }

        /* =========================================
           2. Pengantin / GroomsBride Section
           ========================================= */
        .pengantin {
            background-color: #fff;
            padding: 80px 0;
        }

        .couple-wrapper {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 30px;
            margin-top: 50px;
        }

        .couple-card {
            flex: 1;
            text-align: center;
            padding: 20px;
        }

        .couple-img {
            width: 220px;
            height: 220px;
            border-radius: 50%;
            object-fit: cover;
            border: 8px solid #f0f0f0;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .couple-card:hover .couple-img {
            transform: scale(1.05);
            border-color: var(--accent-color);
        }

        .couple-name {
            font-family: var(--font-heading);
            font-size: 2.8rem;
            color: var(--primary-color);
            margin-bottom: 5px;
        }

        .couple-info {
            font-family: var(--font-serif);
            color: var(--text-light);
            font-size: 0.95rem;
        }

        .and-sym {
            font-family: var(--font-heading);
            font-size: 5rem;
            color: var(--accent-color);
            flex: 0 0 100px;
            text-align: center;
        }

        /* =========================================
           3. Acara / Event Section
           ========================================= */
        .acara {
            background-image: url('https://www.transparenttextures.com/patterns/natural-paper.png');
            padding: 80px 0;
        }

        .event-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 40px;
            margin-top: 20px;
        }

        .event-card {
            background: rgba(255, 255, 255, 0.8);
            padding: 40px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid #eee;
            transition: transform 0.3s ease;
        }

        .event-card:hover {
            transform: translateY(-5px);
        }

        .event-icon {
            font-size: 3rem;
            color: var(--accent-color);
            margin-bottom: 20px;
        }

        .event-title {
            font-family: var(--font-serif);
            text-transform: uppercase;
            letter-spacing: 2px;
            color: var(--primary-color);
            margin-bottom: 20px;
            font-weight: bold;
        }

        .event-details p {
            margin-bottom: 10px;
            color: var(--text-dark);
        }

        .event-time, .event-date-grid {
            font-weight: 600;
            font-size: 1.1rem;
        }

        /* =========================================
           4. Galeri / Gallery Section
           ========================================= */
        .galeri {
            padding: 80px 0;
            background-color: #fff;
        }

        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
            gap: 15px;
        }

        .gallery-item {
            position: relative;
            overflow: hidden;
            border-radius: 8px;
            aspect-ratio: 1/1; /* Membuat kotak sempurna */
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .gallery-item:hover img {
            transform: scale(1.1) rotate(1deg);
        }

        /* =========================================
           5. RSVP Section
           ========================================= */
        .rsvp {
            background-color: var(--primary-color);
            color: white;
            padding: 80px 0;
            text-align: center;
        }

        .rsvp .section-title, .rsvp .section-subtitle {
            color: white;
        }

        .rsvp-form {
            max-width: 600px;
            margin: 0 auto;
            text-align: left;
            background: rgba(255, 255, 255, 0.1);
            padding: 40px;
            border-radius: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-family: var(--font-serif);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid rgba(255,255,255,0.3);
            border-radius: 5px;
            background-color: rgba(255,255,255,0.9);
            font-family: var(--font-sans);
            font-size: 1rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--accent-color);
        }

        /* =========================================
           6. Footer Section
           ========================================= */
        footer {
            background-color: #333;
            color: #aaa;
            text-align: center;
            padding: 30px 0;
            font-size: 0.9rem;
        }

        footer strong {
            color: #fff;
            font-family: var(--font-heading);
            font-size: 1.2rem;
        }

        /* =========================================
           Media Queries (Responsif HP)
           ========================================= */
        @media (max-width: 768px) {
            .hero-names {
                font-size: 4rem;
            }
            .hero-date {
                font-size: 1.1rem;
            }

            .couple-wrapper {
                flex-direction: column;
                gap: 10px;
            }

            .and-sym {
                font-size: 3.5rem;
                flex: 0 0 50px;
                margin: -20px 0;
            }

            .section-title {
                font-size: 2.8rem;
            }

            .event-cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- 1. Hero / Welcome Section -->
    <section class="hero">
        <div class="hero-content">
            <p class="hero-pretitle">The Wedding of</p>
            <h1 class="hero-names">Romeo & Juliet</h1>
            <p class="hero-date">Sabtu, 14 Desember 2024</p>
            <a href="#pengantin" class="btn">Buka Undangan</a>
        </div>
    </section>

    <!-- 2. Pengantin Section -->
    <section id="pengantin" class="pengantin">
        <div class="container">
            <h2 class="section-title">Assalamualaikum Wr. Wb.</h2>
            <p class="section-subtitle">Dengan memohon rahmat dan ridho Allah SWT,<br> kami bermaksud mengundang Bapak/Ibu/Saudara/i ke pernikahan kami:</p>

            <div class="couple-wrapper">
                <!-- Mempelai Pria -->
                <div class="couple-card">
                    <!-- Ganti dengan foto Romeo -->
                    <img src="https://images.unsplash.com/photo-1581382575275-97901c2635b7?q=80&w=600" alt="Romeo" class="couple-img">
                    <h3 class="couple-name">Romeo Montague</h3>
                    <p class="couple-info">Putra dari Bapak Montague & Ibu Montague</p>
                    <p class="couple-info">Verona</p>
                </div>

                <div class="and-sym">&</div>

                <!-- Mempelai Wanita -->
                <div class="couple-card">
                    <!-- Ganti dengan foto Juliet -->
                    <img src="https://images.unsplash.com/photo-1599566150163-29194dcaad36?q=80&w=600" alt="Juliet" class="couple-img">
                    <h3 class="couple-name">Juliet Capulet</h3>
                    <p class="couple-info">Putri dari Bapak Capulet & Ibu Capulet</p>
                    <p class="couple-info">Verona</p>
                </div>
            </div>
        </div>
    </section>

    <!-- 3. Acara Section -->
    <section id="acara" class="acara">
        <div class="container">
            <h2 class="section-title">Waktu & Tempat</h2>
            <p class="section-subtitle">Serangkaian acara pernikahan kami akan dilaksanakan pada:</p>

            <div class="event-cards">
                <!-- Akad Nikah -->
                <div class="event-card">
                    <div class="event-icon">💍</div>
                    <h3 class="event-title">Akad Nikah</h3>
                    <div class="event-details">
                        <p class="event-date-grid">Sabtu, 14 Desember 2024</p>
                        <p class="event-time">Pukul 08.00 - 10.00 WIB</p>
                        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                        <p><strong>Gedung Serbaguna Gumelar</strong></p>
                        <p>Jl. Raya Gumelar No. 1, Banyumas</p>
                        <a href="https://maps.app.goo.gl/BbyL76mP8x3A9E66A" target="_blank" class="btn" style="margin-top: 15px; padding: 8px 20px; font-size: 0.9rem;">Lihat Peta</a>
                    </div>
                </div>

                <!-- Resepsi -->
                <div class="event-card">
                    <div class="event-icon">🎉</div>
                    <h3 class="event-title">Resepsi</h3>
                    <div class="event-details">
                        <p class="event-date-grid">Sabtu, 14 Desember 2024</p>
                        <p class="event-time">Pukul 11.00 - 14.00 WIB</p>
                        <hr style="margin: 15px 0; border: 0; border-top: 1px solid #eee;">
                        <p><strong>Gedung Serbaguna Gumelar</strong></p>
                        <p>Jl. Raya Gumelar No. 1, Banyumas</p>
                        <a href="https://maps.app.goo.gl/BbyL76mP8x3A9E66A" target="_blank" class="btn" style="margin-top: 15px; padding: 8px 20px; font-size: 0.9rem;">Lihat Peta</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. Galeri Section -->
    <section id="galeri" class="galeri">
        <div class="container">
            <h2 class="section-title">Momen Bahagia</h2>
            <p class="section-subtitle">Sekilas potret perjalanan cinta kami.</p>

            <div class="gallery-grid">
                <!-- Ganti URL img src dengan foto-foto prewedding kamu -->
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1583939003579-730e3918a45a?q=80&w=600" alt="Gallery 1"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?q=80&w=600" alt="Gallery 2"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1510972527921-ce03766a1cf1?q=80&w=600" alt="Gallery 3"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1494790108377-be9c29b29330?q=80&w=600" alt="Gallery 4"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1520852703162-74680a9ac302?q=80&w=600" alt="Gallery 5"></div>
                <div class="gallery-item"><img src="https://images.unsplash.com/photo-1537633552985-df8429e8048b?q=80&w=600" alt="Gallery 6"></div>
            </div>
        </div>
    </section>

    <!-- 5. RSVP Section -->
    <section id="rsvp" class="rsvp">
        <div class="container">
            <h2 class="section-title">Konfirmasi Kehadiran</h2>
            <p class="section-subtitle">Merupakan suatu kehormatan bagi kami jika Bapak/Ibu/Saudara/i berkenan hadir.</p>
            
            <div class="rsvp-form">
                <form>
                    <div class="form-group">
                        <label for="name">Nama Lengkap</label>
                        <input type="text" id="name" class="form-control" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="guests">Jumlah Tamu</label>
                        <select id="guests" class="form-control">
                            <option value="1">1 Orang</option>
                            <option value="2">2 Orang</option>
                            <option value="3">3 Orang</option>
                            <option value="lebih">Lebih dari 3</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kehadiran</label>
                        <div style="display: flex; gap: 15px; margin-top: 10px;">
                            <label style="font-weight: normal;"><input type="radio" name="status" value="hadir" checked> Hadir</label>
                            <label style="font-weight: normal;"><input type="radio" name="status" value="tidak"> Tidak Hadir</label>
                        </div>
                    </div>
                    <button type="submit" class="btn" style="width: 100%; margin-top: 10px;">Kirim Konfirmasi</button>
                </form>
            </div>
        </div>
    </section>

    <!-- 6. Footer -->
    <footer>
        <div class="container">
            <p>Terima Kasih atas Doa & Restu Anda</p>
            <p>Kami yang berbahagia,</p>
            <p><strong>Romeo & Juliet</strong></p>
        </div>
    </footer>

</body>
</html>