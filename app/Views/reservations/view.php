<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Detail Reservasi #<?= $reservation['id'] ?><?= $this->endSection() ?>

<?= $this->section('page_title') ?>Detail Reservasi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div style="max-width: 800px; margin: 0 auto; display: flex; flex-direction: column; gap: 24px;">
    
    <!-- Navigation Back -->
    <div>
        <a href="<?= base_url('reservations') ?>" class="btn btn-secondary" style="padding: 8px 14px;">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
            </svg>
            Kembali ke Daftar
        </a>
    </div>

    <!-- Main Detail Card -->
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid var(--card-border); padding-bottom: 20px; margin-bottom: 20px; flex-wrap: wrap; gap: 12px;">
            <div>
                <h3 style="font-size: 20px; font-weight: 700; color: var(--text-main);"><?= esc($reservation['purpose']) ?></h3>
                <p style="color: var(--text-muted); font-size: 14px; margin-top: 4px;">ID Reservasi: <code>#<?= $reservation['id'] ?></code></p>
            </div>
            <div>
                <span class="badge badge-<?= $reservation['status'] ?>" style="font-size: 12px; padding: 6px 12px;">
                    <?= strtoupper($reservation['status']) ?>
                </span>
            </div>
        </div>

        <div class="grid grid-2" style="gap: 32px;">
            <!-- Left Column: Booking details -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px;">Informasi Waktu & Ruangan</h4>
                
                <div>
                    <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Ruangan</label>
                    <span style="font-size: 16px; font-weight: 600; color: var(--text-main);"><?= esc($reservation['room_name']) ?> (<?= esc($reservation['room_code']) ?>)</span>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Lokasi</label>
                    <span style="font-size: 15px; color: var(--text-main);"><?= esc($reservation['building_name']) ?>, Lantai <?= $reservation['room_floor'] ?> (<?= esc($reservation['building_location']) ?>)</span>
                </div>

                <div class="grid grid-2" style="gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Tanggal</label>
                        <span style="font-size: 15px; font-weight: 500; color: var(--text-main);"><?= date('l, d M Y', strtotime($reservation['date'])) ?></span>
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Jam Kegiatan</label>
                        <span style="font-size: 15px; font-weight: 500; color: var(--text-main);"><code><?= substr($reservation['time_start'], 0, 5) ?> - <?= substr($reservation['time_end'], 0, 5) ?></code></span>
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Estimasi Jumlah Peserta</label>
                    <span style="font-size: 15px; color: var(--text-main);"><?= esc($reservation['participants'] ?: 0) ?> Orang (Kapasitas Maksimal: <?= esc($reservation['room_capacity']) ?>)</span>
                </div>
            </div>

            <!-- Right Column: User & Action details -->
            <div style="display: flex; flex-direction: column; gap: 20px;">
                <h4 style="font-size: 14px; font-weight: 600; text-transform: uppercase; color: var(--primary); letter-spacing: 0.5px;">Pemohon & Status Kegiatan</h4>

                <div>
                    <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Nama Pemohon</label>
                    <span style="font-size: 15px; font-weight: 600; color: var(--text-main);"><?= esc($reservation['user_name']) ?></span>
                </div>

                <div class="grid grid-2" style="gap: 16px;">
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Email</label>
                        <span style="font-size: 14px; color: var(--text-main);"><?= esc($reservation['user_email']) ?></span>
                    </div>
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">NIM / NIDN</label>
                        <span style="font-size: 14px; color: var(--text-main);"><code><?= esc($reservation['user_id_number']) ?></code></span>
                    </div>
                </div>

                <div>
                    <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Catatan Pengajuan</label>
                    <div style="background-color: rgba(255,255,255,0.02); border: 1px solid var(--card-border); padding: 12px; border-radius: 8px; font-size: 14px; color: var(--text-muted); min-height: 60px;">
                        <?= nl2br(esc($reservation['notes'] ?: 'Tidak ada catatan tambahan.')) ?>
                    </div>
                </div>

                <?php if ($reservation['checked_in']): ?>
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Waktu Check In</label>
                        <span style="font-size: 14px; color: var(--success); font-weight: 500;">✓ Checked in at <?= date('d M Y, H:i', strtotime($reservation['checked_in_at'])) ?></span>
                    </div>
                <?php endif; ?>

                <?php if ($reservation['checked_out']): ?>
                    <div>
                        <label style="display: block; font-size: 11px; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px;">Waktu Check Out</label>
                        <span style="font-size: 14px; color: #a78bfa; font-weight: 500;">✓ Checked out at <?= date('d M Y, H:i', strtotime($reservation['checked_out_at'])) ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Detail Actions Footer -->
        <div style="border-top: 1px solid var(--card-border); padding-top: 20px; margin-top: 30px; display: flex; justify-content: flex-end; gap: 12px;">
            <!-- Cancel Action -->
            <?php if (in_array($reservation['status'], ['pending', 'approved']) && (in_array(session()->get('role'), ['admin', 'staff']) || $reservation['user_id'] == session()->get('id'))): ?>
                <a href="<?= base_url('reservations/cancel/' . $reservation['id']) ?>" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin ingin membatalkan booking ini?')">Batalkan Booking</a>
            <?php endif; ?>

            <!-- Check In Action (For creator/admin/staff on today's date) -->
            <?php if ($reservation['status'] === 'approved' && $reservation['date'] === date('Y-m-d') && (in_array(session()->get('role'), ['admin', 'staff']) || $reservation['user_id'] == session()->get('id'))): ?>
                <form action="<?= base_url('reservations/checkin/' . $reservation['id']) ?>" method="POST" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary">Check In</button>
                </form>
            <?php endif; ?>

            <!-- Check Out Action -->
            <?php if ($reservation['status'] === 'checkedin' && (in_array(session()->get('role'), ['admin', 'staff']) || $reservation['user_id'] == session()->get('id'))): ?>
                <form action="<?= base_url('reservations/checkout/' . $reservation['id']) ?>" method="POST" style="display:inline;">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-success">Check Out</button>
                </form>
            <?php endif; ?>

            <!-- Approval actions (staff and admin only) -->
            <?php if ($reservation['status'] === 'pending' && in_array(session()->get('role'), ['admin', 'staff'])): ?>
                <form action="<?= base_url('reservations/reject/' . $reservation['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin MENOLAK reservasi ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-danger">Tolak</button>
                </form>
                <form action="<?= base_url('reservations/approve/' . $reservation['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin MENYETUJUI reservasi ini?')">
                    <?= csrf_field() ?>
                    <button type="submit" class="btn btn-primary">Setujui</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
