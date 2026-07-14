<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Jadwal & Reservasi Ruangan<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Jadwal & Reservasi Ruangan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="display: flex; gap: 24px; flex-direction: column;">

    <!-- Tab Controls -->
    <div style="display: flex; gap: 12px; border-bottom: 1px solid var(--card-border); padding-bottom: 12px;">
        <button class="tab-btn active" onclick="switchTab('calendar-tab', this)">Kalender Jadwal</button>
        <button class="tab-btn" onclick="switchTab('booking-tab', this)">Formulir Booking</button>
        <button class="tab-btn" onclick="switchTab('history-tab', this)">Riwayat Reservasi Anda</button>
    </div>

    <!-- Calendar Tab -->
    <div id="calendar-tab" class="tab-content active">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
                <h3 style="font-size: 16px; font-weight: 600;">Kalender Penggunaan Ruangan</h3>
                <div style="display: flex; gap: 16px; font-size: 13px;">
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--warning); display: inline-block;"></span>
                        <span>Pending</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--danger); display: inline-block;"></span>
                        <span>Disetujui / Digunakan</span>
                    </div>
                    <div style="display: flex; align-items: center; gap: 6px;">
                        <span style="width: 12px; height: 12px; border-radius: 50%; background-color: var(--success); display: inline-block;"></span>
                        <span>Selesai (Completed)</span>
                    </div>
                </div>
            </div>
            <!-- FullCalendar Area -->
            <div id="calendar" style="min-height: 500px;"></div>
        </div>
    </div>

    <!-- Booking Form Tab -->
    <div id="booking-tab" class="tab-content">
        <div class="card" style="max-width: 820px; margin: 0 auto;">

            <!-- Form Header -->
            <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 28px; padding-bottom: 18px; border-bottom: 1px solid var(--card-border);">
                <div style="width: 44px; height: 44px; background: rgba(59,130,246,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" fill="none" viewBox="0 0 24 24" stroke="var(--primary)" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <h3 style="font-size: 17px; font-weight: 700; margin: 0 0 3px; color: var(--text-main);">Formulir Pengajuan Reservasi</h3>
                    <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Kolom bertanda <span style="color:var(--danger); font-weight:700;">*</span> wajib diisi</p>
                </div>
            </div>

            <form action="<?= base_url('reservations/store') ?>" method="POST">
                <?= csrf_field() ?>

                <!-- 1. Pilih Ruangan -->
                <div style="margin-bottom: 24px;">
                    <label for="room_id" style="display:block; margin-bottom:8px; font-size:13px; font-weight:600; color:var(--text-main);">
                        Pilih Ruangan <span style="color:var(--danger);">*</span>
                    </label>
                    <select class="form-control" id="room_id" name="room_id" required
                            style="width:100%; appearance:auto; background-color:var(--bg-card);"
                            onchange="updateRoomInfo(this)">
                        <option value="">-- Pilih Ruangan --</option>
                        <?php foreach ($rooms as $room): ?>
                            <option value="<?= $room['id'] ?>"
                                    data-capacity="<?= $room['capacity'] ?>"
                                    data-building="<?= esc($room['building_name']) ?>"
                                    data-floor="<?= $room['floor'] ?>"
                                    data-name="<?= esc($room['name']) ?>">
                                <?= esc($room['name']) ?> (<?= esc($room['code']) ?>) — <?= esc($room['building_name']) ?>, Lantai <?= $room['floor'] ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <!-- Room info badge shown after selection -->
                    <div id="room-info" style="display:none; margin-top:10px; padding:10px 14px; background:rgba(59,130,246,0.07); border:1px solid rgba(59,130,246,0.2); border-radius:8px; font-size:13px; color:var(--text-muted);">
                        🏢 <strong id="room-info-text" style="color:var(--text-main);"></strong>
                        &nbsp;—&nbsp; Kapasitas: <strong id="room-info-cap" style="color:var(--primary);"></strong> orang
                    </div>
                </div>

                <!-- 2. Jadwal -->
                <div style="margin-bottom: 24px;">
                    <p style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; margin:0 0 14px; padding-bottom:8px; border-bottom:1px solid var(--card-border);">
                        Jadwal Kegiatan
                    </p>
                    <div style="display:grid; grid-template-columns:2fr 1fr 1fr; gap:16px;">
                        <div>
                            <label for="date" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                                Tanggal <span style="color:var(--danger);">*</span>
                            </label>
                            <input class="form-control" type="date" id="date" name="date" required
                                   min="<?= date('Y-m-d') ?>" style="width:100%;">
                        </div>
                        <div>
                            <label for="time_start" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                                Jam Mulai <span style="color:var(--danger);">*</span>
                            </label>
                            <input class="form-control" type="time" id="time_start" name="time_start" required style="width:100%;">
                        </div>
                        <div>
                            <label for="time_end" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                                Jam Selesai <span style="color:var(--danger);">*</span>
                            </label>
                            <input class="form-control" type="time" id="time_end" name="time_end" required style="width:100%;">
                        </div>
                    </div>
                </div>

                <!-- 3. Detail Kegiatan -->
                <div style="margin-bottom: 24px;">
                    <p style="font-size:11px; font-weight:700; color:var(--text-muted); text-transform:uppercase; letter-spacing:1px; margin:0 0 14px; padding-bottom:8px; border-bottom:1px solid var(--card-border);">
                        Detail Kegiatan
                    </p>
                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:16px;">
                        <div>
                            <label for="purpose" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                                Keperluan / Nama Acara <span style="color:var(--danger);">*</span>
                            </label>
                            <input class="form-control" type="text" id="purpose" name="purpose" required
                                   placeholder="Contoh: Rapat Koordinasi Himpunan" style="width:100%;">
                        </div>
                        <div>
                            <label for="participants" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                                Estimasi Jumlah Peserta <span style="color:var(--danger);">*</span>
                            </label>
                            <input class="form-control" type="number" id="participants" name="participants" required
                                   min="1" placeholder="Jumlah orang" style="width:100%;">
                        </div>
                    </div>
                    <div>
                        <label for="notes" style="display:block; margin-bottom:7px; font-size:13px; font-weight:600; color:var(--text-main);">
                            Catatan Tambahan
                            <span style="color:var(--text-muted); font-weight:400;">(opsional)</span>
                        </label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                                  placeholder="Detail kebutuhan ruangan (tata letak meja, peralatan tambahan, dll)..."
                                  style="width:100%; resize:vertical;"></textarea>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div style="display:flex; justify-content:flex-end; align-items:center; gap:12px; padding-top:18px; border-top:1px solid var(--card-border);">
                    <button type="reset" class="btn btn-secondary"
                            onclick="document.getElementById('room-info').style.display='none'">
                        Reset Form
                    </button>
                    <button type="submit" class="btn btn-primary"
                            style="padding:10px 28px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:8px;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                        </svg>
                        Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- History Tab -->
    <div id="history-tab" class="tab-content">
        <div class="card">
            <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-muted);">Daftar Reservasi Anda</h3>

            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Ruangan</th>
                            <th>Tanggal</th>
                            <th>Waktu</th>
                            <th>Acara</th>
                            <th>Peserta</th>
                            <th>Status</th>
                            <th style="text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($reservations)): ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data reservasi.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($reservations as $res): ?>
                                <tr>
                                    <td>
                                        <div style="font-weight: 600;"><?= esc($res['room_name']) ?></div>
                                        <div style="font-size: 12px; color: var(--text-muted);"><?= esc($res['building_name']) ?></div>
                                    </td>
                                    <td><?= date('d M Y', strtotime($res['date'])) ?></td>
                                    <td><code><?= substr($res['time_start'], 0, 5) ?> - <?= substr($res['time_end'], 0, 5) ?></code></td>
                                    <td><?= esc($res['purpose']) ?></td>
                                    <td><?= esc($res['participants']) ?> Orang</td>
                                    <td>
                                        <span class="badge badge-<?= $res['status'] ?>"><?= esc($res['status']) ?></span>
                                    </td>
                                    <td style="text-align: right;">
                                        <div style="display: inline-flex; gap: 8px;">
                                            <a href="<?= base_url('reservations/view/' . $res['id']) ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;">Detail</a>

                                            <!-- Check In: pemilik atau admin/staff, pada hari reservasi -->
                                            <?php if ($res['status'] === 'approved' && $res['date'] === date('Y-m-d') && ($res['user_id'] == session()->get('id') || in_array(session()->get('role'), ['admin', 'staff']))): ?>
                                                <form action="<?= base_url('reservations/checkin/' . $res['id']) ?>" method="POST" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-primary" style="padding: 6px 10px; font-size: 12px;">Check In</button>
                                                </form>
                                            <?php endif; ?>

                                            <!-- Check Out: pemilik atau admin/staff -->
                                            <?php if ($res['status'] === 'checkedin' && ($res['user_id'] == session()->get('id') || in_array(session()->get('role'), ['admin', 'staff']))): ?>
                                                <form action="<?= base_url('reservations/checkout/' . $res['id']) ?>" method="POST" style="display:inline;">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-success" style="padding: 6px 10px; font-size: 12px;">Check Out</button>
                                                </form>
                                            <?php endif; ?>

                                            <!-- Cancel -->
                                            <?php if (in_array($res['status'], ['pending', 'approved'])): ?>
                                                <a href="<?= base_url('reservations/cancel/' . $res['id']) ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">Batal</a>
                                            <?php endif; ?>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
<style>
    .tab-btn {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 15px;
        font-weight: 600;
        cursor: pointer;
        padding: 8px 18px;
        border-radius: 8px;
        transition: all 0.2s ease;
    }
    .tab-btn:hover {
        color: var(--text-main);
        background-color: rgba(255,255,255,0.03);
    }
    .tab-btn.active {
        color: var(--primary);
        background-color: rgba(59, 130, 246, 0.1);
    }
    .tab-content {
        display: none;
    }
    .tab-content.active {
        display: block;
        animation: fadeIn 0.35s ease;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(8px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* FullCalendar Dark Theme */
    .fc {
        --fc-border-color: rgba(255, 255, 255, 0.08);
        --fc-button-text-color: #fff;
        --fc-button-bg-color: rgba(255,255,255,0.05);
        --fc-button-border-color: rgba(255,255,255,0.1);
        --fc-button-hover-bg-color: rgba(255,255,255,0.1);
        --fc-button-hover-border-color: rgba(255,255,255,0.15);
        --fc-button-active-bg-color: var(--primary);
        --fc-button-active-border-color: var(--primary);
        --fc-today-bg-color: rgba(59, 130, 246, 0.05);
        color: var(--text-main);
    }
    .fc-theme-standard th {
        background-color: rgba(255,255,255,0.02);
        padding: 10px 0;
        text-transform: uppercase;
        font-size: 12px;
        letter-spacing: 0.5px;
        color: var(--text-muted);
    }
    .fc-daygrid-day-number {
        color: var(--text-main);
        padding: 8px !important;
        font-size: 14px;
    }
    .fc-event {
        cursor: pointer;
        padding: 2px 4px;
        border-radius: 4px;
        border: none !important;
        font-weight: 500;
        font-size: 11px;
    }
    .fc-event-title { font-weight: 600; }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/locales/id.js"></script>

<script>
    // Tab switching
    function switchTab(tabId, btn) {
        document.querySelectorAll('.tab-content').forEach(c => c.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById(tabId).classList.add('active');
        btn.classList.add('active');
        if (tabId === 'calendar-tab' && calendar) calendar.updateSize();
    }

    // Room info badge on select
    function updateRoomInfo(sel) {
        const opt = sel.options[sel.selectedIndex];
        const infoBox = document.getElementById('room-info');
        if (sel.value === '') {
            infoBox.style.display = 'none';
            return;
        }
        document.getElementById('room-info-text').textContent =
            opt.dataset.name + ' — ' + opt.dataset.building + ', Lantai ' + opt.dataset.floor;
        document.getElementById('room-info-cap').textContent = opt.dataset.capacity;
        infoBox.style.display = 'block';
    }

    // FullCalendar
    let calendar;
    document.addEventListener('DOMContentLoaded', function () {
        const calendarEl = document.getElementById('calendar');
        const rawReservations = <?= json_encode($reservations) ?>;

        const events = rawReservations
            .filter(res => ['pending', 'approved', 'checkedin', 'completed'].includes(res.status))
            .map(res => {
                let color = 'var(--warning)';
                if (res.status === 'approved' || res.status === 'checkedin') color = 'var(--danger)';
                else if (res.status === 'completed') color = 'var(--success)';
                return {
                    id: res.id,
                    title: res.room_name + ': ' + res.purpose,
                    start: res.date + 'T' + res.time_start,
                    end:   res.date + 'T' + res.time_end,
                    backgroundColor: color,
                    textColor: '#fff',
                    extendedProps: {
                        room: res.room_name, purpose: res.purpose,
                        user: res.user_name, status: res.status,
                        time: res.time_start.substring(0, 5) + ' - ' + res.time_end.substring(0, 5)
                    }
                };
            });

        calendar = new FullCalendar.Calendar(calendarEl, {
            locale: 'id',
            initialView: 'dayGridMonth',
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay'
            },
            events: events,
            eventClick: function (info) {
                const p = info.event.extendedProps;
                alert(`Reservasi Ruangan:\n\nRuangan: ${p.room}\nKeperluan: ${p.purpose}\nPemohon: ${p.user}\nWaktu: ${p.time}\nStatus: ${p.status.toUpperCase()}`);
            }
        });
        calendar.render();
    });
</script>
<?= $this->endSection() ?>
