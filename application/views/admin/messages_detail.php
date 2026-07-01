<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .message-subject {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--primary-color);
        margin-bottom: 1rem;
        letter-spacing: -0.02em;
    }

    .message-meta {
        color: var(--text-secondary);
        font-size: 0.9375rem;
    }

    .message-meta strong {
        color: var(--text-primary);
    }

    .message-body {
        padding: 1.5rem 0;
        font-size: 1rem;
    }

    .message-actions {
        display: flex;
        gap: 0.75rem;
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
    <div class="mb-4">
        <a href="<?= base_url('admin/messages') ?>" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Messages
        </a>
    </div>

    <?php if ($message): ?>
        <div class="card">
            <div class="card-body">
                <div class="message-header">
                    <div class="d-flex justify-content-between align-items-start mb-4">
                        <div>
                            <h3 class="message-subject"><?= $message->subjek ?></h3>
                            <div class="message-meta">
                                <span class="me-3">
                                    <i class="fas fa-user me-2"></i>
                                    <strong><?= $message->nama ?></strong>
                                </span>
                                <span class="me-3">
                                    <i class="fas fa-envelope me-2"></i>
                                    <?= $message->email ?>
                                </span>
                                <span>
                                    <i class="fas fa-calendar me-2"></i>
                                    <?= date('d F Y, H:i', strtotime($message->tanggal)) ?>
                                </span>
                            </div>
                        </div>
                        <a href="<?= base_url('admin/delete_message/' . $message->id) ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this message?')">
                            <i class="fas fa-trash me-1"></i>Delete
                        </a>
                    </div>
                </div>

                <hr style="border-color: var(--border);">

                <!-- Lampiran Section -->
                <?php if ($message->lampiran): ?>
                    <div class="attachment-section mb-4">
                        <h5 class="mb-3">
                            <i class="fas fa-paperclip me-2"></i>Attachment
                        </h5>
                        <div class="card" style="background: var(--light-bg);">
                            <div class="card-body">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="d-flex align-items-center">
                                        <?php
                                        $ext = pathinfo($message->lampiran, PATHINFO_EXTENSION);
                                        $icon = 'fa-file';
                                        if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif'])) {
                                            $icon = 'fa-file-image';
                                        } elseif (in_array($ext, ['pdf'])) {
                                            $icon = 'fa-file-pdf';
                                        } elseif (in_array($ext, ['doc', 'docx'])) {
                                            $icon = 'fa-file-word';
                                        }
                                        ?>
                                        <i class="fas <?= $icon ?> fa-2x me-3" style="color: var(--primary-color);"></i>
                                        <div>
                                            <strong><?= $message->lampiran ?></strong><br>
                                            <small class="text-muted">
                                                <?php
                                                $file_path = './uploads/messages/' . $message->lampiran;
                                                if (file_exists($file_path)) {
                                                    echo number_format(filesize($file_path) / 1024, 2) . ' KB';
                                                }
                                                ?>
                                            </small>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="<?= base_url('uploads/messages/' . $message->lampiran) ?>"
                                            class="btn btn-sm btn-primary me-2"
                                            target="_blank">
                                            <i class="fas fa-eye me-1"></i>View
                                        </a>
                                        <a href="<?= base_url('uploads/messages/' . $message->lampiran) ?>"
                                            class="btn btn-sm btn-success"
                                            download>
                                            <i class="fas fa-download me-1"></i>Download
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <hr style="border-color: var(--border);">
                <?php endif; ?>

                <div class="message-body">
                    <p style="white-space: pre-line; color: var(--text-primary); line-height: 1.8;">
                        <?= $message->pesan ?>
                    </p>
                </div>

                <hr style="border-color: var(--border); margin-top: 2rem;">

                <div class="message-actions">
                    <a href="mailto:<?= $message->email ?>?subject=Re: <?= urlencode($message->subjek) ?>"
                        class="btn btn-primary">
                        <i class="fas fa-reply me-2"></i>Reply via Email
                    </a>
                </div>
            </div>
        </div>
    <?php else: ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-exclamation-triangle fa-3x mb-3" style="color: var(--text-secondary);"></i>
                <p class="text-muted">Message not found</p>
                <a href="<?= base_url('admin/messages') ?>" class="btn btn-secondary mt-3">
                    Back to Messages
                </a>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php $this->load->view('admin/templates/admin_footer'); ?>