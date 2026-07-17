@extends('layouts.app')

@section('title', 'Profil Sekolah - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .profile-section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3rem 1rem;
    }

    .identity-card {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        overflow: hidden;
        margin-bottom: 3rem;
        display: grid;
        grid-template-columns: 1fr 2fr;
    }

    .identity-logo {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem;
    }

    .identity-logo img {
        width: 160px;
        height: 160px;
        object-fit: contain;
        filter: drop-shadow(0 4px 10px rgba(0,0,0,0.3));
    }

    .identity-info {
        padding: 2rem;
    }

    .identity-info h2 {
        font-size: 1.75rem;
        color: #2563eb;
        margin-bottom: 1.5rem;
        border-bottom: 3px solid #2563eb;
        padding-bottom: 0.5rem;
    }

    .identity-table {
        width: 100%;
        border-collapse: collapse;
    }

    .identity-table tr {
        border-bottom: 1px solid #f1f5f9;
    }

    .identity-table td {
        padding: 0.6rem 0.5rem;
        color: #475569;
    }

    .identity-table td:first-child {
        font-weight: 600;
        color: #1e293b;
        width: 40%;
        white-space: nowrap;
    }

    .visi-misi-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 3rem;
    }

    .visi-box, .misi-box {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 2rem;
    }

    .visi-box {
        border-top: 5px solid #2563eb;
    }

    .misi-box {
        border-top: 5px solid #f59e0b;
    }

    .box-title {
        font-size: 1.4rem;
        font-weight: 700;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .box-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .icon-blue { background: #dbeafe; }
    .icon-yellow { background: #fef3c7; }

    .misi-list {
        list-style: none;
        padding: 0;
    }

    .misi-list li {
        padding: 0.5rem 0;
        color: #64748b;
        display: flex;
        gap: 0.75rem;
        border-bottom: 1px dashed #f1f5f9;
    }

    .misi-list li:last-child { border-bottom: none; }

    .misi-list li::before {
        content: "✔";
        color: #f59e0b;
        font-weight: bold;
        flex-shrink: 0;
        margin-top: 2px;
    }

    .sejarah-section {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.08);
        padding: 2rem;
        margin-bottom: 3rem;
    }

    .section-heading {
        font-size: 1.5rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #e2e8f0;
    }

    .sejarah-section p {
        color: #64748b;
        line-height: 1.8;
        margin-bottom: 1rem;
    }

    @media (max-width: 768px) {
        .identity-card { grid-template-columns: 1fr; }
        .visi-misi-grid { grid-template-columns: 1fr; }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')

<div class="page-header">
    <h1>Profil Sekolah</h1>
    <p>SDN Kenep 2 Balen Bojonegoro</p>
</div>

<div class="profile-section">

    {{-- Identitas Sekolah --}}
    <div class="identity-card">
        <div class="identity-logo">
            <img src="/images/logo.png" alt="Logo SDN Kenep 2"
                 onerror="this.src='https://via.placeholder.com/160x160?text=Logo'">
        </div>
        <div class="identity-info">
            <h2>Identitas Sekolah</h2>
            <table class="identity-table">
                <tr><td>Nama Sekolah</td><td>: SD Negeri Kenep 2 Balen</td></tr>
                <tr><td>NPSN</td><td>: 20509573</td></tr>
                <tr><td>Status Sekolah</td><td>: Negeri</td></tr>
                <tr><td>Alamat</td><td>: Ds. Kenep, Kec. Balen, Kab. Bojonegoro</td></tr>
                <tr><td>Provinsi</td><td>: Jawa Timur</td></tr>
                <tr><td>Kabupaten/Kota</td><td>: Bojonegoro</td></tr>
                <tr><td>Kecamatan</td><td>: Balen</td></tr>
                <tr><td>Akreditasi</td><td>: B</td></tr>
                <tr><td>Bentuk Pendidikan</td><td>: SD</td></tr>
                <tr><td>Status Kepemilikan</td><td>: Pemerintah Daerah</td></tr>
            </table>
        </div>
    </div>

    {{-- Visi & Misi --}}
    <div class="visi-misi-grid">
        <div class="visi-box">
            <div class="box-title">
                <div class="box-icon icon-blue">🎯</div>
                <span style="color: #2563eb;">Visi Sekolah</span>
            </div>
            <p style="color: #64748b; line-height: 1.8; font-style: italic; font-size: 1.05rem;">
                "Terwujudnya peserta didik yang cerdas, berkarakter, berbudaya, berwawasan lingkungan, serta beriman dan bertaqwa kepada Tuhan Yang Maha Esa."
            </p>
        </div>

        <div class="misi-box">
            <div class="box-title">
                <div class="box-icon icon-yellow">🚀</div>
                <span style="color: #d97706;">Misi Sekolah</span>
            </div>
            <ul class="misi-list">
                <li>Menyelenggarakan pembelajaran yang aktif, inovatif, kreatif, dan menyenangkan.</li>
                <li>Menumbuhkan semangat keunggulan secara intensif kepada seluruh warga sekolah.</li>
                <li>Membina dan mengembangkan bakat, minat, dan potensi peserta didik secara optimal.</li>
                <li>Mendorong dan membantu setiap siswa untuk mengenali potensi dirinya.</li>
                <li>Menerapkan manajemen partisipatif dengan melibatkan seluruh warga sekolah.</li>
                <li>Menanamkan nilai-nilai keagamaan, budaya, dan moral dalam kehidupan sehari-hari.</li>
            </ul>
        </div>
    </div>

    {{-- Sejarah Singkat --}}
    <div class="sejarah-section">
        <h3 class="section-heading">📖 Sejarah Singkat Sekolah</h3>
        <p>
            SD Negeri Kenep 2 Balen merupakan salah satu sekolah dasar negeri yang berlokasi di Desa Kenep, Kecamatan Balen, Kabupaten Bojonegoro, Jawa Timur. Sekolah ini berdiri dengan tujuan memberikan layanan pendidikan dasar yang berkualitas kepada masyarakat sekitar, khususnya anak-anak usia sekolah dasar di wilayah Kecamatan Balen.
        </p>
        <p>
            Sekolah ini telah berkomitmen untuk terus meningkatkan mutu pendidikan melalui peningkatan kompetensi tenaga pendidik, perbaikan sarana dan prasarana, serta pengembangan program ekstrakurikuler guna memupuk bakat dan minat siswa secara menyeluruh.
        </p>
        <p>
            Di bawah bimbingan para guru yang berdedikasi tinggi, SDN Kenep 2 Balen terus berupaya mencetak generasi penerus bangsa yang cerdas, berkarakter mulia, dan siap menghadapi tantangan masa depan.
        </p>
    </div>

</div>

@endsection
