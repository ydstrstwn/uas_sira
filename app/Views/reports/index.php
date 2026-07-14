<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Laporan Reservasi Ruangan<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Laporan Reservasi Ruangan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<!-- Filters Card -->
<div class="card" style="margin-bottom: 30px;">
    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-muted);">Filter Laporan</h3>
    
    <form action="<?= base_url('reports') ?>" method="GET">
        <div class="grid grid-4" style="gap: 16px; margin-bottom: 20px;">
            <div class="form-group">
                <label class="form-label" for="start_date">Tanggal Mulai</label>
                <input class="form-control" type="date" id="start_date" name="start_date" value="<?= esc($filters['start_date']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="end_date">Tanggal Selesai</label>
                <input class="form-control" type="date" id="end_date" name="end_date" value="<?= esc($filters['end_date']) ?>">
            </div>
            <div class="form-group">
                <label class="form-label" for="building_id">Gedung</label>
                <select class="form-control" id="building_id" name="building_id" style="appearance: auto; background-color: #0b0f19;">
                    <option value="">-- Semua Gedung --</option>
                    <?php foreach ($buildings as $bld): ?>
                        <option value="<?= $bld['id'] ?>" <?= $filters['building_id'] == $bld['id'] ? 'selected' : '' ?>><?= esc($bld['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="room_id">Ruangan</label>
                <select class="form-control" id="room_id" name="room_id" style="appearance: auto; background-color: #0b0f19;">
                    <option value="">-- Semua Ruangan --</option>
                    <?php foreach ($rooms as $rm): ?>
                        <option value="<?= $rm['id'] ?>" <?= $filters['room_id'] == $rm['id'] ? 'selected' : '' ?>><?= esc($rm['name']) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
        </div>

        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px;">
            <div style="display: inline-flex; gap: 8px;">
                <button type="submit" class="btn btn-primary">Filter Data</button>
                <a href="<?= base_url('reports') ?>" class="btn btn-secondary">Reset</a>
            </div>
            
            <?php if (!empty($reservations)): ?>
                <div style="display: inline-flex; gap: 8px;">
                    <!-- Export to PDF button -->
                    <a href="<?= base_url('reports/export/pdf?' . http_build_query($filters)) ?>" target="_blank" class="btn btn-danger">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        Cetak PDF
                    </a>
                    
                    <!-- Export to Excel (CSV) button -->
                    <a href="<?= base_url('reports/export/excel?' . http_build_query($filters)) ?>" class="btn btn-success">
                        <svg width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        Ekspor Excel
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Report Table Card -->
<div class="card">
    <h3 style="font-size: 16px; font-weight: 600; margin-bottom: 20px; color: var(--text-muted);">Hasil Laporan</h3>
    
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 50px;">No</th>
                    <th>Pemohon</th>
                    <th>Ruangan</th>
                    <th>Gedung</th>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Keperluan</th>
                    <th>Peserta</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($reservations)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data yang cocok dengan kriteria filter.</td>
                    </tr>
                <?php else: ?>
                    <?php $no = 1; foreach ($reservations as $res): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td>
                                <div style="font-weight: 600;"><?= esc($res['user_name']) ?></div>
                                <div style="font-size: 11px; color: var(--text-muted);"><?= esc($res['user_id_number']) ?></div>
                            </td>
                            <td style="font-weight: 600;"><?= esc($res['room_name']) ?></td>
                            <td><?= esc($res['building_name']) ?></td>
                            <td><?= date('d M Y', strtotime($res['date'])) ?></td>
                            <td><code><?= substr($res['time_start'], 0, 5) ?> - <?= substr($res['time_end'], 0, 5) ?></code></td>
                            <td><?= esc($res['purpose']) ?></td>
                            <td><?= esc($res['participants']) ?> Orang</td>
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
<?= $this->endSection() ?>
