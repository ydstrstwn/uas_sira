<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Dashboard<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Dashboard Utama<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Statistic Cards Grid -->
<div class="grid grid-3" style="margin-bottom: 30px;">
    
    <!-- Card 1: Total Ruangan -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(59, 130, 246, 0.1); color: var(--primary);">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Total Ruangan</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $total_rooms ?></h2>
        </div>
        <div style="position: absolute; right: -10px; bottom: -10px; opacity: 0.05; color: var(--primary);">
            <svg width="100" height="100" fill="currentColor" viewBox="0 0 24 24">
                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
            </svg>
        </div>
    </div>

    <!-- Card 2: Total Reservasi -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(139, 92, 246, 0.1); color: #8b5cf6;">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Total Reservasi</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $total_reservations ?></h2>
        </div>
        <div style="position: absolute; right: -10px; bottom: -10px; opacity: 0.05; color: #8b5cf6;">
            <svg width="100" height="100" fill="currentColor" viewBox="0 0 24 24">
                <path d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
            </svg>
        </div>
    </div>

    <!-- Card 3: Reservasi Hari Ini -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(16, 185, 129, 0.1); color: var(--success);">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Reservasi Hari Ini</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $reservations_today ?></h2>
        </div>
        <div style="position: absolute; right: -10px; bottom: -10px; opacity: 0.05; color: var(--success);">
            <svg width="100" height="100" fill="currentColor" viewBox="0 0 24 24">
                <path d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
            </svg>
        </div>
    </div>

</div>

<div class="grid grid-3" style="margin-bottom: 30px;">
    
    <!-- Card 4: Reservasi Pending -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(245, 158, 11, 0.1); color: var(--warning);">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Persetujuan Pending</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $reservations_pending ?></h2>
        </div>
    </div>

    <!-- Card 5: Reservasi Disetujui -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(59, 130, 246, 0.1); color: var(--primary);">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Reservasi Disetujui</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $reservations_approved ?></h2>
        </div>
    </div>

    <!-- Card 6: Ruangan Sedang Digunakan -->
    <div class="card stat-card" style="position: relative; overflow: hidden; display: flex; align-items: center; gap: 20px;">
        <div class="stat-icon" style="background-color: rgba(239, 68, 68, 0.1); color: var(--danger);">
            <svg width="24" height="24" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"></path>
            </svg>
        </div>
        <div>
            <span style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Ruangan Sedang Digunakan</span>
            <h2 style="font-size: 28px; font-weight: 700; color: var(--text-main); margin-top: 4px;"><?= $rooms_in_use ?></h2>
        </div>
    </div>

</div>

<!-- Monthly Reservation Chart Card -->
<div class="card" style="margin-bottom: 30px;">
    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-muted);">Grafik Reservasi Bulanan (Tahun <?= date('Y') ?>)</h3>
    <div style="position: relative; height: 320px; width: 100%;">
        <canvas id="reservationsChart"></canvas>
    </div>
</div>

<div class="grid grid-3">
    
    <!-- Left Section: Recent Bookings (col-span 2) -->
    <div class="card" style="grid-column: span 2;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="font-size: 16px; font-weight: 600; color: var(--text-muted);">Reservasi Terbaru</h3>
            <a href="<?= base_url('reservations') ?>" style="font-size: 13px; color: var(--primary); text-decoration: none; font-weight: 600;">Lihat Semua &rarr;</a>
        </div>
        
        <div class="table-responsive">
            <table class="table">
                <thead>
                    <tr>
                        <th>Ruangan</th>
                        <th>Tanggal & Waktu</th>
                        <th>Pemohon</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recent_reservations)): ?>
                        <tr>
                            <td colspan="4" style="text-align: center; color: var(--text-muted); padding: 24px 0;">Belum ada data reservasi.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($recent_reservations as $res): ?>
                            <tr>
                                <td>
                                    <span style="font-weight: 600;"><?= esc($res['room_name']) ?></span>
                                    <div style="font-size: 11px; color: var(--text-muted);"><?= esc($res['building_name']) ?></div>
                                </td>
                                <td>
                                    <div><?= date('d M Y', strtotime($res['date'])) ?></div>
                                    <div style="font-size: 12px; color: var(--text-muted);"><code><?= substr($res['time_start'], 0, 5) ?> - <?= substr($res['time_end'], 0, 5) ?></code></div>
                                </td>
                                <td><?= esc($res['user_name']) ?></td>
                                <td>
                                    <span class="badge badge-<?= $res['status'] ?>"><?= esc($res['status']) ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Right Section: Logs / Activity (col-span 1) -->
    <div class="card">
        <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-muted);">Aktivitas Terbaru</h3>
        
        <div style="display: flex; flex-direction: column; gap: 16px;">
            <?php if (empty($recent_logs)): ?>
                <div style="text-align: center; color: var(--text-muted); padding: 24px 0; font-size: 14px;">Belum ada aktivitas tercatat.</div>
            <?php else: ?>
                <?php foreach ($recent_logs as $log): ?>
                    <div style="display: flex; flex-direction: column; border-left: 2px solid var(--primary); padding-left: 12px; font-size: 13px;">
                        <div style="display: flex; justify-content: space-between;">
                            <span style="font-weight: 600; color: var(--text-main);"><?= esc($log['action']) ?></span>
                            <span style="font-size: 10px; color: var(--text-muted);"><?= date('H:i', strtotime($log['created_at'])) ?></span>
                        </div>
                        <p style="color: var(--text-muted); margin-top: 2px; font-size: 12px;"><?= esc($log['description']) ?></p>
                        <span style="font-size: 10px; color: var(--primary); margin-top: 2px; text-transform: uppercase;">Oleh: <?= esc($log['user_name'] ?: 'System') ?></span>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    .stat-card {
        transition: all 0.3s ease;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 10px 25px rgba(59, 130, 246, 0.1);
        border-color: rgba(59, 130, 246, 0.2);
    }
    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<!-- Chart.js via CDN -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('reservationsChart').getContext('2d');
        
        // Get PHP chart data
        const chartData = <?= json_encode($monthly_chart_data) ?>;

        const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        const myChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: months,
                datasets: [{
                    label: 'Jumlah Reservasi',
                    data: chartData,
                    borderColor: '#3b82f6',
                    backgroundColor: 'rgba(59, 130, 246, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.3,
                    pointBackgroundColor: '#3b82f6',
                    pointBorderColor: '#fff',
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)'
                        },
                        ticks: {
                            color: '#94a3b8',
                            precision: 0
                        },
                        beginAtZero: true
                    }
                }
            }
        });
    });
</script>
<?= $this->endSection() ?>
