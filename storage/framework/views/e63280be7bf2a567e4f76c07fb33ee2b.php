<?php $__env->startSection('title', 'Pesan Ruang Meeting - E-Arsip'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-2">
            <li class="breadcrumb-item"><a href="<?php echo e(route('pemesanan-meeting.index')); ?>">Meeting</a></li>
            <li class="breadcrumb-item active">Pesan Ruangan</li>
        </ol>
    </nav>
    <h1 class="page-title">Pesan Ruang Meeting</h1>
    <p class="text-muted mb-0">Lengkapi form untuk mengajukan pemesanan ruang meeting</p>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body">
                <form method="POST" action="<?php echo e(route('pemesanan-meeting.store')); ?>" id="formPemesanan">
                    <?php echo csrf_field(); ?>
                    
                    <div class="row g-3">
                        <!-- Nama Pemesan -->
                        <div class="col-md-6">
                            <label for="nama_pemesan" class="form-label">Nama Pemesan <span class="text-danger">*</span></label>
                            <input type="text" class="form-control <?php $__errorArgs = ['nama_pemesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="nama_pemesan" name="nama_pemesan" 
                                   value="<?php echo e(old('nama_pemesan', $user->name)); ?>" required>
                            <?php $__errorArgs = ['nama_pemesan'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Divisi -->
                        <div class="col-md-6">
                            <label for="divisi" class="form-label">Divisi / Departemen <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['divisi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="divisi" name="divisi" required>
                                <option value="">Pilih Divisi</option>
                                <?php $__currentLoopData = $divisiList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $div): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($div); ?>" <?php echo e(old('divisi', $user->divisi) == $div ? 'selected' : ''); ?>>
                                    <?php echo e($div); ?>

                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['divisi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Ruang Meeting -->
                        <div class="col-md-6">
                            <label for="ruang_meeting_id" class="form-label">Pilih Ruangan <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['ruang_meeting_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="ruang_meeting_id" name="ruang_meeting_id" required>
                                <option value="">Pilih Ruang Meeting</option>
                                <?php $__currentLoopData = $ruangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($r->id); ?>" data-kapasitas="<?php echo e($r->kapasitas); ?>"
                                        <?php echo e(old('ruang_meeting_id') == $r->id ? 'selected' : ''); ?>>
                                    <?php echo e($r->nama_ruang); ?> (Kapasitas: <?php echo e($r->kapasitas); ?> orang)
                                </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                            <?php $__errorArgs = ['ruang_meeting_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Jumlah Peserta -->
                        <div class="col-md-6">
                            <label for="jumlah_peserta" class="form-label">Jumlah Peserta <span class="text-danger">*</span></label>
                            <input type="number" class="form-control <?php $__errorArgs = ['jumlah_peserta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="jumlah_peserta" name="jumlah_peserta" 
                                   value="<?php echo e(old('jumlah_peserta')); ?>" min="1" required>
                            <div class="form-text" id="kapasitasInfo"></div>
                            <?php $__errorArgs = ['jumlah_peserta'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Tanggal Meeting -->
                        <div class="col-md-4">
                            <label for="tanggal_meeting" class="form-label">Tanggal Meeting <span class="text-danger">*</span></label>
                            <input type="date" class="form-control <?php $__errorArgs = ['tanggal_meeting'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="tanggal_meeting" name="tanggal_meeting" 
                                   value="<?php echo e(old('tanggal_meeting')); ?>" min="<?php echo e(date('Y-m-d')); ?>" required>
                            <?php $__errorArgs = ['tanggal_meeting'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Waktu Mulai -->
                        <div class="col-md-4">
                            <label for="waktu_mulai" class="form-label">Waktu Mulai <span class="text-danger">*</span></label>
                            <input type="time" class="form-control <?php $__errorArgs = ['waktu_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                   id="waktu_mulai" name="waktu_mulai" 
                                   value="<?php echo e(old('waktu_mulai')); ?>" required>
                            <?php $__errorArgs = ['waktu_mulai'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Durasi -->
                        <div class="col-md-4">
                            <label for="durasi" class="form-label">Durasi (menit) <span class="text-danger">*</span></label>
                            <select class="form-select <?php $__errorArgs = ['durasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                    id="durasi" name="durasi" required>
                                <option value="">Pilih Durasi</option>
                                <option value="30" <?php echo e(old('durasi') == '30' ? 'selected' : ''); ?>>30 menit</option>
                                <option value="60" <?php echo e(old('durasi') == '60' ? 'selected' : ''); ?>>1 jam</option>
                                <option value="90" <?php echo e(old('durasi') == '90' ? 'selected' : ''); ?>>1.5 jam</option>
                                <option value="120" <?php echo e(old('durasi') == '120' ? 'selected' : ''); ?>>2 jam</option>
                                <option value="180" <?php echo e(old('durasi') == '180' ? 'selected' : ''); ?>>3 jam</option>
                                <option value="240" <?php echo e(old('durasi') == '240' ? 'selected' : ''); ?>>4 jam</option>
                                <option value="300" <?php echo e(old('durasi') == '300' ? 'selected' : ''); ?>>5 jam</option>
                                <option value="360" <?php echo e(old('durasi') == '360' ? 'selected' : ''); ?>>6 jam</option>
                            </select>
                            <div class="form-text" id="waktuSelesaiInfo"></div>
                            <?php $__errorArgs = ['durasi'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        
                        <!-- Ketersediaan Alert -->
                        <div class="col-12">
                            <div id="ketersediaanAlert" class="alert d-none" role="alert"></div>
                        </div>
                        
                        <!-- Agenda -->
                        <div class="col-12">
                            <label for="agenda" class="form-label">Keterangan / Agenda Meeting <span class="text-danger">*</span></label>
                            <textarea class="form-control <?php $__errorArgs = ['agenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                      id="agenda" name="agenda" rows="4" 
                                      placeholder="Jelaskan agenda atau tujuan meeting..." required><?php echo e(old('agenda')); ?></textarea>
                            <?php $__errorArgs = ['agenda'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <div class="invalid-feedback"><?php echo e($message); ?></div>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary" id="btnSubmit">
                            <i class="bi bi-send me-2"></i>Ajukan Pemesanan
                        </button>
                        <a href="<?php echo e(route('pemesanan-meeting.index')); ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-x-lg me-2"></i>Batal
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <div class="card">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-info-circle me-2 text-primary"></i>Informasi</h6>
            </div>
            <div class="card-body">
                <ul class="list-unstyled mb-0 small">
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Pemesanan memerlukan persetujuan admin
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Anda akan menerima notifikasi saat disetujui/ditolak
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Pastikan jadwal tidak bentrok dengan yang lain
                    </li>
                    <li class="mb-2">
                        <i class="bi bi-check-circle text-success me-2"></i>
                        Perhatikan kapasitas ruangan
                    </li>
                </ul>
            </div>
        </div>
        
        <div class="card mt-3">
            <div class="card-header bg-white">
                <h6 class="mb-0"><i class="bi bi-door-open me-2" style="color: var(--biru);"></i>Daftar Ruangan</h6>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    <?php $__currentLoopData = $ruangan; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <li class="list-group-item">
                        <strong><?php echo e($r->nama_ruang); ?></strong>
                        <br><small class="text-muted">
                            <i class="bi bi-people me-1"></i><?php echo e($r->kapasitas); ?> orang
                            <?php if($r->lokasi): ?> | <i class="bi bi-geo-alt me-1"></i><?php echo e($r->lokasi); ?> <?php endif; ?>
                        </small>
                    </li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    // Update kapasitas info
    document.getElementById('ruang_meeting_id').addEventListener('change', function() {
        const selected = this.options[this.selectedIndex];
        const kapasitas = selected.dataset.kapasitas;
        const info = document.getElementById('kapasitasInfo');
        
        if (kapasitas) {
            info.textContent = `Kapasitas maksimal: ${kapasitas} orang`;
            document.getElementById('jumlah_peserta').max = kapasitas;
        } else {
            info.textContent = '';
        }
        
        cekKetersediaan();
    });
    
    // Calculate waktu selesai
    function updateWaktuSelesai() {
        const waktuMulai = document.getElementById('waktu_mulai').value;
        const durasi = document.getElementById('durasi').value;
        const info = document.getElementById('waktuSelesaiInfo');
        
        if (waktuMulai && durasi) {
            const [jam, menit] = waktuMulai.split(':').map(Number);
            const totalMenit = jam * 60 + menit + parseInt(durasi);
            const jamSelesai = Math.floor(totalMenit / 60);
            const menitSelesai = totalMenit % 60;
            const waktuSelesai = `${String(jamSelesai).padStart(2, '0')}:${String(menitSelesai).padStart(2, '0')}`;
            info.textContent = `Selesai: ${waktuSelesai}`;
        } else {
            info.textContent = '';
        }
        
        cekKetersediaan();
    }
    
    document.getElementById('waktu_mulai').addEventListener('change', updateWaktuSelesai);
    document.getElementById('durasi').addEventListener('change', updateWaktuSelesai);
    document.getElementById('tanggal_meeting').addEventListener('change', cekKetersediaan);
    
    // Cek ketersediaan
    function cekKetersediaan() {
        const ruangId = document.getElementById('ruang_meeting_id').value;
        const tanggal = document.getElementById('tanggal_meeting').value;
        const waktuMulai = document.getElementById('waktu_mulai').value;
        const durasi = document.getElementById('durasi').value;
        const alertEl = document.getElementById('ketersediaanAlert');
        const btnSubmit = document.getElementById('btnSubmit');
        
        if (!ruangId || !tanggal || !waktuMulai || !durasi) {
            alertEl.classList.add('d-none');
            return;
        }
        
        fetch('<?php echo e(route("pemesanan-meeting.cek")); ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                ruang_meeting_id: ruangId,
                tanggal_meeting: tanggal,
                waktu_mulai: waktuMulai,
                durasi: durasi
            })
        })
        .then(response => response.json())
        .then(data => {
            alertEl.classList.remove('d-none', 'alert-success', 'alert-danger');
            
            if (data.tersedia) {
                alertEl.classList.add('alert-success');
                alertEl.innerHTML = '<i class="bi bi-check-circle-fill me-2"></i>Jadwal tersedia! Anda dapat mengajukan pemesanan.';
                btnSubmit.disabled = false;
            } else {
                alertEl.classList.add('alert-danger');
                alertEl.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-2"></i>Jadwal bentrok dengan pemesanan lain. Silakan pilih waktu lain.';
                btnSubmit.disabled = true;
            }
        })
        .catch(error => {
            console.error('Error:', error);
        });
    }
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/pemesanan-meeting/create.blade.php ENDPATH**/ ?>