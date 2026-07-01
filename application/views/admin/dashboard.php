<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
        border-radius: 20px;
        padding: 2rem 2.25rem;
        margin-bottom: 1.75rem;
        position: relative;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 1.25rem;
    }

    .welcome-banner::before {
        content: '';
        position: absolute;
        top: -80px;
        right: -80px;
        width: 300px;
        height: 300px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(96, 165, 250, .15) 0%, transparent 65%);
        pointer-events: none;
    }

    .welcome-banner::after {
        content: '';
        position: absolute;
        bottom: -60px;
        left: 30%;
        width: 200px;
        height: 200px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(37, 99, 235, .12) 0%, transparent 65%);
        pointer-events: none;
    }

    .welcome-text {
        position: relative;
        z-index: 1;
    }

    .welcome-text h3 {
        font-size: 1.5rem;
        font-weight: 800;
        color: #fff;
        letter-spacing: -.02em;
        margin-bottom: .375rem;
    }

    .welcome-text p {
        color: rgba(255, 255, 255, .6);
        font-size: .9375rem;
        margin: 0;
    }

    .welcome-actions {
        display: flex;
        gap: .75rem;
        flex-wrap: wrap;
        position: relative;
        z-index: 1;
    }

    .btn-wb {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        padding: .625rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: .875rem;
        text-decoration: none;
        transition: all .2s;
    }

    .btn-wb-primary {
        background: #2563eb;
        color: #fff;
        box-shadow: 0 4px 14px rgba(37, 99, 235, .4);
    }

    .btn-wb-primary:hover {
        background: #1d4ed8;
        color: #fff;
        transform: translateY(-1px);
    }

    .btn-wb-ghost {
        background: rgba(255, 255, 255, .1);
        color: rgba(255, 255, 255, .85);
        border: 1px solid rgba(255, 255, 255, .2);
    }

    .btn-wb-ghost:hover {
        background: rgba(255, 255, 255, .18);
        color: #fff;
    }

    /* Stat Cards */
    .stats-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 1rem;
        margin-bottom: 1.75rem;
    }

    .stat-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.375rem 1.5rem;
        transition: all .25s;
        cursor: default;
    }

    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 24px rgba(15, 23, 42, .08);
    }

    .stat-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        margin-bottom: .875rem;
    }

    .stat-ic {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.125rem;
        flex-shrink: 0;
    }

    .ic-blue {
        background: #dbeafe;
        color: #1e40af;
    }

    .ic-green {
        background: #dcfce7;
        color: #166534;
    }

    .ic-orange {
        background: #fed7aa;
        color: #9a3412;
    }

    .ic-purple {
        background: #e9d5ff;
        color: #6b21a8;
    }

    .ic-cyan {
        background: #cffafe;
        color: #155e75;
    }

    .ic-rose {
        background: #ffe4e6;
        color: #9f1239;
    }

    .stat-val {
        font-size: 1.875rem;
        font-weight: 800;
        color: var(--ink);
        letter-spacing: -.03em;
        line-height: 1;
    }

    .stat-lbl {
        font-size: .875rem;
        color: var(--muted);
        font-weight: 500;
        margin-top: .25rem;
    }

    .stat-link {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .8rem;
        font-weight: 600;
        color: var(--accent);
        text-decoration: none;
        margin-top: .625rem;
    }

    .stat-link:hover {
        text-decoration: underline;
    }

    /* Quick Actions */
    .qa-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1rem;
    }

    .qa-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 1.25rem 1.375rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        text-decoration: none;
        color: var(--ink-2);
        font-weight: 600;
        font-size: .9375rem;
        transition: all .2s;
    }

    .qa-card:hover {
        border-color: var(--accent);
        color: var(--accent);
        transform: translateY(-2px);
        box-shadow: 0 6px 16px rgba(37, 99, 235, .1);
    }

    .qa-ic {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        background: var(--surface);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.0625rem;
        flex-shrink: 0;
        color: var(--muted);
        transition: all .2s;
    }

    .qa-card:hover .qa-ic {
        background: var(--accent-lt);
        color: var(--accent);
    }

    /* Two-col layout */
    .dash-grid {
        display: grid;
        grid-template-columns: 1fr 340px;
        gap: 1.5rem;
        margin-top: 1.75rem;
    }

    .dash-card {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
    }

    .dash-card-head {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
    }

    .dash-card-title {
        font-size: .9375rem;
        font-weight: 700;
        color: var(--ink);
        margin: 0;
    }

    .dash-card-body {
        padding: 0;
    }

    .msg-row {
        display: flex;
        align-items: flex-start;
        gap: .875rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
        transition: background .15s;
    }

    .msg-row:last-child {
        border-bottom: none;
    }

    .msg-row:hover {
        background: var(--surface);
    }

    .msg-av {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: #eff6ff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: var(--accent);
        font-size: .875rem;
        flex-shrink: 0;
    }

    .msg-name {
        font-size: .9rem;
        font-weight: 700;
        color: var(--ink);
    }

    .msg-sub {
        font-size: .8125rem;
        color: var(--muted);
        margin-top: .125rem;
    }

    .msg-time {
        font-size: .75rem;
        color: var(--muted-2);
        margin-left: auto;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .dot-unread {
        width: 8px;
        height: 8px;
        background: #2563eb;
        border-radius: 50%;
        flex-shrink: 0;
        margin-top: 5px;
    }

    /* Status checklist */
    .chk-row {
        display: flex;
        align-items: center;
        gap: .875rem;
        padding: 1rem 1.5rem;
        border-bottom: 1px solid var(--border);
    }

    .chk-row:last-child {
        border-bottom: none;
    }

    .chk-ic {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .875rem;
        flex-shrink: 0;
    }

    .chk-ok {
        background: #dcfce7;
        color: #166534;
    }

    .chk-warn {
        background: #fef9c3;
        color: #854d0e;
    }

    .chk-name {
        font-size: .9rem;
        font-weight: 600;
        color: var(--ink);
    }

    .chk-sub {
        font-size: .8rem;
        color: var(--muted);
    }

    @media (max-width: 1200px) {
        .stats-row {
            grid-template-columns: repeat(3, 1fr);
        }
    }

    @media (max-width: 900px) {
        .dash-grid {
            grid-template-columns: 1fr;
        }

        .qa-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }

    @media (max-width: 576px) {
        .stats-row {
            grid-template-columns: repeat(2, 1fr);
        }

        .qa-grid {
            grid-template-columns: 1fr;
        }

        .welcome-banner {
            padding: 1.5rem;
        }
    }
</style>

<!-- Welcome Banner -->
<div class="welcome-banner">
    <div class="welcome-text">
        <h3>Selamat datang, <?= $this->session->userdata('admin_username') ?>! 👋</h3>
        <p>Kelola konten website bisnis Anda dari sini.</p>
    </div>
    <div class="welcome-actions">
        <a href="<?= base_url() ?>" target="_blank" class="btn-wb btn-wb-primary">
            <i class="fas fa-external-link-alt"></i> Lihat Website
        </a>
        <a href="<?= base_url('admin/profile') ?>" class="btn-wb btn-wb-ghost">
            <i class="fas fa-cog"></i> Pengaturan
        </a>
    </div>
</div>

<!-- Stats -->
<div class="stats-row">
    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-val"><?= isset($total_projects) ? $total_projects : 0 ?></div>
                <div class="stat-lbl">Portfolio</div>
            </div>
            <div class="stat-ic ic-blue"><i class="fas fa-briefcase"></i></div>
        </div>
        <a href="<?= base_url('admin/projects') ?>" class="stat-link">
            Kelola <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
        </a>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-val"><?= isset($total_services) ? $total_services : 0 ?></div>
                <div class="stat-lbl">Services</div>
            </div>
            <div class="stat-ic ic-green"><i class="fas fa-concierge-bell"></i></div>
        </div>
        <a href="<?= base_url('admin/services') ?>" class="stat-link">
            Kelola <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
        </a>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-val"><?= isset($total_pricing) ? $total_pricing : 0 ?></div>
                <div class="stat-lbl">Paket Harga</div>
            </div>
            <div class="stat-ic ic-orange"><i class="fas fa-tags"></i></div>
        </div>
        <a href="<?= base_url('admin/pricing') ?>" class="stat-link">
            Kelola <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
        </a>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-val"><?= isset($total_testimonials) ? $total_testimonials : 0 ?></div>
                <div class="stat-lbl">Testimoni</div>
            </div>
            <div class="stat-ic ic-purple"><i class="fas fa-star"></i></div>
        </div>
        <a href="<?= base_url('admin/testimonials') ?>" class="stat-link">
            Kelola <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
        </a>
    </div>
    <div class="stat-card">
        <div class="stat-top">
            <div>
                <div class="stat-val"><?= isset($total_messages) ? $total_messages : 0 ?></div>
                <div class="stat-lbl">Pesan Masuk</div>
            </div>
            <div class="stat-ic ic-cyan"><i class="fas fa-envelope"></i></div>
        </div>
        <a href="<?= base_url('admin/messages') ?>" class="stat-link">
            Lihat Semua <i class="fas fa-arrow-right" style="font-size:.7rem;"></i>
        </a>
    </div>
</div>

<!-- Quick Actions -->
<div style="font-size:.8125rem;font-weight:700;letter-spacing:.06em;text-transform:uppercase;color:var(--muted);margin-bottom:.875rem;">
    Quick Actions
</div>
<div class="qa-grid">
    <a href="<?= base_url('admin/services') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-concierge-bell"></i></div>
        <span>Kelola Services</span>
    </a>
    <a href="<?= base_url('admin/projects') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-plus-circle"></i></div>
        <span>Tambah Portfolio</span>
    </a>
    <a href="<?= base_url('admin/pricing') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-tags"></i></div>
        <span>Kelola Pricing</span>
    </a>
    <a href="<?= base_url('admin/testimonials') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-star"></i></div>
        <span>Kelola Testimoni</span>
    </a>
    <a href="<?= base_url('admin/messages') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-envelope-open"></i></div>
        <span>Lihat Pesan</span>
    </a>
    <a href="<?= base_url('admin/profile') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-building"></i></div>
        <span>Profil Bisnis</span>
    </a>
    <a href="<?= base_url('admin/team') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-users"></i></div>
        <span>Anggota Tim</span>
    </a>
    <a href="<?= base_url('admin/dev_quotes') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-quote-left"></i></div>
        <span>Developer Quotes</span>
    </a>
    <a href="<?= base_url('admin/social_links') ?>" class="qa-card">
        <div class="qa-ic"><i class="fas fa-share-alt"></i></div>
        <span>Social Links</span>
    </a>
</div>

<!-- Two-col: Messages + Checklist -->
<div class="dash-grid">
    <!-- Recent Messages -->
    <div class="dash-card">
        <div class="dash-card-head">
            <h6 class="dash-card-title"><i class="fas fa-envelope me-2" style="color:var(--accent);"></i>Pesan Terbaru</h6>
            <a href="<?= base_url('admin/messages') ?>" style="font-size:.8125rem;font-weight:600;color:var(--accent);text-decoration:none;">
                Lihat Semua →
            </a>
        </div>
        <div class="dash-card-body">
            <?php if (!empty($recent_messages)): ?>
                <?php foreach ($recent_messages as $msg): ?>
                    <a href="<?= base_url('admin/messages') ?>" style="text-decoration:none;">
                        <div class="msg-row">
                            <?php if (!$msg->status == 'dibaca'): ?>
                                <div class="dot-unread"></div>
                            <?php endif; ?>
                            <div class="msg-av"><?= strtoupper(substr($msg->nama, 0, 1)) ?></div>
                            <div style="flex:1;min-width:0;">
                                <div class="msg-name"><?= htmlspecialchars($msg->nama) ?></div>
                                <div class="msg-sub"><?= htmlspecialchars(substr($msg->pesan ?? $msg->subjek ?? '-', 0, 55)) ?>...</div>
                            </div>
                            <div class="msg-time"><?= isset($msg->tanggal) ? date('d M', strtotime($msg->tanggal)) : (isset($msg->created_at) ? date('d M', strtotime($msg->created_at)) : '') ?></div>
                        </div>
                    </a>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="padding:2.5rem;text-align:center;color:var(--muted);">
                    <i class="fas fa-inbox fa-2x mb-2 d-block opacity-25"></i>
                    <p style="font-size:.9rem;margin:0;">Belum ada pesan masuk</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Status Checklist -->
    <div class="dash-card" style="align-self: start;">
        <div class="dash-card-head">
            <h6 class="dash-card-title"><i class="fas fa-check-circle me-2" style="color:#16a34a;"></i>Status Konten</h6>
        </div>
        <div class="dash-card-body">
            <?php
            $checks = [
                ['Services', $total_services > 0, 'admin/services', $total_services . ' item'],
                ['Portfolio', $total_projects > 0, 'admin/projects', $total_projects . ' item'],
                ['Pricing', $total_pricing > 0, 'admin/pricing', $total_pricing . ' paket'],
                ['Testimoni', $total_testimonials > 0, 'admin/testimonials', $total_testimonials . ' item'],
                ['Anggota Tim', isset($total_team) && $total_team > 0, 'admin/team', (isset($total_team) ? $total_team : 0) . ' anggota'],
                ['Social Links', isset($total_social) && $total_social > 0, 'admin/social_links', 'Terhubung'],
            ];
            foreach ($checks as $ch):
            ?>
                <div class="chk-row">
                    <div class="chk-ic <?= $ch[1] ? 'chk-ok' : 'chk-warn' ?>">
                        <i class="fas fa-<?= $ch[1] ? 'check' : 'exclamation' ?>"></i>
                    </div>
                    <div style="flex:1;">
                        <div class="chk-name"><?= $ch[0] ?></div>
                        <div class="chk-sub"><?= $ch[1] ? $ch[3] : 'Belum diisi' ?></div>
                    </div>
                    <?php if (!$ch[1]): ?>
                        <a href="<?= base_url($ch[2]) ?>" style="font-size:.75rem;font-weight:700;color:var(--accent);text-decoration:none;white-space:nowrap;">
                            Isi Sekarang
                        </a>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php $this->load->view('admin/templates/admin_footer'); ?>