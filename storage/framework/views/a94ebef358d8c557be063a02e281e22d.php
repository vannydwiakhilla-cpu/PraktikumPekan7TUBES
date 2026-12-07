<?php $__env->startSection('title', 'Detail Reservasi'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Detail Reservasi <?php echo e($reservasi->kode_reservasi); ?></h2>

    <div class="form-grid">
        <div>
            <div class="row"><span>Kode Reservasi</span><strong><?php echo e($reservasi->kode_reservasi); ?></strong></div>
            <div class="row"><span>Nama Pemesan</span><strong><?php echo e($reservasi->nama_pemesan); ?></strong></div>
            <div class="row"><span>Nomor HP</span><strong><?php echo e($reservasi->no_hp); ?></strong></div>
            <div class="row"><span>Plat Nomor</span><strong><?php echo e($reservasi->plat_nomor); ?></strong></div>
            <div class="row"><span>Slot Parkir</span><strong><?php echo e($reservasi->slot->kode_slot ?? '-'); ?> (<?php echo e($reservasi->slot->blok->nama_blok ?? '-'); ?>, <?php echo e($reservasi->slot->blok->lokasi ?? '-'); ?>)</strong></div>
            <div class="row"><span>Waktu Masuk</span><strong><?php echo e($reservasi->waktu_masuk->format('d/m/Y H:i')); ?></strong></div>
            <div class="row"><span>Durasi</span><strong><?php echo e($reservasi->durasi_jam); ?> jam</strong></div>
            <div class="row"><span>Biaya</span><strong>Rp <?php echo e(number_format($reservasi->biaya_reservasi, 0, ',', '.')); ?></strong></div>
            <div class="row"><span>Status</span><span class="badge badge-<?php echo e($reservasi->status); ?>"><?php echo e(ucfirst($reservasi->status)); ?></span></div>
        </div>

        <div>
            <h3 style="margin-top:0;">Bukti Pembayaran</h3>
            <?php echo $__env->make('reservasi._bukti', ['reservasi' => $reservasi, 'ukuran' => 'besar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
        </div>
    </div>

    <div class="aksi" style="margin-top:22px;">
        <a href="<?php echo e(route('reservasi.edit', $reservasi)); ?>" class="btn btn-warning">Edit</a>
        <form action="<?php echo e(route('reservasi.destroy', $reservasi)); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-danger"
                onclick="return confirm('Yakin ingin menghapus reservasi ini beserta file bukti bayarnya?')">Hapus</button>
        </form>
        <a href="<?php echo e(route('reservasi.index')); ?>" class="btn btn-secondary">Kembali</a>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/reservasi/show.blade.php ENDPATH**/ ?>