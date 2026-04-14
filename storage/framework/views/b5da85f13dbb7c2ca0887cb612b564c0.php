<?php $__env->startSection('title', 'Dashboard - E-Office'); ?>

<?php $__env->startSection('content'); ?>
<div class="page-header d-flex justify-content-between align-items-center">
    <div>
        <h1 class="page-title">Dashboard</h1>
        <p class="text-muted mb-0">Selamat datang, <?php echo e(auth()->user()->name); ?>!</p>
    </div>
    <div>
        <span class="text-muted"><?php echo e(now()->format('l, d F Y')); ?></span>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <div class="card stat-card">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="stat-label mb-1">Total Surat</p>
                        <h2 class="stat-number mb-0"><?php echo e($totalSurat); ?></h2>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="bi bi-folder-fill text-secondary" style="font-size: 1.5rem; color: var(--emas) !important;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card stat-card masuk">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="stat-label mb-1">Surat Masuk</p>
                        <h2 class="stat-number mb-0"><?php echo e($suratMasuk); ?></h2>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="bi bi-inbox-fill" style="font-size: 1.5rem; color: #10B981;"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="col-md-4">
        <div class="card stat-card keluar">
            <div class="card-body">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <p class="stat-label mb-1">Surat Keluar</p>
                        <h2 class="stat-number mb-0"><?php echo e($suratKeluar); ?></h2>
                    </div>
                    <div class="bg-light rounded-circle p-3">
                        <i class="bi bi-send-fill" style="font-size: 1.5rem; color: var(--merah);"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart -->
<div class="card">
    <div class="card-header bg-white border-bottom">
        <h5 class="card-title mb-0">
            <i class="bi bi-bar-chart-fill me-2" style="color: var(--emas);"></i>
            Grafik Surat Tahun <?php echo e(date('Y')); ?>

        </h5>
    </div>
    <div class="card-body">
        <canvas id="suratChart" height="100"></canvas>
    </div>
</div>

<div class="row g-4 mt-2">
    <div class="col-xl-8">
        <div class="card h-100">
            <div class="card-header bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <h5 class="card-title mb-1">
                        <i class="bi bi-calendar3 me-2" style="color: var(--merah);"></i>
                        Kalender Pemesanan Ruangan
                    </h5>
                    <p class="text-muted mb-0 small">Menampilkan booking meeting yang sudah masuk dan diperbarui otomatis setiap 60 detik.</p>
                </div>
                <div class="d-flex flex-wrap gap-2 small">
                    <span class="calendar-legend"><span class="calendar-legend-dot approved"></span>Disetujui</span>
                    <span class="calendar-legend"><span class="calendar-legend-dot pending"></span>Pending</span>
                </div>
            </div>
            <div class="card-body">
                <div id="bookingCalendar"></div>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card h-100 calendar-detail-card">
            <div class="card-header bg-white border-bottom">
                <h5 class="card-title mb-1">
                    <i class="bi bi-door-open-fill me-2" style="color: var(--emas);"></i>
                    Detail Booking
                </h5>
                <p class="text-muted mb-0 small">Klik event di kalender untuk melihat ringkasan pemesanan ruangan.</p>
            </div>
            <div class="card-body" id="calendarBookingDetail">
                <div class="calendar-empty-state">
                    <i class="bi bi-calendar-week"></i>
                    <p class="mb-0">Belum ada booking yang dipilih.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Quick Actions -->
<div class="row g-4 mt-2">
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center py-4">
                <i class="bi bi-cloud-upload-fill mb-3" style="font-size: 3rem; color: var(--merah);"></i>
                <h5>Upload Arsip Baru</h5>
                <p class="text-muted">Tambahkan dokumen baru ke sistem arsip</p>
                <a href="<?php echo e(route('arsip.create')); ?>" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Upload Sekarang
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-body text-center py-4">
                <i class="bi bi-search mb-3" style="font-size: 3rem; color: var(--biru);"></i>
                <h5>Cari Dokumen</h5>
                <p class="text-muted">Temukan dokumen yang Anda butuhkan</p>
                <a href="<?php echo e(route('arsip.index')); ?>" class="btn btn-outline-secondary">
                    <i class="bi bi-folder-symlink me-2"></i>Lihat Semua Arsip
                </a>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('chartjs'); ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css">
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/locales-all.global.min.js"></script>
<?php $__env->stopPush(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('suratChart');

        if (!canvas || typeof Chart === 'undefined') {
            return;
        }

        const ctx = canvas.getContext('2d');
        const dataBulanan = <?php echo json_encode($dataBulanan, 15, 512) ?>;

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dataBulanan.map(d => d.bulan),
                datasets: [
                    {
                        label: 'Surat Masuk',
                        data: dataBulanan.map(d => d.masuk),
                        backgroundColor: '#10B981',
                        borderRadius: 4,
                    },
                    {
                        label: 'Surat Keluar',
                        data: dataBulanan.map(d => d.keluar),
                        backgroundColor: '#6F0202',
                        borderRadius: 4,
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            stepSize: 1
                        }
                    }
                }
            }
        });

        const calendarElement = document.getElementById('bookingCalendar');
        const bookingDetailElement = document.getElementById('calendarBookingDetail');

        if (calendarElement && typeof FullCalendar !== 'undefined') {
            const renderBookingDetail = function (event) {
                const statusMap = {
                    disetujui: {
                        label: 'Disetujui',
                        className: 'success'
                    },
                    pending: {
                        label: 'Pending',
                        className: 'warning'
                    },
                };

                const statusInfo = statusMap[event.extendedProps.status] || {
                    label: event.extendedProps.status || 'Tidak diketahui',
                    className: 'secondary'
                };

                bookingDetailElement.innerHTML = `
                    <div class="booking-detail-stack">
                        <span class="badge text-bg-${statusInfo.className} align-self-start">${statusInfo.label}</span>
                        <div>
                            <div class="booking-detail-label">Ruang Meeting</div>
                            <div class="booking-detail-value">${event.title}</div>
                        </div>
                        <div>
                            <div class="booking-detail-label">Waktu</div>
                            <div class="booking-detail-value">${event.extendedProps.waktu}</div>
                            <div class="small text-muted">${event.start.toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' })}</div>
                        </div>
                        <div>
                            <div class="booking-detail-label">Pemesan</div>
                            <div class="booking-detail-value">${event.extendedProps.pemesan}</div>
                            <div class="small text-muted">${event.extendedProps.divisi}</div>
                        </div>
                        <div>
                            <div class="booking-detail-label">Agenda</div>
                            <div class="booking-detail-value">${event.extendedProps.agenda}</div>
                        </div>
                        <div>
                            <div class="booking-detail-label">Peserta</div>
                            <div class="booking-detail-value">${event.extendedProps.jumlah_peserta} orang</div>
                        </div>
                        <a href="${event.url}" class="btn btn-outline-secondary btn-sm align-self-start">
                            <i class="bi bi-box-arrow-up-right me-2"></i>Lihat Detail Pemesanan
                        </a>
                    </div>
                `;
            };

            const calendar = new FullCalendar.Calendar(calendarElement, {
                locale: 'id',
                initialView: window.innerWidth < 768 ? 'listWeek' : 'dayGridMonth',
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'dayGridMonth,timeGridWeek,listWeek'
                },
                buttonText: {
                    today: 'Hari ini',
                    month: 'Bulan',
                    week: 'Minggu',
                    list: 'Agenda'
                },
                height: 'auto',
                navLinks: true,
                dayMaxEvents: 3,
                nowIndicator: true,
                displayEventTime: true,
                eventTimeFormat: {
                    hour: '2-digit',
                    minute: '2-digit',
                    hour12: false
                },
                events: {
                    url: '<?php echo e(route('dashboard.calendar-events')); ?>',
                    failure: function () {
                        bookingDetailElement.innerHTML = `
                            <div class="calendar-empty-state text-danger">
                                <i class="bi bi-exclamation-circle"></i>
                                <p class="mb-0">Data kalender gagal dimuat.</p>
                            </div>
                        `;
                    }
                },
                loading: function (isLoading) {
                    calendarElement.classList.toggle('calendar-loading', isLoading);
                },
                eventClick: function (info) {
                    info.jsEvent.preventDefault();
                    renderBookingDetail(info.event);
                },
                eventDidMount: function (info) {
                    info.el.setAttribute(
                        'title',
                        `${info.event.title} | ${info.event.extendedProps.pemesan} | ${info.event.extendedProps.waktu}`
                    );
                },
                eventsSet: function (events) {
                    if (events.length > 0) {
                        renderBookingDetail(events[0]);
                        return;
                    }

                    bookingDetailElement.innerHTML = `
                        <div class="calendar-empty-state">
                            <i class="bi bi-calendar-x"></i>
                            <p class="mb-0">Belum ada booking meeting pada rentang tanggal ini.</p>
                        </div>
                    `;
                }
            });

            calendar.render();
            window.setInterval(function () {
                calendar.refetchEvents();
            }, 60000);
        }
    });
</script>
<style>
    #bookingCalendar {
        min-height: 640px;
    }

    .calendar-legend {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.35rem 0.7rem;
        background: #f8f5ef;
        border-radius: 999px;
        color: var(--text-muted);
    }

    .calendar-legend-dot {
        width: 0.75rem;
        height: 0.75rem;
        border-radius: 999px;
        display: inline-block;
    }

    .calendar-legend-dot.approved {
        background: var(--merah);
    }

    .calendar-legend-dot.pending {
        background: var(--emas);
    }

    .calendar-detail-card {
        overflow: hidden;
    }

    .calendar-empty-state {
        min-height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        gap: 0.85rem;
        color: var(--text-muted);
        padding: 3rem 1rem;
    }

    .calendar-empty-state i {
        font-size: 2rem;
        color: var(--emas);
    }

    .booking-detail-stack {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }

    .booking-detail-label {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.08em;
        color: var(--text-muted);
        margin-bottom: 0.25rem;
    }

    .booking-detail-value {
        font-size: 1rem;
        font-weight: 600;
        color: var(--text-dark);
    }

    .calendar-loading {
        opacity: 0.55;
        transition: opacity 0.2s ease;
    }

    .fc .fc-toolbar-title {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1.1rem;
        color: var(--text-dark);
    }

    .fc .fc-button-primary {
        background-color: var(--merah);
        border-color: var(--merah);
    }

    .fc .fc-button-primary:hover,
    .fc .fc-button-primary:focus,
    .fc .fc-button-primary:not(:disabled).fc-button-active {
        background-color: #550101;
        border-color: #550101;
    }

    .fc .fc-daygrid-event,
    .fc .fc-timegrid-event {
        border-radius: 0.6rem;
        padding: 0.15rem 0.35rem;
    }

    .fc .fc-list-event:hover td {
        background: #faf6ef;
    }

    @media (max-width: 767.98px) {
        #bookingCalendar {
            min-height: 520px;
        }
    }
</style>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Dios\Dios\Arsip\resources\views/dashboard/index.blade.php ENDPATH**/ ?>