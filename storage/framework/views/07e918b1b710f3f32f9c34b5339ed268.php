<?php $__env->startSection('title', 'Persetujuan Pemesanan - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <h1 class="page-title">Persetujuan Pemesanan Meeting</h1>
    <p class="text-muted mb-0">Kelola permintaan pemesanan ruang meeting</p>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('pemesanan-meeting.approval')); ?>">
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label small">Filter Status</label>
                    <select class="form-select" name="status" onchange="this.form.submit()">
                        <option value="">Pending (Default)</option>
                        <option value="pending" <?php echo e(request('status') == 'pending' ? 'selected' : ''); ?>>Pending</option>
                        <option value="disetujui" <?php echo e(request('status') == 'disetujui' ? 'selected' : ''); ?>>Disetujui</option>
                        <option value="ditolak" <?php echo e(request('status') == 'ditolak' ? 'selected' : ''); ?>>Ditolak</option>
                    </select>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Pemesanan List -->
<div class="row g-4">
    <?php $__empty_1 = true; $__currentLoopData = $pemesanan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
    <div class="col-md-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <span>
                    <i class="bi bi-door-open me-1" style="color: var(--biru);"></i>
                    <strong><?php echo e($item->ruangMeeting->nama_ruang); ?></strong>
                </span>
                <span class="badge <?php echo e($item->getStatusBadgeClass()); ?>">
                    <?php echo e($item->getStatusLabel()); ?>

                </span>
            </div>
            <div class="card-body">
                <div class="row g-2 mb-3">
                    <div class="col-6">
                        <small class="text-muted d-block">Pemesan</small>
                        <strong><?php echo e($item->nama_pemesan); ?></strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Divisi</small>
                        <span><?php echo e($item->divisi); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Tanggal</small>
                        <strong><?php echo e($item->tanggal_meeting->format('d/m/Y')); ?></strong>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Waktu</small>
                        <span><?php echo e(\Carbon\Carbon::parse($item->waktu_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($item->waktu_selesai)->format('H:i')); ?></span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Peserta</small>
                        <span><i class="bi bi-people me-1"></i><?php echo e($item->jumlah_peserta); ?> orang</span>
                    </div>
                    <div class="col-6">
                        <small class="text-muted d-block">Diajukan</small>
                        <span><?php echo e($item->created_at->diffForHumans()); ?></span>
                    </div>
                </div>
                
                <div class="bg-light rounded p-2 mb-3">
                    <small class="text-muted d-block">Agenda:</small>
                    <span><?php echo e(Str::limit($item->agenda, 100)); ?></span>
                </div>
                
                <?php if($item->status == 'pending'): ?>
                <div class="d-flex gap-2">
                    <form action="<?php echo e(route('pemesanan-meeting.approve', $item)); ?>" method="POST" class="flex-grow-1">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="btn btn-success w-100" 
                                onclick="return confirm('Setujui pemesanan ini?')">
                            <i class="bi bi-check-lg me-1"></i>Setujui
                        </button>
                    </form>
                    <button type="button" class="btn btn-danger flex-grow-1" 
                            data-bs-toggle="modal" data-bs-target="#rejectModal<?php echo e($item->id); ?>">
                        <i class="bi bi-x-lg me-1"></i>Tolak
                    </button>
                </div>
                
                <!-- Reject Modal -->
                <div class="modal fade" id="rejectModal<?php echo e($item->id); ?>" tabindex="-1">
                    <div class="modal-dialog">
                        <div class="modal-content">
                            <form action="<?php echo e(route('pemesanan-meeting.reject', $item)); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <div class="modal-header">
                                    <h5 class="modal-title">Tolak Pemesanan</h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="mb-3">
                                        <strong><?php echo e($item->ruangMeeting->nama_ruang); ?></strong><br>
                                        <?php echo e($item->tanggal_meeting->format('d/m/Y')); ?> | 
                                        <?php echo e(\Carbon\Carbon::parse($item->waktu_mulai)->format('H:i')); ?> - <?php echo e(\Carbon\Carbon::parse($item->waktu_selesai)->format('H:i')); ?>

                                    </p>
                                    <div class="mb-3">
                                        <label for="alasan_penolakan<?php echo e($item->id); ?>" class="form-label">
                                            Alasan Penolakan <span class="text-danger">*</span>
                                        </label>
                                        <textarea class="form-control" id="alasan_penolakan<?php echo e($item->id); ?>" 
                                                  name="alasan_penolakan" rows="3" required
                                                  placeholder="Jelaskan alasan penolakan..."></textarea>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-danger">
                                        <i class="bi bi-x-lg me-1"></i>Tolak Pemesanan
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php elseif($item->status == 'ditolak' && $item->alasan_penolakan): ?>
                <div class="alert alert-danger mb-0 small">
                    <strong>Alasan:</strong> <?php echo e($item->alasan_penolakan); ?>

                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
    <div class="col-12">
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc;"></i>
                <p class="text-muted mt-2 mb-0">
                    <?php if(request('status')): ?>
                        Tidak ada pemesanan dengan status "<?php echo e(request('status')); ?>"
                    <?php else: ?>
                        Tidak ada pemesanan yang menunggu persetujuan
                    <?php endif; ?>
                </p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php if($pemesanan->hasPages()): ?>
<div class="mt-4">
    <?php echo e($pemesanan->links()); ?>

</div>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/pemesanan-meeting/approval.blade.php ENDPATH**/ ?>