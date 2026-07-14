<?= $this->extend('layout/main') ?>

<?= $this->section('title') ?>Manajemen Pengguna<?= $this->endSection() ?>

<?= $this->section('page_title') ?>Manajemen Pengguna<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="card">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
        <h2 style="font-size: 18px; font-weight: 600; color: var(--text-muted);">Daftar Pengguna</h2>
        <button class="btn btn-primary" onclick="openCreateModal()">
            <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Pengguna
        </button>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th>Nama</th>
                    <th>Email</th>
                    <th>NIDN / NIM</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th style="text-align: right;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($users)): ?>
                    <tr>
                        <td colspan="6" style="text-align: center; color: var(--text-muted); padding: 40px 0;">Tidak ada data pengguna.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($users as $user): ?>
                        <tr>
                            <td style="font-weight: 600;"><?= esc($user['name']) ?></td>
                            <td><?= esc($user['email']) ?></td>
                            <td><code><?= esc($user['nidn_nim']) ?></code></td>
                            <td>
                                <span class="badge" style="background-color: rgba(59, 130, 246, 0.1); color: var(--primary);">
                                    <?= esc($user['role']) ?>
                                </span>
                            </td>
                            <td>
                                <?php if ((int)$user['active'] === 1): ?>
                                    <span class="badge badge-approved">Aktif</span>
                                <?php else: ?>
                                    <span class="badge badge-rejected">Nonaktif</span>
                                <?php endif; ?>
                            </td>
                            <td style="text-align: right;">
                                <div style="display: inline-flex; gap: 8px;">
                                    <!-- Toggle Status Button -->
                                    <form action="<?= base_url('admin/users/toggle-active/' . $user['id']) ?>" method="POST" style="display:inline;">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="<?= (int)$user['active'] === 1 ? 'Nonaktifkan' : 'Aktifkan' ?>">
                                            <?php if ((int)$user['active'] === 1): ?>
                                                Nonaktifkan
                                            <?php else: ?>
                                                Aktifkan
                                            <?php endif; ?>
                                        </button>
                                    </form>

                                    <!-- Reset Password Button -->
                                    <form action="<?= base_url('admin/users/reset-password/' . $user['id']) ?>" method="POST" style="display:inline;" onsubmit="return confirm('Apakah Anda yakin ingin mereset password pengguna ini?')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" title="Reset Password ke password123">
                                            Reset PW
                                        </button>
                                    </form>

                                    <!-- Edit Button -->
                                    <button class="btn btn-secondary" style="padding: 6px 10px; font-size: 12px;" onclick="openEditModal(<?= htmlspecialchars(json_encode($user)) ?>)">
                                        Edit
                                    </button>

                                    <!-- Delete Button -->
                                    <?php if ((int)$user['id'] !== (int)session()->get('id')): ?>
                                        <a href="<?= base_url('admin/users/delete/' . $user['id']) ?>" class="btn btn-danger" style="padding: 6px 10px; font-size: 12px;" onclick="return confirm('Apakah Anda yakin ingin menghapus pengguna ini?')">
                                            Hapus
                                        </a>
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

<!-- Modal Create -->
<div id="createModal" class="modal-overlay">
    <div class="modal-card">
        <div class="modal-header">
            <h3>Tambah Pengguna Baru</h3>
            <button class="modal-close" onclick="closeCreateModal()">&times;</button>
        </div>
        <form action="<?= base_url('admin/users/store') ?>" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="create_name">Nama Lengkap</label>
                    <input class="form-control" type="text" id="create_name" name="name" required placeholder="Nama Lengkap">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_email">Email</label>
                    <input class="form-control" type="email" id="create_email" name="email" required placeholder="name@sira.ac.id">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_nidn_nim">NIDN / NIM</label>
                    <input class="form-control" type="text" id="create_nidn_nim" name="nidn_nim" required placeholder="Nomor Identitas">
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_role">Role / Peran</label>
                    <select class="form-control" id="create_role" name="role" required style="appearance: auto; background-color: #0b0f19;">
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen / Pegawai</option>
                        <option value="staff">Staff / Petugas</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="create_password">Password</label>
                    <input class="form-control" type="password" id="create_password" name="password" required placeholder="Minimal 6 karakter">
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
            <h3>Edit Pengguna</h3>
            <button class="modal-close" onclick="closeEditModal()">&times;</button>
        </div>
        <form id="editForm" method="POST">
            <?= csrf_field() ?>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label" for="edit_name">Nama Lengkap</label>
                    <input class="form-control" type="text" id="edit_name" name="name" required placeholder="Nama Lengkap">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_email">Email</label>
                    <input class="form-control" type="email" id="edit_email" name="email" required placeholder="name@sira.ac.id">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_nidn_nim">NIDN / NIM</label>
                    <input class="form-control" type="text" id="edit_nidn_nim" name="nidn_nim" required placeholder="Nomor Identitas">
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_role">Role / Peran</label>
                    <select class="form-control" id="edit_role" name="role" required style="appearance: auto; background-color: #0b0f19;">
                        <option value="mahasiswa">Mahasiswa</option>
                        <option value="dosen">Dosen / Pegawai</option>
                        <option value="staff">Staff / Petugas</option>
                        <option value="admin">Administrator</option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label" for="edit_password">Password Baru (kosongkan jika tidak diubah)</label>
                    <input class="form-control" type="password" id="edit_password" name="password" placeholder="Minimal 6 karakter jika diubah">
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
    function openEditModal(user) {
        document.getElementById('edit_name').value = user.name;
        document.getElementById('edit_email').value = user.email;
        document.getElementById('edit_nidn_nim').value = user.nidn_nim;
        document.getElementById('edit_role').value = user.role;
        document.getElementById('edit_password').value = '';
        
        const form = document.getElementById('editForm');
        form.action = '<?= base_url('admin/users/update/') ?>' + user.id;

        document.getElementById('editModal').classList.add('active');
    }

    function closeEditModal() {
        document.getElementById('editModal').classList.remove('active');
    }
</script>
<?= $this->endSection() ?>
