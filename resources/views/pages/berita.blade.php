@extends('layouts.app')

@section('title', 'Berita & Pengumuman - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .berita-wrapper {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3rem 1rem;
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 2.5rem;
        align-items: start;
    }

    /* ---- Berita Utama ---- */
    .berita-featured {
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .berita-featured:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(0,0,0,0.12);
    }

    .berita-featured img {
        width: 100%;
        height: 280px;
        object-fit: cover;
    }

    .berita-featured-body {
        padding: 1.75rem;
    }

    .berita-badge {
        display: inline-block;
        background: #dbeafe;
        color: #2563eb;
        font-size: 0.75rem;
        font-weight: 700;
        padding: 0.25rem 0.75rem;
        border-radius: 2rem;
        margin-bottom: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .badge-pengumuman { background: #fef3c7; color: #d97706; }
    .badge-kegiatan   { background: #dcfce7; color: #16a34a; }
    .badge-prestasi   { background: #fce7f3; color: #db2777; }

    .berita-featured-body h2 {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 0.75rem;
        line-height: 1.4;
    }

    .berita-featured-body p {
        color: #64748b;
        line-height: 1.7;
        margin-bottom: 1rem;
    }

    .berita-meta {
        display: flex;
        gap: 1.25rem;
        color: #94a3b8;
        font-size: 0.85rem;
        margin-bottom: 1.25rem;
    }

    .berita-meta span {
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }

    .read-more {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        color: #2563eb;
        font-weight: 600;
        text-decoration: none;
        transition: gap 0.3s;
    }

    .read-more:hover { gap: 0.85rem; }

    /* ---- Daftar Berita Kecil ---- */
    .berita-list-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.25rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #2563eb;
    }

    .berita-item {
        background: white;
        border-radius: 0.75rem;
        overflow: hidden;
        box-shadow: 0 2px 10px rgba(0,0,0,0.07);
        margin-bottom: 1.25rem;
        display: flex;
        gap: 1rem;
        transition: transform 0.3s, box-shadow 0.3s;
    }

    .berita-item:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.12);
    }

    .berita-item img {
        width: 100px;
        height: 90px;
        object-fit: cover;
        flex-shrink: 0;
    }

    .berita-item-body {
        padding: 0.85rem 0.85rem 0.85rem 0;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .berita-item-body h4 {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        line-height: 1.4;
        margin-bottom: 0.4rem;
    }

    .berita-item-body .date {
        font-size: 0.78rem;
        color: #94a3b8;
    }

    /* ---- Sidebar ---- */
    .sidebar-box {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .sidebar-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #2563eb;
    }

    .pengumuman-item {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        padding: 0.75rem 0;
        border-bottom: 1px dashed #e2e8f0;
    }

    .pengumuman-item:last-child { border-bottom: none; }

    .pengumuman-item a {
        font-size: 0.9rem;
        font-weight: 600;
        color: #1e293b;
        text-decoration: none;
        transition: color 0.2s;
    }

    .pengumuman-item a:hover { color: #2563eb; }

    .pengumuman-item .pdate {
        font-size: 0.78rem;
        color: #94a3b8;
    }

    .kategori-tag {
        display: flex;
        flex-wrap: wrap;
        gap: 0.5rem;
        margin-top: 0.5rem;
    }

    .tag {
        background: #f1f5f9;
        color: #475569;
        font-size: 0.8rem;
        padding: 0.3rem 0.75rem;
        border-radius: 2rem;
        text-decoration: none;
        transition: background 0.2s, color 0.2s;
    }

    .tag:hover { background: #2563eb; color: white; }

    @media (max-width: 900px) {
        .berita-wrapper { grid-template-columns: 1fr; }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>📰 Berita & Pengumuman</h1>
    <p>Informasi terbaru seputar kegiatan dan pengumuman SDN Kenep 2 Balen</p>
</div>

<div class="berita-wrapper">

    {{-- KOLOM KIRI: Berita Utama + Daftar --}}
    <div>
        {{-- Berita Utama --}}
        <h3 class="berita-list-title">🔥 Berita Terbaru</h3>

        <div class="berita-featured">
            <img src="https://images.unsplash.com/photo-1509062522246-3755977927d7?auto=format&fit=crop&w=900&q=80" alt="Peringatan Hari Pendidikan">
            <div class="berita-featured-body">
                <span class="berita-badge badge-kegiatan">Kegiatan</span>
                <h2>Peringatan Hari Pendidikan Nasional 2026 di SDN Kenep 2 Balen</h2>
                <div class="berita-meta">
                    <span>📅 2 Mei 2026</span>
                    <span>✍️ Admin</span>
                    <span>👁️ 128 dilihat</span>
                </div>
                <p>SDN Kenep 2 Balen memperingati Hari Pendidikan Nasional dengan menggelar upacara bendera yang khidmat dan berbagai kegiatan perlombaan antar kelas. Seluruh guru dan siswa turut berpartisipasi dengan penuh semangat dan kebersamaan...</p>
                <a href="#" class="read-more">Baca Selengkapnya →</a>
            </div>
        </div>

        <div class="berita-featured">
            <img src="https://images.unsplash.com/photo-1580582932707-520aed937b7b?auto=format&fit=crop&w=900&q=80" alt="Penerimaan Siswa Baru">
            <div class="berita-featured-body">
                <span class="berita-badge badge-pengumuman">Pengumuman</span>
                <h2>Penerimaan Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027</h2>
                <div class="berita-meta">
                    <span>📅 10 Juni 2026</span>
                    <span>✍️ Admin</span>
                    <span>👁️ 305 dilihat</span>
                </div>
                <p>SDN Kenep 2 Balen membuka pendaftaran peserta didik baru untuk tahun ajaran 2026/2027. Pendaftaran dibuka mulai tanggal 10 Juni hingga 30 Juni 2026. Syarat pendaftaran: usia minimal 6 tahun per 1 Juli 2026, membawa KK dan akta kelahiran...</p>
                <a href="#" class="read-more">Baca Selengkapnya →</a>
            </div>
        </div>

        {{-- Berita Lainnya --}}
        <h3 class="berita-list-title" style="margin-top:2rem;">📋 Berita Lainnya</h3>

        <div class="berita-item">
            <img src="https://images.unsplash.com/photo-1544717305-2782549b5136?auto=format&fit=crop&w=300&q=80" alt="Juara Lomba">
            <div class="berita-item-body">
                <span class="berita-badge badge-prestasi" style="font-size:0.7rem; padding:0.2rem 0.5rem;">Prestasi</span>
                <h4>Siswa SDN Kenep 2 Raih Juara 1 Olimpiade Matematika Tingkat Kecamatan</h4>
                <span class="date">📅 15 April 2026</span>
            </div>
        </div>

        <div class="berita-item">
            <img src="https://images.unsplash.com/photo-1503676260728-1c00da094a0b?auto=format&fit=crop&w=300&q=80" alt="Libur Sekolah">
            <div class="berita-item-body">
                <span class="berita-badge badge-pengumuman" style="font-size:0.7rem; padding:0.2rem 0.5rem;">Pengumuman</span>
                <h4>Informasi Jadwal Libur Akhir Semester Ganjil Tahun Ajaran 2025/2026</h4>
                <span class="date">📅 10 Desember 2025</span>
            </div>
        </div>

        <div class="berita-item">
            <img src="https://images.unsplash.com/photo-1560785496-3c9d27877182?auto=format&fit=crop&w=300&q=80" alt="Ekstrakurikuler">
            <div class="berita-item-body">
                <span class="berita-badge badge-kegiatan" style="font-size:0.7rem; padding:0.2rem 0.5rem;">Kegiatan</span>
                <h4>Pameran Hasil Karya Seni Siswa dalam Rangka Peringatan Hari Kartini 2026</h4>
                <span class="date">📅 21 April 2026</span>
            </div>
        </div>
    </div>

    {{-- KOLOM KANAN: Sidebar --}}
    <div>
        {{-- Pengumuman Cepat --}}
        <div class="sidebar-box">
            <h4 class="sidebar-title">📢 Pengumuman</h4>
            <div class="pengumuman-item">
                <a href="#">Libur Hari Raya Idul Adha 1447 H</a>
                <span class="pdate">📅 5 Juni 2026</span>
            </div>
            <div class="pengumuman-item">
                <a href="#">Jadwal Penilaian Akhir Tahun (PAT) 2025/2026</a>
                <span class="pdate">📅 20 Mei 2026</span>
            </div>
            <div class="pengumuman-item">
                <a href="#">Imbauan Seragam Sekolah Baru TA 2026/2027</a>
                <span class="pdate">📅 1 Juli 2026</span>
            </div>
            <div class="pengumuman-item">
                <a href="#">Jadwal Pertemuan Wali Murid Semester Ganjil</a>
                <span class="pdate">📅 15 Juli 2026</span>
            </div>
        </div>

        {{-- Kategori Berita --}}
        <div class="sidebar-box">
            <h4 class="sidebar-title">🏷️ Kategori Berita</h4>
            <div class="kategori-tag">
                <a href="#" class="tag">📣 Pengumuman</a>
                <a href="#" class="tag">🏆 Prestasi</a>
                <a href="#" class="tag">🎭 Kegiatan</a>
                <a href="#" class="tag">📚 Akademik</a>
                <a href="#" class="tag">🌿 Lingkungan</a>
                <a href="#" class="tag">🤝 Sosial</a>
            </div>
        </div>

        {{-- Info Sekolah Singkat --}}
        <div class="sidebar-box" style="background: linear-gradient(135deg,#2563eb,#1d4ed8); color:white;">
            <h4 style="font-size:1.1rem;font-weight:700;margin-bottom:1rem;">📞 Hubungi Kami</h4>
            <p style="font-size:0.9rem;opacity:0.9;margin-bottom:0.5rem;">📍 Ds. Kenep, Kec. Balen, Bojonegoro</p>
            <p style="font-size:0.9rem;opacity:0.9;margin-bottom:0.5rem;">📧 sdnkenep2@gmail.com</p>
            <p style="font-size:0.9rem;opacity:0.9;">🕗 Senin – Sabtu, 07.00–13.00 WIB</p>
        </div>
    </div>

</div>

@endsection
