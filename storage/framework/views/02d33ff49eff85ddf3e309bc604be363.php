<?php $__env->startSection('title', 'Kritik dan Saran - SDN Kenep 2 Balen Bojonegoro'); ?>

<?php $__env->startSection('styles'); ?>
<style>


    .ks-section { max-width: 900px; margin: 0 auto; padding: 3rem 1rem 4rem; }
    .section-heading { font-size: 1.4rem; font-weight: 700; color: #1e293b; margin-bottom: 1.5rem; padding-bottom: 0.5rem; border-bottom: 3px solid #2563eb; display: flex; align-items: center; gap: 0.5rem; }

    /* Info Box */
    .info-banner {
        background: linear-gradient(135deg,#1e293b,#2563eb); color: white;
        border-radius: 1.25rem; padding: 2.5rem; margin-bottom: 3rem;
        display: flex; align-items: center; gap: 2rem;
        box-shadow: 0 8px 30px rgba(37,99,235,0.3); text-align: left;
    }
    .info-banner-icon { font-size: 5rem; flex-shrink: 0; }
    .info-banner h2 { font-size: 1.75rem; font-weight: 700; margin-bottom: 0.5rem; }
    .info-banner p { opacity: 0.9; line-height: 1.7; }

    /* Kelebihan / Kekurangan Cards */
    .tip-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 1.5rem; margin-bottom: 3rem; }
    .tip-card { background: white; border-radius: 1rem; padding: 1.5rem; box-shadow: 0 4px 15px rgba(0,0,0,0.07); }
    .tip-card h4 { font-weight: 700; font-size: 1rem; margin-bottom: 0.75rem; display: flex; align-items: center; gap: 0.5rem; }
    .tip-card ul { list-style: none; padding: 0; }
    .tip-card ul li { font-size: 0.85rem; color: #64748b; padding: 0.4rem 0; border-bottom: 1px dashed #f1f5f9; display: flex; gap: 0.5rem; }
    .tip-card ul li:last-child { border-bottom: none; }
    .tip-card ul li::before { content: "•"; font-weight: 700; flex-shrink: 0; }
    .tip-card.baik h4 { color: #16a34a; }
    .tip-card.baik ul li::before { color: #16a34a; }
    .tip-card.masukan h4 { color: #d97706; }
    .tip-card.masukan ul li::before { color: #d97706; }

    /* Form */
    .form-card { background: white; border-radius: 1rem; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; margin-bottom: 2rem; }
    .form-card-header { background: linear-gradient(135deg,#2563eb,#1d4ed8); color: white; padding: 1.5rem 2rem; }
    .form-card-header h3 { font-size: 1.2rem; font-weight: 700; }
    .form-card-header p { font-size: 0.88rem; opacity: 0.9; margin-top: 0.25rem; }
    .form-body { padding: 2rem; }

    .form-group { margin-bottom: 1.5rem; }
    .form-group label { display: block; font-weight: 600; font-size: 0.9rem; color: #1e293b; margin-bottom: 0.5rem; }
    .form-group label span { color: #dc2626; }
    .form-group input, .form-group select, .form-group textarea {
        width: 100%; padding: 0.75rem 1rem; border: 1.5px solid #e2e8f0; border-radius: 0.5rem;
        font-size: 0.9rem; color: #1e293b; background: #f8fafc;
        transition: border-color 0.2s, box-shadow 0.2s; outline: none;
        font-family: 'Inter', sans-serif;
    }
    .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
        border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); background: white;
    }
    .form-group textarea { resize: vertical; min-height: 140px; }

    .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.25rem; }

    .rating-group { display: flex; gap: 0.75rem; flex-wrap: wrap; }
    .rating-btn {
        border: 2px solid #e2e8f0; background: #f8fafc; border-radius: 0.5rem;
        padding: 0.6rem 1rem; cursor: pointer; font-size: 0.9rem; font-weight: 600;
        color: #475569; transition: all 0.2s; display: flex; align-items: center; gap: 0.4rem;
    }
    .rating-btn:hover { border-color: #2563eb; color: #2563eb; background: #eff6ff; }
    .rating-btn.active { border-color: #2563eb; color: #2563eb; background: #dbeafe; }
    .rating-btn input { display: none; }

    .submit-btn {
        width: 100%; padding: 1rem; background: linear-gradient(135deg,#2563eb,#1d4ed8);
        color: white; border: none; border-radius: 0.75rem; font-size: 1rem; font-weight: 700;
        cursor: pointer; transition: transform 0.2s, box-shadow 0.2s; letter-spacing: 0.025em;
        display: flex; align-items: center; justify-content: center; gap: 0.5rem;
        font-family: 'Inter', sans-serif;
    }
    .submit-btn:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(37,99,235,0.35); }
    .submit-btn:active { transform: translateY(0); }

    /* Alert Sukses */
    #success-alert {
        display: none; background: #dcfce7; border: 1px solid #86efac;
        border-radius: 0.75rem; padding: 1.25rem 1.5rem; color: #15803d;
        font-weight: 600; margin-top: 1.5rem; text-align: center; font-size: 1rem;
    }

    @media (max-width:640px) {
        .tip-grid { grid-template-columns: 1fr; }
        .form-row { grid-template-columns: 1fr; }
        .info-banner { flex-direction: column; text-align: center; }
        .page-header h1 { font-size: 2rem; }
    }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1>💬 Kritik dan Saran</h1>
    <p>Aspirasi Anda Adalah Semangat Kami untuk Berkembang</p>
</div>

<div class="ks-section">

    <div class="info-banner">
        <div class="info-banner-icon">📬</div>
        <div>
            <h2>Sampaikan Pendapat Anda</h2>
            <p>SDN Kenep 2 Balen sangat menghargai setiap masukan, kritik, dan saran dari masyarakat, orang tua/wali murid, alumni, serta seluruh pihak yang peduli pada kemajuan sekolah kami. Setiap pesan Anda akan menjadi bahan evaluasi yang berharga.</p>
        </div>
    </div>

    <div class="tip-grid">
        <div class="tip-card baik">
            <h4>✅ Yang Bisa Anda Sampaikan</h4>
            <ul>
                <li>Pujian atas kinerja guru dan staf</li>
                <li>Saran perbaikan fasilitas sekolah</li>
                <li>Masukan tentang program belajar</li>
                <li>Kritik membangun terkait pelayanan</li>
                <li>Ide kegiatan atau inovasi sekolah</li>
            </ul>
        </div>
        <div class="tip-card masukan">
            <h4>⚠️ Panduan Penyampaian</h4>
            <ul>
                <li>Gunakan bahasa yang sopan dan santun</li>
                <li>Sampaikan secara jelas dan spesifik</li>
                <li>Identitas dapat diisi atau anonim</li>
                <li>Setiap pesan akan diproses dengan bijak</li>
                <li>Respons diberikan dalam 3–5 hari kerja</li>
            </ul>
        </div>
    </div>

    <h3 class="section-heading">📝 Formulir Kritik dan Saran</h3>
    <div class="form-card">
        <div class="form-card-header">
            <h3>✉️ Kirim Pesan ke SDN Kenep 2 Balen</h3>
            <p>Isi formulir di bawah ini. Identitas Anda bersifat opsional dan dijaga kerahasiaannya.</p>
        </div>
        <div class="form-body">
            <form id="ks-form" onsubmit="handleSubmit(event)">
                <?php echo csrf_field(); ?>
                <div class="form-row">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Nama Anda (opsional)">
                    </div>
                    <div class="form-group">
                        <label for="hubungan">Hubungan dengan Sekolah</label>
                        <select id="hubungan" name="hubungan">
                            <option value="">-- Pilih --</option>
                            <option>Orang Tua / Wali Murid</option>
                            <option>Siswa</option>
                            <option>Alumni</option>
                            <option>Masyarakat Umum</option>
                            <option>Lainnya</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <label for="kategori">Kategori Pesan <span>*</span></label>
                    <select id="kategori" name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <option>Layanan Akademik</option>
                        <option>Fasilitas & Sarana</option>
                        <option>Tenaga Pendidik</option>
                        <option>Kegiatan Sekolah</option>
                        <option>Administrasi & Pelayanan</option>
                        <option>Keamanan & Kebersihan</option>
                        <option>Lainnya</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Penilaian Umum terhadap Sekolah</label>
                    <div class="rating-group">
                        <label class="rating-btn" onclick="setRating(this)"><input type="radio" name="rating" value="5"> ⭐⭐⭐⭐⭐ Sangat Baik</label>
                        <label class="rating-btn" onclick="setRating(this)"><input type="radio" name="rating" value="4"> ⭐⭐⭐⭐ Baik</label>
                        <label class="rating-btn" onclick="setRating(this)"><input type="radio" name="rating" value="3"> ⭐⭐⭐ Cukup</label>
                        <label class="rating-btn" onclick="setRating(this)"><input type="radio" name="rating" value="2"> ⭐⭐ Kurang</label>
                        <label class="rating-btn" onclick="setRating(this)"><input type="radio" name="rating" value="1"> ⭐ Buruk</label>
                    </div>
                </div>

                <div class="form-group">
                    <label for="pesan">Isi Pesan / Kritik / Saran <span>*</span></label>
                    <textarea id="pesan" name="pesan" placeholder="Tuliskan kritik, saran, atau masukan Anda di sini..." required></textarea>
                </div>

                <button type="submit" class="submit-btn">
                    <span>📨</span> Kirim Pesan
                </button>
            </form>

            <div id="success-alert">
                ✅ Terima kasih! Pesan Anda telah berhasil dikirim. Kami akan menindaklanjutinya secepatnya.
            </div>
        </div>
    </div>

    <div style="background:#f1f5f9; border-radius:0.75rem; padding:1.25rem 1.5rem; color:#475569; font-size:0.88rem; text-align:center;">
        🔒 Identitas Anda dijaga kerahasiaannya. Pesan yang masuk akan langsung diterima oleh pihak manajemen sekolah.
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('scripts'); ?>
<script>
function setRating(el) {
    document.querySelectorAll('.rating-btn').forEach(b => b.classList.remove('active'));
    el.classList.add('active');
    el.querySelector('input').checked = true;
}

function handleSubmit(e) {
    e.preventDefault();
    const form = document.getElementById('ks-form');
    const alert = document.getElementById('success-alert');
    form.style.opacity = '0.5';
    form.style.pointerEvents = 'none';
    setTimeout(() => {
        form.style.display = 'none';
        alert.style.display = 'block';
    }, 800);
}
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AR\website-sdn-kenep-2\resources\views/pages/kritik-saran.blade.php ENDPATH**/ ?>