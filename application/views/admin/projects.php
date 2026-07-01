<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
        margin-bottom: 2rem;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }

    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .stat-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        background: var(--light-bg);
        border: 1px solid var(--border);
    }

    .stat-icon.blue {
        background: #dbeafe;
        border-color: #93c5fd;
        color: #1e40af;
    }

    .stat-icon.green {
        background: #dcfce7;
        border-color: #86efac;
        color: #166534;
    }

    .stat-icon.orange {
        background: #fed7aa;
        border-color: #fdba74;
        color: #9a3412;
    }

    .stat-icon.purple {
        background: #e9d5ff;
        border-color: #d8b4fe;
        color: #6b21a8;
    }

    .stat-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 0.25rem;
        letter-spacing: -0.02em;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 0.9375rem;
        font-weight: 500;
    }

    .welcome-card {
        background: var(--primary-color);
        border-radius: 16px;
        padding: 2rem;
        color: var(--white);
        margin-bottom: 2rem;
        border: 1px solid var(--primary-color);
    }

    .welcome-card h3 {
        font-size: 1.75rem;
        font-weight: 800;
        margin-bottom: 0.5rem;
        letter-spacing: -0.02em;
    }

    .welcome-card p {
        opacity: 0.8;
        margin-bottom: 1.5rem;
        font-size: 1rem;
    }

    .btn-view-site {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: var(--white);
        padding: 0.75rem 1.5rem;
        border-radius: 10px;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s ease;
        font-size: 0.9375rem;
    }

    .btn-view-site:hover {
        background: rgba(255, 255, 255, 0.25);
        border-color: rgba(255, 255, 255, 0.3);
        color: var(--white);
    }

    .quick-actions {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 1rem;
        margin-top: 2rem;
    }

    .quick-action-btn {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        text-decoration: none;
        color: var(--text-primary);
        font-weight: 600;
        transition: all 0.2s ease;
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.75rem;
        font-size: 0.9375rem;
    }

    .quick-action-btn i {
        font-size: 1.5rem;
        color: var(--text-secondary);
    }

    .quick-action-btn:hover {
        border-color: var(--primary-color);
        transform: translateY(-4px);
        box-shadow: 0 8px 16px rgba(0, 0, 0, 0.08);
        color: var(--primary-color);
    }

    .quick-action-btn:hover i {
        color: var(--primary-color);
    }

    .badge {
        padding: 0.375rem 0.75rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.75rem;
    }

    .mobile-menu-toggle {
        display: none;
        background: transparent;
        border: none;
        font-size: 1.5rem;
        color: var(--text-primary);
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.show {
            transform: translateX(0);
        }

        .main-content {
            margin-left: 0;
        }

        .mobile-menu-toggle {
            display: block;
        }

        .topbar {
            padding: 1rem;
        }

        .content-area {
            padding: 1rem;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .user-name {
            display: none;
        }

        .welcome-card {
            padding: 1.5rem;
        }

        .welcome-card h3 {
            font-size: 1.5rem;
        }
    }

    .sidebar-overlay {
        display: none;
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: rgba(0, 0, 0, 0.5);
        z-index: 999;
    }

    .sidebar-overlay.show {
        display: block;
    }

    .section-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1rem;
        letter-spacing: -0.01em;
    }

    .project-img-thumb {
        width: 80px;
        height: 80px;
        object-fit: cover;
        border-radius: 12px;
        border: 1px solid var(--border);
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

    .table {
        font-size: 0.9375rem;
    }

    .table thead th {
        background: var(--light-bg);
        border-bottom: 1px solid var(--border);
        color: var(--text-primary);
        font-weight: 600;
        padding: 1rem;
    }

    .table tbody tr {
        border-bottom: 1px solid var(--border);
    }

    .table tbody tr:hover {
        background: var(--light-bg);
    }

    .table tbody td {
        padding: 1rem;
        vertical-align: middle;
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

    .btn-info {
        background: #3b82f6;
        border-color: #3b82f6;
        color: var(--white);
    }

    .btn-info:hover {
        background: #2563eb;
        border-color: #2563eb;
    }
</style>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-briefcase me-2"></i>Manage Projects</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add Project
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Technology</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($projects): ?>
                            <?php foreach ($projects as $project): ?>
                                <tr>
                                    <td>
                                        <?php if ($project->gambar): ?>
                                            <img src="<?= base_url('uploads/projects/' . $project->gambar) ?>" class="project-img-thumb" alt="<?= $project->judul ?>">
                                        <?php else: ?>
                                            <div class="project-img-thumb d-flex align-items-center justify-content-center" style="background: var(--light-bg);">
                                                <i class="fas fa-image" style="color: var(--text-secondary);"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= $project->judul ?></strong><br>
                                        <small class="text-muted"><?= substr($project->deskripsi, 0, 60) ?>...</small>
                                    </td>
                                    <td><span class="badge" style="background: var(--light-bg); color: var(--text-primary); border: 1px solid var(--border);"><?= $project->kategori ?></span></td>
                                    <td><small style="color: var(--text-secondary);"><?= $project->teknologi ?></small></td>
                                    <td>
                                        <a href="<?= base_url('admin/project_details/' . $project->id) ?>" class="btn btn-sm btn-info" title="Manage Detail">
                                            <i class="fas fa-info-circle"></i>
                                        </a>
                                        <button class="btn btn-sm btn-warning" onclick="editProject(<?= htmlspecialchars(json_encode($project), ENT_QUOTES, 'UTF-8') ?>)">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <a href="<?= base_url('admin/projects/delete/' . $project->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this project?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="text-center" style="color: var(--text-secondary); padding: 3rem;">
                                    <i class="fas fa-briefcase fa-3x mb-3" style="opacity: 0.3;"></i>
                                    <p class="mb-0">No projects yet. Add your first project!</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/projects') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Project Title *</label>
                    <input type="text" class="form-control" name="judul" placeholder="e.g., Portfolio Website" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="deskripsi" rows="3" placeholder="Brief description of the project" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <input type="text" class="form-control" name="kategori" placeholder="e.g., Web Application" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Technology *</label>
                        <input type="text" class="form-control" name="teknologi" placeholder="e.g., PHP, Laravel, MySQL" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Demo Link</label>
                        <input type="url" class="form-control" name="link_demo" placeholder="https://">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GitHub Link</label>
                        <input type="url" class="form-control" name="link_github" placeholder="https://github.com/">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Project Image</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*">
                    <small class="text-muted">Format: JPG, JPEG, PNG. Max: 2MB</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Project
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Project</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/projects') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="mb-3">
                    <label class="form-label">Project Title *</label>
                    <input type="text" class="form-control" name="judul" id="edit_judul" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Category *</label>
                        <input type="text" class="form-control" name="kategori" id="edit_kategori" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Technology *</label>
                        <input type="text" class="form-control" name="teknologi" id="edit_teknologi" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Demo Link</label>
                        <input type="url" class="form-control" name="link_demo" id="edit_link_demo">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">GitHub Link</label>
                        <input type="url" class="form-control" name="link_github" id="edit_link_github">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Change Image (optional)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*">
                    <small class="text-muted">Leave empty to keep current image</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i>Update Project
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    function editProject(project) {
        document.getElementById('edit_id').value = project.id;
        document.getElementById('edit_judul').value = project.judul;
        document.getElementById('edit_deskripsi').value = project.deskripsi;
        document.getElementById('edit_kategori').value = project.kategori;
        document.getElementById('edit_teknologi').value = project.teknologi;
        document.getElementById('edit_link_demo').value = project.link_demo || '';
        document.getElementById('edit_link_github').value = project.link_github || '';

        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>