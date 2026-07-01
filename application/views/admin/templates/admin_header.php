<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? $page_title : 'Admin' ?> — Panel Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/devicons/devicon@latest/devicon.min.css">
    <style>
        :root {
            --accent: #2563eb;
            --accent-dk: #1d4ed8;
            --accent-lt: #eff6ff;
            --ink: #0f172a;
            --ink-2: #334155;
            --muted: #64748b;
            --border: #e2e8f0;
            --surface: #f8fafc;
            --white: #ffffff;
            --sidebar-w: 260px;
            --sidebar-collapsed: 68px;
            --topbar-h: 64px;
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: var(--surface);
            color: var(--ink);
            -webkit-font-smoothing: antialiased;
            overflow-x: hidden;
        }

        /* ══ SIDEBAR ════════════════════════════════ */
        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-w);
            background: var(--white);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            z-index: 1000;
            transition: width .28s cubic-bezier(.4, 0, .2, 1), transform .28s cubic-bezier(.4, 0, .2, 1);
            overflow: visible;
        }

        body.sidebar-collapsed .sidebar {
            width: var(--sidebar-collapsed);
        }

        /* Brand */
        .sb-brand {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: 1.125rem 1.125rem;
            border-bottom: 1px solid var(--border);
            min-height: var(--topbar-h);
            flex-shrink: 0;
            overflow: hidden;
        }

        .sb-logo-img {
            height: 36px;
            width: auto;
            max-width: 120px;
            object-fit: contain;
            flex-shrink: 0;
            display: block;
        }

        .sb-logo-icon {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--accent);
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: .9rem;
        }

        .sb-brand-text {
            overflow: hidden;
            transition: opacity .2s, width .28s;
            white-space: nowrap;
        }

        .sb-brand-name {
            font-weight: 800;
            font-size: .9375rem;
            color: var(--ink);
            letter-spacing: -.02em;
            line-height: 1.15;
        }

        .sb-brand-name span {
            color: var(--accent);
        }

        .sb-brand-sub {
            font-size: .7rem;
            color: var(--muted);
        }

        body.sidebar-collapsed .sb-brand-text {
            opacity: 0;
            width: 0;
        }

        /* Toggle button inside sidebar */
        .sb-toggle {
            position: absolute;
            top: 50%;
            right: -14px;
            transform: translateY(-50%);
            width: 28px;
            height: 28px;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--muted);
            font-size: .75rem;
            transition: all .2s;
            z-index: 1001;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .1);
        }

        .sb-toggle:hover {
            background: var(--accent);
            color: #fff;
            border-color: var(--accent);
        }

        .sb-toggle i {
            transition: transform .28s;
        }

        body.sidebar-collapsed .sb-toggle i {
            transform: rotate(180deg);
        }

        /* Section label */
        .sb-section {
            font-size: .65rem;
            font-weight: 700;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            padding: 1.125rem 1.125rem .375rem;
            overflow: hidden;
            white-space: nowrap;
            transition: opacity .2s;
        }

        body.sidebar-collapsed .sb-section {
            opacity: 0;
        }

        /* Menu */
        .sb-menu {
            list-style: none;
            padding: .375rem 0;
            flex: 1;
            overflow-y: auto;
            overflow-x: hidden;
        }

        .sb-menu::-webkit-scrollbar {
            width: 4px;
        }

        .sb-menu::-webkit-scrollbar-track {
            background: transparent;
        }

        .sb-menu::-webkit-scrollbar-thumb {
            background: var(--border);
            border-radius: 4px;
        }

        .sb-menu li {
            margin: .125rem .625rem;
        }

        .sb-menu a {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding: .5625rem .75rem;
            border-radius: 10px;
            color: var(--muted);
            font-weight: 500;
            font-size: .9rem;
            text-decoration: none;
            transition: all .2s;
            white-space: nowrap;
            overflow: hidden;
        }

        .sb-menu a i {
            width: 20px;
            text-align: center;
            font-size: .9375rem;
            flex-shrink: 0;
        }

        .sb-menu a span {
            overflow: hidden;
            transition: opacity .2s, width .28s;
        }

        body.sidebar-collapsed .sb-menu a span {
            opacity: 0;
            width: 0;
        }

        .sb-menu a:hover {
            background: var(--surface);
            color: var(--ink);
        }

        .sb-menu a.active {
            background: var(--accent-lt);
            color: var(--accent);
            font-weight: 600;
        }

        .sb-menu a.active i {
            color: var(--accent);
        }

        .badge-unread {
            margin-left: auto;
            background: #ef4444;
            color: #fff;
            border-radius: 50px;
            font-size: .65rem;
            font-weight: 700;
            padding: .15rem .5rem;
            min-width: 20px;
            text-align: center;
            flex-shrink: 0;
            transition: opacity .2s;
        }

        body.sidebar-collapsed .badge-unread {
            opacity: 0;
        }

        /* Tooltip on collapsed */
        body.sidebar-collapsed .sb-menu a {
            position: relative;
        }

        body.sidebar-collapsed .sb-menu a::after {
            content: attr(data-tooltip);
            position: absolute;
            left: calc(var(--sidebar-collapsed) - 4px);
            background: var(--ink);
            color: #fff;
            border-radius: 8px;
            padding: .375rem .875rem;
            font-size: .8125rem;
            font-weight: 600;
            white-space: nowrap;
            pointer-events: none;
            opacity: 0;
            transform: translateX(-4px);
            transition: all .15s;
            box-shadow: 0 4px 12px rgba(15, 23, 42, .15);
            z-index: 9999;
        }

        body.sidebar-collapsed .sb-menu a:hover::after {
            opacity: 1;
            transform: translateX(0);
        }

        /* ══ MAIN CONTENT ══════════════════════════ */
        .main-wrap {
            margin-left: var(--sidebar-w);
            min-height: 100vh;
            transition: margin .28s cubic-bezier(.4, 0, .2, 1);
        }

        body.sidebar-collapsed .main-wrap {
            margin-left: var(--sidebar-collapsed);
        }

        .topbar {
            position: sticky;
            top: 0;
            z-index: 990;
            background: var(--white);
            border-bottom: 1px solid var(--border);
            height: var(--topbar-h);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.75rem;
            box-shadow: 0 1px 8px rgba(15, 23, 42, .05);
        }

        .topbar-l {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .topbar-l h5 {
            margin: 0;
            font-weight: 700;
            color: var(--ink);
            font-size: 1rem;
        }

        .topbar-r {
            display: flex;
            align-items: center;
            gap: .875rem;
        }

        .btn-topbar {
            background: none;
            border: 1.5px solid var(--border);
            color: var(--muted);
            padding: .4375rem .625rem;
            border-radius: 9px;
            cursor: pointer;
            font-size: .9375rem;
            display: flex;
            align-items: center;
            gap: .375rem;
            transition: all .2s;
        }

        .btn-topbar:hover {
            border-color: var(--accent);
            color: var(--accent);
            background: var(--accent-lt);
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: .625rem;
        }

        .user-av {
            width: 36px;
            height: 36px;
            border-radius: 9px;
            background: var(--ink);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 700;
            font-size: .875rem;
            flex-shrink: 0;
        }

        .user-nm {
            font-weight: 600;
            color: var(--ink);
            font-size: .9rem;
        }

        .btn-logout {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--white);
            border: 1.5px solid var(--border);
            color: var(--ink-2);
            padding: .4375rem 1rem;
            border-radius: 9px;
            font-weight: 600;
            font-size: .875rem;
            cursor: pointer;
            transition: all .2s;
            text-decoration: none;
        }

        .btn-logout:hover {
            background: #fef2f2;
            border-color: #fca5a5;
            color: #dc2626;
        }

        .content-area {
            padding: 2rem;
        }

        /* ══ OVERLAY (mobile) ══════════════════════ */
        .sb-overlay {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .5);
            z-index: 999;
            backdrop-filter: blur(2px);
        }

        .sb-overlay.show {
            display: block;
        }

        /* ══ LOGOUT MODAL ══════════════════════════ */
        .logout-modal {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .5);
            z-index: 10000;
            align-items: center;
            justify-content: center;
        }

        .logout-modal.active {
            display: flex;
        }

        .logout-modal-box {
            background: #fff;
            border-radius: 20px;
            padding: 2rem;
            max-width: 380px;
            width: 90%;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .2);
        }

        /* ══ SHARED UI ═════════════════════════════ */
        .card {
            border: 1px solid var(--border);
            border-radius: 14px;
            background: var(--white);
            box-shadow: none;
        }

        .card-body {
            padding: 1.5rem;
        }

        .table thead th {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
            font-weight: 600;
            padding: 1rem;
            font-size: .875rem;
        }

        .table tbody td {
            padding: .9375rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--border);
        }

        .table tbody tr:last-child td {
            border-bottom: none;
        }

        .table tbody tr:hover {
            background: var(--surface);
        }

        .form-control,
        .form-select {
            border: 1.5px solid var(--border);
            border-radius: 9px;
            font-size: .9375rem;
            padding: .625rem .875rem;
            transition: border-color .2s, box-shadow .2s;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
        }

        /* ══ RESPONSIVE ════════════════════════════ */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(-100%);
                width: var(--sidebar-w) !important;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-wrap {
                margin-left: 0 !important;
            }

            body.sidebar-collapsed .sidebar {
                transform: translateX(-100%);
            }

            body.sidebar-collapsed .sidebar.show {
                transform: translateX(0);
                width: var(--sidebar-w) !important;
            }

            body.sidebar-collapsed .sb-brand-text {
                opacity: 1;
                width: auto;
            }

            body.sidebar-collapsed .sb-section {
                opacity: 1;
            }

            body.sidebar-collapsed .sb-menu a span {
                opacity: 1;
                width: auto;
            }

            body.sidebar-collapsed .badge-unread {
                opacity: 1;
            }

            .sb-toggle {
                display: none;
            }

            .btn-mob-menu {
                display: flex !important;
            }
        }

        @media (max-width: 576px) {
            .topbar {
                padding: 0 1rem;
            }

            .user-nm {
                display: none;
            }

            .content-area {
                padding: 1rem;
            }
        }

        .btn-mob-menu {
            display: none;
        }
    </style>
</head>

<body id="adminBody">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <!-- Toggle collapse (desktop) -->
        <button class="sb-toggle" id="sbToggle" onclick="toggleSidebar()" title="Toggle sidebar">
            <i class="fas fa-chevron-left" id="sbToggleIcon"></i>
        </button>

        <!-- Brand / Logo -->
        <div class="sb-brand">
            <?php
            $profile_data = $this->Profile_model->get_profile();
            $sb_lebar = (int)($profile_data->logo_lebar ?? 36);
            $sb_lebar = min(max($sb_lebar, 28), 40); // clamp 28-40px for sidebar
            $sb_radius = (int)($profile_data->logo_radius ?? 9);
            $sb_teks = !isset($profile_data->logo_tampil_teks) || $profile_data->logo_tampil_teks;
            ?>
            <?php if (!empty($profile_data->logo)): ?>
                <img src="<?= base_url('uploads/logo/' . $profile_data->logo) ?>"
                    class="sb-logo-img"
                    style="height:<?= $sb_lebar ?>px;"
                    alt="logo">
            <?php else: ?>
                <div class="sb-logo-icon"
                    style="width:<?= $sb_lebar ?>px;height:<?= $sb_lebar ?>px;border-radius:<?= $sb_radius ?>px;font-size:<?= round($sb_lebar * .44) ?>px;">
                    <?= htmlspecialchars($profile_data->logo_inisial ?? 'W') ?>
                </div>
            <?php endif; ?>
            <div class="sb-brand-text">
                <?php if ($sb_teks): ?>
                    <div class="sb-brand-name">
                        <?= htmlspecialchars($profile_data->nama_bisnis_1 ?? ($profile_data->nama_bisnis ?? 'WebCraft')) ?><span><?= htmlspecialchars($profile_data->nama_bisnis_2 ?? 'Studio') ?></span>
                    </div>
                <?php else: ?>
                    <div class="sb-brand-name"><?= htmlspecialchars($profile_data->nama_bisnis ?? 'Admin Panel') ?></div>
                <?php endif; ?>
                <div class="sb-brand-sub">Admin Panel</div>
            </div>
        </div>

        <!-- Menu -->
        <ul class="sb-menu">
            <div class="sb-section">Overview</div>
            <li>
                <a href="<?= base_url('admin/dashboard') ?>" class="<?= ($active_menu == 'dashboard') ? 'active' : '' ?>" data-tooltip="Dashboard">
                    <i class="fas fa-home"></i><span>Dashboard</span>
                </a>
            </li>

            <div class="sb-section">Konten Website</div>
            <li>
                <a href="<?= base_url('admin/profile') ?>" class="<?= ($active_menu == 'profile') ? 'active' : '' ?>" data-tooltip="Profil Bisnis">
                    <i class="fas fa-building"></i><span>Profil Bisnis</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/services') ?>" class="<?= ($active_menu == 'services') ? 'active' : '' ?>" data-tooltip="Services">
                    <i class="fas fa-concierge-bell"></i><span>Services</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/projects') ?>" class="<?= ($active_menu == 'projects') ? 'active' : '' ?>" data-tooltip="Portfolio">
                    <i class="fas fa-briefcase"></i><span>Portfolio</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/pricing') ?>" class="<?= ($active_menu == 'pricing') ? 'active' : '' ?>" data-tooltip="Pricing">
                    <i class="fas fa-tags"></i><span>Pricing</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/testimonials') ?>" class="<?= ($active_menu == 'testimonials') ? 'active' : '' ?>" data-tooltip="Testimoni">
                    <i class="fas fa-star"></i><span>Testimoni</span>
                </a>
            </li>

            <div class="sb-section">Tambahan</div>
            <li>
                <a href="<?= base_url('admin/social_links') ?>" class="<?= ($active_menu == 'social_links') ? 'active' : '' ?>" data-tooltip="Social Links">
                    <i class="fas fa-share-alt"></i><span>Social Links</span>
                </a>
            </li>

            <div class="sb-section">Tim & Konten</div>
            <li>
                <a href="<?= base_url('admin/team') ?>" class="<?= ($active_menu == 'team') ? 'active' : '' ?>" data-tooltip="Anggota Tim">
                    <i class="fas fa-users"></i><span>Anggota Tim</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/dev_quotes') ?>" class="<?= ($active_menu == 'dev_quotes') ? 'active' : '' ?>" data-tooltip="Developer Quotes">
                    <i class="fas fa-quote-left"></i><span>Developer Quotes</span>
                </a>
            </li>

            <div class="sb-section">CRM</div>
            <li>
                <a href="<?= base_url('admin/messages') ?>" class="<?= ($active_menu == 'messages') ? 'active' : '' ?>" data-tooltip="Pesan / Quote">
                    <i class="fas fa-envelope"></i><span>Pesan / Quote</span>
                    <?php if (isset($unread_messages) && $unread_messages > 0): ?>
                        <span class="badge-unread"><?= $unread_messages ?></span>
                    <?php endif; ?>
                </a>
            </li>

            <div class="sb-section">Server Tools</div>
            <li>
                <a href="<?= base_url('admin/open/ssh') ?>" class="<?= ($active_menu == 'ssh_gateway') ? 'active' : '' ?>" data-tooltip="SSH Web">
                    <i class="fas fa-terminal"></i><span>SSH</span>
                </a>
            </li>
            <li>
                <a href="<?= base_url('admin/open/ftp') ?>" class="<?= ($active_menu == 'ftp_gateway') ? 'active' : '' ?>" data-tooltip="FTP Web">
                    <i class="fas fa-folder-tree"></i><span>FTP</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- Overlay (mobile) -->
    <div class="sb-overlay" id="sbOverlay" onclick="closeMobileSidebar()"></div>

    <!-- Logout Modal -->
    <div class="logout-modal" id="logoutModal">
        <div class="logout-modal-box">
            <div style="width:48px;height:48px;border-radius:12px;background:#fee2e2;display:flex;align-items:center;justify-content:center;color:#dc2626;font-size:1.5rem;margin-bottom:1rem;">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <h5 style="font-weight:800;margin-bottom:.4rem;">Konfirmasi Logout</h5>
            <p style="color:var(--muted);margin-bottom:1.5rem;font-size:.9375rem;">Apakah Anda yakin ingin keluar dari panel admin?</p>
            <div style="display:flex;gap:.75rem;justify-content:flex-end;">
                <button style="padding:.625rem 1.25rem;border-radius:9px;font-weight:600;font-size:.875rem;border:1.5px solid var(--border);background:var(--surface);cursor:pointer;" onclick="closeLogoutModal()">Batal</button>
                <button style="padding:.625rem 1.25rem;border-radius:9px;font-weight:600;font-size:.875rem;border:none;background:#dc2626;color:#fff;cursor:pointer;" onclick="confirmLogout()">Ya, Logout</button>
            </div>
        </div>
    </div>

    <!-- Main -->
    <main class="main-wrap" id="mainWrap">
        <div class="topbar">
            <div class="topbar-l">
                <!-- Mobile menu toggle -->
                <button class="btn-topbar btn-mob-menu" id="mobMenuBtn" onclick="openMobileSidebar()">
                    <i class="fas fa-bars"></i>
                </button>
                <h5><?= isset($page_title) ? $page_title : 'Dashboard' ?></h5>
            </div>
            <div class="topbar-r">
                <?php $topbar_user = $this->session->userdata('admin_username') ?: ($this->session->userdata('gateway_admin_username') ?: 'Admin'); ?>
                <div class="user-chip">
                    <div class="user-av"><?= strtoupper(substr($topbar_user, 0, 1)) ?></div>
                    <span class="user-nm"><?= htmlspecialchars($topbar_user) ?></span>
                </div>
                <button onclick="showLogoutModal()" class="btn-logout">
                    <i class="fas fa-sign-out-alt"></i><span class="d-none d-sm-inline">Logout</span>
                </button>
            </div>
        </div>
        <div class="content-area">

            <script>
                // ── Sidebar collapse (desktop) ───────────────────────
                const STORAGE_KEY = 'sb_collapsed';
                const body = document.getElementById('adminBody');

                function toggleSidebar() {
                    body.classList.toggle('sidebar-collapsed');
                    localStorage.setItem(STORAGE_KEY, body.classList.contains('sidebar-collapsed') ? '1' : '0');
                }

                // Restore state on load
                if (localStorage.getItem(STORAGE_KEY) === '1') {
                    body.classList.add('sidebar-collapsed');
                }

                // ── Mobile sidebar ────────────────────────────────────
                function openMobileSidebar() {
                    document.getElementById('sidebar').classList.add('show');
                    document.getElementById('sbOverlay').classList.add('show');
                    document.body.style.overflow = 'hidden';
                }

                function closeMobileSidebar() {
                    document.getElementById('sidebar').classList.remove('show');
                    document.getElementById('sbOverlay').classList.remove('show');
                    document.body.style.overflow = '';
                }

                // ── Logout modal ──────────────────────────────────────
                function showLogoutModal() {
                    document.getElementById('logoutModal').classList.add('active');
                }

                function closeLogoutModal() {
                    document.getElementById('logoutModal').classList.remove('active');
                }

                function confirmLogout() {
                    window.location.href = '<?= base_url("admin/logout") ?>';
                }

                document.getElementById('logoutModal').addEventListener('click', e => {
                    if (e.target === document.getElementById('logoutModal')) closeLogoutModal();
                });
            </script>
