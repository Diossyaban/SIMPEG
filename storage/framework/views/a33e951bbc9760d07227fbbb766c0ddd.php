<?php $__env->startSection('title', 'Daftar Arsip - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Arsip Dokumen</h1>
        <p class="text-muted mb-0">Kelola semua dokumen arsip</p>
    </div>
    <a href="<?php echo e(route('arsip.create')); ?>" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Arsip
    </a>
</div>

<!-- Filter & Search -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('arsip.index')); ?>">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-white">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" class="form-control" name="search" 
                               value="<?php echo e(request('search')); ?>" placeholder="Cari nomor/judul surat, nama...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="tipe_surat">
                        <option value="">Semua Tipe Surat</option>
                        <option value="Surat Tugas" <?php echo e(request('tipe_surat') == 'Surat Tugas' ? 'selected' : ''); ?>>Surat Tugas</option>
                        <option value="Nota Dinas" <?php echo e(request('tipe_surat') == 'Nota Dinas' ? 'selected' : ''); ?>>Nota Dinas</option>
                        <option value="SPJ" <?php echo e(request('tipe_surat') == 'SPJ' ? 'selected' : ''); ?>>SPJ</option>
                        <option value="Lainnya" <?php echo e(request('tipe_surat') == 'Lainnya' ? 'selected' : ''); ?>>Lainnya</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="jenis_surat">
                        <option value="">Semua Jenis</option>
                        <option value="Surat Masuk" <?php echo e(request('jenis_surat') == 'Surat Masuk' ? 'selected' : ''); ?>>Surat Masuk</option>
                        <option value="Surat Keluar" <?php echo e(request('jenis_surat') == 'Surat Keluar' ? 'selected' : ''); ?>>Surat Keluar</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Table -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nomor Surat</th>
                        <th>Judul Surat</th>
                        <th>Tipe Surat</th>
                        <th>Jenis</th>
                        <th>Tanggal</th>
                        <th>Pengupload</th>
                        <th>File</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $arsip; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td><?php echo e($arsip->firstItem() + $index); ?></td>
                        <td>
                            <strong><?php echo e($item->nomor_surat); ?></strong>
                        </td>
                        <td><?php echo e($item->judul_surat); ?></td>
                        <td>
                            <?php echo e($item->tipe_surat); ?>

                            <?php if($item->tipe_surat == 'Lainnya' && $item->tipe_surat_lainnya): ?>
                                <br><small class="text-muted">(<?php echo e($item->tipe_surat_lainnya); ?>)</small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item->jenis_surat == 'Surat Masuk'): ?>
                                <span class="badge badge-masuk">
                                    <i class="bi bi-inbox me-1"></i>Masuk
                                </span>
                            <?php else: ?>
                                <span class="badge badge-keluar">
                                    <i class="bi bi-send me-1"></i>Keluar
                                </span>
                            <?php endif; ?>
                        </td>
                        <td><?php echo e($item->tanggal_surat->format('d/m/Y')); ?></td>
                        <td><?php echo e($item->user->name); ?></td>
                        <td>
                            <small class="text-muted"><?php echo e($item->file_name); ?></small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('arsip.download', $item)); ?>" class="btn btn-outline-primary" title="Download">
                                    <i class="bi bi-download"></i>
                                </a>
                                <a href="<?php echo e(route('arsip.show', $item)); ?>" class="btn btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if(auth()->user()->isAdmin() || auth()->id() == $item->user_id): ?>
                                <a href="<?php echo e(route('arsip.edit', $item)); ?>" class="btn btn-outline-warning" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form action="<?php echo e(route('arsip.destroy', $item)); ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus arsip ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-outline-danger" title="Hapus">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5">
                            <i class="bi bi-folder-x" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada data arsip</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($arsip->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($arsip->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/arsip/index.blade.php ENDPATH**/ ?>