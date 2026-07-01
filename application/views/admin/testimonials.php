<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2rem;
        flex-wrap: wrap;
        gap: 1rem;
    }

    .page-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -.02em;
        margin: 0;
    }

    .header-actions {
        display: flex;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-generate {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .625rem 1.25rem;
        background: var(--accent);
        color: #fff;
        border: none;
        border-radius: 10px;
        font-weight: 700;
        font-size: .875rem;
        cursor: pointer;
        transition: all .2s;
    }

    .btn-generate:hover {
        background: var(--accent-dk);
        transform: translateY(-1px);
        box-shadow: 0 4px 16px rgba(37, 99, 235, .25);
    }

    /* ── Link Modal ─── */
    .link-modal-overlay {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, .5);
        z-index: 10000;
        align-items: center;
        justify-content: center;
        backdrop-filter: blur(4px);
    }

    .link-modal-overlay.active {
        display: flex;
    }

    .link-modal {
        background: #fff;
        border-radius: 20px;
        padding: 2rem;
        max-width: 520px;
        width: 92%;
        box-shadow: 0 24px 48px rgba(0, 0, 0, .15);
        animation: modalIn .25s ease;
    }

    @keyframes modalIn {
        from {
            transform: scale(.95) translateY(10px);
            opacity: 0;
        }

        to {
            transform: scale(1) translateY(0);
            opacity: 1;
        }
    }

    .link-modal-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #eff6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--accent);
        font-size: 1.25rem;
        margin-bottom: 1rem;
    }

    .link-modal h3 {
        font-size: 1.125rem;
        font-weight: 800;
        margin-bottom: .5rem;
    }

    .link-modal p {
        font-size: .875rem;
        color: var(--muted);
        margin-bottom: 1.25rem;
        line-height: 1.6;
    }

    .link-copy-box {
        display: flex;
        gap: .5rem;
        margin-bottom: 1rem;
    }

    .link-copy-input {
        flex: 1;
        padding: .625rem .875rem;
        border: 1.5px solid var(--border);
        border-radius: 9px;
        font-size: .8125rem;
        font-family: 'Courier New', monospace;
        color: var(--ink);
        background: var(--surface);
        outline: none;
    }

    .link-copy-input:focus {
        border-color: var(--accent);
    }

    .btn-copy {
        padding: .625rem 1rem;
        background: var(--ink);
        color: #fff;
        border: none;
        border-radius: 9px;
        font-weight: 700;
        font-size: .8125rem;
        cursor: pointer;
        transition: all .2s;
        white-space: nowrap;
        display: flex;
        align-items: center;
        gap: .375rem;
    }

    .btn-copy:hover {
        background: #1e293b;
    }

    .btn-copy.copied {
        background: #16a34a;
    }

    .link-modal-footer {
        display: flex;
        justify-content: flex-end;
    }

    .btn-close-modal {
        padding: .5rem 1.25rem;
        background: var(--surface);
        border: 1.5px solid var(--border);
        border-radius: 9px;
        font-weight: 600;
        font-size: .875rem;
        cursor: pointer;
        color: var(--ink-2);
        transition: all .2s;
    }

    .btn-close-modal:hover {
        background: #fff;
        border-color: var(--accent);
    }

    /* ── Stats Bar ─── */
    .stats-bar {
        display: flex;
        gap: 1rem;
        margin-bottom: 1.5rem;
        flex-wrap: wrap;
    }

    .stat-chip {
        display: flex;
        align-items: center;
        gap: .5rem;
        padding: .5rem 1rem;
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 50px;
        font-size: .8125rem;
        font-weight: 600;
        color: var(--ink-2);
    }

    .stat-chip .count {
        background: var(--surface);
        padding: .125rem .5rem;
        border-radius: 50px;
        font-weight: 800;
        font-size: .75rem;
    }

    .stat-chip.active .count {
        background: #dcfce7;
        color: #166534;
    }

    .stat-chip.pending .count {
        background: #fef3c7;
        color: #92400e;
    }

    .stat-chip.unused .count {
        background: #e0e7ff;
        color: #3730a3;
    }

    /* ── Testimonial Grid ─── */
    .testi-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
        gap: 1.25rem;
    }

    .testi-item {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem;
        transition: all .3s;
        position: relative;
    }

    .testi-item:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px rgba(0, 0, 0, .08);
    }

    .testi-item.placeholder {
        border-style: dashed;
        opacity: .7;
    }

    .testi-badges {
        display: flex;
        gap: .375rem;
        margin-bottom: .75rem;
        flex-wrap: wrap;
    }

    .testi-badge {
        display: inline-block;
        font-size: .6875rem;
        padding: .2rem .625rem;
        border-radius: 50px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .badge-pending {
        background: #fef3c7;
        color: #92400e;
    }

    .badge-client {
        background: #e0e7ff;
        color: #3730a3;
    }

    .badge-admin {
        background: #f1f5f9;
        color: #475569;
    }

    .badge-unused {
        background: #f3e8ff;
        color: #6b21a8;
    }

    .testi-stars {
        color: #fbbf24;
        margin-bottom: .5rem;
        font-size: .875rem;
    }

    .testi-text {
        font-size: .9375rem;
        color: var(--ink-2);
        line-height: 1.7;
        font-style: italic;
        margin-bottom: 1rem;
    }

    .testi-author {
        display: flex;
        align-items: center;
        gap: .75rem;
        margin-bottom: 1rem;
    }

    .author-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        background: var(--surface);
        border: 1px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 800;
        color: var(--accent);
        font-size: .875rem;
        overflow: hidden;
        flex-shrink: 0;
    }

    .author-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .author-name {
        font-weight: 700;
        font-size: .9375rem;
        color: var(--ink);
    }

    .author-role {
        font-size: .8125rem;
        color: var(--muted);
    }

    .testi-actions {
        display: flex;
        gap: .5rem;
    }

    .testi-actions .btn {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .375rem;
        padding: .5rem;
        border-radius: 9px;
        font-weight: 600;
        font-size: .8125rem;
        cursor: pointer;
        transition: all .2s;
        border: 1.5px solid;
        text-decoration: none;
    }

    .btn-toggle-on {
        background: #f0fdf4;
        border-color: #86efac;
        color: #166534;
    }

    .btn-toggle-on:hover {
        background: #dcfce7;
    }

    .btn-toggle-off {
        background: #fefce8;
        border-color: #fde68a;
        color: #92400e;
    }

    .btn-toggle-off:hover {
        background: #fef3c7;
    }

    .btn-delete {
        background: #fef2f2;
        border-color: #fecaca;
        color: #991b1b;
    }

    .btn-delete:hover {
        background: #fee2e2;
    }

    /* Placeholder card for unused tokens */
    .placeholder-info {
        text-align: center;
        padding: 1rem 0;
    }

    .placeholder-icon {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        background: #f3e8ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: #7c3aed;
        margin: 0 auto .75rem;
    }

    .placeholder-info h4 {
        font-size: .9375rem;
        font-weight: 700;
        margin-bottom: .25rem;
    }

    .placeholder-info p {
        font-size: .8125rem;
        color: var(--muted);
        line-height: 1.6;
        margin-bottom: .75rem;
    }

    .placeholder-link {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        padding: .375rem .75rem;
        background: #f3e8ff;
        border-radius: 6px;
        font-size: .75rem;
        font-family: 'Courier New', monospace;
        color: #6b21a8;
        word-break: break-all;
        cursor: pointer;
        transition: background .2s;
    }

    .placeholder-link:hover {
        background: #e9d5ff;
    }

    .testi-date {
        font-size: .75rem;
        color: var(--muted);
        margin-bottom: .5rem;
    }

    /* Empty state */
    .empty-state {
        text-align: center;
        padding: 4rem 2rem;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--border);
        margin-bottom: 1rem;
    }

    .empty-state h3 {
        font-size: 1.125rem;
        font-weight: 700;
        margin-bottom: .375rem;
    }

    .empty-state p {
        color: var(--muted);
        font-size: .875rem;
        margin-bottom: 1.5rem;
    }

    @media (max-width: 576px) {
        .testi-grid {
            grid-template-columns: 1fr;
        }

        .page-header {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>

<div class="page-header">
    <h2><i class="fas fa-star me-2"></i>Manage Testimoni</h2>
    <div class="header-actions">
        <button class="btn-generate" onclick="generateLink()" id="btnGenerate">
            <i class="fas fa-link"></i> Generate Link Testimoni
        </button>
    </div>
</div>

<?php if ($this->session->flashdata('success')): ?>
    <div class="alert alert-success alert-dismissible fade show" style="border-radius:12px;">
        <?= $this->session->flashdata('success') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php if ($this->session->flashdata('error')): ?>
    <div class="alert alert-danger alert-dismissible fade show" style="border-radius:12px;">
        <?= $this->session->flashdata('error') ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<?php
// Calculate stats
$total = count($testimonials);
$active = 0;
$pending = 0;
$unused = 0;
foreach ($testimonials as $t) {
    if (empty($t->isi) && !empty($t->token)) {
        $unused++;
    } elseif (!empty($t->isi) && !$t->is_active) {
        $pending++;
    } elseif ($t->is_active) {
        $active++;
    }
}
?>

<div class="stats-bar">
    <div class="stat-chip">
        <i class="fas fa-star"></i> Total
        <span class="count"><?= $total ?></span>
    </div>
    <div class="stat-chip active">
        <i class="fas fa-check-circle"></i> Aktif
        <span class="count"><?= $active ?></span>
    </div>
    <div class="stat-chip pending">
        <i class="fas fa-clock"></i> Menunggu Review
        <span class="count"><?= $pending ?></span>
    </div>
    <div class="stat-chip unused">
        <i class="fas fa-link"></i> Link Belum Diisi
        <span class="count"><?= $unused ?></span>
    </div>
</div>

<?php if (empty($testimonials)): ?>
    <div class="card">
        <div class="empty-state">
            <i class="fas fa-star"></i>
            <h3>Belum Ada Testimoni</h3>
            <p>Klik tombol "Generate Link Testimoni" untuk membuat link unik dan kirimkan ke klien Anda.</p>
        </div>
    </div>
<?php else: ?>
    <div class="testi-grid">
        <?php foreach ($testimonials as $t):
            $is_unused = empty($t->isi) && !empty($t->token);
            $is_pending = !empty($t->isi) && !$t->is_active;
            ?>
            <div class="testi-item <?= $is_unused ? 'placeholder' : '' ?>">
                <?php if ($is_unused): ?>
                    <!-- Unused token placeholder -->
                    <div class="testi-badges">
                        <span class="testi-badge badge-unused">Link Belum Diisi</span>
                    </div>
                    <div class="placeholder-info">
                        <div class="placeholder-icon">
                            <i class="fas fa-hourglass-half"></i>
                        </div>
                        <h4>Menunggu Client</h4>
                        <p>Link sudah dibuat tapi belum diisi oleh client.</p>
                        <div class="placeholder-link" onclick="copyToClipboard('<?= base_url('testimoni/' . $t->token) ?>', this)"
                            title="Klik untuk copy link">
                            <i class="fas fa-copy"></i>
                            <?= base_url('testimoni/' . $t->token) ?>
                        </div>
                    </div>
                    <div class="testi-date" style="text-align:center;margin-top:.75rem;">
                        <i class="fas fa-calendar-alt me-1"></i>
                        Dibuat: <?= date('d M Y H:i', strtotime($t->created_at)) ?>
                    </div>
                    <div class="testi-actions" style="margin-top:.75rem;">
                        <a href="<?= base_url('admin/testimonials/delete/' . $t->id) ?>" class="btn btn-delete"
                            onclick="return confirm('Hapus link testimoni ini?')">
                            <i class="fas fa-trash"></i> Hapus Link
                        </a>
                    </div>
                <?php else: ?>
                    <!-- Filled testimonial -->
                    <div class="testi-badges">
                        <?php if ($t->is_active): ?>
                            <span class="testi-badge badge-active">Aktif</span>
                        <?php elseif ($is_pending): ?>
                            <span class="testi-badge badge-pending">Menunggu Review</span>
                        <?php else: ?>
                            <span class="testi-badge badge-inactive">Nonaktif</span>
                        <?php endif; ?>
                        <?php if (isset($t->source) && $t->source === 'client'): ?>
                            <span class="testi-badge badge-client">Dari Client</span>
                        <?php else: ?>
                            <span class="testi-badge badge-admin">Dari Admin</span>
                        <?php endif; ?>
                    </div>
                    <div class="testi-stars">
                        <?= str_repeat('★', $t->rating) . str_repeat('☆', 5 - $t->rating) ?>
                    </div>
                    <div class="testi-text">"<?= htmlspecialchars($t->isi) ?>"</div>
                    <div class="testi-author">
                        <div class="author-avatar">
                            <?php if ($t->foto): ?>
                                <img src="<?= base_url('uploads/testimonials/' . $t->foto) ?>" alt="">
                            <?php else: ?>
                                <?= strtoupper(substr($t->nama, 0, 2)) ?>
                            <?php endif; ?>
                        </div>
                        <div>
                            <div class="author-name"><?= htmlspecialchars($t->nama) ?></div>
                            <div class="author-role">
                                <?= htmlspecialchars($t->jabatan) ?>
                                <?= $t->perusahaan ? ', ' . htmlspecialchars($t->perusahaan) : '' ?>
                            </div>
                        </div>
                    </div>
                    <div class="testi-date">
                        <i class="fas fa-calendar-alt me-1"></i>
                        <?= date('d M Y H:i', strtotime($t->created_at)) ?>
                    </div>
                    <div class="testi-actions">
                        <?php if ($t->is_active): ?>
                            <a href="<?= base_url('admin/testimonials/toggle/' . $t->id) ?>" class="btn btn-toggle-off">
                                <i class="fas fa-eye-slash"></i> Nonaktifkan
                            </a>
                        <?php else: ?>
                            <a href="<?= base_url('admin/testimonials/toggle/' . $t->id) ?>" class="btn btn-toggle-on">
                                <i class="fas fa-check-circle"></i> Aktifkan
                            </a>
                        <?php endif; ?>
                        <a href="<?= base_url('admin/testimonials/delete/' . $t->id) ?>" class="btn btn-delete"
                            onclick="return confirm('Hapus testimoni dari <?= htmlspecialchars($t->nama, ENT_QUOTES) ?>?')">
                            <i class="fas fa-trash"></i> Hapus
                        </a>
                    </div>
                <?php endif; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Link Generated Modal -->
<div class="link-modal-overlay" id="linkModal">
    <div class="link-modal">
        <div class="link-modal-icon">
            <i class="fas fa-link"></i>
        </div>
        <h3>Link Testimoni Berhasil Dibuat!</h3>
        <p>Kirimkan link berikut ke klien Anda. Mereka bisa mengisi form testimoni melalui link ini (1 kali pakai).</p>
        <div class="link-copy-box">
            <input type="text" class="link-copy-input" id="generatedLink" readonly>
            <button class="btn-copy" id="btnCopyLink" onclick="copyGeneratedLink()">
                <i class="fas fa-copy"></i> Copy
            </button>
        </div>
        <div class="link-modal-footer">
            <button class="btn-close-modal" onclick="closeLinkModal()">Tutup</button>
        </div>
    </div>
</div>

<script>
    // Generate new testimonial link
    function generateLink() {
        var btn = document.getElementById('btnGenerate');
        btn.disabled = true;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Generating...';

        fetch('<?= base_url('admin/testimonials/generate_link') ?>', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded',
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-link"></i> Generate Link Testimoni';

                if (data.success) {
                    document.getElementById('generatedLink').value = data.link;
                    document.getElementById('linkModal').classList.add('active');
                } else {
                    alert('Gagal generate link: ' + (data.message || 'Unknown error'));
                }
            })
            .catch(function (err) {
                btn.disabled = false;
                btn.innerHTML = '<i class="fas fa-link"></i> Generate Link Testimoni';
                alert('Error: ' + err.message);
            });
    }

    // Copy generated link
    function copyGeneratedLink() {
        var input = document.getElementById('generatedLink');
        input.select();
        input.setSelectionRange(0, 99999);
        navigator.clipboard.writeText(input.value).then(function () {
            var btn = document.getElementById('btnCopyLink');
            btn.classList.add('copied');
            btn.innerHTML = '<i class="fas fa-check"></i> Copied!';
            setTimeout(function () {
                btn.classList.remove('copied');
                btn.innerHTML = '<i class="fas fa-copy"></i> Copy';
            }, 2000);
        });
    }

    // Copy any link to clipboard
    function copyToClipboard(text, el) {
        navigator.clipboard.writeText(text).then(function () {
            var original = el.innerHTML;
            el.innerHTML = '<i class="fas fa-check"></i> Copied!';
            el.style.background = '#dcfce7';
            el.style.color = '#166534';
            setTimeout(function () {
                el.innerHTML = original;
                el.style.background = '';
                el.style.color = '';
            }, 1500);
        });
    }

    // Close modal
    function closeLinkModal() {
        document.getElementById('linkModal').classList.remove('active');
        // Reload to show the new link in the list
        window.location.reload();
    }

    // Close on overlay click
    document.getElementById('linkModal').addEventListener('click', function (e) {
        if (e.target === this) closeLinkModal();
    });
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>