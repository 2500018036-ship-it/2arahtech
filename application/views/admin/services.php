<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--primary-color);
        letter-spacing: -.02em;
        margin: 0;
    }

    .service-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
    }

    .service-item {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        transition: all .3s;
    }

    .service-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .08);
    }

    .svc-icon-box {
        width: 48px;
        height: 48px;
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: var(--primary-color);
        margin-bottom: 1rem;
    }

    .svc-title {
        font-weight: 700;
        font-size: 1rem;
        color: var(--primary-color);
        margin-bottom: .5rem;
    }

    .svc-desc {
        font-size: .875rem;
        color: var(--text-secondary);
        line-height: 1.65;
        margin-bottom: 1rem;
    }

    .svc-fitur {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: .375rem;
        margin-bottom: 1rem;
    }

    .svc-fitur li {
        font-size: .8125rem;
        color: var(--text-secondary);
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .svc-fitur li i {
        color: #22c55e;
        font-size: .7rem;
    }

    .svc-badge {
        display: inline-block;
        font-size: .75rem;
        padding: .2rem .625rem;
        border-radius: 50px;
        font-weight: 600;
        margin-bottom: .75rem;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .svc-actions {
        display: flex;
        gap: .5rem;
    }

    .btn-warning {
        background: #fbbf24;
        border-color: #fbbf24;
        color: #78350f;
    }

    .btn-warning:hover {
        background: #f59e0b;
        border-color: #f59e0b;
    }

    .btn-danger {
        background: #ef4444;
        border-color: #ef4444;
        color: #fff;
    }

    .btn-danger:hover {
        background: #dc2626;
        border-color: #dc2626;
    }

    .form-hint {
        font-size: .8125rem;
        color: var(--text-secondary);
        margin-top: .25rem;
    }
</style>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-concierge-bell me-2"></i>Manage Services</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Tambah Service
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($services)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-concierge-bell fa-4x mb-3" style="opacity:.2;"></i>
                <p class="text-muted">Belum ada service. Tambahkan layanan Anda!</p>
            </div>
        </div>
    <?php else: ?>
        <div class="service-grid">
            <?php foreach ($services as $svc): ?>
                <div class="service-item">
                    <div class="svc-icon-box"><i class="<?= $svc->icon ?>"></i></div>
                    <span class="svc-badge <?= $svc->is_active ? 'badge-active' : 'badge-inactive' ?>">
                        <?= $svc->is_active ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                    <div class="svc-title"><?= $svc->nama ?></div>
                    <div class="svc-desc"><?= $svc->deskripsi ?></div>
                    <?php if (!empty($svc->fitur_array)): ?>
                        <ul class="svc-fitur">
                            <?php foreach (array_slice($svc->fitur_array, 0, 4) as $f): ?>
                                <li><i class="fas fa-check-circle"></i><?= $f ?></li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="svc-actions">
                        <button class="btn btn-sm btn-warning flex-fill"
                            onclick="editService(<?= htmlspecialchars(json_encode($svc), ENT_QUOTES) ?>)">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <a href="<?= base_url('admin/services/delete/' . $svc->id) ?>"
                            class="btn btn-sm btn-danger flex-fill"
                            onclick="return confirm('Hapus service ini?')">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ADD MODAL -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/services') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nama Service *</label>
                        <input type="text" class="form-control" name="nama" placeholder="e.g. Website Company Profile" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" class="form-control" name="urutan" value="0">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi *</label>
                    <textarea class="form-control" name="deskripsi" rows="3" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Icon (FontAwesome class) *</label>
                        <input type="text" class="form-control" name="icon" placeholder="fas fa-laptop-code" required>
                        <div class="form-hint">Cek icon di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a></div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fitur / Keunggulan</label>
                    <textarea class="form-control" name="fitur" rows="6"
                        placeholder="Tulis satu fitur per baris, contoh:&#10;Desain custom & responsif&#10;SEO-friendly&#10;Gratis revisi 3x"></textarea>
                    <div class="form-hint">Satu fitur per baris.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Service</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/services') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nama Service *</label>
                        <input type="text" class="form-control" name="nama" id="edit_nama" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Urutan Tampil</label>
                        <input type="number" class="form-control" name="urutan" id="edit_urutan">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi *</label>
                    <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Icon *</label>
                        <input type="text" class="form-control" name="icon" id="edit_icon" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="edit_is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fitur / Keunggulan</label>
                    <textarea class="form-control" name="fitur" id="edit_fitur" rows="6"></textarea>
                    <div class="form-hint">Satu fitur per baris.</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    function editService(svc) {
        document.getElementById('edit_id').value = svc.id;
        document.getElementById('edit_nama').value = svc.nama;
        document.getElementById('edit_deskripsi').value = svc.deskripsi;
        document.getElementById('edit_icon').value = svc.icon;
        document.getElementById('edit_urutan').value = svc.urutan;
        document.getElementById('edit_is_active').value = svc.is_active;
        // Convert JSON array back to newline-separated
        const fitur = svc.fitur_array || (svc.fitur ? JSON.parse(svc.fitur) : []);
        document.getElementById('edit_fitur').value = Array.isArray(fitur) ? fitur.join('\n') : '';
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>