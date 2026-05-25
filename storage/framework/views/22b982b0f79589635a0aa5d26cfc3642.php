
<?php $__env->startSection('title', 'Detail Produk'); ?>
<?php $__env->startSection('content'); ?>
<div class="row g-4">
    <div class="col-md-4">
        <div class="card">
            <div class="card-header bg-white py-3"><h6 class="mb-0 fw-bold">Info Produk</h6></div>
            <div class="card-body">
                <table class="table table-borderless table-sm">
                    <tr><th>Kode</th><td><code><?php echo e($product->code); ?></code></td></tr>
                    <tr><th>Nama</th><td><?php echo e($product->name); ?></td></tr>
                    <tr><th>Kategori</th><td><?php echo e($product->category->name); ?></td></tr>
                    <tr><th>Supplier</th><td><?php echo e($product->supplier->name); ?></td></tr>
                    <tr><th>Stok</th><td>
                        <span class="badge <?php echo e($product->stock <= $product->min_stock ? 'bg-danger' : 'bg-success'); ?>">
                            <?php echo e($product->stock); ?> <?php echo e($product->unit); ?>

                        </span>
                    </td></tr>
                    <tr><th>Stok Min</th><td><?php echo e($product->min_stock); ?> <?php echo e($product->unit); ?></td></tr>
                    <tr><th>Harga</th><td>Rp <?php echo e(number_format($product->price, 0, ',', '.')); ?></td></tr>
                    <tr><th>Deskripsi</th><td><?php echo e($product->description ?? '-'); ?></td></tr>
                </table>
                <a href="<?php echo e(route('products.edit', $product)); ?>" class="btn btn-warning btn-sm w-100 mt-2">
                    <i class="fas fa-edit me-1"></i>Edit Produk
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold">Riwayat Transaksi</h6>
                <a href="<?php echo e(route('transactions.create')); ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Tambah Transaksi</a>
            </div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light"><tr><th>Tipe</th><th>Jumlah</th><th>Keterangan</th><th>Tanggal</th></tr></thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $transactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tx): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><span class="badge <?php echo e($tx->type === 'in' ? 'badge-in' : 'badge-out'); ?> px-2 py-1"><?php echo e($tx->type === 'in' ? 'Masuk' : 'Keluar'); ?></span></td>
                            <td><?php echo e($tx->quantity); ?> <?php echo e($product->unit); ?></td>
                            <td><?php echo e($tx->note ?? '-'); ?></td>
                            <td><?php echo e($tx->created_at->format('d/m/Y H:i')); ?></td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr><td colspan="4" class="text-center text-muted py-3">Belum ada transaksi</td></tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <div class="card-footer bg-white"><?php echo e($transactions->links()); ?></div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\inventaris\inventaris\resources\views/products/show.blade.php ENDPATH**/ ?>