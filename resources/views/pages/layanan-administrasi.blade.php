@extends('layouts.app')

@section('title', 'Layanan Administrasi - SDN Kenep 2 Balen Bojonegoro')

@section('styles')
<style>


    .adm-section { max-width: 1100px; margin: 0 auto; padding: 3rem 1rem; }

    .section-heading { font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 3px solid #2563eb; display: flex; align-items: center; gap: 0.5rem; }

    .info-banner {
        background: linear-gradient(135deg,#1e293b,#2563eb); color: white;
        border-radius: 1.25rem; padding: 2.5rem; margin-bottom: 3rem;
        display: flex; align-items: center; gap: 2rem;
        box-shadow: 0 8px 30px rgba(37,99,235,0.3);
    }
    .info-banner-icon { font-size: 5rem; flex-shrink: 0; }
    .info-banner h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
    .info-banner p { opacity: 0.9; line-height: 1.7; }

    /* Layanan Grid */
    .layanan-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(240px,1fr)); gap: 1.5rem; margin-bottom: 3rem; }
    .layanan-card {
        background: white; border-radius: 1rem; padding: 1.75rem; text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07); transition: transform 0.3s, box-shadow 0.3s;
        border-bottom: 4px solid #2563eb;
    }
    .layanan-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .layanan-card:nth-child(2) { border-bottom-color: #16a34a; }
    .layanan-card:nth-child(3) { border-bottom-color: #d97706; }
    .layanan-card:nth-child(4) { border-bottom-color: #db2777; }
    .layanan-card:nth-child(5) { border-bottom-color: #7c3aed; }
    .layanan-card:nth-child(6) { border-bottom-color: #0891b2; }
    .layanan-icon { font-size: 2.75rem; margin-bottom: 1rem; }
    .layanan-card h4 { font-size: 1rem; font-weight: 700; color: #1e293b; margin-bottom: 0.5rem; }
    .layanan-card p { font-size: 0.85rem; color: #64748b; line-height: 1.6; }

    /* Jam Operasional */
    .jam-grid { display: grid; grid-template-columns: repeat(2,1fr); gap: 1.5rem; margin-bottom: 3rem; }
    .jam-card { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); }
    .jam-card h3 { font-size: 1.1rem; font-weight: 700; color: #1e293b; margin-bottom: 1.25rem; padding-bottom: 0.5rem; border-bottom: 2px solid #e2e8f0; display: flex; align-items: center; gap: 0.5rem; }
    .jam-row { display: flex; justify-content: space-between; padding: 0.6rem 0; border-bottom: 1px dashed #f1f5f9; font-size: 0.9rem; color: #475569; }
    .jam-row:last-child { border-bottom: none; }
    .jam-row strong { color: #1e293b; }

    /* SOP */
    .sop-list { background: white; border-radius: 1rem; padding: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); margin-bottom: 3rem; }
    .sop-item { display: flex; gap: 1rem; padding: 1rem 0; border-bottom: 1px dashed #f1f5f9; align-items: flex-start; }
    .sop-item:last-child { border-bottom: none; }
    .sop-num { background: #2563eb; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.85rem; font-weight: 700; flex-shrink: 0; }
    .sop-text h5 { font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-bottom: 0.25rem; }
    .sop-text p { font-size: 0.85rem; color: #64748b; }

    @media (max-width:768px) {
        .info-banner { flex-direction: column; text-align: center; }
        .jam-grid { grid-template-columns: 1fr; }
        .page-header h1 { font-size: 2rem; }
    }
</style>
@endsection

@section('content')
<div class="page-header">
    <h1>📋 Layanan Administrasi</h1>
    <p>Pelayanan Tata Usaha SDN Kenep 2 Balen Bojonegoro</p>
</div>

<div class="adm-section">

    <div class="info-banner">
        <div class="info-banner-icon">🗂️</div>
        <div>
            <h2>Layanan Administrasi Sekolah</h2>
            <p>Layanan administrasi SDN Kenep 2 Balen hadir untuk membantu seluruh kebutuhan dokumen dan keperluan tata usaha warga sekolah. Kami berkomitmen memberikan pelayanan yang cepat, transparan, dan ramah kepada seluruh guru, siswa, dan orang tua/wali murid.</p>
        </div>
    </div>

    <h3 class="section-heading">🛎️ Jenis Layanan</h3>
    <div class="layanan-grid">
        <div class="layanan-card">
            <div class="layanan-icon">📄</div>
            <h4>Surat Keterangan</h4>
            <p>Penerbitan surat keterangan aktif sekolah, surat pindah, dan surat keterangan lainnya yang dibutuhkan siswa.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">📜</div>
            <h4>Legalisir Dokumen</h4>
            <p>Layanan legalisir ijazah, rapor, dan dokumen sekolah lainnya untuk keperluan administrasi dan melanjutkan jenjang pendidikan.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">💼</div>
            <h4>Administrasi Guru</h4>
            <p>Pengelolaan berkas kepegawaian, SPT, administrasi gaji, dan surat tugas tenaga pendidik dan kependidikan.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">📊</div>
            <h4>Data Dapodik</h4>
            <p>Pemutakhiran dan pengelolaan data peserta didik, guru, dan sarana prasarana pada sistem Dapodik Kemendikbudristek.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">💳</div>
            <h4>Pengelolaan Dana BOS</h4>
            <p>Administrasi pencairan, pembukuan, dan pelaporan dana Bantuan Operasional Sekolah (BOS) secara transparan.</p>
        </div>
        <div class="layanan-card">
            <div class="layanan-icon">📬</div>
            <h4>Surat Menyurat</h4>
            <p>Pengelolaan surat masuk dan keluar, pengarsipan dokumen, dan korespondensi dengan dinas pendidikan.</p>
        </div>
    </div>

    <h3 class="section-heading">⏰ Jam & Alur Pelayanan</h3>
    <div class="jam-grid">
        <div class="jam-card">
            <h3>🕐 Jam Operasional</h3>
            <div class="jam-row"><span>Senin – Kamis</span><strong>07.00 – 13.00 WIB</strong></div>
            <div class="jam-row"><span>Jumat</span><strong>07.00 – 11.00 WIB</strong></div>
            <div class="jam-row"><span>Sabtu</span><strong>07.00 – 12.00 WIB</strong></div>
            <div class="jam-row"><span>Minggu & Hari Libur</span><strong>Tutup</strong></div>
        </div>
        <div class="jam-card">
            <h3>📞 Kontak Tata Usaha</h3>
            <div class="jam-row"><span>📍 Alamat</span><strong>Ds. Kenep, Balen, Bojonegoro</strong></div>
            <div class="jam-row"><span>📧 Email</span><strong>sdnkenep2@gmail.com</strong></div>
            <div class="jam-row"><span>🌐 Website</span><strong>sdnkenep2.sch.id</strong></div>
            <div class="jam-row"><span>⚙️ Status</span><strong style="color:#16a34a;">✅ Aktif Melayani</strong></div>
        </div>
    </div>

    <h3 class="section-heading">📝 Prosedur Pengajuan Layanan</h3>
    <div class="sop-list">
        <div class="sop-item"><div class="sop-num">1</div><div class="sop-text"><h5>Datang ke Ruang Tata Usaha</h5><p>Kunjungi ruang TU pada jam operasional yang telah ditentukan dan sampaikan keperluan Anda kepada petugas.</p></div></div>
        <div class="sop-item"><div class="sop-num">2</div><div class="sop-text"><h5>Isi Formulir Permohonan</h5><p>Lengkapi formulir permohonan layanan sesuai jenis dokumen yang diperlukan dan sertakan persyaratan yang dibutuhkan.</p></div></div>
        <div class="sop-item"><div class="sop-num">3</div><div class="sop-text"><h5>Proses Verifikasi</h5><p>Petugas TU akan melakukan verifikasi kelengkapan berkas dan memproses permohonan Anda.</p></div></div>
        <div class="sop-item"><div class="sop-num">4</div><div class="sop-text"><h5>Pengambilan Dokumen</h5><p>Dokumen dapat diambil sesuai estimasi waktu yang diberikan oleh petugas (umumnya 1–3 hari kerja).</p></div></div>
    </div>

</div>
@endsection
