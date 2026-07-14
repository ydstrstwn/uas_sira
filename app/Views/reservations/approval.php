<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Persetujuan Reservasi<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Persetujuan Reservasi<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div style="margin-bottom: 24px;">
        <h2 style="font-size: 18px; font-weight: 600; color: var(--text-muted);">Daftar Pengajuan Reservasi Tertunda (Pending)</h2>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Pemohon</th>
                    <th>Ruangan</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Keperluan / Acara</th>
                    <th>Peserta</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada pengajuan reservasi pending.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td>
                                <div style="font-weight: 600;"><?= esc($res['user_name']) ?></div>
                                <div style="font-size: 11px; color: var(--text-muted); text-transform: uppercase;"><?= esc($res['user_role']) ?> (<?= esc($res['user_id_number']) ?>)</div>
                            </td>
                            <td>
                                <div style="font-weight: 600;"><?= esc($res['room_name']) ?></div>
                                <div style="font-size: 12px; color: var(--text-muted);"><?= esc($res['building_name']) ?></div>
                            </td>
                            <td><?= date('d M Y', strtotime($res['date'])) ?></td>
                            <td><code><?= substr($res['time_start'], 0, 5) ?> - <?= substr($res['time_end'], 0, 5) ?></code></td>
                            <td><?= esc($res['purpose']) ?></td>
                            <td><?= esc($res['participants']) ?> Orang</td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <a href="<?= base_url('reservations/view/' . $res['id']) ?>" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;">Detail</a>
                                    
                                    <!-- Reject Action -->
                                    <form action="<?= base_url('reservations/reject/' . $res['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menolak pengajuan ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;">Tolak</button>
                                    </form>

                                    <!-- Approve Action -->
                                    <form action="<?= base_url('reservations/approve/' . $res['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin menyetujui pengajuan ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-primary" style="padding: 6px 10px; font-size: 12px;">Setujui</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
