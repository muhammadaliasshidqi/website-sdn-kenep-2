@extends('layouts.app')

@section('title', 'Data Kurikulum - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .kur-section { max-width: 1100px; margin: 0 auto; padding: 3rem 1rem; }

    .section-heading {
        font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem;
        padding-bottom: 0.5rem; border-bottom: 3px solid #2563eb;
        display: flex; align-items: center; gap: 0.5rem;
    }

    /* Kurikulum Banner */
    .kur-banner {
        background: linear-gradient(135deg, #1e293b, #2563eb);
        color: white; border-radius: 1.25rem; padding: 2.5rem;
        margin-bottom: 3rem; display: flex; align-items: center; gap: 2rem;
        box-shadow: 0 8px 30px rgba(37,99,235,0.3);
    }
    .kur-banner-icon { font-size: 5rem; flex-shrink: 0; }
    .kur-banner h2 { font-size: 2rem; font-weight: 700; margin-bottom: 0.5rem; }
    .kur-banner p { opacity: 0.9; line-height: 1.7; font-size: 0.95rem; }
    .kur-badge {
        display: inline-block; background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.4); color: white;
        padding: 0.3rem 1rem; border-radius: 2rem; font-size: 0.85rem;
        margin-top: 1rem; margin-right: 0.5rem;
    }

    /* Mapel Grid */
    .mapel-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px,1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .mapel-card {
        background: white; border-radius: 1rem; padding: 1.5rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); text-align: center;
        transition: transform 0.3s, box-shadow 0.3s; border-top: 4px solid #2563eb;
    }
    .mapel-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .mapel-card:nth-child(2) { border-top-color: #16a34a; }
    .mapel-card:nth-child(3) { border-top-color: #d97706; }
    .mapel-card:nth-child(4) { border-top-color: #db2777; }
    .mapel-card:nth-child(5) { border-top-color: #7c3aed; }
    .mapel-card:nth-child(6) { border-top-color: #0891b2; }
    .mapel-card:nth-child(7) { border-top-color: #059669; }
    .mapel-card:nth-child(8) { border-top-color: #dc2626; }
    .mapel-icon { font-size: 2.5rem; margin-bottom: 0.75rem; }
    .mapel-card h4 { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
    .mapel-card p { font-size: 0.82rem; color: #64748b; }

    /* Struktur Tabel */
    .table-wrapper { background: white; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 3rem; }
    .table-header { background: linear-gradient(135deg,#2563eb,#1d4ed8); color: white; padding: 1.25rem 1.5rem; }
    .table-header h3 { font-size: 1.1rem; font-weight: 700; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th { background: #f8fafc; color: #475569; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.85rem 1rem; text-align: left; border-bottom: 2px solid #e2e8f0; }
    .table-wrapper td { padding: 0.9rem 1rem; color: #475569; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
    .table-wrapper tr:last-child td { border-bottom: none; }
    .table-wrapper tr:hover td { background: #f8fafc; }
    .badge-wajib { background:#dbeafe; color:#2563eb; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }
    .badge-mulok { background:#dcfce7; color:#16a34a; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }

    @media (max-width:768px) {
        .kur-banner { flex-direction: column; text-align: center; }
        .mapel-grid { grid-template-columns: repeat(2,1fr); }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>📚 Data Kurikulum</h1>
    <p>Struktur dan Muatan Kurikulum SDN Kenep 2 Balen</p>
</div>

<div class="kur-section">

    <div class="kur-banner">
        <div class="kur-banner-icon">📖</div>
        <div>
            <h2>Kurikulum Merdeka</h2>
            <p>SDN Kenep 2 Balen menerapkan <strong>Kurikulum Merdeka</strong> sesuai kebijakan Kemendikbudristek yang berfokus pada pengembangan kompetensi siswa secara holistik, mendalam, dan menyenangkan. Kurikulum ini memberikan fleksibilitas kepada guru dalam merancang pembelajaran yang kontekstual dan relevan bagi peserta didik.</p>
            <span class="kur-badge">📌 Kurikulum Merdeka</span>
            <span class="kur-badge">✅ Berlaku TA 2024/2025</span>
            <span class="kur-badge">🎯 Berpusat pada Siswa</span>
        </div>
    </div>

    <h3 class="section-heading">📝 Mata Pelajaran</h3>
    <div class="mapel-grid">
        <div class="mapel-card"><div class="mapel-icon">🙏</div><h4>Pendidikan Agama & Budi Pekerti</h4><p>Membentuk karakter religius dan moral</p></div>
        <div class="mapel-card"><div class="mapel-icon">🏳️</div><h4>PPKn</h4><p>Pendidikan Pancasila dan Kewarganegaraan</p></div>
        <div class="mapel-card"><div class="mapel-icon">📖</div><h4>Bahasa Indonesia</h4><p>Kemampuan literasi dan komunikasi</p></div>
        <div class="mapel-card"><div class="mapel-icon">🔢</div><h4>Matematika</h4><p>Kemampuan berpikir logis dan analitis</p></div>
        <div class="mapel-card"><div class="mapel-icon">🔬</div><h4>IPAS</h4><p>Ilmu Pengetahuan Alam dan Sosial</p></div>
        <div class="mapel-card"><div class="mapel-icon">🌐</div><h4>Bahasa Inggris</h4><p>Kemampuan komunikasi internasional</p></div>
        <div class="mapel-card"><div class="mapel-icon">🎨</div><h4>Seni Budaya & Prakarya</h4><p>Kreativitas dan ekspresi seni</p></div>
        <div class="mapel-card"><div class="mapel-icon">⚽</div><h4>PJOK</h4><p>Pendidikan Jasmani, Olahraga & Kesehatan</p></div>
    </div>

    <h3 class="section-heading">📋 Struktur Alokasi Waktu</h3>
    <div class="table-wrapper">
        <div class="table-header"><h3>📜 Alokasi Jam Pelajaran Per Minggu</h3></div>
        <table>
            <thead>
                <tr>
                    <th>No</th><th>Mata Pelajaran</th><th>Kls I</th><th>Kls II</th><th>Kls III</th><th>Kls IV</th><th>Kls V</th><th>Kls VI</th><th>Jenis</th>
                </tr>
            </thead>
            <tbody>
                <tr><td>1</td><td>Pendidikan Agama & Budi Pekerti</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>2</td><td>PPKn</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>3</td><td>Bahasa Indonesia</td><td>6</td><td>6</td><td>7</td><td>7</td><td>6</td><td>6</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>4</td><td>Matematika</td><td>4</td><td>4</td><td>5</td><td>5</td><td>5</td><td>5</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>5</td><td>IPAS</td><td>-</td><td>-</td><td>3</td><td>4</td><td>5</td><td>5</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>6</td><td>Bahasa Inggris</td><td>2</td><td>2</td><td>2</td><td>2</td><td>2</td><td>2</td><td><span class="badge-mulok">Muatan Lokal</span></td></tr>
                <tr><td>7</td><td>Seni Budaya & Prakarya</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td>4</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>8</td><td>PJOK</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td>3</td><td><span class="badge-wajib">Wajib</span></td></tr>
            </tbody>
        </table>
    </div>

</div>
@endsection
