
<?php $__env->startSection('title', 'Transaksi Stok'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-exchange-alt me-2"></i>Transaksi Stok</h6>
        <a href="<?php echo e(route('transactions.create')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Transaksi</a>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>No</th><th>Produk</th><th>Tipe</th><th>Jumlah</th><th>Keterangan</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><?php echo e($loop->iteration); ?></td>
                    <td><?php echo e($tx->product->name); ?></td>
                    <td><span class="badge <?php echo e($tx->type === 'in' ? 'badge-in' : 'badge-out'); ?> px-2 py-1"><?php echo e($tx->type === 'in' ? '⬆ Masuk' : '⬇ Keluar'); ?></span></td>
                    <td><?php echo e($tx->quantity); ?></td>
                    <td><?php echo e($tx->note ?? '-'); ?></td>
                    <td><?php echo e($tx->created_at->format('d/m/Y H:i')); ?></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada transaksi</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($transactions->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\inventaris\inventaris\resources\views/transactions/index.blade.php ENDPATH**/ ?>