<?php $__env->startSection('title', 'Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Dashboard</h2>
    <p>Selamat datang, <strong><?php echo e(Auth::user()->name); ?></strong>. Anda berhasil login.</p>
</div>

<div class="grid">
    <div class="stat"><small>Total Slot</small><strong><?php echo e($totalSlot); ?></strong></div>
    <div class="stat"><small>Tersedia</small><strong class="tersedia"><?php echo e($slotTersedia); ?></strong></div>
    <div class="stat"><small>Terisi</small><strong class="terisi"><?php echo e($slotTerisi); ?></strong></div>
    <div class="stat"><small>Dipesan</small><strong class="dipesan"><?php echo e($slotDipesan); ?></strong></div>
    <div class="stat"><small>Reservasi Aktif</small><strong><?php echo e($reservasiAktif); ?></strong></div>
    <div class="stat"><small>Data Denda</small><strong><?php echo e($totalDenda); ?></strong></div>
</div>

<div class="aksi">
    <a href="<?php echo e(route('slot-parkir')); ?>" class="btn btn-light">Lihat Data Slot Parkir</a>
    <a href="<?php echo e(route('reservasi.index')); ?>" class="btn">Reservasi Saya</a>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/dashboard.blade.php ENDPATH**/ ?>