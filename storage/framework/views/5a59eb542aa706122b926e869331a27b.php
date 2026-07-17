<?php $__env->startSection('title', 'Dashboard - Admin Panel'); ?>
<?php $__env->startSection('page_title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header">
        <div class="card-title">Selamat Datang di Admin Panel</div>
    </div>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem; margin-bottom: 2rem;">
        
        <!-- Stats Card -->
        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Berita</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo e(\App\Models\Post::count()); ?></div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Guru</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo e(\App\Models\Teacher::count()); ?></div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Total Siswa</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo e(\App\Models\Student::count()); ?></div>
        </div>

        <div style="background: #eff6ff; padding: 1.5rem; border-radius: 8px; border-left: 4px solid var(--primary);">
            <div style="color: var(--text-light); font-weight: 600; font-size: 0.9rem;">Pesan Masuk</div>
            <div style="font-size: 2rem; font-weight: 700; color: var(--primary);"><?php echo e(\App\Models\KritikSaran::count()); ?></div>
        </div>

    </div>

    <p style="color: var(--text-light);">Anda login sebagai Administrator. Gunakan menu di sidebar kiri untuk mengelola konten website.</p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\AR\website-sdn-kenep-2\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>