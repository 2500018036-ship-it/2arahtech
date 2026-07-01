<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .skill-item {
        margin-bottom: 1.5rem;
    }

    .skill-name {
        font-weight: 600;
        color: var(--text-primary);
        font-size: 0.9375rem;
    }

    .skill-percent {
        color: var(--text-secondary);
        font-weight: 600;
        font-size: 0.875rem;
    }

    .progress {
        height: 10px;
        border-radius: 10px;
        background: var(--light-bg);
        border: 1px solid var(--border);
        overflow: hidden;
    }

    .progress-bar {
        border-radius: 10px;
        transition: width 0.6s ease;
    }

    .form-select {
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 12px 16px;
        font-size: 1rem;
        transition: all 0.2s ease;
        background: var(--white);
    }

    .form-select:focus {
        border-color: var(--primary-color);
        box-shadow: 0 0 0 4px rgba(0, 0, 0, 0.05);
        outline: none;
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
        <h2><i class="fas fa-star me-2"></i>Manage Skills</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add Skill
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-4"><i class="fas fa-laptop-code me-2"></i>Technical Skills</h5>
                    <?php if ($skills): ?>
                        <?php $hasTechnical = false; ?>
                        <?php foreach ($skills as $skill): ?>
                            <?php if ($skill->kategori == 'technical'): ?>
                                <?php $hasTechnical = true; ?>
                                <div class="skill-item">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="skill-name"><?= $skill->nama_skill ?></span>
                                        <div>
                                            <span class="skill-percent me-3"><?= $skill->persen ?>%</span>
                                            <button class="btn btn-sm btn-warning" onclick="editSkill(<?= htmlspecialchars(json_encode($skill), ENT_QUOTES, 'UTF-8') ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/skills/delete/' . $skill->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this skill?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $skill->persen ?>%; background: var(--primary-color);">
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (!$hasTechnical): ?>
                            <p class="text-center text-muted py-4">No technical skills yet</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-center text-muted py-4">No skills yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="mb-4"><i class="fas fa-users me-2"></i>Soft Skills</h5>
                    <?php if ($skills): ?>
                        <?php $hasSoft = false; ?>
                        <?php foreach ($skills as $skill): ?>
                            <?php if ($skill->kategori == 'soft'): ?>
                                <?php $hasSoft = true; ?>
                                <div class="skill-item">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="skill-name"><?= $skill->nama_skill ?></span>
                                        <div>
                                            <span class="skill-percent me-3"><?= $skill->persen ?>%</span>
                                            <button class="btn btn-sm btn-warning" onclick="editSkill(<?= htmlspecialchars(json_encode($skill), ENT_QUOTES, 'UTF-8') ?>)">
                                                <i class="fas fa-edit"></i>
                                            </button>
                                            <a href="<?= base_url('admin/skills/delete/' . $skill->id) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Delete this skill?')">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="progress">
                                        <div class="progress-bar" role="progressbar" style="width: <?= $skill->persen ?>%; background: #22c55e;">
                                        </div>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php if (!$hasSoft): ?>
                            <p class="text-center text-muted py-4">No soft skills yet</p>
                        <?php endif; ?>
                    <?php else: ?>
                        <p class="text-center text-muted py-4">No skills yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/skills') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Skill Name *</label>
                    <input type="text" class="form-control" name="nama_skill" placeholder="e.g., PHP, JavaScript" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category *</label>
                    <select class="form-select" name="kategori" required>
                        <option value="">Select Category</option>
                        <option value="technical">Technical Skill</option>
                        <option value="soft">Soft Skill</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proficiency Level (%) *</label>
                    <input type="number" class="form-control" name="persen" min="0" max="100" placeholder="0-100" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Skill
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
                <h5 class="modal-title">Edit Skill</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/skills') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="mb-3">
                    <label class="form-label">Skill Name *</label>
                    <input type="text" class="form-control" name="nama_skill" id="edit_nama_skill" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Category *</label>
                    <select class="form-select" name="kategori" id="edit_kategori" required>
                        <option value="technical">Technical Skill</option>
                        <option value="soft">Soft Skill</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Proficiency Level (%) *</label>
                    <input type="number" class="form-control" name="persen" id="edit_persen" min="0" max="100" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i>Update Skill
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    function editSkill(skill) {
        document.getElementById('edit_id').value = skill.id;
        document.getElementById('edit_nama_skill').value = skill.nama_skill;
        document.getElementById('edit_kategori').value = skill.kategori;
        document.getElementById('edit_persen').value = skill.persen;

        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>