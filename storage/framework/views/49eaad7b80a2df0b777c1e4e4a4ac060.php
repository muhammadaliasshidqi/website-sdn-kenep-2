<?php $__env->startSection('title', 'Data Guru - SDN Kenep 2 Balen Bojonegoro'); ?>

<?php $__env->startSection('styles'); ?>
<style>


    .guru-section {
        max-width: 1100px;
        margin: 0 auto;
        padding: 3rem 1rem;
    }

    /* ---- Stats Bar ---- */
    .stats-bar {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .stat-card {
        background: white;
        border-radius: 1rem;
        padding: 1.5rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        border-top: 4px solid #2563eb;
        transition: transform 0.3s;
    }
    .stat-card:hover { transform: translateY(-4px); }
    .stat-card:nth-child(2) { border-top-color: #16a34a; }
    .stat-card:nth-child(3) { border-top-color: #d97706; }
    .stat-card:nth-child(4) { border-top-color: #db2777; }
    .stat-number { font-size: 2.5rem; font-weight: 700; color: #1e293b; }
    .stat-label  { font-size: 0.85rem; color: #64748b; margin-top: 0.25rem; }

    /* ---- Kepala Sekolah Spotlight ---- */
    .kepsek-card {
        background: linear-gradient(135deg, #1e293b, #2563eb);
        border-radius: 1.25rem;
        padding: 2.5rem;
        display: flex;
        align-items: center;
        gap: 2.5rem;
        margin-bottom: 3rem;
        color: white;
        box-shadow: 0 8px 30px rgba(37,99,235,0.3);
    }
    .kepsek-photo {
        width: 160px;
        height: 200px;
        object-fit: cover;
        border-radius: 1rem;
        border: 4px solid rgba(255,255,255,0.3);
        flex-shrink: 0;
        box-shadow: 0 4px 20px rgba(0,0,0,0.3);
    }
    .kepsek-info h3 { font-size: 0.9rem; font-weight: 600; opacity: 0.8; text-transform: uppercase; letter-spacing: 0.1em; margin-bottom: 0.5rem; }
    .kepsek-info h2 { font-size: 2rem; font-weight: 700; margin-bottom: 1rem; }
    .kepsek-badge {
        display: inline-block;
        background: rgba(255,255,255,0.2);
        border: 1px solid rgba(255,255,255,0.4);
        color: white;
        padding: 0.3rem 1rem;
        border-radius: 2rem;
        font-size: 0.85rem;
        margin-right: 0.5rem;
        margin-bottom: 0.5rem;
    }
    .kepsek-detail { margin-top: 1rem; display: flex; flex-direction: column; gap: 0.4rem; }
    .kepsek-detail span { font-size: 0.9rem; opacity: 0.9; display: flex; align-items: center; gap: 0.5rem; }

    /* ---- Section Heading ---- */
    .section-heading {
        font-size: 1.4rem;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 1.5rem;
        padding-bottom: 0.5rem;
        border-bottom: 3px solid #2563eb;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* ---- Guru Cards Grid ---- */
    .guru-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
        gap: 1.5rem;
        margin-bottom: 3rem;
    }
    .guru-card {
        background: white;
        border-radius: 1rem;
        overflow: hidden;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        transition: transform 0.3s, box-shadow 0.3s;
        text-align: center;
    }
    .guru-card:hover { transform: translateY(-5px); box-shadow: 0 12px 30px rgba(0,0,0,0.12); }
    .guru-card-photo {
        width: 100%;
        height: 200px;
        object-fit: cover;
        object-position: center top;
    }
    .guru-card-body { padding: 1.25rem 1rem; }
    .guru-card-body h4 { font-size: 0.95rem; font-weight: 700; color: #1e293b; margin-bottom: 0.4rem; line-height: 1.3; }
    .guru-card-body .jabatan {
        font-size: 0.8rem;
        color: white;
        background: #2563eb;
        display: inline-block;
        padding: 0.2rem 0.75rem;
        border-radius: 2rem;
        margin-bottom: 0.5rem;
    }
    .guru-card-body .nip { font-size: 0.78rem; color: #94a3b8; }

    /* ---- Tabel Data Guru ---- */
    .table-wrapper {
        background: white;
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.07);
        overflow: hidden;
        margin-bottom: 3rem;
    }
    .table-header {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        padding: 1.25rem 1.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }
    .table-header h3 { font-size: 1.1rem; font-weight: 700; }
    .table-wrapper table { width: 100%; border-collapse: collapse; }
    .table-wrapper th {
        background: #f8fafc;
        color: #475569;
        font-size: 0.8rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        padding: 0.85rem 1rem;
        text-align: left;
        border-bottom: 2px solid #e2e8f0;
    }
    .table-wrapper td { padding: 0.9rem 1rem; color: #475569; border-bottom: 1px solid #f1f5f9; font-size: 0.9rem; vertical-align: middle; }
    .table-wrapper tr:last-child td { border-bottom: none; }
    .table-wrapper tr:hover td { background: #f8fafc; }
    .status-aktif {
        background: #dcfce7;
        color: #16a34a;
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.78rem;
        font-weight: 600;
    }
    .status-gtk {
        background: #dbeafe;
        color: #2563eb;
        padding: 0.2rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.78rem;
        font-weight: 600;
    }

    @media (max-width: 768px) {
        .stats-bar { grid-template-columns: repeat(2, 1fr); }
        .kepsek-card { flex-direction: column; text-align: center; }
        .guru-grid { grid-template-columns: repeat(2, 1fr); }
        .page-header h1 { font-size: 2rem; }
        .table-wrapper { overflow-x: auto; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1>👨‍🏫 Data Tenaga Pendidik</h1>
    <p>SDN Kenep 2 Balen Bojonegoro</p>
</div>

<div class="guru-section">

    
    <div class="stats-bar">
        <div class="stat-card">
            <div class="stat-number">10</div>
            <div class="stat-label">Total Guru & Staf</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">7</div>
            <div class="stat-label">Guru PNS</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">3</div>
            <div class="stat-label">Guru Honorer</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">S1</div>
            <div class="stat-label">Kualifikasi Pendidikan</div>
        </div>
    </div>

    
    <h3 class="section-heading">🏅 Kepala Sekolah</h3>
    <div class="kepsek-card">
        <img src="/images/guru1.jpg" alt="Kepala Sekolah"
             class="kepsek-photo"
             onerror="this.src='https://via.placeholder.com/160x200?text=Foto'">
        <div class="kepsek-info">
            <h3>Kepala Sekolah</h3>
            <h2>SDN Kenep 2 Balen</h2>
            <div>
                <span class="kepsek-badge">S1 Pendidikan</span>
                <span class="kepsek-badge">PNS</span>
                <span class="kepsek-badge">Aktif</span>
            </div>
            <div class="kepsek-detail">
                <span>🏫 SDN Kenep 2 Balen, Bojonegoro</span>
                <span>📚 Jabatan: Kepala Sekolah</span>
                <span>🎓 Kualifikasi: Sarjana Pendidikan (S1)</span>
                <span>⚙️ Status: PNS / ASN</span>
            </div>
        </div>
    </div>

    
    <h3 class="section-heading">👥 Keluarga Besar Tenaga Pendidik</h3>
    <div style="background:white; border-radius:1rem; overflow:hidden; box-shadow:0 4px 15px rgba(0,0,0,0.07); margin-bottom:3rem;">
         <img src="/images/guru-all.jpg" alt="Foto Keluarga Besar Guru SDN Kenep 2"
             style="width:100%; height:auto; display:block;"
             onerror="this.src='https://via.placeholder.com/1100x400?text=Foto+Bersama+Guru'">
        <div style="padding:1.25rem 1.5rem; text-align:center;">
            <p style="color:#64748b; font-style:italic;">Foto bersama seluruh tenaga pendidik dan kependidikan SDN Kenep 2 Balen Bojonegoro</p>
        </div>
    </div>

    
    <h3 class="section-heading">📋 Daftar Tenaga Pendidik & Kependidikan</h3>
    <div class="table-wrapper">
        <div class="table-header">
            <h3>📜 Data Guru SDN Kenep 2 Balen TA 2025/2026</h3>
        </div>
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Jabatan / Tugas</th>
                    <th>Pendidikan</th>
                    <th>Status</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>1</td>
                    <td><strong>—</strong></td>
                    <td>Kepala Sekolah</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>2</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas I</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>3</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas II</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>4</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas III</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>5</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas IV</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>6</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas V</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>7</td>
                    <td><strong>—</strong></td>
                    <td>Guru Kelas VI</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>8</td>
                    <td><strong>—</strong></td>
                    <td>Guru PAI</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td><span class="status-gtk">PNS</span></td>
                </tr>
                <tr>
                    <td>9</td>
                    <td><strong>—</strong></td>
                    <td>Guru PJOK</td>
                    <td>S1</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td>Honorer</td>
                </tr>
                <tr>
                    <td>10</td>
                    <td><strong>—</strong></td>
                    <td>Tenaga Administrasi</td>
                    <td>SMA</td>
                    <td><span class="status-aktif">Aktif</span></td>
                    <td>Honorer</td>
                </tr>
            </tbody>
        </table>
    </div>

    <div style="background:#fef9c3; border:1px solid #fde047; border-radius:0.75rem; padding:1rem 1.5rem; margin-bottom:2rem; color:#92400e;">
        <strong>📝 Catatan:</strong> Data nama lengkap guru dapat diisi oleh administrator sekolah melalui panel manajemen. Hubungi admin untuk pembaruan data.
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AR\website-sdn-kenep-2\resources\views/pages/data-guru.blade.php ENDPATH**/ ?>