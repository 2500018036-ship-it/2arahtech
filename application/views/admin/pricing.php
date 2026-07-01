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

    .pricing-grid-admin {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.25rem;
    }

    .pricing-item {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.75rem;
        transition: all .3s;
        position: relative;
    }

    .pricing-item.featured-item {
        border-color: #2563eb;
        box-shadow: 0 4px 20px rgba(37, 99, 235, .15);
    }

    .pricing-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .08);
    }

    .featured-label {
        position: absolute;
        top: -1px;
        right: 1.5rem;
        background: #2563eb;
        color: #fff;
        font-size: .75rem;
        font-weight: 700;
        padding: .25rem .875rem;
        border-radius: 0 0 8px 8px;
    }

    .pkg-badge {
        display: inline-block;
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: 50px;
        font-size: .75rem;
        font-weight: 700;
        padding: .25rem .875rem;
        margin-bottom: .75rem;
        color: var(--text-secondary);
    }

    .pkg-name {
        font-weight: 800;
        font-size: 1.125rem;
        color: var(--primary-color);
    }

    .pkg-price {
        font-size: 1.75rem;
        font-weight: 900;
        color: #2563eb;
        margin: .5rem 0 .25rem;
        letter-spacing: -.02em;
    }

    .pkg-note {
        font-size: .8125rem;
        color: var(--text-secondary);
        margin-bottom: 1rem;
    }

    .pkg-fitur {
        list-style: none;
        display: flex;
        flex-direction: column;
        gap: .4rem;
        margin-bottom: 1rem;
        max-height: 160px;
        overflow-y: auto;
    }

    .pkg-fitur li {
        font-size: .8125rem;
        display: flex;
        align-items: center;
        gap: .5rem;
    }

    .pkg-fitur li .inc {
        color: #22c55e;
    }

    .pkg-fitur li .exc {
        color: #ef4444;
    }

    .pkg-actions {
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
        <h2><i class="fas fa-tags me-2"></i>Manage Pricing</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Tambah Paket
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($pricing)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-tags fa-4x mb-3" style="opacity:.2;"></i>
                <p class="text-muted">Belum ada paket harga. Tambahkan sekarang!</p>
            </div>
        </div>
    <?php else: ?>
        <div class="pricing-grid-admin">
            <?php foreach ($pricing as $pkg): ?>
                <div class="pricing-item <?= $pkg->is_featured ? 'featured-item' : '' ?>">
                    <?php if ($pkg->is_featured): ?>
                        <div class="featured-label">⭐ Featured</div>
                    <?php endif; ?>
                    <?php if ($pkg->badge): ?>
                        <div class="pkg-badge"><?= $pkg->badge ?></div>
                    <?php endif; ?>
                    <div class="pkg-name"><?= $pkg->nama_paket ?></div>
                    <div class="pkg-price"><?= $pkg->harga ?></div>
                    <div class="pkg-note"><?= $pkg->harga_note ?></div>
                    <?php if (!empty($pkg->fitur_array)): ?>
                        <ul class="pkg-fitur">
                            <?php foreach ($pkg->fitur_array as $f): ?>
                                <li>
                                    <i class="fas fa-<?= $f['included'] ? 'check-circle inc' : 'times-circle exc' ?>"></i>
                                    <?= $f['text'] ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                    <div class="pkg-actions">
                        <button class="btn btn-sm btn-warning flex-fill"
                            onclick="editPricing(<?= htmlspecialchars(json_encode($pkg), ENT_QUOTES) ?>)">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <a href="<?= base_url('admin/pricing/delete/' . $pkg->id) ?>"
                            class="btn btn-sm btn-danger flex-fill"
                            onclick="return confirm('Hapus paket ini?')">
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
                <h5 class="modal-title">Tambah Paket Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/pricing') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Paket *</label>
                        <input type="text" class="form-control" name="nama_paket" placeholder="e.g. Company Profile" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga *</label>
                        <input type="text" class="form-control" name="harga" placeholder="Rp 2,5 Jt" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Keterangan Harga</label>
                        <input type="text" class="form-control" name="harga_note" value="mulai dari">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" rows="2"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Badge / Label</label>
                        <input type="text" class="form-control" name="badge" placeholder="e.g. ⭐ Paling Populer">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" value="0">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Featured?</label>
                        <select class="form-select" name="is_featured">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fitur Paket</label>
                    <textarea class="form-control" name="fitur" rows="8"
                        placeholder="Format: teks fitur|1 (included) atau teks fitur|0 (tidak included)&#10;Contoh:&#10;5-7 halaman lengkap|1&#10;Panel admin konten|1&#10;Domain & hosting|1&#10;Revisi tidak terbatas|0"></textarea>
                    <div class="form-hint">Format per baris: <code>nama fitur|1</code> (✓ included) atau <code>nama fitur|0</code> (✗ tidak included)</div>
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
                <h5 class="modal-title">Edit Paket Harga</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/pricing') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Paket *</label>
                        <input type="text" class="form-control" name="nama_paket" id="edit_nama_paket" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Harga *</label>
                        <input type="text" class="form-control" name="harga" id="edit_harga" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Keterangan Harga</label>
                        <input type="text" class="form-control" name="harga_note" id="edit_harga_note">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Deskripsi</label>
                    <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="2"></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Badge / Label</label>
                        <input type="text" class="form-control" name="badge" id="edit_badge">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="edit_urutan">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Featured?</label>
                        <select class="form-select" name="is_featured" id="edit_is_featured">
                            <option value="0">Tidak</option>
                            <option value="1">Ya</option>
                        </select>
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="edit_is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Fitur Paket</label>
                    <textarea class="form-control" name="fitur" id="edit_fitur" rows="8"></textarea>
                    <div class="form-hint">Format per baris: <code>nama fitur|1</code> atau <code>nama fitur|0</code></div>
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
    function editPricing(pkg) {
        document.getElementById('edit_id').value = pkg.id;
        document.getElementById('edit_nama_paket').value = pkg.nama_paket;
        document.getElementById('edit_harga').value = pkg.harga;
        document.getElementById('edit_harga_note').value = pkg.harga_note;
        document.getElementById('edit_deskripsi').value = pkg.deskripsi;
        document.getElementById('edit_badge').value = pkg.badge || '';
        document.getElementById('edit_urutan').value = pkg.urutan;
        document.getElementById('edit_is_featured').value = pkg.is_featured;
        document.getElementById('edit_is_active').value = pkg.is_active;
        // Convert JSON array to "text|1" format
        const fitur = pkg.fitur_array || (pkg.fitur ? JSON.parse(pkg.fitur) : []);
        document.getElementById('edit_fitur').value =
            fitur.map(f => f.text + '|' + (f.included ? '1' : '0')).join('\n');
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>