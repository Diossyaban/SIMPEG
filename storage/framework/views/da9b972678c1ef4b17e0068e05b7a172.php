<?php $__env->startSection('title', 'Detail Pemesanan - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="<?php echo e(route('pemesanan-meeting.riwayat')); ?>">Riwayat</a></li>
            <li class="breadcrumb-item active">Detail</li>
        </ol>
    </nav>
    <h1 class="page-title">Detail Pemesanan</h1>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-calendar-event me-2" style="color: var(--biru);"></i>
                    <?php echo e($pemesananMeeting->ruangMeeting->nama_ruang); ?>

                </h5>
                <span class="badge <?php echo e($pemesananMeeting->getStatusBadgeClass()); ?> fs-6">
                    <?php echo e($pemesananMeeting->getStatusLabel()); ?>

                </span>
            </div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Nama Pemesan</label>
                        <p class="mb-0 fw-medium"><?php echo e($pemesananMeeting->nama_pemesan); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Divisi</label>
                        <p class="mb-0 fw-medium"><?php echo e($pemesananMeeting->divisi); ?></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Tanggal Meeting</label>
                        <p class="mb-0 fw-medium">
                            <?php echo e($pemesananMeeting->tanggal_meeting->format('l, d F Y')); ?>

                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Waktu</label>
                        <p class="mb-0 fw-medium">
                            <?php echo e(\Carbon\Carbon::parse($pemesananMeeting->waktu_mulai)->format('H:i')); ?> - 
                            <?php echo e(\Carbon\Carbon::parse($pemesananMeeting->waktu_selesai)->format('H:i')); ?>

                            <span class="text-muted">(<?php echo e($pemesananMeeting->durasi); ?> menit)</span>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Ruang Meeting</label>
                        <p class="mb-0 fw-medium">
                            <?php echo e($pemesananMeeting->ruangMeeting->nama_ruang); ?>

                            <?php if($pemesananMeeting->ruangMeeting->lokasi): ?>
                            <br><small class="text-muted"><?php echo e($pemesananMeeting->ruangMeeting->lokasi); ?></small>
                            <?php endif; ?>
                        </p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label text-muted small">Jumlah Peserta</label>
                        <p class="mb-0 fw-medium">
                            <i class="bi bi-people me-1"></i><?php echo e($pemesananMeeting->jumlah_peserta); ?> orang
                        </p>
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small">Agenda / Keterangan</label>
                        <p class="mb-0"><?php echo e($pemesananMeeting->agenda); ?></p>
                    </div>
                </div>
                
                <?php if($pemesananMeeting->status == 'ditolak' && $pemesananMeeting->alasan_penolakan): ?>
                <hr class="my-4">
                <div class="alert alert-danger mb-0">
                    <strong><i class="bi bi-exclamation-triangle me-2"></i>Alasan Penolakan:</strong>
                    <p class="mb-0 mt-2"><?php echo e($pemesananMeeting->alasan_penolakan); ?></p>
                </div>
                <?php endif; ?>
                
                <hr class="my-4">
                
                <div class="row g-3 small text-muted">
                    <div class="col-md-6">
                        <strong>Diajukan:</strong> <?php echo e($pemesananMeeting->created_at->format('d/m/Y H:i')); ?>

                    </div>
                    <?php if($pemesananMeeting->approver): ?>
                    <div class="col-md-6">
                        <strong>Diproses oleh:</strong> <?php echo e($pemesananMeeting->approver->name); ?>

                        <br><?php echo e($pemesananMeeting->approved_at?->format('d/m/Y H:i')); ?>

                    </div>
                    <?php endif; ?>
                </div>
            </div>
            <div class="card-footer bg-white">
                <?php if($pemesananMeeting->status == 'pending' && ($pemesananMeeting->user_id == auth()->id() || auth()->user()->canApprove())): ?>
                <form action="<?php echo e(route('pemesanan-meeting.cancel', $pemesananMeeting)); ?>" method="POST" class="d-inline"
                      onsubmit="return confirm('Yakin ingin membatalkan pemesanan ini?')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-x-lg me-2"></i>Batalkan Pemesanan
                    </button>
                </form>
                <?php endif; ?>
                <a href="<?php echo e(route('pemesanan-meeting.riwayat')); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/pemesanan-meeting/show.blade.php ENDPATH**/ ?>