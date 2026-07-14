<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Manajemen Ruangan<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Ruangan<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="font-size: 18px; font-weight: 600; color: var(--text-muted);">Daftar Ruangan</h2>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Ruangan
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 100px;">Foto</th>
                    <th>Kode</th>
                    <th>Nama Ruangan</th>
                    <th>Gedung</th>
                    <th>Lantai</th>
                    <th>Kapasitas</th>
                    <th>Fasilitas</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($rooms)): ?>
                    <tr>
                        <td colspan="9" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data ruangan.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($rooms as $room): ?>
                        <tr>
                            <td>
                                <?php if (!empty($room['photo'])): ?>
                                    <img src="<?= base_url($room['photo']) ?>" alt="Foto Ruangan" style="width: 60px; height: 45px; object-fit: cover; border-radius: 8px; border: 1px solid var(--card-border);">
                                <?php else: ?>
                                    <!-- Inline SVG room placeholder with a cool design -->
                                    <div style="width: 60px; height: 45px; border-radius: 8px; background: linear-gradient(135deg, #1e293b 0%, #0f172a 100%); display: flex; align-items: center; justify-content: center; border: 1px solid var(--card-border);">
                                        <svg width="20" height="20" fill="none" stroke="var(--text-muted)" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                            </td>
                            <td><code><?= esc($room['code']) ?></code></td>
                            <td style="font-weight: 600;"><?= esc($room['name']) ?></td>
                            <td><?= esc($room['building_name']) ?></td>
                            <td>Lantai <?= esc($room['floor']) ?></td>
                            <td><?= esc($room['capacity']) ?> Orang</td>
                            <td>
                                <div style="display: flex; flex-wrap: wrap; gap: 4px; max-width: 250px;">
                                    <?php if (empty($room['facilities'])): ?>
                                        <span style="color: var(--text-muted); font-size: 12px;">-</span>
                                    <?php else: ?>
                                        <?php foreach ($room['facilities'] as $fac): ?>
                                            <span class="badge" style="background-color: rgba(255,255,255,0.05); color: var(--text-muted); font-size: 10px; padding: 2px 6px;">
                                                <?= esc($fac['name']) ?>
                                            </span>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                            <td>
                                <?php if ($room['status'] == 'active'): ?>
                                    <span class="badge badge-approved">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-rejected">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <!-- Edit Button -->
                                    <button class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick='openEditModal(<?= json_encode($room) ?>)'>
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="<?= base_url('admin/rooms/delete/' . $room['id']) ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin menghapus ruangan ini?')">
                                        Hapus
                                    </a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create -->
<div id="createModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Tambah Ruangan Baru</h3>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="<?= base_url('admin/rooms/store') ?>" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding-right: 8px;">
                <div class="form-group">
                    <label class="form-label" for="create_building_id">Gedung</label>
                    <select class="form-control" id="create_building_id" name="building_id" required style="appearance: auto; background-color: #0b0f19;">
                        <option value="">-- Pilih Gedung --</option>
                        <?php foreach ($buildings as $bld): ?>
                            <option value="<?= $bld['id'] ?>"><?= esc($bld['name']) ?> (<?= esc($bld['code']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-2" style="gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="create_code">Kode Ruangan</label>
                        <input class="form-control" type="text" id="create_code" name="code" required placeholder="Contoh: R-101">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="create_name">Nama Ruangan</label>
                        <input class="form-control" type="text" id="create_name" name="name" required placeholder="Nama Ruangan">
                    </div>
                </div>
                <div class="grid grid-2" style="gap: 16px; margin-top: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="create_floor">Lantai</label>
                        <input class="form-control" type="number" id="create_floor" name="floor" required placeholder="Contoh: 1" min="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="create_capacity">Kapasitas (Orang)</label>
                        <input class="form-control" type="number" id="create_capacity" name="capacity" required placeholder="Contoh: 40" min="1">
                    </div>
                </div>
                <div class="form-group" style="margin-top: 16px;">
                    <label class="form-label">Fasilitas Ruangan</label>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 14px;">
                        <?php foreach ($facilities as $fac): ?>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="facilities[]" value="<?= $fac['id'] ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                                <span><?= esc($fac['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="grid grid-2" style="gap: 16px; margin-top: 16px; align-items: flex-end;">
                    <div class="form-group">
                        <label class="form-label" for="create_photo">Foto Ruangan</label>
                        <input class="form-control" type="file" id="create_photo" name="photo" accept="image/*" style="padding: 10px 16px;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="create_status">Status</label>
                        <select class="form-control" id="create_status" name="status" required style="appearance: auto; background-color: #0b0f19;">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeCreateModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit -->
<div id="editModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Edit Ruangan</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto; padding-right: 8px;">
                <div class="form-group">
                    <label class="form-label" for="edit_building_id">Gedung</label>
                    <select class="form-control" id="edit_building_id" name="building_id" required style="appearance: auto; background-color: #0b0f19;">
                        <option value="">-- Pilih Gedung --</option>
                        <?php foreach ($buildings as $bld): ?>
                            <option value="<?= $bld['id'] ?>"><?= esc($bld['name']) ?> (<?= esc($bld['code']) ?>)</option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="grid grid-2" style="gap: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="edit_code">Kode Ruangan</label>
                        <input class="form-control" type="text" id="edit_code" name="code" required placeholder="Contoh: R-101">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_name">Nama Ruangan</label>
                        <input class="form-control" type="text" id="edit_name" name="name" required placeholder="Nama Ruangan">
                    </div>
                </div>
                <div class="grid grid-2" style="gap: 16px; margin-top: 16px;">
                    <div class="form-group">
                        <label class="form-label" for="edit_floor">Lantai</label>
                        <input class="form-control" type="number" id="edit_floor" name="floor" required placeholder="Contoh: 1" min="1">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_capacity">Kapasitas (Orang)</label>
                        <input class="form-control" type="number" id="edit_capacity" name="capacity" required placeholder="Contoh: 40" min="1">
                    </div>
                </div>
                <div class="form-group" style="margin-top: 16px;">
                    <label class="form-label">Fasilitas Ruangan</label>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px; background: rgba(255,255,255,0.02); border: 1px solid var(--card-border); border-radius: 12px; padding: 14px;">
                        <?php foreach ($facilities as $fac): ?>
                            <label style="display: flex; align-items: center; gap: 8px; font-size: 14px; cursor: pointer;">
                                <input type="checkbox" name="facilities[]" value="<?= $fac['id'] ?>" class="edit-facility-chk" id="edit_fac_<?= $fac['id'] ?>" style="width: 16px; height: 16px; accent-color: var(--primary);">
                                <span><?= esc($fac['name']) ?></span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="grid grid-2" style="gap: 16px; margin-top: 16px; align-items: flex-end;">
                    <div class="form-group">
                        <label class="form-label" for="edit_photo">Foto Ruangan (kosongkan jika tidak diubah)</label>
                        <input class="form-control" type="file" id="edit_photo" name="photo" accept="image/*" style="padding: 10px 16px;">
                    </div>
                    <div class="form-group">
                        <label class="form-label" for="edit_status">Status</label>
                        <select class="form-control" id="edit_status" name="status" required style="appearance: auto; background-color: #0b0f19;">
                            <option value="active">Aktif</option>
                            <option value="inactive">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeEditModal()">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('styles') ?>
<style>
    /* Modal Styles */
    .modal-overlay {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background-color: rgba(0, 0, 0, 0.6);
        backdrop-filter: blur(8px);
        display: none;
        justify-content: center;
        align-items: center;
        z-index: 1000;
    }
    
    .modal-overlay.active {
        display: flex;
    }

    .modal-card {
        background-color: #0f172a;
        border: 1px solid var(--card-border);
        border-radius: var(--border-radius);
        width: 100%;
        max-width: 600px;
        box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4);
        animation: modalFadeIn 0.3s ease;
    }

    @keyframes modalFadeIn {
        from { transform: translateY(-30px); opacity: 0; }
        to { transform: translateY(0); opacity: 1; }
    }

    .modal-header {
        padding: 20px 24px;
        border-bottom: 1px solid var(--card-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .modal-header h3 {
        font-size: 18px;
        font-weight: 600;
        color: var(--text-main);
    }

    .modal-close {
        background: none;
        border: none;
        color: var(--text-muted);
        font-size: 24px;
        cursor: pointer;
    }

    .modal-close:hover {
        color: var(--text-main);
    }

    .modal-body {
        padding: 24px;
    }

    .form-group {
        margin-bottom: 0px;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--card-border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Create Modal
    function openCreateModal() {
        document.getElementById('createModal').classList.add('active');
    }

    function closeCreateModal() {
        document.getElementById('createModal').classList.remove('active');
    }

    // Edit Modal
    function openEditModal(room) {
        document.getElementById('edit_building_id').value = room.building_id;
        document.getElementById('edit_code').value = room.code;
        document.getElementById('edit_name').value = room.name;
        document.getElementById('edit_floor').value = room.floor;
        document.getElementById('edit_capacity').value = room.capacity;
        document.getElementById('edit_status').value = room.status;
        
        // Reset check boxes
        const chks = document.querySelectorAll('.edit-facility-chk');
        chks.forEach(chk => chk.checked = false);

        // Precheck room's facilities
        if (room.facilities && Array.isArray(room.facilities)) {
            room.facilities.forEach(fac => {
                const el = document.getElementById('edit_fac_' + fac.id);
                if (el) el.checked = true;
            });
        }

        const form = document.getElementById('editForm');
        form.action = '<?= base_url('admin/rooms/update/') ?>' + room.id;

        document.getElementById('editModal').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
    }
</script>
<?= $this->endSection() ?>
