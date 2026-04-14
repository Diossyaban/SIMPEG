<?php $__env->startSection('title', 'Jadwal Meeting - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Jadwal Meeting</h1>
        <p class="text-muted mb-0">Lihat jadwal penggunaan ruang meeting</p>
    </div>
    <a href="<?php echo e(route('pemesanan-meeting.create')); ?>" class="btn btn-primary">
        <i class="bi bi-calendar-plus me-2"></i>Pesan Ruangan
    </a>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="<?php echo e(route('pemesanan-meeting.index')); ?>">
            <div class="row g-3">
                <div class="col-md-4">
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
                <div class="col-md-4">
                    <label class="form-label small">Tanggal</label>
                    <input type="date" class="form-control" name="tanggal" value="<?php echo e(request('tanggal')); ?>">
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-secondary w-100">
                        <i class="bi bi-funnel me-1"></i>Filter
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Jadwal List -->
<div class="card">
    <div class="card-header bg-white">
        <h5 class="mb-0"><i class="bi bi-calendar-check me-2" style="color: var(--biru);"></i>Jadwal yang Disetujui</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Waktu</th>
                        <th>Ruangan</th>
                        <th>Pemesan</th>
                        <th>Divisi</th>
                        <th>Agenda</th>
                        <th>Peserta</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $__empty_1 = true; $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr>
                        <td>
                            <strong><?php echo e($item->tanggal_meeting->format('d/m/Y')); ?></strong>
                            <br><small class="text-muted"><?php echo e($item->tanggal_meeting->translatedFormat('l')); ?></small>
                        </td>
                        <td>
                            <span class="badge bg-light text-dark">
                                <?php echo e(\Carbon\Carbon::parse($item->waktu_mulai)->format('H:i')); ?> - 
                                <?php echo e(\Carbon\Carbon::parse($item->waktu_selesai)->format('H:i')); ?>

                            </span>
                            <br><small class="text-muted"><?php echo e($item->durasi); ?> menit</small>
                        </td>
                        <td>
                            <i class="bi bi-door-open me-1" style="color: var(--biru);"></i>
                            <?php echo e($item->ruangMeeting->nama_ruang); ?>

                        </td>
                        <td><?php echo e($item->nama_pemesan); ?></td>
                        <td><span class="badge bg-secondary"><?php echo e($item->divisi); ?></span></td>
                        <td>
                            <span title="<?php echo e($item->agenda); ?>">
                                <?php echo e(Str::limit($item->agenda, 40)); ?>

                            </span>
                        </td>
                        <td>
                            <i class="bi bi-people me-1"></i><?php echo e($item->jumlah_peserta); ?>

                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="bi bi-calendar-x" style="font-size: 3rem; color: #ccc;"></i>
                            <p class="text-muted mt-2 mb-0">Tidak ada jadwal meeting</p>
                        </td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
    <?php if($jadwal->hasPages()): ?>
    <div class="card-footer bg-white">
        <?php echo e($jadwal->links()); ?>

    </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/pemesanan-meeting/index.blade.php ENDPATH**/ ?>