
<?php $__env->startSection('title', 'Permintaan Masuk'); ?>
<?php $__env->startSection('content'); ?>
<div class="card">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h6 class="mb-0 fw-bold"><i class="fas fa-clipboard-list me-2"></i>Daftar Permintaan Masuk</h6>
    </div>
    <div class="card-body p-0">
        <table class="table mb-0">
            <thead class="table-light">
                <tr><th>Invoice</th><th>Produk</th><th>User</th><th>Qty</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $sales; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $sale): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><code><?php echo e($sale->invoice); ?></code></td>
                    <td><?php echo e($sale->product->name); ?></td>
                    <td><?php echo e($sale->user->name); ?></td>
                    <td><?php echo e($sale->quantity); ?></td>
                    <td>Rp <?php echo e(number_format($sale->total, 0, ',', '.')); ?></td>
                    <td>
                        <?php
                            $badge = match($sale->status) {
                                'pending'  => 'bg-warning text-dark',
                                'approved' => 'bg-success',
                                'rejected' => 'bg-danger',
                                'shipped'  => 'bg-info',
                                'done'     => 'bg-primary',
                                default    => 'bg-secondary'
                            };
                            $label = match($sale->status) {
                                'pending'  => '⏳ Pending',
                                'approved' => '✅ Disetujui',
                                'rejected' => '❌ Ditolak',
                                'shipped'  => '🚚 Dikirim',
                                'done'     => '✔ Selesai',
                                default    => '-'
                            };
                        ?>
                        <span class="badge <?php echo e($badge); ?>"><?php echo e($label); ?></span>
                    </td>
                    <td>
                        <a href="<?php echo e(route('sales.show', $sale)); ?>" class="btn btn-info btn-sm"><i class="fas fa-eye"></i></a>
                        <?php if($sale->status === 'pending'): ?>
                            <form action="<?php echo e(route('sales.approve', $sale)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-success btn-sm" title="Setujui"><i class="fas fa-check"></i></button>
                            </form>
                            <form action="<?php echo e(route('sales.reject', $sale)); ?>" method="POST" class="d-inline" onsubmit="return confirm('Yakin tolak?')">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-danger btn-sm" title="Tolak"><i class="fas fa-times"></i></button>
                            </form>
                        <?php elseif($sale->status === 'approved'): ?>
                            <form action="<?php echo e(route('sales.ship', $sale)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-primary btn-sm" title="Kirim"><i class="fas fa-truck"></i></button>
                            </form>
                        <?php elseif($sale->status === 'shipped'): ?>
                            <form action="<?php echo e(route('sales.done', $sale)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-secondary btn-sm" title="Selesai"><i class="fas fa-flag-checkered"></i></button>
                            </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="7" class="text-center text-muted py-3">Belum ada permintaan masuk</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <div class="card-footer bg-white"><?php echo e($sales->links()); ?></div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\inventaris\inventaris\resources\views/sales/index.blade.php ENDPATH**/ ?>