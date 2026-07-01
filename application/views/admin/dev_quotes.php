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

    .quote-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(340px, 1fr));
        gap: 1.25rem;
    }

    .quote-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.75rem;
        transition: all .3s;
        position: relative;
    }

    .quote-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .08);
    }

    .quote-mark {
        font-size: 3rem;
        color: var(--border);
        line-height: 1;
        margin-bottom: .5rem;
        font-family: Georgia, serif;
    }

    .quote-text {
        font-size: .9375rem;
        color: var(--text-secondary);
        font-style: italic;
        line-height: 1.75;
        margin-bottom: 1.25rem;
    }

    .quote-author {
        display: flex;
        align-items: center;
        gap: .75rem;
        padding-top: 1rem;
        border-top: 1px solid var(--border);
    }

    .quote-author-foto {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid var(--border);
        flex-shrink: 0;
    }

    .quote-author-placeholder {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--light-bg);
        border: 2px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: var(--text-secondary);
        flex-shrink: 0;
    }

    .quote-author-nama {
        font-weight: 700;
        font-size: .875rem;
        color: var(--primary-color);
    }

    .quote-author-role {
        font-size: .8125rem;
        color: #2563eb;
    }

    .quote-badge {
        position: absolute;
        top: 1rem;
        right: 1rem;
        font-size: .75rem;
        padding: .2rem .625rem;
        border-radius: 50px;
        font-weight: 600;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .quote-actions {
        display: flex;
        gap: .5rem;
        margin-top: 1rem;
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
</style>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-quote-left me-2"></i>Developer Quotes</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Tambah Quote
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (empty($members)): ?>
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle me-2"></i>
            Belum ada anggota tim. Tambahkan tim terlebih dahulu di <a href="<?= base_url('admin/team') ?>">Admin → Tim</a> sebelum menambah quote.
        </div>
    <?php endif; ?>

    <?php if (empty($quotes)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-quote-left fa-4x mb-3" style="opacity:.2;"></i>
                <p class="text-muted">Belum ada quote. Tambahkan ungkapan dari anggota tim!</p>
            </div>
        </div>
    <?php else: ?>
        <div class="quote-grid">
            <?php foreach ($quotes as $q): ?>
                <div class="quote-card">
                    <span class="quote-badge <?= $q->is_active ? 'badge-active' : 'badge-inactive' ?>">
                        <?= $q->is_active ? 'Aktif' : 'Nonaktif' ?>
                    </span>
                    <div class="quote-mark">"</div>
                    <div class="quote-text"><?= htmlspecialchars($q->quote) ?></div>
                    <div class="quote-author">
                        <?php if ($q->member_foto): ?>
                            <img src="<?= base_url('uploads/team/' . $q->member_foto) ?>" class="quote-author-foto" alt="">
                        <?php else: ?>
                            <div class="quote-author-placeholder"><?= strtoupper(substr($q->member_nama ?? 'T', 0, 1)) ?></div>
                        <?php endif; ?>
                        <div>
                            <div class="quote-author-nama"><?= htmlspecialchars($q->member_nama ?? '-') ?></div>
                            <div class="quote-author-role"><?= htmlspecialchars($q->member_role ?? '') ?></div>
                        </div>
                    </div>
                    <div class="quote-actions">
                        <button class="btn btn-sm btn-warning flex-fill"
                            onclick="editQuote(<?= htmlspecialchars(json_encode($q), ENT_QUOTES) ?>)">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <a href="<?= base_url('admin/dev_quotes/delete/' . $q->id) ?>"
                            class="btn btn-sm btn-danger flex-fill"
                            onclick="return confirm('Hapus quote ini?')">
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Developer Quote</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/dev_quotes') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-3">
                    <label class="form-label">Anggota Tim *</label>
                    <select class="form-select" name="team_member_id" required>
                        <option value="">-- Pilih Anggota Tim --</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m->id ?>"><?= htmlspecialchars($m->nama) ?> — <?= htmlspecialchars($m->role) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quote / Ungkapan *</label>
                    <textarea class="form-control" name="quote" rows="4"
                        placeholder="Tuliskan ungkapan atau filosofi dari anggota tim..." required></textarea>
                    <small class="text-muted">Tanpa tanda kutip — sudah otomatis ditambahkan di tampilan.</small>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" value="0">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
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
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Quote</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/dev_quotes') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3">
                    <label class="form-label">Anggota Tim *</label>
                    <select class="form-select" name="team_member_id" id="edit_team_member_id" required>
                        <option value="">-- Pilih Anggota Tim --</option>
                        <?php foreach ($members as $m): ?>
                            <option value="<?= $m->id ?>"><?= htmlspecialchars($m->nama) ?> — <?= htmlspecialchars($m->role) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label">Quote / Ungkapan *</label>
                    <textarea class="form-control" name="quote" id="edit_quote" rows="4" required></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="edit_urutan">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="edit_is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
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
    function editQuote(q) {
        document.getElementById('edit_id').value = q.id;
        document.getElementById('edit_team_member_id').value = q.team_member_id;
        document.getElementById('edit_quote').value = q.quote;
        document.getElementById('edit_urutan').value = q.urutan;
        document.getElementById('edit_is_active').value = q.is_active;
        new bootstrap.Modal(document.getElementById('editModal')).show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>