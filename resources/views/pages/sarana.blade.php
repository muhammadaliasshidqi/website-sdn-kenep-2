@extends('layouts.app')

@section('title', 'Sarana Pembelajaran - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .sarana-section { max-width: 1100px; margin: 0 auto; padding: 3rem 1rem; }

    .section-heading {
        font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;
        padding-bottom: 0.5rem; border-bottom: 3px solid #2563eb;
        display: flex; align-items: center; gap: 0.5rem;
    }

    /* Sarana Cards */
    .sarana-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .sarana-card {
        background: white; border-radius: 1rem; overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: transform 0.3s, box-shadow 0.3s;
    }
    .sarana-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .sarana-card-img {
        width: 100%; height: 180px; object-fit: cover;
        background: linear-gradient(135deg,#dbeafe,#bfdbfe);
        display: flex; align-items: center; justify-content: center;
        font-size: 4rem;
    }
    .sarana-card-body { padding: 1.25rem; }
    .sarana-card-body h4 { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.4rem; }
    .sarana-card-body p { font-size: 0.85rem; color: #64748b; line-height: 1.6; margin-bottom: 0.75rem; }
    .sarana-status {
        display: inline-flex; align-items: center; gap: 0.4rem;
        font-size: 0.8rem; font-weight: 600; padding: 0.25rem 0.75rem;
        border-radius: 2rem;
    }
    .status-baik { background:#dcfce7; color:#16a34a; }
    .status-cukup { background:#fef9c3; color:#d97706; }

    /* Stats */
    .stats-bar { display: grid; grid-template-columns: repeat(4,1fr); gap: 1.5rem; margin-bottom: 3rem; }
    .stat-card {
        background: white; border-radius: 1rem; padding: 1.5rem; text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); border-top: 4px solid #2563eb; transition: transform 0.3s;
    }
    .stat-card:nth-child(2) { border-top-color: #16a34a; }
    .stat-card:nth-child(3) { border-top-color: #d97706; }
    .stat-card:nth-child(4) { border-top-color: #7c3aed; }
    .stat-card:hover { transform: translateY(-4px); }
    .stat-icon { font-size: 2rem; margin-bottom: 0.5rem; }
    .stat-number { font-size: 2rem; font-weight: 700; color: #1e293b; }
    .stat-label { font-size: 0.82rem; color: #64748b; margin-top: 0.25rem; }

    /* Table */
    .table-wrapper { background: white; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 3rem; }
    .table-header { background: linear-gradient(135deg,#2563eb,#1d4ed8); color: white; padding: 1.25rem 1.5rem; }
    .table-header h3 { font-size: 1.1rem; font-weight: 700; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th { background: #f8fafc; color: #475569; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.85rem 1rem; text-align: left; border-bottom: 2px solid #e2e8f0; }
    .table-wrapper td { padding: 0.9rem 1rem; color: #475569; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
    .table-wrapper tr:last-child td { border-bottom: none; }
    .table-wrapper tr:hover td { background: #f8fafc; }
    .badge-b { background:#dcfce7; color:#16a34a; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }
    .badge-c { background:#fef9c3; color:#d97706; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }
    .badge-r { background:#fee2e2; color:#dc2626; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }

    @media (max-width:768px) {
        .stats-bar { grid-template-columns: repeat(2,1fr); }
        .sarana-grid { grid-template-columns: repeat(2,1fr); }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>🏫 Sarana Pembelajaran</h1>
    <p>Fasilitas dan Prasarana SDN Kenep 2 Balen Bojonegoro</p>
</div>

<div class="sarana-section">

    <div class="stats-bar">
        <div class="stat-card"><div class="stat-icon">🏫</div><div class="stat-number">6</div><div class="stat-label">Ruang Kelas</div></div>
        <div class="stat-card"><div class="stat-icon">📚</div><div class="stat-number">1</div><div class="stat-label">Perpustakaan</div></div>
        <div class="stat-card"><div class="stat-icon">🏃</div><div class="stat-number">1</div><div class="stat-label">Lapangan Olahraga</div></div>
        <div class="stat-card"><div class="stat-icon">🚻</div><div class="stat-number">4</div><div class="stat-label">Toilet / Kamar Mandi</div></div>
    </div>

    <h3 class="section-heading">🏗️ Fasilitas Unggulan</h3>
    <div class="sarana-grid">
        <div class="sarana-card">
            <div class="sarana-card-img">🏫</div>
            <div class="sarana-card-body">
                <h4>Ruang Kelas</h4>
                <p>6 ruang kelas yang nyaman dan kondusif, dilengkapi papan tulis, meja, kursi, dan ventilasi yang memadai untuk 6 rombel.</p>
                <span class="sarana-status status-baik">✅ Kondisi Baik</span>
            </div>
        </div>
        <div class="sarana-card">
            <div class="sarana-card-img">📚</div>
            <div class="sarana-card-body">
                <h4>Perpustakaan</h4>
                <p>Perpustakaan sekolah dengan koleksi buku pelajaran, bacaan anak, dan referensi yang terus diperbarui untuk mendukung literasi siswa.</p>
                <span class="sarana-status status-baik">✅ Kondisi Baik</span>
            </div>
        </div>
        <div class="sarana-card">
            <div class="sarana-card-img">🏃</div>
            <div class="sarana-card-body">
                <h4>Lapangan Olahraga</h4>
                <p>Lapangan multifungsi untuk kegiatan PJOK, upacara bendera, dan berbagai kegiatan ekstrakurikuler siswa.</p>
                <span class="sarana-status status-baik">✅ Kondisi Baik</span>
            </div>
        </div>
        <div class="sarana-card">
            <div class="sarana-card-img">💊</div>
            <div class="sarana-card-body">
                <h4>Ruang UKS</h4>
                <p>Unit Kesehatan Sekolah (UKS) yang siap melayani kesehatan siswa dengan peralatan P3K dan tempat istirahat bagi siswa yang kurang sehat.</p>
                <span class="sarana-status status-cukup">⚠️ Kondisi Cukup</span>
            </div>
        </div>
        <div class="sarana-card">
            <div class="sarana-card-img">🧪</div>
            <div class="sarana-card-body">
                <h4>Alat Peraga IPA</h4>
                <p>Tersedia berbagai alat peraga untuk pembelajaran Ilmu Pengetahuan Alam dan Sosial (IPAS) guna mendukung pemahaman konsep sains.</p>
                <span class="sarana-status status-baik">✅ Kondisi Baik</span>
            </div>
        </div>
        <div class="sarana-card">
            <div class="sarana-card-img">🖥️</div>
            <div class="sarana-card-body">
                <h4>Perangkat TIK</h4>
                <p>Tersedia komputer/laptop untuk kegiatan pembelajaran berbasis teknologi dan keperluan administrasi sekolah.</p>
                <span class="sarana-status status-cukup">⚠️ Kondisi Cukup</span>
            </div>
        </div>
    </div>

    <h3 class="section-heading">📋 Data Ruang & Prasarana</h3>
    <div class="table-wrapper">
        <div class="table-header"><h3>🏗️ Inventaris Sarana & Prasarana</h3></div>
        <table>
            <thead>
                <tr><th>No</th><th>Jenis Ruang / Sarana</th><th>Jumlah</th><th>Luas (m²)</th><th>Kondisi</th></tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Ruang Kelas</td><td>6</td><td>7 × 8</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>2</td><td>Ruang Kepala Sekolah</td><td>1</td><td>4 × 5</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>3</td><td>Ruang Guru</td><td>1</td><td>5 × 8</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>4</td><td>Perpustakaan</td><td>1</td><td>6 × 8</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>5</td><td>Ruang UKS</td><td>1</td><td>3 × 4</td><td><span class="badge-c">Cukup</span></td></tr>
                <tr><td>6</td><td>Toilet Guru</td><td>1</td><td>2 × 2</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>7</td><td>Toilet Siswa</td><td>3</td><td>2 × 2</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>8</td><td>Lapangan Olahraga</td><td>1</td><td>20 × 30</td><td><span class="badge-b">Baik</span></td></tr>
                <tr><td>9</td><td>Gudang</td><td>1</td><td>3 × 4</td><td><span class="badge-c">Cukup</span></td></tr>
                <tr><td>10</td><td>Parkir</td><td>1</td><td>5 × 10</td><td><span class="badge-b">Baik</span></td></tr>
            </tbody>
        </table>
    </div>

</div>
@endsection
