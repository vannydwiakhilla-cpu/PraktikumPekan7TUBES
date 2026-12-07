<?php $__env->startSection('title', 'Reservasi Saya'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="toolbar">
        <h2>Detail Reservasi</h2>
        <a href="<?php echo e(route('reservasi.create')); ?>" class="btn btn-sm">+ Buat Reservasi</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>No</th>
                    <th>Bukti Bayar</th>
                    <th>Kode</th>
                    <th>Pemesan</th>
                    <th>Slot</th>
                    <th>Waktu Masuk</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $daftarReservasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        
                        <td><?php echo e($daftarReservasi->firstItem() + $loop->index); ?></td>
                        <td><?php echo $__env->make('reservasi._bukti', ['reservasi' => $r, 'ukuran' => 'thumb'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?></td>
                        <td><strong><?php echo e($r->kode_reservasi); ?></strong></td>
                        <td><?php echo e($r->nama_pemesan); ?><br><span class="hint"><?php echo e($r->plat_nomor); ?></span></td>
                        <td><?php echo e($r->slot->kode_slot ?? '-'); ?><br><span class="hint"><?php echo e($r->slot->blok->nama_blok ?? ''); ?></span></td>
                        <td><?php echo e($r->waktu_masuk->format('d/m/Y H:i')); ?><br><span class="hint"><?php echo e($r->durasi_jam); ?> jam</span></td>
                        <td>Rp <?php echo e(number_format($r->biaya_reservasi, 0, ',', '.')); ?></td>
                        <td><span class="badge badge-<?php echo e($r->status); ?>"><?php echo e(ucfirst($r->status)); ?></span></td>
                        <td>
                            <div class="aksi">
                                <a href="<?php echo e(route('reservasi.show', $r)); ?>" class="btn btn-light btn-sm">Lihat</a>
                                <a href="<?php echo e(route('reservasi.edit', $r)); ?>" class="btn btn-warning btn-sm">Edit</a>
                                
                                <form action="<?php echo e(route('reservasi.destroy', $r)); ?>" method="POST">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-danger btn-sm"
                                        onclick="return confirm('Yakin ingin menghapus reservasi ini beserta file bukti bayarnya?')">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" style="text-align:center;padding:24px;">Belum ada reservasi. Klik "Buat Reservasi" untuk memesan slot parkir.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <?php echo e($daftarReservasi->links('pagination::bootstrap-5')); ?>


    <p class="hint" style="margin-top:14px;">Total reservasi: <?php echo e($daftarReservasi->total()); ?></p>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/reservasi/index.blade.php ENDPATH**/ ?>