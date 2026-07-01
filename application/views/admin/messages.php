<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .badge-status {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
    }

    .badge-status.unread {
        background: #dbeafe;
        color: #1e40af;
    }

    .badge-status.read {
        background: var(--light-bg);
        color: var(--text-secondary);
    }

    .badge-status i {
        font-size: 0.875rem;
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

    .btn-danger {
        background: #ef4444;
        border-color: #ef4444;
        color: var(--white);
    }

    .btn-danger:hover {
        background: #dc2626;
        border-color: #dc2626;
    }

    .btn-delete-all {
        background: #7c3aed;
        border-color: #7c3aed;
        color: white;
        padding: 0.5rem 1rem;
        border-radius: 0.5rem;
        font-weight: 500;
        transition: all 0.3s;
    }

    .btn-delete-all:hover {
        background: #6d28d9;
        border-color: #6d28d9;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px rgba(124, 58, 237, 0.3);
    }

    .btn-delete-all i {
        margin-right: 0.5rem;
    }
</style>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-envelope me-2"></i>Messages</h2>
        <?php if ($messages && count($messages) > 0): ?>
            <button type="button" class="btn btn-delete-all" data-bs-toggle="modal" data-bs-target="#deleteAllModal">
                <i class="fas fa-trash-alt"></i>Delete All Messages
            </button>
        <?php endif; ?>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Date</th>
                            <th>Attachment</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($messages && count($messages) > 0): ?>
                            <?php foreach ($messages as $msg): ?>
                                <tr style="<?= $msg->status == 'baru' ? 'font-weight: 600;' : '' ?>">
                                    <td>
                                        <?php if ($msg->status == 'baru'): ?>
                                            <span class="badge-status unread">
                                                <i class="fas fa-circle"></i>
                                            </span>
                                        <?php else: ?>
                                            <span class="badge-status read">
                                                <i class="fas fa-check-circle"></i>
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <strong><?= $msg->nama ?></strong><br>
                                        <small class="text-muted"><?= $msg->email ?></small>
                                    </td>
                                    <td>
                                        <?= $msg->subjek ?><br>
                                        <small class="text-muted"><?= substr($msg->pesan, 0, 50) ?>...</small>
                                    </td>
                                    <td>
                                        <small class="text-muted"><?= date('d M Y, H:i', strtotime($msg->tanggal)) ?></small>
                                    </td>
                                    <td>
                                        <?php if ($msg->lampiran): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-paperclip"></i> Yes
                                            </span>
                                        <?php else: ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times"></i> No
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('admin/messages_detail/' . $msg->id) ?>"
                                            class="btn btn-sm btn-primary">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="<?= base_url('admin/delete_message/' . $msg->id) ?>"
                                            class="btn btn-sm btn-danger"
                                            onclick="return confirm('Delete this message?')">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center" style="color: var(--text-secondary); padding: 3rem;">
                                    <i class="fas fa-envelope-open fa-3x mb-3" style="opacity: 0.3;"></i>
                                    <p class="mb-0">No messages yet</p>
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Delete All -->
<div class="modal fade" id="deleteAllModal" tabindex="-1" aria-labelledby="deleteAllModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header border-0">
                <h5 class="modal-title" id="deleteAllModalLabel">
                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>
                    Confirm Delete All Messages
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-0">Are you sure you want to delete <strong>ALL messages</strong>?</p>
                <p class="text-danger mb-0 mt-2">
                    <i class="fas fa-info-circle me-1"></i>
                    This action cannot be undone! All messages and their attachments will be permanently deleted.
                </p>
            </div>
            <div class="modal-footer border-0">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i>Cancel
                </button>
                <a href="<?= base_url('admin/delete_all_messages') ?>" class="btn btn-danger">
                    <i class="fas fa-trash-alt me-1"></i>Yes, Delete All
                </a>
            </div>
        </div>
    </div>
</div>

<?php $this->load->view('admin/templates/admin_footer'); ?>