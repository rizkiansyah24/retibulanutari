<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Web AI-Reti</title>
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

    <?php
    $tugas = [
        [
            "judul" => "Pengenalan AI",
            "deskripsi" => "Memahami konsep dasar kecerdasan buatan, sejarah, dan penerapannya dalam kehidupan sehari-hari.",
            "ikon" => "🤖"
        ],
        [
            "judul" => "Machine Learning Dasar",
            "deskripsi" => "Mempelajari supervised learning, unsupervised learning, dan algoritma sederhana.",
            "ikon" => "📊"
        ],
        [
            "judul" => "Deep Learning",
            "deskripsi" => "Belajar tentang neural network, layer, dan implementasi deep learning modern.",
            "ikon" => "🧠"
        ],
        [
            "judul" => "Implementasi AI Sederhana",
            "deskripsi" => "Membuat project sederhana berbasis AI seperti chatbot atau klasifikasi gambar.",
            "ikon" => "💡"
        ]
    ];
    ?>

    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="logo">AI-Reti</div>

        <div class="menu">
            <a href="#dashboard">Dashboard</a>
            <a href="#about">Tentang</a>
            <a href="#tugas">Tugas AI</a>
            <a href="#contact">Kontak</a>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="dashboard">
        <header class="hero">
        <div class="hero-text">
            <span class="tag">🌐 Personal Website</span>
            <h1>Halo, Saya <span>Reti Bulan Utari</span></h1>
            <p>
                Mahasiswa Teknik Informatika yang sedang mempelajari
                Kecerdasan Buatan, Web Development, dan Data Analyst.
            </p>

            <div class="hero-button">
                <a href="#about" class="btn primary">Tentang Saya</a>
                <a href="#tugas" class="btn secondary">Lihat Tugas</a>
            </div>
        </div>

        <div class="hero-image">
            <img src="assets/image.png" alt="Foto Profil">
        </div>
    </header>
    </section>

    <!-- ABOUT -->
    <section id="about" class="section">
        <div class="section-title">
            <h2>Tentang Saya</h2>
            <p>Mengenal lebih dekat siapa saya dan apa yang sedang saya pelajari.</p>
        </div>

        <div class="about-box">
            <div class="about-card">
                <h3>🎓 Pendidikan</h3>
                <p>
                    Saya merupakan mahasiswa Teknik Informatika yang memiliki
                    minat besar pada teknologi dan inovasi digital.
                </p>
            </div>

            <div class="about-card">
                <h3>🚀 Fokus Belajar</h3>
                <p>
                    Saat ini saya fokus mempelajari Artificial Intelligence,
                    pengembangan website, dan analisis data.
                </p>
            </div>

            <div class="about-card">
                <h3>🎯 Tujuan</h3>
                <p>
                    Saya ingin menjadi seorang developer yang mampu membangun
                    aplikasi modern dan cerdas.
                </p>
            </div>
        </div>
    </section>

    <!-- TUGAS -->
    <section id="tugas" class="section dark-section">
        <div class="section-title">
            <h2>Tugas Kecerdasan Buatan</h2>
            <p>Beberapa materi dan tugas yang telah saya pelajari.</p>
        </div>

        <div class="task-grid">
            <?php foreach ($tugas as $t) : ?>
                <div class="task-card">
                    <div class="icon"><?php echo $t['ikon']; ?></div>
                    <h3><?php echo $t['judul']; ?></h3>
                    <p><?php echo $t['deskripsi']; ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="section">
        <div class="section-title">
            <h2>Kontak</h2>
            <p>Hubungi saya melalui informasi berikut.</p>
        </div>

        <div class="contact-box">
            <div class="contact-card">
                <h3>📧 Email</h3>
                <p>reti@email.com</p>
            </div>

            <div class="contact-card">
                <h3>📱 Instagram</h3>
                <p>@retiutari</p>
            </div>

            <div class="contact-card">
                <h3>📍 Lokasi</h3>
                <p>Bandung, jawa barat</p>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer>
        <p>© 2026 Web AI-Reti | Dibuat dengan HTML, CSS, dan PHP</p>
    </footer>

    <script src="script.js"></script>

</body>
</html>