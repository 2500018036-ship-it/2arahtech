<!DOCTYPE html>
<html lang="id">

<head>
    <?php
    $fallback_title = ($project->judul ?? 'Project') . ' — ' . ($profile->nama_bisnis ?? $profile->nama_lengkap ?? '2Arah');
    $seo_title = isset($seo['title']) ? $seo['title'] : $fallback_title;
    $seo_description = isset($seo['description']) ? $seo['description'] : strip_tags((string) ($project->deskripsi ?? 'Detail project terbaru kami.'));
    $seo_keywords = isset($seo['keywords']) ? $seo['keywords'] : 'jasa design web, jasa design apps, jasa pembuatan web, jasa pembuatan app, 2arah tech';
    $seo_canonical = isset($seo['canonical']) ? $seo['canonical'] : current_url();
    $seo_og_image = isset($seo['og_image']) ? $seo['og_image'] : '';
    $seo_schema_json = isset($seo['schema_json']) ? $seo['schema_json'] : '';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($seo_title) ?></title>
    <meta name="description" content="<?= html_escape($seo_description) ?>">
    <meta name="keywords" content="<?= html_escape($seo_keywords) ?>">
    <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
    <link rel="canonical" href="<?= html_escape($seo_canonical) ?>">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="article">
    <meta property="og:title" content="<?= html_escape($seo_title) ?>">
    <meta property="og:description" content="<?= html_escape($seo_description) ?>">
    <meta property="og:url" content="<?= html_escape($seo_canonical) ?>">
    <?php if (!empty($seo_og_image)): ?>
        <meta property="og:image" content="<?= html_escape($seo_og_image) ?>">
    <?php endif; ?>

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?= html_escape($seo_title) ?>">
    <meta name="twitter:description" content="<?= html_escape($seo_description) ?>">
    <?php if (!empty($seo_og_image)): ?>
        <meta name="twitter:image" content="<?= html_escape($seo_og_image) ?>">
    <?php endif; ?>
    <?php if (!empty($seo_schema_json)): ?>
        <script type="application/ld+json"><?= $seo_schema_json ?></script>
    <?php endif; ?>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;600;700;800;900&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/aos@2.3.1/dist/aos.css">
    <style>
        /* ── DESIGN TOKENS (same as home.php) ─────────── */
        :root {
            --blue-50: #eff6ff;
            --blue-100: #dbeafe;
            --blue-200: #bfdbfe;
            --blue-400: #60a5fa;
            --blue-500: #3b82f6;
            --blue-600: #2563eb;
            --blue-700: #1d4ed8;
            --gray-50: #f8fafc;
            --gray-100: #f1f5f9;
            --gray-200: #e2e8f0;
            --gray-300: #cbd5e1;
            --gray-400: #94a3b8;
            --gray-500: #64748b;
            --gray-600: #475569;
            --gray-700: #334155;
            --gray-800: #1e293b;
            --gray-900: #0f172a;
            --white: #ffffff;
            --border: var(--gray-200);
            --shadow-card: 0 4px 24px rgba(15, 23, 42, .07);
            --shadow-blue: 0 8px 32px rgba(37, 99, 235, .22);
            --radius-md: 14px;
            --radius-lg: 20px;
            --radius-xl: 28px;
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            overflow-x: clip;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--white);
            color: var(--gray-600);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            width: 100%;
            max-width: 100%;
            position: relative;
            overflow-x: hidden;
            overflow-x: clip;
            touch-action: pan-y;
        }

        .navbar,
        .project-hero,
        .content-area,
        .cta-bar,
        footer {
            max-width: 100%;
            overflow-x: clip;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6 {
            font-family: 'Sora', sans-serif;
            color: var(--gray-900);
            line-height: 1.2;
        }

        /* ── NAVBAR (identik dengan home.php) ─────────── */
        .navbar {
            position: sticky;
            top: 0;
            left: 0;
            right: 0;
            z-index: 1000;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(18px) saturate(160%);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 2px 20px rgba(15, 23, 42, .06);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            height: 72px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: .625rem;
            text-decoration: none;
        }

        .nav-brand-name {
            font-family: 'Sora', sans-serif;
            font-weight: 800;
            font-size: 1.125rem;
            color: var(--gray-900);
            letter-spacing: -.03em;
        }

        .nav-brand-name span {
            color: var(--blue-600);
        }

        .btn-back {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .625rem 1.25rem;
            background: var(--white);
            border: 1.5px solid var(--border);
            border-radius: 50px;
            color: var(--gray-700);
            font-weight: 600;
            font-size: .9375rem;
            text-decoration: none;
            transition: all .2s;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-back:hover {
            border-color: var(--blue-400);
            color: var(--blue-600);
            background: var(--blue-50);
        }

        /* ── HERO ──────────────────────────────────────── */
        .project-hero {
            background: var(--gray-900);
            padding: 80px 0 64px;
            position: relative;
            overflow: hidden;
        }

        .project-hero::before {
            content: '';
            position: absolute;
            top: -150px;
            right: -150px;
            width: 600px;
            height: 600px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, .18) 0%, transparent 70%);
            pointer-events: none;
        }

        .project-hero::after {
            content: '';
            position: absolute;
            bottom: -100px;
            left: -100px;
            width: 400px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(59, 130, 246, .08) 0%, transparent 70%);
            pointer-events: none;
        }

        .hero-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            position: relative;
            z-index: 1;
        }

        .breadcrumb-nav {
            display: flex;
            align-items: center;
            gap: .5rem;
            margin-bottom: 2rem;
            font-size: .875rem;
            color: rgba(255, 255, 255, .5);
        }

        .breadcrumb-nav a {
            color: rgba(255, 255, 255, .6);
            text-decoration: none;
            transition: color .2s;
        }

        .breadcrumb-nav a:hover {
            color: #fff;
        }

        .breadcrumb-nav i {
            font-size: .625rem;
        }

        .project-category-badge {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            background: rgba(37, 99, 235, .25);
            color: var(--blue-400);
            border: 1px solid rgba(37, 99, 235, .3);
            border-radius: 50px;
            padding: .375rem 1rem;
            font-size: .8125rem;
            font-weight: 700;
            margin-bottom: 1.25rem;
        }

        .project-title {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            color: #fff;
            letter-spacing: -.04em;
            margin-bottom: 1.25rem;
            line-height: 1.1;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .project-desc {
            font-size: 1.125rem;
            color: rgba(255, 255, 255, .7);
            line-height: 1.8;
            max-width: 720px;
            margin-bottom: 2.5rem;
        }

        .project-meta-row {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            margin-bottom: 2.5rem;
        }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .5rem 1rem;
            background: rgba(255, 255, 255, .08);
            border: 1px solid rgba(255, 255, 255, .12);
            border-radius: 50px;
            color: rgba(255, 255, 255, .85);
            font-size: .875rem;
            font-weight: 600;
            max-width: 100%;
            word-break: break-word;
        }

        .meta-chip i {
            color: var(--blue-400);
            font-size: .875rem;
        }

        .hero-actions {
            display: flex;
            gap: .875rem;
            flex-wrap: wrap;
        }

        .btn-hero-primary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .875rem 1.75rem;
            background: var(--blue-600);
            color: #fff;
            border-radius: 50px;
            font-weight: 700;
            font-size: .9375rem;
            text-decoration: none;
            transition: all .2s;
            box-shadow: var(--shadow-blue);
            font-family: 'DM Sans', sans-serif;
        }

        .btn-hero-primary:hover {
            background: var(--blue-700);
            transform: translateY(-2px);
            color: #fff;
        }

        .btn-hero-secondary {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            padding: .875rem 1.75rem;
            background: rgba(255, 255, 255, .08);
            color: rgba(255, 255, 255, .9);
            border: 1.5px solid rgba(255, 255, 255, .2);
            border-radius: 50px;
            font-weight: 600;
            font-size: .9375rem;
            text-decoration: none;
            transition: all .2s;
            font-family: 'DM Sans', sans-serif;
        }

        .btn-hero-secondary:hover {
            background: rgba(255, 255, 255, .15);
            border-color: rgba(255, 255, 255, .4);
            color: #fff;
        }

        /* Thumbnail hero image */
        .hero-image-wrap {
            margin-top: 3rem;
            border-radius: var(--radius-xl);
            overflow: hidden;
            border: 1px solid rgba(255, 255, 255, .1);
            box-shadow: 0 32px 80px rgba(0, 0, 0, .4);
            max-height: 480px;
        }

        .hero-image-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .hero-image-placeholder {
            height: 280px;
            background: rgba(255, 255, 255, .04);
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, .2);
            font-size: 5rem;
        }

        /* ── CONTENT AREA ──────────────────────────────── */
        .content-area {
            max-width: 1200px;
            margin: 0 auto;
            padding: 80px 2rem;
        }

        /* Section cards */
        .detail-section {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 2.5rem;
            margin-bottom: 1.75rem;
            box-shadow: var(--shadow-card);
            transition: box-shadow .3s;
            position: relative;
            overflow: hidden;
        }

        .detail-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 4px;
            height: 100%;
            background: var(--blue-600);
            border-radius: 4px 0 0 4px;
        }

        .detail-section:hover {
            box-shadow: 0 12px 40px rgba(15, 23, 42, .1);
        }

        .section-header {
            display: flex;
            align-items: center;
            gap: .875rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.25rem;
            border-bottom: 1px solid var(--border);
        }

        .section-icon {
            width: 44px;
            height: 44px;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-600);
            font-size: 1.125rem;
            flex-shrink: 0;
        }

        .section-title {
            font-size: 1.25rem;
            font-weight: 800;
            color: var(--gray-900);
            letter-spacing: -.02em;
        }

        .section-content {
            font-size: 1rem;
            color: var(--gray-600);
            line-height: 1.8;
            overflow-wrap: anywhere;
            word-break: break-word;
        }

        .section-content p {
            margin-bottom: 1rem;
        }

        .section-content p:last-child {
            margin-bottom: 0;
        }

        .section-content ul,
        .section-content ol {
            padding-left: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: .5rem;
        }

        .section-content li {
            line-height: 1.7;
        }

        .section-content strong {
            color: var(--gray-800);
        }

        .section-content h1,
        .section-content h2,
        .section-content h3 {
            color: var(--gray-900);
            margin: 1.25rem 0 .75rem;
            font-family: 'Sora', sans-serif;
        }

        .section-content img,
        .section-content video,
        .section-content iframe,
        .section-content table,
        .section-content pre {
            max-width: 100% !important;
        }

        .section-content pre {
            overflow-x: auto;
        }

        .section-content table {
            display: block;
            width: 100% !important;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        /* Sidebar info */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 320px;
            gap: 2rem;
            align-items: start;
        }

        .sidebar-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: var(--radius-lg);
            padding: 1.75rem;
            box-shadow: var(--shadow-card);
            position: sticky;
            top: 88px;
        }

        .sidebar-title {
            font-size: .875rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--gray-400);
            margin-bottom: 1.25rem;
        }

        .sidebar-item {
            display: flex;
            align-items: flex-start;
            gap: .875rem;
            padding: .875rem 0;
            border-bottom: 1px solid var(--gray-100);
        }

        .sidebar-item:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .sidebar-item-icon {
            width: 36px;
            height: 36px;
            background: var(--blue-50);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue-600);
            font-size: .875rem;
            flex-shrink: 0;
        }

        .sidebar-item-label {
            font-size: .8125rem;
            color: var(--gray-400);
            margin-bottom: .2rem;
        }

        .sidebar-item-value {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--gray-800);
            word-break: break-word;
        }

        .tech-pills {
            display: flex;
            flex-wrap: wrap;
            gap: .375rem;
            margin-top: .375rem;
        }

        .tech-pill {
            display: inline-block;
            background: var(--blue-50);
            border: 1px solid var(--blue-100);
            color: var(--blue-700);
            border-radius: 50px;
            padding: .25rem .75rem;
            font-size: .8125rem;
            font-weight: 600;
        }

        .sidebar-cta {
            margin-top: 1.5rem;
            display: block;
            width: 100%;
            text-align: center;
            background: var(--blue-600);
            color: #fff;
            padding: .875rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: .9375rem;
            text-decoration: none;
            transition: all .2s;
            box-shadow: var(--shadow-blue);
            font-family: 'DM Sans', sans-serif;
        }

        .sidebar-cta:hover {
            background: var(--blue-700);
            color: #fff;
            transform: translateY(-2px);
        }

        /* Gallery */
        .gallery-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 1rem;
            margin-top: .25rem;
        }

        .gallery-item {
            border-radius: var(--radius-md);
            overflow: hidden;
            border: 1px solid var(--border);
            cursor: zoom-in;
            aspect-ratio: 16/10;
            background: var(--gray-100);
            transition: all .3s;
        }

        .gallery-item:hover {
            transform: translateY(-4px);
            box-shadow: 0 12px 32px rgba(15, 23, 42, .12);
            border-color: var(--blue-300);
        }

        .gallery-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            transition: transform .4s;
        }

        .gallery-item:hover img {
            transform: scale(1.04);
        }

        /* Lightbox */
        .lightbox {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .92);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity .3s;
            backdrop-filter: blur(4px);
        }

        .lightbox.active {
            opacity: 1;
            pointer-events: all;
        }

        .lightbox img {
            max-width: 92vw;
            max-height: 88vh;
            border-radius: var(--radius-md);
            box-shadow: 0 32px 80px rgba(0, 0, 0, .6);
            object-fit: contain;
        }

        .lightbox-close {
            position: fixed;
            top: 1.5rem;
            right: 1.5rem;
            width: 44px;
            height: 44px;
            background: rgba(255, 255, 255, .1);
            border: 1px solid rgba(255, 255, 255, .2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.25rem;
            cursor: pointer;
            transition: all .2s;
        }

        .lightbox-close:hover {
            background: rgba(255, 255, 255, .2);
        }

        /* CTA Section */
        .cta-bar {
            background: var(--gray-900);
            padding: 64px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta-bar::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 600px;
            height: 400px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, .12) 0%, transparent 70%);
        }

        .cta-bar-inner {
            position: relative;
            z-index: 1;
            max-width: 680px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .cta-bar h2 {
            font-size: 2rem;
            font-weight: 900;
            color: #fff;
            margin-bottom: .875rem;
            letter-spacing: -.03em;
        }

        .cta-bar p {
            color: rgba(255, 255, 255, .6);
            margin-bottom: 2rem;
            font-size: 1.0625rem;
            line-height: 1.7;
        }

        .cta-bar-btns {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Footer */
        footer {
            background: var(--gray-900);
            border-top: 1px solid rgba(255, 255, 255, .07);
            padding: 40px 0;
        }

        .footer-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 1.25rem;
        }

        .footer-copy {
            font-size: .875rem;
            color: rgba(255, 255, 255, .35);
        }

        .footer-social {
            display: flex;
            gap: .625rem;
        }

        .footer-social a {
            width: 36px;
            height: 36px;
            background: rgba(255, 255, 255, .07);
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: rgba(255, 255, 255, .5);
            text-decoration: none;
            transition: all .2s;
            font-size: .9rem;
        }

        .footer-social a:hover {
            background: var(--blue-600);
            color: #fff;
        }

        /* ── RESPONSIVE ──────────────────────────────── */
        @media (max-width: 1024px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .sidebar-card {
                position: static;
            }
        }

        @media (max-width: 768px) {
            .project-hero {
                padding: 56px 0 48px;
            }

            .project-title {
                font-size: 2rem;
            }

            .detail-section {
                padding: 1.75rem 1.5rem;
            }

            .gallery-grid {
                grid-template-columns: 1fr 1fr;
            }

            .nav-inner {
                padding-left: max(0rem, env(safe-area-inset-left));
                padding-right: max(.625rem, env(safe-area-inset-right));
                gap: .5rem;
            }

            .nav-brand>img {
                margin-left: -.5rem;
            }

            .nav-brand>div:first-child {
                margin-left: -.25rem;
            }

            .content-area {
                padding: 56px 1.25rem;
            }

            .hero-inner {
                padding: 0 1.25rem;
            }

            .footer-inner {
                padding: 0 1.25rem;
            }
        }

        @media (max-width: 480px) {
            .nav-brand-name {
                display: none;
            }

            .btn-back {
                min-height: 40px;
                padding: .5rem .825rem;
                border-radius: 12px;
                justify-content: center;
                font-size: .78rem;
                font-weight: 700;
                white-space: nowrap;
                gap: .4rem;
                line-height: 1.05;
                flex-shrink: 0;
            }

            .btn-back i {
                font-size: .82rem;
                margin: 0;
            }

            .hero-actions {
                flex-direction: column;
            }

            .btn-hero-primary,
            .btn-hero-secondary {
                justify-content: center;
                max-width: 100%;
            }

            .gallery-grid {
                grid-template-columns: 1fr;
            }

            .project-meta-row {
                gap: .625rem;
            }
        }
    </style>
</head>

<body>

    <!-- ══ NAVBAR ══════════════════════════════════════════ -->
    <nav class="navbar">
        <div class="nav-inner">
            <a href="<?= base_url() ?>" class="nav-brand">
                <?php
                $lbar  = (int)($profile->logo_lebar  ?? 32);
                $lrad  = (int)($profile->logo_radius  ?? 9);
                $lteks = !isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks;
                ?>
                <?php if (!empty($profile->logo)): ?>
                    <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>"
                        style="height:<?= $lbar ?>px;width:auto;max-width:<?= $lbar * 5 ?>px;object-fit:contain;" alt="logo">
                <?php else: ?>
                    <div style="width:<?= $lbar ?>px;height:<?= $lbar ?>px;border-radius:<?= $lrad ?>px;background:var(--blue-600);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-family:'Sora',sans-serif;font-size:<?= round($lbar * .44) ?>px;flex-shrink:0;">
                        <?= htmlspecialchars($profile->logo_inisial ?? 'W') ?>
                    </div>
                <?php endif; ?>
                <?php if ($lteks): ?>
                    <span class="nav-brand-name">
                        <?= htmlspecialchars($profile->nama_bisnis_1 ?? ($profile->nama_bisnis ?? 'WebCraft')) ?><span><?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?></span>
                    </span>
                <?php endif; ?>
            </a>

            <a href="<?= base_url() ?>" class="btn-back">
                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>
    </nav>

    <!-- ══ HERO ════════════════════════════════════════════ -->
    <section class="project-hero">
        <div class="hero-inner">
            <!-- Breadcrumb -->
            <div class="breadcrumb-nav" data-aos="fade-down" data-aos-duration="500">
                <a href="<?= base_url() ?>">Home</a>
                <i class="fas fa-chevron-right"></i>
                <a href="<?= base_url() ?>#portfolio">Portfolio</a>
                <i class="fas fa-chevron-right"></i>
                <span style="color:rgba(255,255,255,.8);"><?= htmlspecialchars($project->judul) ?></span>
            </div>

            <div style="max-width:800px;">
                <?php if ($project->kategori): ?>
                    <div class="project-category-badge" data-aos="fade-up" data-aos-duration="500">
                        <i class="fas fa-folder" style="font-size:.7rem;"></i>
                        <?= htmlspecialchars($project->kategori) ?>
                    </div>
                <?php endif; ?>

                <h1 class="project-title" data-aos="fade-up" data-aos-delay="80">
                    <?= htmlspecialchars($project->judul) ?>
                </h1>

                <p class="project-desc" data-aos="fade-up" data-aos-delay="140">
                    <?= htmlspecialchars($project->deskripsi) ?>
                </p>

                <!-- Meta chips -->
                <div class="project-meta-row" data-aos="fade-up" data-aos-delay="180">
                    <?php if ($project->kategori): ?>
                        <div class="meta-chip">
                            <i class="fas fa-layer-group"></i>
                            <?= htmlspecialchars($project->kategori) ?>
                        </div>
                    <?php endif; ?>
                    <?php if ($project->teknologi): ?>
                        <div class="meta-chip">
                            <i class="fas fa-code"></i>
                            <?= htmlspecialchars($project->teknologi) ?>
                        </div>
                    <?php endif; ?>
                    <?php if (!empty($project->client_name)): ?>
                        <div class="meta-chip">
                            <i class="fas fa-building"></i>
                            <?= htmlspecialchars($project->client_name) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Action buttons -->
                <?php if ($project->link_demo || $project->link_github): ?>
                    <div class="hero-actions" data-aos="fade-up" data-aos-delay="220">
                        <?php if ($project->link_demo): ?>
                            <a href="<?= $project->link_demo ?>" target="_blank" class="btn-hero-primary">
                                <i class="fas fa-external-link-alt"></i> Lihat Live Demo
                            </a>
                        <?php endif; ?>
                        <?php if ($project->link_github): ?>
                            <a href="<?= $project->link_github ?>" target="_blank" class="btn-hero-secondary">
                                <i class="fab fa-github"></i> Lihat di GitHub
                            </a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
            </div>

            <!-- Hero image -->
            <?php if ($project->gambar): ?>
                <div class="hero-image-wrap" data-aos="fade-up" data-aos-delay="280">
                    <img src="<?= base_url('uploads/projects/' . $project->gambar) ?>"
                        alt="<?= htmlspecialchars($project->judul) ?>">
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ══ CONTENT ═════════════════════════════════════════ -->
    <div class="content-area">
        <div class="content-grid">

            <!-- ── Main Content ── -->
            <div>
                <?php if ($detail && $detail->content): ?>
                    <div class="detail-section" data-aos="fade-up">
                        <div class="section-header">
                            <div class="section-icon"><i class="fas fa-file-alt"></i></div>
                            <div class="section-title">Tentang Project</div>
                        </div>
                        <div class="section-content"><?= $detail->content ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($detail && $detail->fitur): ?>
                    <div class="detail-section" data-aos="fade-up">
                        <div class="section-header">
                            <div class="section-icon"><i class="fas fa-check-circle"></i></div>
                            <div class="section-title">Fitur Utama</div>
                        </div>
                        <div class="section-content"><?= $detail->fitur ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($detail && $detail->tantangan): ?>
                    <div class="detail-section" data-aos="fade-up">
                        <div class="section-header">
                            <div class="section-icon" style="background:#fef3c7;border-color:#fde68a;">
                                <i class="fas fa-exclamation-triangle" style="color:#d97706;"></i>
                            </div>
                            <div class="section-title">Tantangan</div>
                        </div>
                        <div class="section-content"><?= $detail->tantangan ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($detail && $detail->solusi): ?>
                    <div class="detail-section" data-aos="fade-up">
                        <div class="section-header">
                            <div class="section-icon" style="background:#f0fdf4;border-color:#bbf7d0;">
                                <i class="fas fa-lightbulb" style="color:#16a34a;"></i>
                            </div>
                            <div class="section-title">Solusi</div>
                        </div>
                        <div class="section-content"><?= $detail->solusi ?></div>
                    </div>
                <?php endif; ?>

                <?php if ($detail && $detail->hasil): ?>
                    <div class="detail-section" data-aos="fade-up">
                        <div class="section-header">
                            <div class="section-icon" style="background:#fdf4ff;border-color:#e9d5ff;">
                                <i class="fas fa-trophy" style="color:#9333ea;"></i>
                            </div>
                            <div class="section-title">Hasil & Dampak</div>
                        </div>
                        <div class="section-content"><?= $detail->hasil ?></div>
                    </div>
                <?php endif; ?>

                <!-- Gallery -->
                <?php if ($detail && $detail->gambar_tambahan):
                    $images = json_decode($detail->gambar_tambahan, true);
                    if (is_array($images) && !empty($images)): ?>
                        <div class="detail-section" data-aos="fade-up">
                            <div class="section-header">
                                <div class="section-icon"><i class="fas fa-images"></i></div>
                                <div class="section-title">Galeri Screenshot</div>
                            </div>
                            <div class="gallery-grid">
                                <?php foreach ($images as $img): ?>
                                    <div class="gallery-item"
                                        onclick="openLightbox('<?= base_url('uploads/project_details/' . $img) ?>')">
                                        <img src="<?= base_url('uploads/project_details/' . $img) ?>"
                                            alt="Screenshot" loading="lazy">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                <?php endif;
                endif; ?>
            </div>

            <!-- ── Sidebar ── -->
            <div>
                <div class="sidebar-card" data-aos="fade-left" data-aos-delay="100">
                    <div class="sidebar-title">Info Project</div>

                    <?php if ($project->kategori): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-icon"><i class="fas fa-folder"></i></div>
                            <div>
                                <div class="sidebar-item-label">Kategori</div>
                                <div class="sidebar-item-value"><?= htmlspecialchars($project->kategori) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if (!empty($project->client_name)): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-icon"><i class="fas fa-building"></i></div>
                            <div>
                                <div class="sidebar-item-label">Klien</div>
                                <div class="sidebar-item-value"><?= htmlspecialchars($project->client_name) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($project->teknologi): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-icon"><i class="fas fa-code"></i></div>
                            <div>
                                <div class="sidebar-item-label">Teknologi</div>
                                <div class="tech-pills">
                                    <?php foreach (explode(',', $project->teknologi) as $tech): ?>
                                        <span class="tech-pill"><?= htmlspecialchars(trim($tech)) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($project->link_demo): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-icon"><i class="fas fa-globe"></i></div>
                            <div>
                                <div class="sidebar-item-label">Live Demo</div>
                                <div class="sidebar-item-value">
                                    <a href="<?= $project->link_demo ?>" target="_blank"
                                        style="color:var(--blue-600);text-decoration:none;font-size:.875rem;">
                                        Buka Website <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <?php if ($project->link_github): ?>
                        <div class="sidebar-item">
                            <div class="sidebar-item-icon"><i class="fab fa-github"></i></div>
                            <div>
                                <div class="sidebar-item-label">Repository</div>
                                <div class="sidebar-item-value">
                                    <a href="<?= $project->link_github ?>" target="_blank"
                                        style="color:var(--blue-600);text-decoration:none;font-size:.875rem;">
                                        Lihat di GitHub <i class="fas fa-external-link-alt" style="font-size:.7rem;"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>

                    <a href="<?= base_url() ?>#contact" class="sidebar-cta">
                        <i class="fas fa-comments me-2"></i>Diskusi Project Serupa
                    </a>
                </div>
            </div>

        </div><!-- .content-grid -->
    </div><!-- .content-area -->

    <!-- ══ CTA BAR ═════════════════════════════════════════ -->
    <div class="cta-bar">
        <div class="cta-bar-inner" data-aos="fade-up">
            <h2>Tertarik dengan Project Ini?</h2>
            <p>Kami siap membangun solusi digital serupa — atau bahkan lebih baik — untuk bisnis Anda.</p>
            <div class="cta-bar-btns">
                <a href="<?= base_url() ?>#contact" class="btn-hero-primary">
                    <i class="fas fa-comments"></i> Konsultasi Gratis
                </a>
                <a href="<?= base_url() ?>#portfolio" class="btn-hero-secondary">
                    <i class="fas fa-briefcase"></i> Lihat Portfolio Lainnya
                </a>
            </div>
        </div>
    </div>

    <!-- ══ FOOTER ═══════════════════════════════════════════ -->
    <footer>
        <div class="footer-inner">
            <div class="footer-copy">
                © <?= date('Y') ?> <?= htmlspecialchars($profile->nama_bisnis ?? $profile->nama_lengkap) ?>. All rights reserved.
            </div>
            <?php if ($social_links): ?>
                <div class="footer-social">
                    <?php foreach ($social_links as $s): ?>
                        <a href="<?= $s->url ?>" target="_blank" title="<?= htmlspecialchars($s->platform) ?>">
                            <i class="<?= $s->icon ?>"></i>
                        </a>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </footer>

    <!-- Lightbox -->
    <div class="lightbox" id="lightbox" onclick="closeLightbox()">
        <div class="lightbox-close" onclick="closeLightbox()">
            <i class="fas fa-times"></i>
        </div>
        <img id="lightboxImg" src="" alt="Full preview" onclick="event.stopPropagation()">
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 650,
            once: true,
            offset: 60
        });

        function openLightbox(src) {
            document.getElementById('lightboxImg').src = src;
            document.getElementById('lightbox').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLightbox() {
            document.getElementById('lightbox').classList.remove('active');
            document.body.style.overflow = '';
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });

        // Prevent unintended horizontal pan/scroll on mobile.
        var touchStartX = 0;
        var touchStartY = 0;
        document.addEventListener('touchstart', function(e) {
            if (!e.touches || !e.touches.length) return;
            touchStartX = e.touches[0].clientX;
            touchStartY = e.touches[0].clientY;
        }, {
            passive: true
        });
        document.addEventListener('touchmove', function(e) {
            if (!e.touches || !e.touches.length) return;
            var dx = e.touches[0].clientX - touchStartX;
            var dy = e.touches[0].clientY - touchStartY;
            if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 7) {
                e.preventDefault();
            }
        }, {
            passive: false
        });

        function clampHorizontalScroll() {
            if (window.scrollX !== 0) {
                window.scrollTo(0, window.scrollY || window.pageYOffset || 0);
            }
        }
        window.addEventListener('load', clampHorizontalScroll);
        window.addEventListener('resize', clampHorizontalScroll);
        window.addEventListener('scroll', clampHorizontalScroll, {
            passive: true
        });
    </script>
</body>

</html> 
