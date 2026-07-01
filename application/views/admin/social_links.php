<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .social-card {
        transition: all 0.3s ease;
    }

    .social-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .social-icon-box {
        width: 64px;
        height: 64px;
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: 16px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        color: var(--primary-color);
    }

    .social-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.75rem;
    }

    .social-url {
        color: var(--text-secondary);
        font-size: 0.875rem;
        margin-bottom: 1.5rem;
        word-break: break-all;
    }

    .social-url a {
        color: var(--text-secondary);
        text-decoration: none;
    }

    .social-url a:hover {
        color: var(--primary-color);
        text-decoration: underline;
    }

    .social-actions {
        display: flex;
        gap: 0.5rem;
    }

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
        letter-spacing: -0.02em;
        margin: 0;
    }

    .btn-warning {
        background: #fbbf24;
        border-color: #fbbf24;
        color: #78350f;
    }

    .btn-warning:hover {
        background: #f59e0b;
        border-color: #f59e0b;
        color: #78350f;
    }

    .btn-danger {
        background: #ef4444;
        border-color: #ef4444;
        color: var(--white);
    }

    .btn-danger:hover {
        background: #dc2626;
        border-color: #dc2626;
    }
</style>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-share-alt me-2"></i>Social Links</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add Link
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if ($social_links): ?>
            <?php foreach ($social_links as $social): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card social-card h-100">
                        <div class="card-body">
                            <div class="social-icon-wrapper text-center mb-3">
                                <div class="social-icon-box">
                                    <i class="<?= $social->icon ?>"></i>
                                </div>
                            </div>
                            <h5 class="social-title text-center"><?= $social->platform ?></h5>
                            <p class="social-url text-center">
                                <a href="<?= $social->url ?>" target="_blank"><?= $social->url ?></a>
                            </p>
                            <div class="social-actions">
                                <button class="btn btn-sm btn-warning flex-fill" onclick="editSocial(<?= htmlspecialchars(json_encode($social), ENT_QUOTES, 'UTF-8') ?>)">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>
                                <a href="<?= base_url('admin/social_links/delete/' . $social->id) ?>" class="btn btn-sm btn-danger flex-fill" onclick="return confirm('Delete this link?')">
                                    <i class="fas fa-trash me-1"></i>Delete
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <div class="col-12">
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-share-alt fa-4x mb-3" style="color: var(--text-secondary); opacity: 0.3;"></i>
                        <p class="text-muted mb-0">No social links yet. Add your first social link!</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Social Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/social_links') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Platform Name *</label>
                    <input type="text" class="form-control" name="platform" placeholder="e.g., LinkedIn, GitHub" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL *</label>
                    <input type="url" class="form-control" name="url" placeholder="https://" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Class *</label>
                    <input type="text" class="form-control" name="icon" placeholder="e.g., fab fa-linkedin" required>
                    <small class="text-muted">Use FontAwesome icon classes. Visit <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com/icons</a></small>
                </div>

                <div class="icon-preview p-3 text-center" style="background: var(--light-bg); border: 1px solid var(--border); border-radius: 12px;">
                    <p class="mb-2" style="color: var(--text-secondary); font-size: 0.875rem;">Icon Preview:</p>
                    <i class="preview-icon" style="font-size: 2rem; color: var(--primary-color);"></i>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Link
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Social Link</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/social_links') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="mb-3">
                    <label class="form-label">Platform Name *</label>
                    <input type="text" class="form-control" name="platform" id="edit_platform" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">URL *</label>
                    <input type="url" class="form-control" name="url" id="edit_url" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Icon Class *</label>
                    <input type="text" class="form-control" name="icon" id="edit_icon" required>
                    <small class="text-muted">Use FontAwesome icon classes</small>
                </div>

                <div class="icon-preview p-3 text-center" style="background: var(--light-bg); border: 1px solid var(--border); border-radius: 12px;">
                    <p class="mb-2" style="color: var(--text-secondary); font-size: 0.875rem;">Icon Preview:</p>
                    <i class="edit-preview-icon" style="font-size: 2rem; color: var(--primary-color);"></i>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i>Update Link
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    // Icon preview for add modal
    document.querySelector('#addModal input[name="icon"]').addEventListener('input', function(e) {
        const preview = document.querySelector('#addModal .preview-icon');
        preview.className = 'preview-icon ' + e.target.value;
    });

    // Icon preview for edit modal
    document.querySelector('#editModal input[name="icon"]').addEventListener('input', function(e) {
        const preview = document.querySelector('#editModal .edit-preview-icon');
        preview.className = 'edit-preview-icon ' + e.target.value;
    });

    function editSocial(social) {
        document.getElementById('edit_id').value = social.id;
        document.getElementById('edit_platform').value = social.platform;
        document.getElementById('edit_url').value = social.url;
        document.getElementById('edit_icon').value = social.icon;

        // Update preview
        const preview = document.querySelector('#editModal .edit-preview-icon');
        preview.className = 'edit-preview-icon ' + social.icon;

        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>