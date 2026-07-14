<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Manajemen Gedung<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Gedung<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="font-size: 18px; font-weight: 600; color: var(--text-muted);">Daftar Gedung</h2>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Gedung
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Gedung</th>
                    <th>Lokasi</th>
                    <th>Deskripsi</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($buildings)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data gedung.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($buildings as $building): ?>
                        <tr>
                            <td><code><?= esc($building['code']) ?></code></td>
                            <td style="font-weight: 600;"><?= esc($building['name']) ?></td>
                            <td><?= esc($building['location']) ?></td>
                            <td style="color: var(--text-muted); max-width: 300px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                                <?= esc($building['description'] ?: '-') ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <!-- Edit Button -->
                                    <button class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="openEditModal(<?= htmlspecialchars(json_encode($building)) ?>)">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="<?= base_url('admin/buildings/delete/' . $building['id']) ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin menghapus gedung ini?')">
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
            <h3>Tambah Gedung Baru</h3>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="<?= base_url('admin/buildings/store') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="create_code">Kode Gedung</label>
                    <input class="form-control" type="text" id="create_code" name="code" required placeholder="Contoh: GDT" maxlength="10">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_name">Nama Gedung</label>
                    <input class="form-control" type="text" id="create_name" name="name" required placeholder="Nama Gedung">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_location">Lokasi / Alamat</label>
                    <input class="form-control" type="text" id="create_location" name="location" required placeholder="Lokasi Gedung">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_description">Deskripsi</label>
                    <textarea class="form-control" id="create_description" name="description" rows="3" placeholder="Informasi tambahan gedung..."></textarea>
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
            <h3>Edit Gedung</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_code">Kode Gedung</label>
                    <input class="form-control" type="text" id="edit_code" name="code" required placeholder="Contoh: GDT" maxlength="10">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_name">Nama Gedung</label>
                    <input class="form-control" type="text" id="edit_name" name="name" required placeholder="Nama Gedung">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_location">Lokasi / Alamat</label>
                    <input class="form-control" type="text" id="edit_location" name="location" required placeholder="Lokasi Gedung">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_description">Deskripsi</label>
                    <textarea class="form-control" id="edit_description" name="description" rows="3" placeholder="Informasi tambahan gedung..."></textarea>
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
        max-width: 500px;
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
        margin-bottom: 20px;
    }

    .form-group:last-child {
        margin-bottom: 0;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--card-border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
    }

    textarea.form-control {
        resize: vertical;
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
    function openEditModal(building) {
        document.getElementById('edit_code').value = building.code;
        document.getElementById('edit_name').value = building.name;
        document.getElementById('edit_location').value = building.location;
        document.getElementById('edit_description').value = building.description || '';
        
        const form = document.getElementById('editForm');
        form.action = '<?= base_url('admin/buildings/update/') ?>' + building.id;

        document.getElementById('editModal').classList.add('active');
    }

    // Close Edit Modal
    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
    }
</script>
<?= $this->endSection() ?>
