<?php $__env->startSection('title', 'Detail Arsip - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="<?php echo e(route('arsip.index')); ?>">Arsip</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
    <h1 class="page-title">Detail Arsip</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><?php echo e($arsip->nomor_surat); ?></h5>
                <?php if($arsip->jenis_surat == 'Surat Masuk'): ?>
                    <span class="badge badge-masuk">
                        <i class="bi bi-inbox me-1"></i>Surat Masuk
                    </span>
                <?php else: ?>
                    <span class="badge badge-keluar">
                        <i class="bi bi-send me-1"></i>Surat Keluar
                    </span>
                <?php endif; ?>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Tipe Surat</label>
                        <p class="mb-0 fw-medium">
                            <?php echo e($arsip->tipe_surat); ?>

                            <?php if($arsip->tipe_surat == 'Lainnya' && $arsip->tipe_surat_lainnya): ?>
                                <span class="text-muted">(<?php echo e($arsip->tipe_surat_lainnya); ?>)</span>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Jenis Surat</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->jenis_surat); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Tanggal Surat</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->tanggal_surat->format('d F Y')); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Nomor Surat</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->nomor_surat); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Judul Surat</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->judul_surat); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Diupload Oleh</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->user->name); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Tanggal Upload</label>
                        <p class="mb-0 fw-medium"><?php echo e($arsip->created_at->format('d F Y, H:i')); ?></p>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <!-- File Preview -->
                <div>
                    <label class="form-label text-muted small">File Dokumen</label>
                    <div class="d-flex align-items-center gap-3 p-3 bg-light rounded">
                        <i class="bi bi-file-earmark-text fs-2 text-primary"></i>
                        <div class="flex-grow-1">
                            <p class="mb-0 fw-medium"><?php echo e($arsip->file_name); ?></p>
                            <small class="text-muted">Klik tombol untuk mengunduh file</small>
                        </div>
                        <a href="<?php echo e(route('arsip.download', $arsip)); ?>" class="btn btn-primary">
                            <i class="bi bi-download me-2"></i>Download
                        </a>
                    </div>
                </div>
                
                <hr class="my-4">
                
                <div class="d-flex gap-2">
                    <?php if(auth()->user()->isAdmin() || auth()->id() == $arsip->user_id): ?>
                    <a href="<?php echo e(route('arsip.edit', $arsip)); ?>" class="btn btn-warning">
                        <i class="bi bi-pencil me-2"></i>Edit
                    </a>
                    <form action="<?php echo e(route('arsip.destroy', $arsip)); ?>" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger">
                            <i class="bi bi-trash me-2"></i>Hapus
                        </button>
                    </form>
                    <?php endif; ?>
                    <a href="<?php echo e(route('arsip.index')); ?>" class="btn btn-outline-secondary ms-auto">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/arsip/show.blade.php ENDPATH**/ ?>