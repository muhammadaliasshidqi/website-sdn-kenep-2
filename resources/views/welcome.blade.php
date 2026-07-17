@extends('layouts.app')

@section('title', 'Beranda - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>
    /* Hero Section */
    .hero {
        background: linear-gradient(rgba(15, 23, 42, 0.70), rgba(15, 23, 42, 0.70)), url('/images/siswa-all.jpg') center/cover no-repeat;
        color: var(--white);
        padding: 7rem 1rem;
        text-align: center;
        position: relative;
    }

    .hero h2 {
        font-size: 3.5rem;
        margin-bottom: 1rem;
        font-weight: 700;
        text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        animation: fadeInUp 0.8s ease;
    }

    .hero p {
        font-size: 1.2rem;
        max-width: 700px;
        margin: 0 auto 2rem;
        opacity: 0.9;
        animation: fadeInUp 1s ease;
    }

    .hero-btns { display: flex; gap: 1rem; justify-content: center; flex-wrap: wrap; animation: fadeInUp 1.2s ease; }

    .btn {
        display: inline-block;
        background: var(--white);
        color: var(--primary);
        padding: 0.8rem 2rem;
        border-radius: 2rem;
        text-decoration: none;
        font-weight: 700;
        transition: transform 0.3s, box-shadow 0.3s;
    }
    .btn:hover { transform: translateY(-3px); box-shadow: 0 10px 20px rgba(0,0,0,0.2); }

    .btn-outline {
        background: transparent;
        color: white;
        border: 2px solid rgba(255,255,255,0.7);
    }
    .btn-outline:hover { background: rgba(255,255,255,0.15); color: white; }

    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Stats Bar */
    .stats-strip {
        background: linear-gradient(135deg, #1e293b, #2563eb);
        padding: 2.5rem 1rem;
    }
    .stats-strip-inner {
        max-width: 1100px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        text-align: center;
    }
    .stat-item { color: white; }
    .stat-item .num {
        font-size: 2.5rem;
        font-weight: 700;
        display: block;
        line-height: 1;
        margin-bottom: 0.25rem;
    }
    .stat-item .lbl { font-size: 0.875rem; opacity: 0.8; }

    /* Section heading */
    .section-title {
        text-align: center;
        margin: 4rem 0 2rem;
        font-size: 2rem;
        color: var(--text-dark);
        position: relative;
    }
    .section-title::after {
        content: '';
        display: block;
        width: 60px;
        height: 4px;
        background: var(--primary);
        border-radius: 2px;
        margin: 0.5rem auto 0;
    }

    /* Quick links */
    .quick-links {
        max-width: 1100px;
        margin: 0 auto 4rem;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(170px, 1fr));
        gap: 1rem;
    }
    .quick-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem 1rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        text-decoration: none;
        color: var(--text-dark);
        border: 1px solid #f1f5f9;
        transition: transform 0.3s, box-shadow 0.3s, border-color 0.3s;
    }
    .quick-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(37,99,235,0.15); border-color: #bfdbfe; }
    .quick-card .icon { font-size: 2.5rem; margin-bottom: 0.75rem; display: block; }
    .quick-card h3 { font-size: 0.95rem; font-weight: 700; color: var(--text-dark); }

    /* Info Cards */
    .container {
        max-width: 1100px;
        margin: 0 auto 4rem;
        padding: 0 1rem;
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
        gap: 2rem;
    }

    .card {
        background: var(--white);
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: var(--shadow);
        transition: transform 0.3s, box-shadow 0.3s;
        border: 1px solid #f1f5f9;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
    .card img { width: 100%; height: 230px; object-fit: cover; }
    .card-content { padding: 1.5rem; }
    .card h3 { margin-bottom: 0.5rem; color: var(--text-dark); font-size: 1.2rem; }
    .card p { color: var(--text-light); margin-bottom: 1.25rem; line-height: 1.7; }
    .card-link {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        transition: gap 0.3s;
    }
    .card-link:hover { gap: 0.7rem; }

    /* Announcement strip */
    .announcement-bar {
        background: #eff6ff;
        border-left: 4px solid #2563eb;
        max-width: 1100px;
        margin: 0 auto 4rem;
        padding: 1.25rem 1.5rem;
        border-radius: 0 0.75rem 0.75rem 0;
        display: flex;
        align-items: flex-start;
        gap: 1rem;
    }
    .announcement-bar .icon { font-size: 1.75rem; flex-shrink: 0; }
    .announcement-bar h4 { font-size: 1rem; font-weight: 700; color: #1e40af; margin-bottom: 0.25rem; }
    .announcement-bar ul { list-style: none; }
    .announcement-bar ul li { font-size: 0.875rem; color: #374151; padding: 0.2rem 0; border-bottom: 1px dashed #bfdbfe; }
    .announcement-bar ul li:last-child { border-bottom: none; }

    @media (max-width: 900px) {
        .hero h2 { font-size: 2.25rem; }
        .stats-strip-inner { grid-template-columns: repeat(2, 1fr); }
        .stat-item .num { font-size: 2rem; }
    }
</style>
@endsection

@section('content')

{{-- Hero --}}
<section class="hero">
    <h2>Pendidikan Berkualitas untuk Masa Depan</h2>
    <p>SDN Kenep 2 Balen Bojonegoro berkomitmen membentuk generasi cerdas, berkarakter mulia, dan siap menghadapi tantangan era digital berlandaskan nilai-nilai luhur Pancasila.</p>
    <div class="hero-btns">
        <a href="/profile" class="btn">Kenali Profil Sekolah</a>
        <a href="/kritik-saran" class="btn btn-outline">Kritik & Saran</a>
    </div>
</section>



{{-- Quick Links --}}
<h2 class="section-title">Layanan & Informasi</h2>
<div class="quick-links">
    <a href="/data-guru" class="quick-card">
        <span class="icon">👨‍🏫</span>
        <h3>Data Guru</h3>
    </a>
    <a href="/data-siswa" class="quick-card">
        <span class="icon">🎒</span>
        <h3>Data Siswa</h3>
    </a>
    <a href="/data-kurikulum" class="quick-card">
        <span class="icon">📚</span>
        <h3>Kurikulum</h3>
    </a>
    <a href="/sarana" class="quick-card">
        <span class="icon">🏫</span>
        <h3>Sarana</h3>
    </a>
    <a href="/layanan-ektrakurikuler" class="quick-card">
        <span class="icon">⚽</span>
        <h3>Ekstrakurikuler</h3>
    </a>
    <a href="/kritik-saran" class="quick-card">
        <span class="icon">💬</span>
        <h3>Kritik & Saran</h3>
    </a>
</div>

{{-- Announcement --}}
<div style="max-width:1100px; margin:0 auto; padding: 0 1rem;">
    <div class="announcement-bar">
        <span class="icon">📢</span>
        <div>
            <h4>Pengumuman Terbaru</h4>
            <ul>
                <li>📅 Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2025/2026 telah dibuka</li>
                <li>📅 Ujian Akhir Semester Genap akan dilaksanakan pada bulan Juni 2026</li>
                <li>📅 Kegiatan Peringatan Hari Pendidikan Nasional 2 Mei 2026</li>
            </ul>
        </div>
    </div>
</div>

{{-- Info Cards --}}
<h2 class="section-title">Galeri Sekolah</h2>
<div class="container">
    <div class="card">
        <img src="/images/guru1.jpg" alt="Foto Guru" onerror="this.src='https://via.placeholder.com/400x230?text=Foto+Guru'">
        <div class="card-content">
            <h3>Dedikasi Pengajar Kami</h3>
            <p>Tenaga pendidik profesional berkomitmen memberikan bimbingan terbaik bagi seluruh siswa-siswi SDN Kenep 2 Balen.</p>
            <a href="/data-guru" class="card-link">Lihat Data Guru <span>&rarr;</span></a>
        </div>
    </div>

    <div class="card">
        <img src="/images/guru-all.jpg" alt="Keluarga Besar Guru" onerror="this.src='https://via.placeholder.com/400x230?text=Keluarga+Besar'">
        <div class="card-content">
            <h3>Keluarga Besar SDN Kenep 2</h3>
            <p>Solidaritas dan kerja sama tim yang kuat antar tenaga pendidik untuk mewujudkan visi dan misi sekolah yang kondusif.</p>
            <a href="/profile" class="card-link">Tentang Sekolah Kami <span>&rarr;</span></a>
        </div>
    </div>

    <div class="card">
        <img src="/images/siswa-all.jpg" alt="Siswa SDN Kenep 2" onerror="this.src='https://via.placeholder.com/400x230?text=Foto+Siswa'">
        <div class="card-content">
            <h3>Generasi Penerus Bangsa</h3>
            <p>Siswa-siswi SDN Kenep 2 yang bersemangat, berprestasi, dan memiliki akhlak mulia siap menjadi generasi penerus bangsa.</p>
            <a href="/data-siswa" class="card-link">Lihat Data Siswa <span>&rarr;</span></a>
        </div>
    </div>
</div>

@endsection
