<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .cert-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .cert-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, 0.08);
    }

    .cert-image-box {
        width: 100%;
        height: 200px;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
        background: var(--light-bg);
        border: 1px solid var(--border);
        position: relative;
    }

    .cert-image-box img,
    .cert-image-box object {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .cert-icon-box {
        width: 100%;
        height: 200px;
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 4rem;
        color: #f59e0b;
        margin-bottom: 1rem;
    }

    .pdf-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(239, 68, 68, 0.95);
        backdrop-filter: blur(10px);
        color: white;
        padding: 0.375rem 0.625rem;
        border-radius: 6px;
        font-weight: 700;
        font-size: 0.7rem;
        display: flex;
        align-items: center;
        gap: 0.25rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        z-index: 10;
    }

    .cert-title {
        font-size: 1.125rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 0.75rem;
        letter-spacing: -0.01em;
    }

    .cert-description {
        color: var(--text-secondary);
        font-size: 0.9375rem;
        margin-bottom: 1rem;
        line-height: 1.6;
    }

    .cert-date {
        color: var(--text-secondary);
        font-size: 0.875rem;
    }

    .cert-actions {
        display: flex;
        gap: 0.5rem;
    }

    .btn-outline-primary {
        background: transparent;
        border: 1px solid var(--primary-color);
        color: var(--primary-color);
    }

    .btn-outline-primary:hover {
        background: var(--primary-color);
        color: var(--white);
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
        <h2><i class="fas fa-certificate me-2"></i>Manage Certificates</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Add Certificate
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <?php if ($certificates): ?>
            <?php foreach ($certificates as $cert): ?>
                <?php
                $file_extension = $cert->gambar ? pathinfo($cert->gambar, PATHINFO_EXTENSION) : '';
                $is_pdf = strtolower($file_extension) === 'pdf';
                $file_url = base_url('uploads/certificates/' . $cert->gambar);
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card cert-card h-100">
                        <div class="card-body">
                            <?php if ($cert->gambar): ?>
                                <div class="cert-image-box" onclick="window.open('<?= $file_url ?>', '_blank')">
                                    <?php if ($is_pdf): ?>
                                        <!-- PDF Preview -->
                                        <object data="<?= $file_url ?>#page=1&toolbar=0&navpanes=0&scrollbar=0"
                                            type="application/pdf"
                                            style="width: 100%; height: 100%; pointer-events: none;">
                                            <!-- Fallback for PDF -->
                                            <div style="display: flex; flex-direction: column; align-items: center; justify-content: center; height: 100%; background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);">
                                                <i class="fas fa-file-pdf" style="font-size: 3rem; color: white; margin-bottom: 0.5rem;"></i>
                                                <span style="color: white; font-weight: 600; font-size: 0.75rem; text-transform: uppercase;">PDF Certificate</span>
                                            </div>
                                        </object>

                                        <!-- PDF Badge -->
                                        <div class="pdf-badge">
                                            <i class="fas fa-file-pdf"></i>
                                            <span>PDF</span>
                                        </div>
                                    <?php else: ?>
                                        <!-- Image Preview -->
                                        <img src="<?= $file_url ?>" alt="<?= $cert->judul ?>">
                                    <?php endif; ?>
                                </div>
                            <?php else: ?>
                                <div class="cert-icon-box">
                                    <i class="fas fa-certificate"></i>
                                </div>
                            <?php endif; ?>

                            <h5 class="cert-title"><?= $cert->judul ?></h5>
                            <p class="cert-description"><?= $cert->deskripsi ?></p>
                            <div class="cert-date mb-3">
                                <i class="fas fa-calendar me-2"></i>
                                <span><?= date('F Y', strtotime($cert->tanggal)) ?></span>
                            </div>
                            <?php if ($cert->gambar): ?>
                                <div class="mb-3">
                                    <a href="<?= $file_url ?>" target="_blank" class="btn btn-sm btn-outline-primary w-100">
                                        <i class="fas fa-external-link-alt me-2"></i>View Certificate
                                    </a>
                                </div>
                            <?php endif; ?>
                            <div class="cert-actions">
                                <button class="btn btn-sm btn-warning flex-fill" onclick="editCertificate(<?= htmlspecialchars(json_encode($cert), ENT_QUOTES, 'UTF-8') ?>)">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </button>
                                <a href="<?= base_url('admin/certificates/delete/' . $cert->id) ?>" class="btn btn-sm btn-danger flex-fill" onclick="return confirm('Delete this certificate?')">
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
                        <i class="fas fa-certificate fa-4x mb-3" style="color: var(--text-secondary); opacity: 0.3;"></i>
                        <p class="text-muted mb-0">No certificates yet. Add your first certificate!</p>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/certificates') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="mb-3">
                    <label class="form-label">Certificate Title *</label>
                    <input type="text" class="form-control" name="judul" placeholder="e.g., Web Development Certification" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="deskripsi" rows="3" placeholder="Brief description about the certificate" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date Issued *</label>
                    <input type="date" class="form-control" name="tanggal" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Certificate File (optional)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*,application/pdf">
                    <small class="text-muted">Format: JPG, PNG, PDF. Max: 2MB</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save me-2"></i>Save Certificate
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
                <h5 class="modal-title">Edit Certificate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/certificates') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="mb-3">
                    <label class="form-label">Certificate Title *</label>
                    <input type="text" class="form-control" name="judul" id="edit_judul" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Description *</label>
                    <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="3" required></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Date Issued *</label>
                    <input type="date" class="form-control" name="tanggal" id="edit_tanggal" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Change File (optional)</label>
                    <input type="file" class="form-control" name="gambar" accept="image/*,application/pdf">
                    <small class="text-muted">Leave empty to keep current file</small>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning">
                    <i class="fas fa-save me-2"></i>Update Certificate
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<script>
    function editCertificate(cert) {
        document.getElementById('edit_id').value = cert.id;
        document.getElementById('edit_judul').value = cert.judul;
        document.getElementById('edit_deskripsi').value = cert.deskripsi;
        document.getElementById('edit_tanggal').value = cert.tanggal;

        var editModal = new bootstrap.Modal(document.getElementById('editModal'));
        editModal.show();
    }

    // Optional: Add loading indicator for PDFs
    document.addEventListener('DOMContentLoaded', function() {
        const pdfObjects = document.querySelectorAll('object[type="application/pdf"]');

        pdfObjects.forEach(obj => {
            obj.addEventListener('load', function() {
                console.log('PDF loaded successfully');
            });

            obj.addEventListener('error', function() {
                console.log('PDF failed to load, showing fallback');
            });
        });
    });
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>