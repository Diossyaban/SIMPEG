<?php $__env->startSection('title', 'Kelola Ruang Meeting - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Kelola Ruang Meeting</h1>
        <p class="text-muted mb-0">Manajemen ruang meeting yang tersedia</p>
    </div>
    <a href="<?php echo e(route('ruang-meeting.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Ruangan
    </a>
</div>

<!-- Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('ruang-meeting.index')); ?>">
            <div class="row g-3">
                <div class="col-md-8">
                    <div class="input-group">
                        <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                        <input type="text" class="form-control" name="search" 
                               value="<?php echo e(request('search')); ?>" placeholder="Cari nama ruangan atau lokasi...">
                    </div>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-search me-1"></i>Cari
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Ruangan List -->
<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $ruangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 <?php echo e(!$r->is_active ? 'opacity-50' : ''); ?>">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0">
                    <i class="bi bi-door-open me-2" style="color: var(--biru);"></i>
                    <?php echo e($r->nama_ruang); ?>

                </h6>
                <?php if($r->is_active): ?>
                <span class="badge bg-success">Aktif</span>
                <?php else: ?>
                <span class="badge bg-secondary">Nonaktif</span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Kapasitas</span>
                        <strong><i class="bi bi-people me-1"></i><?php echo e($r->kapasitas); ?> orang</strong>
                    </div>
                    <?php if($r->lokasi): ?>
                    <div class="d-flex justify-content-between mb-2">
                        <span class="text-muted">Lokasi</span>
                        <span><?php echo e($r->lokasi); ?></span>
                    </div>
                    <?php endif; ?>
                </div>
                
                <?php if($r->fasilitas): ?>
                <div class="bg-light rounded p-2 small">
                    <strong class="d-block mb-1">Fasilitas:</strong>
                    <?php echo e($r->fasilitas); ?>

                </div>
                <?php endif; ?>
            </div>
            <div class="card-footer bg-white">
                <div class="btn-group btn-group-sm w-100">
                    <a href="<?php echo e(route('ruang-meeting.edit', $r)); ?>" class="btn btn-outline-warning">
                        <i class="bi bi-pencil me-1"></i>Edit
                    </a>
                    <form action="<?php echo e(route('ruang-meeting.toggle', $r)); ?>" method="POST" class="d-inline">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-outline-<?php echo e($r->is_active ? 'secondary' : 'success'); ?>">
                            <i class="bi bi-<?php echo e($r->is_active ? 'pause' : 'play'); ?> me-1"></i>
                            <?php echo e($r->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                        </button>
                    </form>
                    <form action="<?php echo e(route('ruang-meeting.destroy', $r)); ?>" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus ruangan ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-door-closed" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-2 mb-0">Belum ada ruang meeting</p>
                <a href="<?php echo e(route('ruang-meeting.create')); ?>" class="btn btn-primary mt-3">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Ruangan Pertama
                </a>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if($ruangan->hasPages()): ?>
<div class="mt-4">
    <?php echo e($ruangan->links()); ?>

</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/ruang-meeting/index.blade.php ENDPATH**/ ?>