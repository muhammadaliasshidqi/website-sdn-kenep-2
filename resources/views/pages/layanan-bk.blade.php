@extends('layouts.app')

@section('title', 'Layanan BK - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .bk-section { max-width: 1100px; margin: 0 auto; padding: 3rem 1rem; }
    .section-heading { font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 3px solid #7c3aed; display: flex; align-items: center; gap: 0.5rem; }

    .info-banner {
        background: linear-gradient(135deg,#5b21b6,#7c3aed); color: white;
        border-radius: 1.25rem; padding: 2.5rem; margin-bottom: 3rem;
        display: flex; align-items: center; gap: 2rem;
        box-shadow: 0 8px 30px rgba(124,58,237,0.3);
    }
    .info-banner-icon { font-size: 5rem; flex-shrink: 0; }
    .info-banner h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
    .info-banner p { opacity: 0.9; line-height: 1.7; }

    /* Layanan Grid */
    .layanan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px,1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .layanan-card {
        background: white; border-radius: 1rem; padding: 1.75rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: transform 0.3s, box-shadow 0.3s;
        border-left: 5px solid #7c3aed;
    }
    .layanan-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .layanan-card:nth-child(2) { border-left-color: #2563eb; }
    .layanan-card:nth-child(3) { border-left-color: #16a34a; }
    .layanan-card:nth-child(4) { border-left-color: #d97706; }
    .layanan-icon { font-size: 2.5rem; margin-bottom: 1rem; }
    .layanan-card h4 { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
    .layanan-card p { font-size: 0.85rem; color: #64748b; line-height: 1.6; }

    /* 4 Bidang BK */
    .bidang-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 1.5rem; margin-bottom: 3rem; }
    .bidang-card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); }
    .bidang-header { display: flex; align-items: center; gap: 1rem; margin-bottom: 1rem; }
    .bidang-icon { font-size: 2rem; width: 50px; height: 50px; display: flex; align-items: center; justify-content: center; border-radius: 0.75rem; background: #f3e8ff; flex-shrink: 0; }
    .bidang-header h4 { font-size: 1rem; font-weight: 700; color: #1e293b; }
    .bidang-card ul { list-style: none; padding: 0; }
    .bidang-card ul li { padding: 0.4rem 0; font-size: 0.85rem; color: #64748b; border-bottom: 1px dashed #f1f5f9; display: flex; gap: 0.5rem; }
    .bidang-card ul li:last-child { border-bottom: none; }
    .bidang-card ul li::before { content: "→"; color: #7c3aed; font-weight: bold; flex-shrink: 0; }

    /* Jam */
    .jam-box { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); margin-bottom: 3rem; display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; }
    .jam-inner h3 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 1rem; padding-bottom: 0.5rem; border-bottom: 2px solid #f3e8ff; }
    .jam-row { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px dashed #f1f5f9; font-size: 0.9rem; color: #475569; }
    .jam-row:last-child { border-bottom: none; }
    .jam-row strong { color: #1e293b; }

    @media (max-width:768px) {
        .info-banner { flex-direction: column; text-align: center; }
        .bidang-grid { grid-template-columns: 1fr; }
        .jam-box { grid-template-columns: 1fr; }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>💜 Layanan Bimbingan Konseling</h1>
    <p>Mendukung Perkembangan Optimal Peserta Didik SDN Kenep 2 Balen</p>
</div>

<div class="bk-section">

    <div class="info-banner">
        <div class="info-banner-icon">🧠</div>
        <div>
            <h2>Bimbingan & Konseling (BK)</h2>
            <p>Layanan Bimbingan dan Konseling di SDN Kenep 2 Balen hadir untuk mendukung tumbuh kembang siswa secara holistik — baik dari sisi akademik, pribadi, sosial, maupun karier. Kami berkomitmen menciptakan lingkungan belajar yang aman, nyaman, dan mendukung bagi setiap anak.</p>
        </div>
    </div>

    <h3 class="section-heading">🛎️ Jenis Layanan BK</h3>
    <div class="layanan-grid">
        <div class="layanan-card">
            <div class="layanan-icon">🤝</div>
            <h4>Konseling Individu</h4>
            <p>Sesi tatap muka antara guru BK dan siswa secara rahasia untuk membahas masalah pribadi, akademik, atau sosial yang dialami siswa.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">👥</div>
            <h4>Konseling Kelompok</h4>
            <p>Bimbingan bersama dalam kelompok kecil untuk membahas topik pengembangan diri, hubungan sosial, dan pemecahan masalah bersama.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">📣</div>
            <h4>Bimbingan Klasikal</h4>
            <p>Pemberian layanan bimbingan dalam seting kelas secara terjadwal meliputi topik perkembangan pribadi, sosial, dan akademik siswa.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">👨‍👩‍👧</div>
            <h4>Konsultasi Orang Tua</h4>
            <p>Layanan konsultasi bagi orang tua/wali murid yang ingin berdiskusi mengenai perkembangan dan permasalahan belajar putra-putrinya.</p>
        </div>
    </div>

    <h3 class="section-heading">📌 4 Bidang Layanan BK</h3>
    <div class="bidang-grid">
        <div class="bidang-card">
            <div class="bidang-header">
                <div class="bidang-icon">📚</div>
                <h4>Bimbingan Akademik</h4>
            </div>
            <ul>
                <li>Mengatasi kesulitan belajar siswa</li>
                <li>Strategi belajar yang efektif</li>
                <li>Motivasi dan semangat belajar</li>
                <li>Persiapan Penilaian Akhir Tahun</li>
            </ul>
        </div>
        <div class="bidang-card">
            <div class="bidang-header">
                <div class="bidang-icon">💖</div>
                <h4>Bimbingan Pribadi</h4>
            </div>
            <ul>
                <li>Pembentukan karakter positif</li>
                <li>Kepercayaan diri dan kemandirian</li>
                <li>Pengelolaan emosi dan stres</li>
                <li>Nilai-nilai moral dan religius</li>
            </ul>
        </div>
        <div class="bidang-card">
            <div class="bidang-header">
                <div class="bidang-icon">🤝</div>
                <h4>Bimbingan Sosial</h4>
            </div>
            <ul>
                <li>Hubungan antar teman sebaya</li>
                <li>Pencegahan perundungan (bullying)</li>
                <li>Kemampuan komunikasi dan empati</li>
                <li>Kerja sama dan tolong-menolong</li>
            </ul>
        </div>
        <div class="bidang-card">
            <div class="bidang-header">
                <div class="bidang-icon">🌟</div>
                <h4>Bimbingan Karier</h4>
            </div>
            <ul>
                <li>Pengenalan minat dan bakat diri</li>
                <li>Cita-cita dan profesi masa depan</li>
                <li>Persiapan melanjutkan ke SMP</li>
                <li>Pemilihan ekstrakurikuler yang tepat</li>
            </ul>
        </div>
    </div>

    <h3 class="section-heading">⏰ Jam Layanan & Kontak</h3>
    <div class="jam-box">
        <div class="jam-inner">
            <h3>🕐 Jam Layanan BK</h3>
            <div class="jam-row"><span>Senin – Kamis</span><strong>07.30 – 12.30 WIB</strong></div>
            <div class="jam-row"><span>Jumat</span><strong>07.30 – 10.30 WIB</strong></div>
            <div class="jam-row"><span>Sabtu</span><strong>07.30 – 11.30 WIB</strong></div>
            <div class="jam-row"><span>Minggu & Libur</span><strong>Tutup</strong></div>
        </div>
        <div class="jam-inner">
            <h3>📞 Kontak Guru BK</h3>
            <div class="jam-row"><span>📍 Lokasi</span><strong>Ruang Guru, SDN Kenep 2</strong></div>
            <div class="jam-row"><span>📧 Email</span><strong>sdnkenep2@gmail.com</strong></div>
            <div class="jam-row"><span>🔒 Kerahasiaan</span><strong style="color:#16a34a;">Terjamin ✅</strong></div>
            <div class="jam-row"><span>📋 Catatan</span><strong>Tanpa perjanjian</strong></div>
        </div>
    </div>

    <div style="background:#faf5ff; border:1px solid #e9d5ff; border-radius:0.75rem; padding:1.25rem 1.5rem; color:#6b21a8; font-size:0.9rem;">
        <strong>💜 Pesan dari Guru BK:</strong> "Setiap siswa berhak mendapatkan dukungan dan perhatian. Jangan ragu untuk datang dan berbicara — ruang BK adalah ruang aman bagimu."
    </div>

</div>
@endsection
