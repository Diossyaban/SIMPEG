<?php $__env->startSection('title', 'Notifikasi - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Notifikasi</h1>
        <p class="text-muted mb-0">Daftar pemberitahuan untuk Anda</p>
    </div>
    <div class="d-flex gap-2">
        <?php if($notifikasi->where('is_read', false)->count() > 0): ?>
        <form action="<?php echo e(route('notifikasi.readAll')); ?>" method="POST" class="d-inline">
            <?php echo csrf_field(); ?>
            <button type="submit" class="btn btn-outline-primary btn-sm">
                <i class="bi bi-check-all me-1"></i>Tandai Semua Dibaca
            </button>
        </form>
        <?php endif; ?>
        <?php if($notifikasi->where('is_read', true)->count() > 0): ?>
        <form action="<?php echo e(route('notifikasi.clearRead')); ?>" method="POST" class="d-inline"
              onsubmit="return confirm('Hapus semua notifikasi yang sudah dibaca?')">
            <?php echo csrf_field(); ?>
            <?php echo method_field('DELETE'); ?>
            <button type="submit" class="btn btn-outline-danger btn-sm">
                <i class="bi bi-trash me-1"></i>Hapus Sudah Dibaca
            </button>
        </form>
        <?php endif; ?>
    </div>
</div>

<div class="card">
    <div class="card-body p-0">
        <div class="list-group list-group-flush">
            <?php $__empty_1 = true; $__currentLoopData = $notifikasi; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notif): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="list-group-item d-flex align-items-start gap-3 <?php echo e(!$notif->is_read ? 'bg-light' : ''); ?>">
                <div class="mt-1">
                    <i class="bi <?php echo e($notif->getTipeIcon()); ?> <?php echo e($notif->getTipeColor()); ?> fs-4"></i>
                </div>
                <div class="flex-grow-1">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong class="<?php echo e(!$notif->is_read ? '' : 'text-muted'); ?>"><?php echo e($notif->judul); ?></strong>
                            <?php if(!$notif->is_read): ?>
                            <span class="badge bg-primary ms-2">Baru</span>
                            <?php endif; ?>
                        </div>
                        <small class="text-muted"><?php echo e($notif->created_at->diffForHumans()); ?></small>
                    </div>
                    <p class="mb-2 text-muted"><?php echo e($notif->pesan); ?></p>
                    <div class="d-flex gap-2">
                        <?php if($notif->link && !$notif->is_read): ?>
                        <form action="<?php echo e(route('notifikasi.read', $notif)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i>Lihat
                            </button>
                        </form>
                        <?php elseif($notif->link): ?>
                        <a href="<?php echo e($notif->link); ?>" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye me-1"></i>Lihat
                        </a>
                        <?php elseif(!$notif->is_read): ?>
                        <form action="<?php echo e(route('notifikasi.read', $notif)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-sm btn-outline-secondary">
                                <i class="bi bi-check me-1"></i>Tandai Dibaca
                            </button>
                        </form>
                        <?php endif; ?>
                        <form action="<?php echo e(route('notifikasi.destroy', $notif)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn btn-sm btn-outline-danger">
                                <i class="bi bi-trash"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <div class="list-group-item text-center py-5">
                <i class="bi bi-bell-slash" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-2 mb-0">Tidak ada notifikasi</p>
            </div>
            <?php endif; ?>
        </div>
    </div>
    <?php if($notifikasi->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($notifikasi->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/notifikasi/index.blade.php ENDPATH**/ ?>