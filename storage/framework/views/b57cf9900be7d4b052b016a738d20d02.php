<?php $__env->startSection('title', 'Beranda'); ?>

<?php $__env->startSection('hero'); ?>
<section class="hero">
    <div>
        <h1>Parkir Tanpa Pusing<br>dengan <span>ParkTrack</span></h1>
        <p class="lead">Booking tempat parkir jadi lebih praktis! Bayar reservasi di aplikasi, bayar durasi di lokasi. Cek denda juga bisa dilakukan tanpa login.</p>
        <div class="hero-actions">
            <?php if(auth()->guard()->guest()): ?>
                <a href="<?php echo e(route('register')); ?>" class="btn-hero solid">Reservasi Sekarang</a>
                <a href="<?php echo e(route('login')); ?>" class="btn-hero outline">Login</a>
            <?php else: ?>
                <a href="<?php echo e(route('reservasi.create')); ?>" class="btn-hero solid">Reservasi Sekarang</a>
                <a href="<?php echo e(route('dashboard')); ?>" class="btn-hero outline">Ke Dashboard</a>
            <?php endif; ?>
        </div>
    </div>

    <div class="stat-hero">
        <div class="p-logo">P</div>
        <p class="angka"><?php echo e($slotTersedia); ?></p>
        <h3>Slot Tersedia</h3>
        <p class="desc">Sistem kami terhubung langsung dengan sensor ultrasonik di setiap blok parkir secara real-time.</p>
    </div>
</section>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/welcome.blade.php ENDPATH**/ ?>