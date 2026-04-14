<?php $__env->startSection('title', 'Riwayat Pemesanan - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Riwayat Pemesanan</h1>
        <p class="text-muted mb-0">Daftar pemesanan ruang meeting Anda</p>
    </div>
    <a href="<?php echo e(route('pemesanan-meeting.create')); ?>" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-2"></i>Pesan Baru
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('pemesanan-meeting.riwayat')); ?>">
            <div class="row g-3">
                <div class="col-md-2">
                    <label class="form-label small">Status</label>
                    <select class="form-select" name="status">
                        <option value="">Semua Status</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="disetujui" <?php echo e(request('status') == 'disetujui' ? 'selected' : ''); ?>>Disetujui</option>
                        <option value="ditolak" <?php echo e(request('status') == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label small">Ruangan</label>
                    <select class="form-select" name="ruang_id">
                        <option value="">Semua Ruangan</option>
                        <?php $__currentLoopData = $ruangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($r->id); ?>" <?php echo e(request('ruang_id') == $r->id ? 'selected' : ''); ?>>
                            <?php echo e($r->nama_ruang); ?>

                        </option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Dari Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_dari" value="<?php echo e(request('tanggal_dari')); ?>">
                </div>
                <div class="col-md-2">
                    <label class="form-label small">Sampai Tanggal</label>
                    <input type="date" class="form-control" name="tanggal_sampai" value="<?php echo e(request('tanggal_sampai')); ?>">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-secondary flex-grow-1">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                    <a href="<?php echo e(route('pemesanan-meeting.riwayat')); ?>" class="btn btn-outline-secondary">
                        <i class="bi bi-x-lg"></i>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Riwayat List -->
<div class="card">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Agenda</th>
                        <th>Status</th>
                        <th>Diproses Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $riwayat; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <strong><?php echo e($item->tanggal_meeting->format('d/m/Y')); ?></strong>
                            <br><small class="text-muted"><?php echo e($item->created_at->format('d/m/Y H:i')); ?></small>
                        </td>
                        <td>
                            <?php echo e(\Carbon\Carbon::parse($item->waktu_mulai)->format('H:i')); ?> - 
                            <?php echo e(\Carbon\Carbon::parse($item->waktu_selesai)->format('H:i')); ?>

                            <br><small class="text-muted"><?php echo e($item->durasi); ?> menit</small>
                        </td>
                        <td><?php echo e($item->ruangMeeting->nama_ruang); ?></td>
                        <td>
                            <span title="<?php echo e($item->agenda); ?>">
                                <?php echo e(Str::limit($item->agenda, 30)); ?>

                            </span>
                        </td>
                        <td>
                            <span class="badge <?php echo e($item->getStatusBadgeClass()); ?>">
                                <?php echo e($item->getStatusLabel()); ?>

                            </span>
                            <?php if($item->status == 'ditolak' && $item->alasan_penolakan): ?>
                            <br><small class="text-danger" title="<?php echo e($item->alasan_penolakan); ?>">
                                <?php echo e(Str::limit($item->alasan_penolakan, 20)); ?>

                            </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php if($item->approver): ?>
                            <?php echo e($item->approver->name); ?>

                            <br><small class="text-muted"><?php echo e($item->approved_at?->format('d/m/Y H:i')); ?></small>
                            <?php else: ?>
                            <span class="text-muted">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="<?php echo e(route('pemesanan-meeting.show', $item)); ?>" class="btn btn-outline-secondary" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </a>
                                <?php if($item->status == 'pending'): ?>
                                <form action="<?php echo e(route('pemesanan-meeting.cancel', $item)); ?>" method="POST" class="d-inline"
                                      onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="btn btn-outline-danger" title="Batalkan">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </form>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Belum ada riwayat pemesanan</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($riwayat->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($riwayat->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/pemesanan-meeting/riwayat.blade.php ENDPATH**/ ?>