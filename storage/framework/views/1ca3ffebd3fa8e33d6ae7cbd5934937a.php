
<?php if($reservasi->bukti_bayar): ?>
    <?php if($reservasi->bukti_adalah_pdf): ?>
        <?php if(($ukuran ?? 'thumb') === 'thumb'): ?>
            <a href="<?php echo e($reservasi->bukti_url); ?>" target="_blank" title="Buka PDF"><div class="thumb-kosong thumb-pdf">PDF</div></a>
        <?php else: ?>
            <p><a href="<?php echo e($reservasi->bukti_url); ?>" target="_blank" class="btn btn-light btn-sm">Buka PDF</a>
               <a href="<?php echo e($reservasi->bukti_url); ?>" download class="btn btn-light btn-sm">Unduh PDF</a></p>
        <?php endif; ?>
    <?php elseif(($ukuran ?? 'thumb') === 'thumb'): ?>
        <a href="<?php echo e($reservasi->bukti_url); ?>" target="_blank">
            <img class="thumb" src="<?php echo e($reservasi->bukti_url); ?>" alt="Bukti bayar <?php echo e($reservasi->kode_reservasi); ?>">
        </a>
    <?php else: ?>
        <a href="<?php echo e($reservasi->bukti_url); ?>" target="_blank">
            <img class="bukti-besar" src="<?php echo e($reservasi->bukti_url); ?>" alt="Bukti bayar <?php echo e($reservasi->kode_reservasi); ?>">
        </a>
        <p class="hint">Klik gambar untuk membuka ukuran penuh. <a href="<?php echo e($reservasi->bukti_url); ?>" download>Unduh file</a></p>
    <?php endif; ?>
<?php else: ?>
    <div class="thumb-kosong">Belum ada</div>
<?php endif; ?>
<?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/reservasi/_bukti.blade.php ENDPATH**/ ?>