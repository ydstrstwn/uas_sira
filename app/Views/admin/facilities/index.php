<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Manajemen Fasilitas<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Fasilitas<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card" style="max-width: 700px; margin: 0 auto;">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="font-size: 18px; font-weight: 600; color: var(--text-muted);">Daftar Fasilitas</h2>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Fasilitas
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th style="width: 80px;">ID</th>
                    <th>Nama Fasilitas</th>
                    <th style="text-align: right; width: 180px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($facilities)): ?>
                    <tr>
                        <td colspan="3" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data fasilitas.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($facilities as $facility): ?>
                        <tr>
                            <td><code>#<?= esc($facility['id']) ?></code></td>
                            <td style="font-weight: 600;"><?= esc($facility['name']) ?></td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <!-- Edit Button -->
                                    <button class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="openEditModal(<?= htmlspecialchars(json_encode($facility)) ?>)">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <a href="<?= base_url('admin/facilities/delete/' . $facility['id']) ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin menghapus fasilitas ini?')">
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
            <h3>Tambah Fasilitas Baru</h3>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="<?= base_url('admin/facilities/store') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="create_name">Nama Fasilitas</label>
                    <input class="form-control" type="text" id="create_name" name="name" required placeholder="Contoh: AC, Proyektor, Papan Tulis">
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
            <h3>Edit Fasilitas</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_name">Nama Fasilitas</label>
                    <input class="form-control" type="text" id="edit_name" name="name" required placeholder="Contoh: AC, Proyektor, Papan Tulis">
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
        max-width: 450px;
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
        margin-bottom: 0;
    }

    .modal-footer {
        padding: 16px 24px;
        border-top: 1px solid var(--card-border);
        display: flex;
        justify-content: flex-end;
        gap: 12px;
        margin-top: 24px;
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
    function openEditModal(facility) {
        document.getElementById('edit_name').value = facility.name;
        
        const form = document.getElementById('editForm');
        form.action = '<?= base_url('admin/facilities/update/') ?>' + facility.id;

        document.getElementById('editModal').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
    }
</script>
<?= $this->endSection() ?>
