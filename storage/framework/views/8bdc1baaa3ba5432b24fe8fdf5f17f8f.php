<?php $__env->startSection('title', 'Slot Parkir'); ?>

<?php $__env->startSection('content'); ?>
<div class="card">
    <h2>Data Slot Parkir (dari database)</h2>
    <p>Total slot: <?php echo e($slot->count()); ?> | Tersedia: <?php echo e($slot->where('status', 'tersedia')->count()); ?></p>

    <table>
        <tr>
            <th>Kode Slot</th>
            <th>Blok</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Jarak Sensor (cm)</th>
        </tr>
        <?php $__currentLoopData = $slot; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $s): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <tr>
                <td><?php echo e($s->kode_slot); ?></td>
                <td><?php echo e($s->blok->nama_blok); ?></td>
                <td><?php echo e($s->blok->lokasi); ?></td>
                <td class="<?php echo e($s->status); ?>"><?php echo e(ucfirst($s->status)); ?></td>
                <td><?php echo e($s->jarak_sensor_cm); ?></td>
            </tr>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </table>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\adema\Downloads\TugasPraktikumM7TUBES_UI (1)\TugasPraktikumM7TUBES\resources\views/slot-parkir.blade.php ENDPATH**/ ?>