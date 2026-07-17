@extends('layouts.app')

@section('title', 'Layanan Ekstrakurikuler - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .ekskul-section { max-width: 1100px; margin: 0 auto; padding: 3rem 1rem; }
    .section-heading { font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 3px solid #2563eb; display: flex; align-items: center; gap: 0.5rem; }

    .info-banner {
        background: linear-gradient(135deg,#16a34a,#15803d); color: white;
        border-radius: 1.25rem; padding: 2.5rem; margin-bottom: 3rem;
        display: flex; align-items: center; gap: 2rem;
        box-shadow: 0 8px 30px rgba(22,163,74,0.3);
    }
    .info-banner-icon { font-size: 5rem; flex-shrink: 0; }
    .info-banner h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
    .info-banner p { opacity: 0.9; line-height: 1.7; }

    /* Ekskul Cards */
    .ekskul-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .ekskul-card {
        background: white; border-radius: 1rem; overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: transform 0.3s, box-shadow 0.3s;
    }
    .ekskul-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .ekskul-card-top {
        padding: 2rem; text-align: center; color: white;
        display: flex; flex-direction: column; align-items: center; gap: 0.75rem;
    }
    .ekskul-card:nth-child(1) .ekskul-card-top { background: linear-gradient(135deg,#2563eb,#1d4ed8); }
    .ekskul-card:nth-child(2) .ekskul-card-top { background: linear-gradient(135deg,#16a34a,#15803d); }
    .ekskul-card:nth-child(3) .ekskul-card-top { background: linear-gradient(135deg,#d97706,#b45309); }
    .ekskul-card:nth-child(4) .ekskul-card-top { background: linear-gradient(135deg,#db2777,#be185d); }
    .ekskul-card:nth-child(5) .ekskul-card-top { background: linear-gradient(135deg,#7c3aed,#6d28d9); }
    .ekskul-card:nth-child(6) .ekskul-card-top { background: linear-gradient(135deg,#0891b2,#0e7490); }
    .ekskul-icon { font-size: 3rem; }
    .ekskul-card-top h4 { font-size: 1.1rem; font-weight: 700; }
    .ekskul-card-top .ekskul-type { font-size: 0.78rem; opacity: 0.85; background: rgba(255,255,255,0.2); padding: 0.2rem 0.75rem; border-radius: 2rem; }
    .ekskul-card-body { padding: 1.25rem; }
    .ekskul-card-body p { font-size: 0.85rem; color: #64748b; line-height: 1.6; margin-bottom: 0.75rem; }
    .ekskul-meta { display: flex; flex-direction: column; gap: 0.4rem; }
    .ekskul-meta span { font-size: 0.82rem; color: #475569; display: flex; align-items: center; gap: 0.4rem; }

    /* Jadwal Tabel */
    .table-wrapper { background: white; border-radius: 1rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); overflow: hidden; margin-bottom: 3rem; }
    .table-header { background: linear-gradient(135deg,#16a34a,#15803d); color: white; padding: 1.25rem 1.5rem; }
    .table-header h3 { font-size: 1.1rem; font-weight: 700; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th { background: #f8fafc; color: #475569; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; padding: 0.85rem 1rem; text-align: left; border-bottom: 2px solid #e2e8f0; }
    .table-wrapper td { padding: 0.9rem 1rem; color: #475569; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; }
    .table-wrapper tr:last-child td { border-bottom: none; }
    .table-wrapper tr:hover td { background: #f8fafc; }
    .badge-wajib { background:#dbeafe; color:#2563eb; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }
    .badge-pilihan { background:#dcfce7; color:#16a34a; padding:0.2rem 0.6rem; border-radius:2rem; font-size:0.78rem; font-weight:600; }

    @media (max-width:768px) {
        .info-banner { flex-direction: column; text-align: center; }
        .ekskul-grid { grid-template-columns: repeat(2,1fr); }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>🏆 Layanan Ekstrakurikuler</h1>
    <p>Pengembangan Bakat & Minat Siswa SDN Kenep 2 Balen</p>
</div>

<div class="ekskul-section">

    <div class="info-banner">
        <div class="info-banner-icon">🌟</div>
        <div>
            <h2>Program Ekstrakurikuler</h2>
            <p>SDN Kenep 2 Balen menyediakan berbagai kegiatan ekstrakurikuler untuk mengembangkan bakat, minat, dan potensi siswa secara optimal di luar jam pelajaran. Program ini dirancang untuk mencetak siswa yang berprestasi, berkarakter, dan berdaya saing.</p>
        </div>
    </div>

    <h3 class="section-heading">🎯 Pilihan Ekstrakurikuler</h3>
    <div class="ekskul-grid">
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">🥋</div>
                <h4>Pramuka</h4>
                <span class="ekskul-type">Wajib</span>
            </div>
            <div class="ekskul-card-body">
                <p>Kegiatan kepanduan yang membentuk karakter mandiri, disiplin, gotong royong, dan cinta alam. Wajib diikuti seluruh siswa kelas III–VI.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Jumat, 13.00 – 15.00</span>
                    <span>👤 Pembina: Guru Kelas</span>
                </div>
            </div>
        </div>
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">⚽</div>
                <h4>Sepak Bola & Futsal</h4>
                <span class="ekskul-type">Pilihan</span>
            </div>
            <div class="ekskul-card-body">
                <p>Olahraga permainan beregu yang melatih kerja sama tim, stamina, dan sportivitas siswa serta mengasah kemampuan sepak bola.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Sabtu, 07.00 – 09.00</span>
                    <span>👤 Pembina: Guru PJOK</span>
                </div>
            </div>
        </div>
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">🏓</div>
                <h4>Tenis Meja</h4>
                <span class="ekskul-type">Pilihan</span>
            </div>
            <div class="ekskul-card-body">
                <p>Olahraga tenis meja yang melatih konsentrasi, refleks, dan koordinasi gerak yang baik bagi siswa yang berminat.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Kamis, 13.00 – 15.00</span>
                    <span>👤 Pembina: Guru PJOK</span>
                </div>
            </div>
        </div>
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">🎨</div>
                <h4>Seni Tari & Budaya</h4>
                <span class="ekskul-type">Pilihan</span>
            </div>
            <div class="ekskul-card-body">
                <p>Kegiatan seni tari daerah untuk melestarikan budaya lokal dan mengembangkan ekspresi seni serta kreativitas siswa.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Rabu, 13.00 – 15.00</span>
                    <span>👤 Pembina: Guru Seni Budaya</span>
                </div>
            </div>
        </div>
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">📖</div>
                <h4>Olimpiade MIPA</h4>
                <span class="ekskul-type">Pilihan</span>
            </div>
            <div class="ekskul-card-body">
                <p>Bimbingan khusus persiapan olimpiade Matematika dan IPA untuk siswa berprestasi yang siap bersaing di tingkat kecamatan dan kabupaten.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Selasa, 13.00 – 15.00</span>
                    <span>👤 Pembina: Guru Kelas IV–VI</span>
                </div>
            </div>
        </div>
        <div class="ekskul-card">
            <div class="ekskul-card-top">
                <div class="ekskul-icon">🎤</div>
                <h4>Seni Hadroh / Rebana</h4>
                <span class="ekskul-type">Pilihan</span>
            </div>
            <div class="ekskul-card-body">
                <p>Kegiatan seni musik islami hadroh dan rebana yang memupuk kecintaan siswa pada seni bernuansa religi dan kebersamaan.</p>
                <div class="ekskul-meta">
                    <span>📅 Jadwal: Sabtu, 09.00 – 11.00</span>
                    <span>👤 Pembina: Guru PAI</span>
                </div>
            </div>
        </div>
    </div>

    <h3 class="section-heading">📋 Jadwal Ekstrakurikuler</h3>
    <div class="table-wrapper">
        <div class="table-header"><h3>📅 Jadwal Mingguan Kegiatan Ekstrakurikuler</h3></div>
        <table>
            <thead>
                <tr><th>Hari</th><th>Ekstrakurikuler</th><th>Waktu</th><th>Peserta</th><th>Jenis</th></tr>
            </thead>
            <tbody>
                <tr><td>Selasa</td><td>Olimpiade MIPA</td><td>13.00 – 15.00</td><td>Kelas IV–VI</td><td><span class="badge-pilihan">Pilihan</span></td></tr>
                <tr><td>Rabu</td><td>Seni Tari & Budaya</td><td>13.00 – 15.00</td><td>Kelas I–VI</td><td><span class="badge-pilihan">Pilihan</span></td></tr>
                <tr><td>Kamis</td><td>Tenis Meja</td><td>13.00 – 15.00</td><td>Kelas IV–VI</td><td><span class="badge-pilihan">Pilihan</span></td></tr>
                <tr><td>Jumat</td><td>Pramuka</td><td>13.00 – 15.00</td><td>Kelas III–VI</td><td><span class="badge-wajib">Wajib</span></td></tr>
                <tr><td>Sabtu</td><td>Sepak Bola & Futsal</td><td>07.00 – 09.00</td><td>Kelas III–VI</td><td><span class="badge-pilihan">Pilihan</span></td></tr>
                <tr><td>Sabtu</td><td>Seni Hadroh / Rebana</td><td>09.00 – 11.00</td><td>Kelas I–VI</td><td><span class="badge-pilihan">Pilihan</span></td></tr>
            </tbody>
        </table>
    </div>

</div>
@endsection
