<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>KostWise · SPK Kost Terbaik di Singaraja</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }
    :root {
      --primary: #1abc9c;
      --primary-dark: #16a085;
      --secondary: #e67e22;
      --text: #2c3e50;
      --gray: #5d6d7e;
      --white: #ffffff;
      --shadow: 0 12px 40px rgba(0,0,0,0.10);
      --radius: 20px;
      --transition: all 0.3s ease;
    }
    body { font-family: 'Inter', sans-serif; color: var(--text); line-height: 1.6; }

    /* ── NAVBAR ── */
    .navbar {
      position: fixed; top: 0; left: 0; right: 0; z-index: 100;
      display: flex; align-items: center; justify-content: space-between;
      padding: 0 56px; height: 68px;
      background: rgba(255,255,255,0.12);
      backdrop-filter: blur(14px);
      border-bottom: 1px solid rgba(255,255,255,0.18);
      transition: var(--transition);
    }
    .navbar.scrolled {
      background: rgba(255,255,255,0.97);
      box-shadow: 0 2px 20px rgba(0,0,0,0.08);
    }
    .navbar.scrolled .logo { color: var(--primary-dark); }
    .navbar.scrolled .logo i { color: var(--secondary); }
    .navbar.scrolled .nav-univ { color: var(--gray); }
    .logo {
      display: flex; align-items: center; gap: 10px;
      font-size: 1.4rem; font-weight: 900; color: white; text-decoration: none;
    }
    .logo i { color: #ffd54f; font-size: 1.5rem; }
    .logo span { color: #ffd54f; }
    .nav-univ { font-size: 0.78rem; color: rgba(255,255,255,0.8); font-weight: 500; }

    /* ── HERO ── */
    .hero {
      min-height: 100vh;
      background:
        linear-gradient(to bottom, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.50) 50%, rgba(0,0,0,0.70) 100%),
        url('https://dinastinawakarya.co.id/wp-content/uploads/2025/09/Model-Rumah-Kost-Minimalis-2-Lantai-di-Lahan-Sempit-Memanjang.jpg.webp') center/cover no-repeat fixed;
      display: flex; flex-direction: column;
      align-items: center; justify-content: center;
      text-align: center; padding: 100px 24px 80px;
    }
    .hero-badge {
      display: inline-flex; align-items: center; gap: 7px;
      background: rgba(255,255,255,0.15);
      border: 1.5px solid rgba(255,255,255,0.3);
      color: white; font-size: 0.8rem; font-weight: 600;
      padding: 7px 20px; border-radius: 50px; margin-bottom: 20px;
      backdrop-filter: blur(8px); letter-spacing: 0.3px;
    }
    .logo-center {
      display: flex; flex-direction: column; align-items: center; margin-bottom: 28px;
    }
    .logo-icon-wrap {
      width: 100px; height: 100px; border-radius: 28px;
      background: linear-gradient(135deg, var(--primary), var(--primary-dark));
      display: flex; align-items: center; justify-content: center;
      font-size: 3rem; margin-bottom: 14px;
      box-shadow: 0 12px 40px rgba(26,188,156,0.4);
      border: 3px solid rgba(255,255,255,0.2);
    }
    .logo-center-name {
      font-size: 2.6rem; font-weight: 900; color: white; letter-spacing: -1px;
    }
    .logo-center-name span { color: #ffd54f; }
    .logo-center-sub {
      font-size: 0.75rem; color: rgba(255,255,255,0.65);
      letter-spacing: 2.5px; text-transform: uppercase; margin-top: 5px;
    }
    .hero h1 {
      font-size: 3rem; font-weight: 800; color: white;
      line-height: 1.2; margin-bottom: 16px; text-shadow: 0 2px 12px rgba(0,0,0,0.3);
    }
    .hero h1 span { color: #ffd54f; }
    .hero p {
      font-size: 1.1rem; color: rgba(255,255,255,0.85);
      max-width: 580px; margin: 0 auto 40px; line-height: 1.8;
    }
    .hero-btns { display: flex; gap: 14px; justify-content: center; flex-wrap: wrap; }
    .btn-masuk {
      display: inline-flex; align-items: center; gap: 10px;
      background: var(--primary); color: white;
      font-weight: 700; font-size: 1rem;
      padding: 15px 40px; border-radius: 50px; text-decoration: none;
      box-shadow: 0 8px 28px rgba(26,188,156,0.4);
      transition: var(--transition);
    }
    .btn-masuk:hover {
      background: var(--primary-dark); color: white;
      transform: translateY(-3px); box-shadow: 0 14px 36px rgba(26,188,156,0.5);
    }
    .btn-outline-hero {
      display: inline-flex; align-items: center; gap: 10px;
      background: rgba(255,255,255,0.15); color: white;
      font-weight: 600; font-size: 1rem;
      padding: 15px 36px; border-radius: 50px; text-decoration: none;
      border: 2px solid rgba(255,255,255,0.4);
      backdrop-filter: blur(8px); transition: var(--transition);
    }
    .btn-outline-hero:hover {
      background: rgba(255,255,255,0.25); color: white;
      transform: translateY(-3px);
    }

    /* STATS */
    .stats-row {
      display: flex; justify-content: center; gap: 0;
      margin-top: 56px; background: rgba(255,255,255,0.1);
      backdrop-filter: blur(10px); border-radius: 16px;
      border: 1px solid rgba(255,255,255,0.2); overflow: hidden;
    }
    .stat-item {
      padding: 16px 36px; text-align: center;
      border-right: 1px solid rgba(255,255,255,0.15);
    }
    .stat-item:last-child { border-right: none; }
    .stat-item .num { font-size: 1.5rem; font-weight: 800; color: #ffd54f; }
    .stat-item .lbl { font-size: 0.75rem; color: rgba(255,255,255,0.7); margin-top: 2px; }

    /* SCROLL INDICATOR */
    .scroll-down {
      position: absolute; bottom: 28px; left: 50%; transform: translateX(-50%);
      color: rgba(255,255,255,0.5); font-size: 1.4rem; animation: bounce 2s infinite;
    }
    @keyframes bounce {
      0%,100%{transform:translateX(-50%) translateY(0)}
      50%{transform:translateX(-50%) translateY(8px)}
    }

    /* ── TENTANG ── */
    .about-section {
      display: flex; align-items: center; gap: 48px;
      padding: 80px 80px; background: #f9fbfa; flex-wrap: wrap;
    }
    .about-label {
      min-width: 160px; font-size: 1.3rem; font-weight: 800;
      color: var(--text); text-align: right; line-height: 1.4;
      border-right: 3px solid var(--primary); padding-right: 28px;
    }
    .about-text { flex: 1; min-width: 280px; }
    .about-text p { font-size: 1rem; color: var(--gray); line-height: 1.8; }

    /* ── FITUR ── */
    .features-section { padding: 80px 56px; background: white; }
    .section-title { text-align: center; margin-bottom: 48px; }
    .section-title h2 { font-size: 1.9rem; font-weight: 800; margin-bottom: 8px; }
    .section-title h2 span { color: var(--secondary); }
    .section-title p { color: var(--gray); font-size: 1rem; }
    .feature-grid {
      display: grid; grid-template-columns: repeat(4, 1fr);
      gap: 24px; max-width: 1100px; margin: 0 auto;
    }
    .feature-card {
      background: #f9fbfa; border-radius: var(--radius);
      padding: 32px 22px; text-align: center;
      border: 1.5px solid #eef2f0; transition: var(--transition);
    }
    .feature-card:hover {
      border-color: var(--primary); transform: translateY(-6px);
      box-shadow: 0 16px 40px rgba(26,188,156,0.12);
      background: white;
    }
    .feature-card .icon-wrap {
      width: 68px; height: 68px; border-radius: 18px;
      background: linear-gradient(135deg, rgba(26,188,156,0.12), rgba(230,126,34,0.08));
      display: flex; align-items: center; justify-content: center;
      margin: 0 auto 18px; font-size: 2rem;
    }
    .feature-card h3 { font-size: 1rem; font-weight: 700; margin-bottom: 8px; }
    .feature-card p { font-size: 0.85rem; color: var(--gray); line-height: 1.6; }

    /* ── CTA ── */
    .cta-section { padding: 0 56px 80px; background: white; }
    .cta-banner {
      max-width: 750px; margin: 0 auto;
      background: linear-gradient(135deg, #16a085 0%, #1abc9c 60%, #48d1b5 100%);
      border-radius: var(--radius); padding: 36px 48px;
      text-align: center; color: white;
      box-shadow: 0 16px 48px rgba(26,188,156,0.25);
      position: relative; overflow: hidden;
    }
    .cta-banner::before {
      content: ''; position: absolute; top: -80px; right: -80px;
      width: 250px; height: 250px; border-radius: 50%;
      background: rgba(255,255,255,0.07);
    }
    .cta-banner::after {
      content: ''; position: absolute; bottom: -100px; left: -60px;
      width: 300px; height: 300px; border-radius: 50%;
      background: rgba(255,255,255,0.05);
    }
    .cta-banner h3 { font-size: 1.8rem; font-weight: 800; margin-bottom: 10px; }
    .cta-banner p { opacity: 0.85; margin-bottom: 28px; font-size: 1rem; }
    .btn-cta {
      background: white; color: var(--primary-dark);
      padding: 14px 40px; border-radius: 50px;
      font-weight: 700; font-size: 0.95rem; text-decoration: none;
      display: inline-flex; align-items: center; gap: 10px;
      transition: var(--transition); position: relative; z-index: 2;
      box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    .btn-cta:hover {
      transform: scale(1.04); color: var(--primary-dark);
      box-shadow: 0 8px 28px rgba(0,0,0,0.18);
    }

    /* ── FOOTER ── */
    .footer {
      background: var(--text); padding: 28px 56px;
      display: flex; align-items: center; justify-content: space-between;
      flex-wrap: wrap; gap: 12px; font-size: 0.82rem;
    }
    .footer .brand { font-weight: 700; color: var(--primary); }
    .footer .brand i { color: #ff6b6b; margin-right: 5px; }
    .footer span { color: rgba(255,255,255,0.4); }

    @media (max-width: 768px) {
      .navbar { padding: 0 20px; }
      .hero h1 { font-size: 2rem; }
      .feature-grid { grid-template-columns: repeat(2,1fr); }
      .about-section { padding: 48px 24px; flex-direction: column; }
      .about-label { text-align: left; border-right: none; border-left: 3px solid var(--primary); padding: 0 0 0 16px; }
      .features-section, .cta-section { padding-left: 20px; padding-right: 20px; }
      .stats-row { flex-wrap: wrap; }
      .footer { flex-direction: column; text-align: center; padding: 24px 20px; }
    }
    @media (max-width: 480px) {
      .feature-grid { grid-template-columns: 1fr; }
      .hero h1 { font-size: 1.7rem; }
    }
  </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
  <a href="#" class="logo"><i class="fas fa-warehouse"></i> Kost<span>Wise</span></a>
  <div class="nav-univ">Technique for Order Preference by Similarity to Ideal Solution </div>
</nav>

<!-- HERO -->
<section class="hero" style="position:relative">

  <div class="logo-center">
    <div class="logo-icon-wrap">🏠</div>
    <div class="logo-center-name">Kost<span>Wise</span></div>
    <div class="logo-center-sub">Temukan Kost Terbaik di Singaraja</div>
  </div>

  <h1>SPK Pemilihan Kost Terbaik<br>di <span>Singaraja</span></h1>

  <p>Sistem Pendukung Keputusan berbasis metode <strong>TOPSIS</strong> untuk membantu mahasiswa memilih kost terbaik berdasarkan Harga, Jarak, Fasilitas, Keamanan, dan Kebersihan.</p>

  <div class="hero-btns">
    <a href="{{ route('dashboard') }}" class="btn-masuk">
      <i class="fas fa-arrow-right"></i> Masuk ke Aplikasi
    </a>
    <a href="#fitur" class="btn-outline-hero">
      <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
    </a>
  </div>

  <div class="scroll-down"><i class="fas fa-chevron-down"></i></div>
</section>

<!-- TENTANG -->
<div class="about-section">
  <div class="about-label">TENTANG<br>KOSTWISE</div>
  <div class="about-text">
    <p>KostWise adalah aplikasi Sistem Pendukung Keputusan yang dirancang untuk membantu mahasiswa dalam memilih tempat kost terbaik di Singaraja. Menggunakan metode <strong>TOPSIS</strong> (Technique for Order Preference by Similarity to Ideal Solution), KostWise memastikan setiap keputusan didasarkan pada data objektif dan terukur.</p>
  </div>
</div>

<!-- FITUR -->
<section class="features-section" id="fitur">
  <div class="section-title">
    <h2>Mengapa <span>KostWise</span>?</h2>
    <p>Keputusan objektif dengan perhitungan multikriteria yang transparan dan akurat</p>
  </div>
  <div class="feature-grid">
    <div class="feature-card">
      <div class="icon-wrap">📊</div>
      <h3>Perhitungan TOPSIS Otomatis</h3>
      <p>Normalisasi, solusi ideal, hingga perankingan dilakukan secara otomatis dan real-time.</p>
    </div>
    <div class="feature-card">
      <div class="icon-wrap">🏘️</div>
      <h3>Alternatif Kost</h3>
      <p>Data kost di Singaraja yang bisa ditambah, diedit, dan dihapus kapan saja.</p>
    </div>
    <div class="feature-card">
      <div class="icon-wrap">⚖️</div>
      <h3>Kriteria Penilaian</h3>
      <p>Harga, Jarak, Fasilitas, Keamanan, Kebersihan — bobot bisa disesuaikan.</p>
    </div>
    <div class="feature-card">
      <div class="icon-wrap">🏆</div>
      <h3>Hasil Ranking Akurat</h3>
      <p>Setiap alternatif mendapat nilai preferensi dan peringkat dari terbaik ke terburuk.</p>
    </div>
  </div>
</section>

<!-- CTA -->
<div class="cta-section">
  <div class="cta-banner">
    <h3><i class="fas fa-rocket" style="margin-right:10px"></i>Siap Menemukan Kost Impian?</h3>
    <p>Masuk ke aplikasi dan lakukan perhitungan TOPSIS sekarang juga.</p>
  </div>
</div>

<!-- FOOTER -->
<footer class="footer">
  <span class="brand"><i class="fas fa-code"></i> KostWise · Singaraja</span>
  <span>Technique for Order Preference by Similarity to Ideal Solution </span>
</footer>

<script>
  // Navbar scroll effect
  window.addEventListener('scroll', () => {
    const navbar = document.getElementById('navbar');
    if (window.scrollY > 50) navbar.classList.add('scrolled');
    else navbar.classList.remove('scrolled');
  });

  // Smooth scroll
  document.querySelector('a[href="#fitur"]').addEventListener('click', e => {
    e.preventDefault();
    document.getElementById('fitur').scrollIntoView({ behavior: 'smooth' });
  });
</script>

</body>
</html>