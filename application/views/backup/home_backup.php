<!DOCTYPE html>
<html lang="id">

<head>
    <?php
    $seo_title = isset($seo['title']) ? $seo['title'] : ((($profile && $profile->nama_bisnis) ? $profile->nama_bisnis : 'WebCraft Studio') . ' — ' . (($profile && $profile->tagline) ? $profile->tagline : 'Jasa Pembuatan Website Profesional'));
    $seo_description = isset($seo['description']) ? $seo['description'] : (($profile && !empty($profile->hero_desc)) ? $profile->hero_desc : 'Jasa pembuatan website profesional untuk bisnis, company profile, dan sistem web custom.');
    $seo_keywords = isset($seo['keywords']) ? $seo['keywords'] : 'jasa design web, jasa design apps, jasa pembuatan web, jasa pembuatan app, jasa pembuatan website, jasa pembuatan aplikasi, 2arah tech';
    $seo_canonical = isset($seo['canonical']) ? $seo['canonical'] : current_url();
    $seo_og_image = isset($seo['og_image']) ? $seo['og_image'] : '';
    $seo_schema_json = isset($seo['schema_json']) ? $seo['schema_json'] : '';
    $seo_brand_name = isset($seo['brand_name']) ? $seo['brand_name'] : '2Arah Tech';
    $seo_keyword_targets = isset($seo['keyword_targets']) && is_array($seo['keyword_targets']) ? $seo['keyword_targets'] : [];
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($seo_title) ?></title>
    <meta name="description" content="<?= html_escape($seo_description) ?>">
    <meta name="keywords" content="<?= html_escape($seo_keywords) ?>">
    <meta name="author" content="<?= html_escape($seo_brand_name) ?>">
    <meta name="robots" content="index,follow,max-snippet:-1,max-image-preview:large,max-video-preview:-1">
    <link rel="canonical" href="<?= html_escape($seo_canonical) ?>">
    <link rel="sitemap" type="application/xml" title="Sitemap" href="<?= html_escape(base_url('sitemap.xml')) ?>">

    <meta property="og:locale" content="id_ID">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="<?= html_escape($seo_brand_name) ?>">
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
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://cdn.jsdelivr.net" crossorigin>
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"></noscript>
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></noscript>
    <link rel="preload" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"></noscript>
    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1d4ed8;
            --blue-light: #eff6ff;
            --blue-mid: #bfdbfe;
            --ink: #0f172a;
            --ink-2: #1e293b;
            --ink-3: #334155;
            --muted: #64748b;
            --muted-2: #64748b;
            --border: #e2e8f0;
            --surface: #f8fafc;
            --white: #ffffff;
            --r: 16px;
            --r-lg: 24px;
            --r-xl: 32px;
            --shadow: 0 4px 16px rgba(15, 23, 42, .08);
            --shadow-md: 0 8px 32px rgba(15, 23, 42, .10);
            --shadow-blue: 0 8px 24px rgba(37, 99, 235, .25);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
            width: 100%;
            max-width: 100%;
            overflow-x: hidden;
            overflow-x: clip;
        }

        html.menu-open,
        body.menu-open {
            overflow: hidden !important;
            overscroll-behavior: none;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #fff;
            color: var(--muted);
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            width: 100%;
            max-width: 100%;
            position: relative;
            overflow-x: hidden;
            overflow-x: clip;
            touch-action: pan-y;
        }

        .site-nav,
        .hero-wrap,
        .mq-wrap,
        .sec,
        .cta-sec,
        .ft {
            max-width: 100%;
            overflow-x: clip;
        }

        .sec,
        .cta-sec,
        .ft {
            content-visibility: auto;
            contain-intrinsic-size: 1px 900px;
        }

        .hero-wrap {
            content-visibility: visible;
        }

        h1,
        h2,
        h3,
        h4 {
            color: var(--ink);
            font-weight: 700;
            line-height: 1.2;
        }

        a {
            text-decoration: none;
        }

        /* ─── NAVBAR ─────────────────────── */
        .site-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            background: transparent;
            backdrop-filter: none;
            border-bottom: 1px solid transparent;
            transition: all .35s cubic-bezier(.4, 0, .2, 1);
        }

        .site-nav.scrolled {
            background: rgba(255, 255, 255, .97);
            backdrop-filter: blur(20px);
            border-color: var(--border);
            box-shadow: 0 1px 12px rgba(15, 23, 42, .07);
        }

        /* Teks menu tetap terbaca saat di atas hero */
        .site-nav:not(.scrolled) .nav-menu a {
            color: rgba(15, 23, 42, .75);
        }

        .site-nav:not(.scrolled) .nav-menu a:hover,
        .site-nav:not(.scrolled) .nav-menu a.active {
            color: var(--ink);
            background: rgba(255, 255, 255, .2);
        }

        .site-nav:not(.scrolled) .nav-brand-name {
            color: var(--ink);
        }

        .nav-wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            height: 68px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: .625rem;
            transition: filter .24s ease, opacity .24s ease;
        }

        .nav-brand-name {
            font-weight: 800;
            font-size: 1.0625rem;
            color: var(--ink);
            letter-spacing: -.02em;
        }

        .nav-brand-name span {
            color: var(--blue);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: .125rem;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .nav-menu a {
            display: block;
            padding: .5rem .875rem;
            font-size: .9rem;
            font-weight: 500;
            color: var(--muted);
            border-radius: 8px;
            transition: all .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--ink);
            background: var(--surface);
        }

        .btn-nav {
            display: inline-flex;
            align-items: center;
            gap: .4rem;
            background: var(--blue);
            color: #fff !important;
            padding: .5625rem 1.25rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: .875rem;
            box-shadow: var(--shadow-blue);
            transition: all .2s;
        }

        .btn-nav:hover {
            background: var(--blue-dark);
            transform: translateY(-1px);
        }

        .hbtn {
            display: none;
            width: 52px;
            height: 52px;
            padding: 0;
            align-items: center;
            justify-content: center;
            background: rgba(255, 255, 255, .88);
            border: 1.5px solid rgba(15, 23, 42, .12);
            border-radius: 14px;
            cursor: pointer;
            position: relative;
            z-index: 1001;
            -webkit-tap-highlight-color: transparent;
            transition: background-color .26s ease, border-color .26s ease, transform .22s ease, box-shadow .26s ease;
        }

        .hbtn:active {
            transform: scale(.97);
        }

        .hbtn.open {
            background: #fff;
            border-color: rgba(15, 23, 42, .16);
            box-shadow: 0 6px 16px rgba(15, 23, 42, .12);
        }

        .hbtn span {
            position: absolute;
            left: 50%;
            top: 50%;
            width: 24px;
            height: 2.5px;
            background: var(--ink);
            border-radius: 99px;
            transform-origin: center;
            transition: transform .34s cubic-bezier(.22, .61, .36, 1), opacity .2s ease, width .24s ease;
        }

        .hbtn span:nth-child(1) {
            transform: translate(-50%, calc(-50% - 7px));
        }

        .hbtn span:nth-child(2) {
            transform: translate(-50%, -50%);
        }

        .hbtn span:nth-child(3) {
            transform: translate(-50%, calc(-50% + 7px));
        }

        .hbtn.open span:nth-child(1) {
            transform: translate(-50%, -50%) rotate(45deg);
        }

        .hbtn.open span:nth-child(2) {
            opacity: 0;
            width: 18px;
            transform: translate(-50%, -50%) scaleX(.2);
        }

        .hbtn.open span:nth-child(3) {
            transform: translate(-50%, -50%) rotate(-45deg);
        }

        .mob-bg {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, .4);
            z-index: 998;
            backdrop-filter: blur(4px);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transition: opacity .28s ease, visibility .28s ease;
        }

        .mob-bg.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .mob-panel {
            position: fixed;
            top: 68px;
            left: 0;
            right: 0;
            z-index: 999;
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.5rem 1.5rem;
            box-shadow: var(--shadow-md);
            opacity: 0;
            visibility: hidden;
            pointer-events: none;
            transform: translateY(-14px) scale(.985);
            transform-origin: top center;
            transition: opacity .28s ease, transform .34s cubic-bezier(.22, .61, .36, 1), visibility .28s ease;
        }

        /* Saat navbar transparan (di paling atas), panel menu dibuat menyatu tanpa mengubah navbar */
        .site-nav:not(.scrolled)~.mob-panel {
            top: 64px;
            border-top: 0;
            background: rgba(255, 255, 255, .96);
            backdrop-filter: blur(14px) saturate(140%);
        }

        .mob-panel.open {
            opacity: 1;
            visibility: visible;
            pointer-events: auto;
            transform: translateY(0) scale(1);
        }

        .mob-panel a {
            display: block;
            padding: .75rem 0;
            border-bottom: 1px solid var(--surface);
            font-weight: 500;
            color: var(--ink-3);
            font-size: .9375rem;
        }

        .mob-panel a:last-child {
            border: none;
        }

        .mob-cta {
            display: block;
            text-align: center;
            margin-top: 1rem;
            background: var(--blue);
            color: #fff !important;
            padding: .875rem;
            border-radius: 50px;
            font-weight: 700;
        }

        /* ─── SHARED ─────────────────────── */
        .wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        .sec {
            padding: 96px 0;
        }

        .sec-sm {
            padding: 72px 0;
        }

        .eyepill {
            display: inline-flex;
            align-items: center;
            gap: .375rem;
            background: var(--blue-light);
            color: var(--blue-dark);
            border: 1px solid var(--blue-mid);
            border-radius: 50px;
            padding: .3125rem .875rem;
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .05em;
            text-transform: uppercase;
            margin-bottom: 1.125rem;
        }

        .sec-h {
            font-size: clamp(1.875rem, 4vw, 2.625rem);
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.03em;
            margin-bottom: .875rem;
        }

        .sec-h span {
            color: var(--blue);
        }

        .sec-sub {
            font-size: 1.0625rem;
            color: var(--muted);
            line-height: 1.75;
            max-width: 540px;
        }

        .btn-fill {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--blue);
            color: #fff;
            padding: .875rem 1.875rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: .9375rem;
            box-shadow: var(--shadow-blue);
            transition: all .2s;
        }

        .btn-fill:hover {
            background: var(--blue-dark);
            color: #fff;
            transform: translateY(-2px);
        }

        .btn-ghost {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: transparent;
            color: var(--ink-3);
            padding: .875rem 1.875rem;
            border-radius: 50px;
            font-weight: 600;
            font-size: .9375rem;
            border: 1.5px solid var(--border);
            transition: all .2s;
        }

        .btn-ghost:hover {
            border-color: var(--blue-mid);
            color: var(--blue);
            background: var(--blue-light);
        }

        .btn-ghost-lt {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: transparent;
            color: rgba(255, 255, 255, .85);
            border: 1.5px solid rgba(255, 255, 255, .25);
            border-radius: 50px;
            padding: .875rem 1.875rem;
            font-weight: 600;
            font-size: .9375rem;
            transition: all .2s;
        }

        .btn-ghost-lt:hover {
            background: rgba(255, 255, 255, .1);
            border-color: rgba(255, 255, 255, .5);
            color: #fff;
        }

        /* ─── HERO ───────────────────────── */
        .hero-wrap {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: 68px;
            background: linear-gradient(155deg, #fff 0%, #f0f7ff 60%, #e8f2ff 100%);
            position: relative;
            overflow: hidden;
            isolation: isolate;
        }

        .hero-wrap::before {
            content: '';
            position: absolute;
            top: -200px;
            right: -200px;
            width: 650px;
            height: 650px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, .07) 0%, transparent 65%);
            pointer-events: none;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            background: var(--blue);
            color: #fff;
            border-radius: 50px;
            padding: .4375rem 1.125rem;
            font-size: .8rem;
            font-weight: 700;
            letter-spacing: .04em;
            margin-bottom: 1.625rem;
        }

        .hero-badge .dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: rgba(255, 255, 255, .7);
            animation: blink 1.5s ease-in-out infinite;
        }

        @keyframes blink {

            0%,
            100% {
                opacity: .6;
                transform: scale(1)
            }

            50% {
                opacity: 1;
                transform: scale(1.3)
            }
        }

        .hero-h {
            font-size: clamp(2.375rem, 5.5vw, 3.875rem);
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.04em;
            line-height: 1.1;
            margin-bottom: 1.375rem;
        }

        .hero-h .hi {
            color: var(--blue);
            background: linear-gradient(135deg, var(--blue) 0%, #60a5fa 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .hero-p {
            font-size: 1.0625rem;
            color: var(--muted);
            line-height: 1.8;
            max-width: 500px;
            margin-bottom: 2.25rem;
        }

        .trust-row {
            display: flex;
            align-items: center;
            gap: .875rem;
            margin-top: 2.25rem;
            padding-top: 2rem;
            border-top: 1px solid rgba(100, 116, 139, .15);
        }

        .avs {
            display: flex;
        }

        .avs span {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--blue-mid);
            border: 2.5px solid #fff;
            margin-left: -7px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .65rem;
            font-weight: 700;
            color: var(--blue-dark);
        }

        .avs span:first-child {
            margin-left: 0;
        }

        .trust-txt {
            font-size: .875rem;
            color: var(--muted);
        }

        /* Mockup */
        .mkp-wrap {
            position: relative;
            max-width: 590px;
            margin-left: auto;
        }

        .mkp-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 1.5rem;
            box-shadow: 0 24px 64px rgba(15, 23, 42, .12);
        }

        .mkp-bar {
            display: flex;
            align-items: center;
            gap: .4rem;
            margin-bottom: 1rem;
        }

        .mkp-bar .d {
            width: 10px;
            height: 10px;
            border-radius: 50%;
        }

        .dr {
            background: #fc5c65;
        }

        .dy {
            background: #fed330;
        }

        .dg {
            background: #26de81;
        }

        .mkp-url {
            flex: 1;
            background: var(--surface);
            border-radius: 6px;
            padding: .3rem .625rem;
            font-size: .7rem;
            color: var(--muted-2);
            display: flex;
            align-items: center;
            gap: .375rem;
        }

        .mkp-screen {
            background: linear-gradient(135deg, #f0f7ff, var(--surface));
            border-radius: 10px;
            padding: 1.4rem;
            min-height: 300px;
        }

        .mn {
            display: flex;
            align-items: center;
            justify-content: space-between;
            background: #fff;
            border-radius: 6px;
            padding: .5rem .875rem;
            margin-bottom: 1rem;
            box-shadow: 0 1px 4px rgba(15, 23, 42, .06);
        }

        .ml {
            width: 55px;
            height: 9px;
            background: var(--blue);
            border-radius: 5px;
        }

        .mls {
            display: flex;
            gap: .4rem;
        }

        .mls span {
            width: 26px;
            height: 6px;
            background: var(--border);
            border-radius: 3px;
        }

        .mc {
            width: 48px;
            height: 20px;
            background: var(--blue);
            border-radius: 10px;
        }

        .mhero {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: .875rem;
        }

        .mtxt {
            display: flex;
            flex-direction: column;
            gap: .4rem;
            justify-content: center;
        }

        .mh {
            height: 11px;
            background: var(--ink-2);
            border-radius: 5px;
            width: 80%;
        }

        .mh2 {
            height: 9px;
            background: var(--border);
            border-radius: 4px;
            width: 60%;
        }

        .mp {
            height: 6px;
            background: var(--border);
            border-radius: 3px;
        }

        .mb2 {
            width: 72px;
            height: 24px;
            background: var(--blue);
            border-radius: 12px;
            margin-top: .4rem;
        }

        .mimg {
            background: var(--blue-light);
            border-radius: 8px;
            height: 130px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .mimg i {
            color: #93c5fd;
            font-size: 1.75rem;
        }

        .mcards {
            display: flex;
            gap: .5rem;
        }

        .mcard {
            flex: 1;
            background: #fff;
            border-radius: 6px;
            padding: .5rem;
            box-shadow: 0 1px 4px rgba(15, 23, 42, .06);
        }

        .mct {
            height: 6px;
            background: var(--blue-mid);
            border-radius: 3px;
            width: 40%;
            margin-bottom: .35rem;
        }

        .mcl {
            height: 5px;
            background: var(--border);
            border-radius: 3px;
            margin-bottom: .25rem;
        }

        .fc {
            position: absolute;
            background: #fff;
            border-radius: 10px;
            padding: .625rem .875rem;
            box-shadow: 0 8px 24px rgba(15, 23, 42, .12);
            border: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: .5rem;
            font-size: .8rem;
            font-weight: 600;
            color: var(--ink-3);
            white-space: nowrap;
        }

        .fc1 {
            top: -14px;
            right: -18px;
            animation: fl1 4s ease-in-out infinite;
        }

        .fc2 {
            bottom: 20px;
            left: -24px;
            animation: fl2 4s ease-in-out infinite 1.5s;
        }

        @keyframes fl1 {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(-7px)
            }
        }

        @keyframes fl2 {

            0%,
            100% {
                transform: translateY(0)
            }

            50% {
                transform: translateY(7px)
            }
        }

        /* ─── MARQUEE ─────────────────────── */
        .mq-wrap {
            overflow: hidden;
            padding: 1.5rem 0;
            background: #fff;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
        }

        .mq-track {
            display: flex;
            gap: 2.75rem;
            width: max-content;
            animation: scroll 24s linear infinite;
        }

        @keyframes scroll {
            from {
                transform: translateX(0)
            }

            to {
                transform: translateX(-50%)
            }
        }

        .mq-item {
            display: flex;
            align-items: center;
            gap: .625rem;
            font-size: .9rem;
            font-weight: 600;
            color: var(--ink-3);
            white-space: nowrap;
        }

        .mq-item i {
            font-size: 1.375rem;
        }

        .mq-fallback-icon {
            width: 1.4rem;
            height: 1.4rem;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: .62rem;
            font-weight: 700;
            letter-spacing: .02em;
        }

        /* ─── STATS ──────────────────────── */
        .stats-sec {
            background: var(--ink);
            padding: 3rem 0;
        }

        .stats-row {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
        }

        .stat-col {
            text-align: center;
            padding: 0 3.5rem;
            border-right: 1px solid rgba(255, 255, 255, .08);
        }

        .stat-col:last-child {
            border-right: none;
        }

        .sn {
            font-size: 2.5rem;
            font-weight: 800;
            color: #fff;
            letter-spacing: -.04em;
            display: block;
        }

        .sn em {
            color: #60a5fa;
            font-style: normal;
        }

        .sl {
            font-size: .875rem;
            color: rgba(255, 255, 255, .4);
            margin-top: .2rem;
        }

        /* ─── SERVICES ───────────────────── */
        .svc-sec {
            background: var(--surface);
        }

        .svc-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 1.875rem;
            height: 100%;
            transition: all .3s;
            position: relative;
            overflow: hidden;
        }

        .svc-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: var(--blue);
            transform: scaleX(0);
            transform-origin: left;
            transition: transform .3s;
        }

        .svc-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: #dbeafe;
        }

        .svc-card:hover::after {
            transform: scaleX(1);
        }

        .svc-ic {
            width: 50px;
            height: 50px;
            background: var(--blue-light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            font-size: 1.25rem;
            margin-bottom: 1.375rem;
            border: 1px solid var(--blue-mid);
        }

        .svc-name {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: .5rem;
        }

        .svc-desc {
            font-size: .9rem;
            color: var(--muted);
            line-height: 1.7;
            margin-bottom: 1.125rem;
        }

        .svc-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: .4rem;
        }

        .svc-list li {
            display: flex;
            align-items: center;
            gap: .4375rem;
            font-size: .875rem;
            color: var(--muted);
        }

        .svc-list li i {
            color: var(--blue);
            font-size: .7rem;
        }

        /* ─── PROCESS ────────────────────── */
        .proc-sec {
            background: #fff;
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
            margin-top: 3.5rem;
            position: relative;
        }

        .steps::before {
            content: '';
            position: absolute;
            top: 28px;
            left: 12.5%;
            right: 12.5%;
            height: 1px;
            background: var(--blue-mid);
        }

        .step {
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .step-n {
            width: 56px;
            height: 56px;
            border-radius: 50%;
            background: #fff;
            border: 2px solid var(--blue-mid);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            font-weight: 800;
            color: var(--blue);
            margin: 0 auto 1.125rem;
            transition: all .3s;
        }

        .step:first-child .step-n,
        .step:hover .step-n {
            background: var(--blue);
            border-color: var(--blue);
            color: #fff;
        }

        .step-name {
            font-size: .9375rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: .375rem;
        }

        .step-desc {
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.65;
        }

        /* ─── PORTFOLIO ──────────────────── */
        .pf-sec {
            background: var(--surface);
        }

        .pf-card {
            border-radius: var(--r);
            overflow: hidden;
            border: 1px solid var(--border);
            background: #fff;
            transition: all .3s;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
        }

        .pf-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .pf-thumb {
            height: 210px;
            position: relative;
            overflow: hidden;
            background: var(--blue-light);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .4s;
        }

        .pf-card:hover .pf-thumb img {
            transform: scale(1.04);
        }

        .pf-thumb-ico {
            font-size: 2.5rem;
            color: #93c5fd;
        }

        .pf-ov {
            position: absolute;
            inset: 0;
            background: rgba(37, 99, 235, .88);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .625rem;
            opacity: 0;
            transition: opacity .3s;
        }

        .pf-card:hover .pf-ov {
            opacity: 1;
        }

        .pf-extra-hidden {
            display: none;
        }

        .pf-ov a {
            background: #fff;
            color: var(--blue);
            padding: .4375rem 1.125rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: .8125rem;
            display: flex;
            align-items: center;
            gap: .375rem;
        }

        .pf-body {
            padding: 1.125rem 1.375rem;
        }

        .pf-tag {
            display: inline-block;
            background: var(--blue-light);
            color: var(--blue);
            border-radius: 50px;
            padding: .2rem .75rem;
            font-size: .75rem;
            font-weight: 700;
            margin-bottom: .5rem;
        }

        .pf-name {
            font-size: .9375rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: .25rem;
        }

        .pf-tech {
            font-size: .8125rem;
            color: var(--muted-2);
        }

        /* ─── PRICING ────────────────────── */
        .pr-sec {
            background: #fff;
        }

        .pr-card {
            border: 1.5px solid var(--border);
            border-radius: var(--r-lg);
            padding: 2.25rem 1.875rem;
            background: #fff;
            transition: all .3s;
            height: 100%;
        }

        .pr-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .pr-card.feat {
            background: var(--blue);
            border-color: var(--blue);
            box-shadow: var(--shadow-blue);
        }

        .pr-badge {
            display: inline-block;
            background: var(--blue-light);
            color: var(--blue);
            border-radius: 50px;
            padding: .25rem .875rem;
            font-size: .75rem;
            font-weight: 700;
            margin-bottom: 1.375rem;
        }

        .pr-card.feat .pr-badge {
            background: rgba(255, 255, 255, .2);
            color: #fff;
        }

        .pr-name {
            font-size: 1.125rem;
            font-weight: 800;
            color: var(--ink);
            margin-bottom: .375rem;
        }

        .pr-card.feat .pr-name {
            color: #fff;
        }

        .pr-desc {
            font-size: .9rem;
            color: var(--muted);
            margin-bottom: 1.375rem;
        }

        .pr-card.feat .pr-desc {
            color: rgba(255, 255, 255, .75);
        }

        .pr-amt {
            font-size: 2.375rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.04em;
        }

        .pr-card.feat .pr-amt {
            color: #fff;
        }

        .pr-note {
            font-size: .875rem;
            color: var(--muted-2);
            margin-top: .2rem;
        }

        .pr-card.feat .pr-note {
            color: rgba(255, 255, 255, .6);
        }

        .pr-div {
            border: none;
            border-top: 1px solid var(--border);
            margin: 1.5rem 0;
        }

        .pr-card.feat .pr-div {
            border-color: rgba(255, 255, 255, .15);
        }

        .pr-feats {
            list-style: none;
            padding: 0;
            margin: 0 0 1.875rem;
            display: flex;
            flex-direction: column;
            gap: .75rem;
        }

        .pr-feats li {
            display: flex;
            align-items: flex-start;
            gap: .5rem;
            font-size: .9rem;
            color: var(--muted);
        }

        .pr-card.feat .pr-feats li {
            color: rgba(255, 255, 255, .85);
        }

        .pr-feats li i {
            color: var(--blue);
            margin-top: 2px;
            font-size: .75rem;
        }

        .pr-card.feat .pr-feats li i {
            color: rgba(255, 255, 255, .75);
        }

        .pr-feats li.off {
            opacity: .45;
        }

        .btn-pr {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            width: 100%;
            padding: .875rem;
            border-radius: 50px;
            font-weight: 700;
            font-size: .9375rem;
            border: 2px solid var(--blue);
            color: var(--blue);
            background: transparent;
            transition: all .2s;
        }

        .btn-pr:hover {
            background: var(--blue);
            color: #fff;
        }

        .pr-card.feat .btn-pr {
            background: #fff;
            border-color: #fff;
            color: var(--blue);
        }

        .pr-card.feat .btn-pr:hover {
            background: rgba(255, 255, 255, .9);
        }

        /* ─── ABOUT/TEAM ─────────────────── */
        .about-sec {
            background: #fff;
        }

        .ab-img {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            object-fit: cover;
            aspect-ratio: 1/1;
            display: block;
            border: 4px solid var(--blue-mid);
            box-shadow: 0 4px 20px rgba(37, 99, 235, .15);
            margin: 0 auto;
        }

        .ab-ph {
            width: 160px;
            height: 160px;
            border-radius: 50%;
            aspect-ratio: 1/1;
            background: linear-gradient(135deg, #dbeafe, #eff6ff);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #93c5fd;
            font-size: 4rem;
            border: 4px solid var(--blue-mid);
            margin: 0 auto;
        }

        .ab-img-wrap {
            position: relative;
            display: flex;
            justify-content: center;
        }

        .fstat {
            position: absolute;
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: .875rem 1.125rem;
            box-shadow: var(--shadow-md);
        }

        .fstat.tr {
            top: -14px;
            right: -14px;
        }

        .fstat.bl {
            bottom: -14px;
            left: -14px;
        }

        .fstat .fsn {
            font-size: 1.625rem;
            font-weight: 800;
            color: var(--blue);
            display: block;
        }

        .fstat .fsl {
            font-size: .8rem;
            color: var(--muted);
        }

        .role-pill {
            display: inline-block;
            background: var(--blue-light);
            color: var(--blue-dark);
            border: 1px solid var(--blue-mid);
            border-radius: 50px;
            padding: .3125rem .875rem;
            font-size: .8rem;
            font-weight: 700;
            margin-bottom: .875rem;
        }

        .mem-name {
            font-size: 2rem;
            font-weight: 800;
            color: var(--ink);
            letter-spacing: -.03em;
            margin-bottom: .75rem;
        }

        .mem-bio {
            font-size: 1rem;
            color: var(--muted);
            line-height: 1.8;
            margin-bottom: 1.125rem;
        }

        .mem-quote {
            border-left: 3px solid var(--blue-mid);
            padding: .75rem 1.125rem;
            background: var(--blue-light);
            border-radius: 0 10px 10px 0;
            font-style: italic;
            color: var(--muted);
            font-size: .9375rem;
            margin-bottom: 1.5rem;
            line-height: 1.75;
        }

        .sk-label {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            color: var(--muted-2);
            margin-bottom: .625rem;
        }

        .sk-tags {
            display: flex;
            flex-wrap: wrap;
            gap: .375rem;
            margin-bottom: 1.625rem;
        }

        .sk-tag {
            display: inline-flex;
            align-items: center;
            gap: .3rem;
            background: #fff;
            border: 1.5px solid var(--blue-mid);
            border-radius: 50px;
            padding: .3125rem .875rem;
            font-size: .8125rem;
            font-weight: 600;
            color: var(--blue-dark);
        }

        .team-div {
            border: none;
            border-top: 1px solid var(--surface);
            margin: 4.5rem 0;
        }

        /* ─── WHY US ─────────────────────── */
        .why-sec {
            background: var(--surface);
        }

        .why-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 2rem 1.625rem;
            text-align: center;
            transition: all .3s;
        }

        .why-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
        }

        .why-ic {
            width: 60px;
            height: 60px;
            background: var(--blue-light);
            border: 1px solid var(--blue-mid);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.375rem;
            color: var(--blue);
            margin: 0 auto 1.125rem;
        }

        .why-name {
            font-size: 1rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: .5rem;
        }

        .why-desc {
            font-size: .875rem;
            color: var(--muted);
            line-height: 1.7;
        }

        /* ─── QUOTES ─────────────────────── */
        .q-sec {
            background: var(--ink);
            padding: 88px 0;
        }

        .q-card {
            background: rgba(255, 255, 255, .05);
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: var(--r);
            padding: 1.875rem;
            transition: all .3s;
            height: 100%;
        }

        .q-card:hover {
            background: rgba(255, 255, 255, .08);
            transform: translateY(-4px);
        }

        .q-mark {
            font-size: 3.5rem;
            color: #60a5fa;
            line-height: .8;
            font-family: Georgia, serif;
            opacity: .5;
            display: block;
            margin-bottom: .625rem;
        }

        .q-text {
            font-size: .9375rem;
            color: rgba(255, 255, 255, .8);
            font-style: italic;
            line-height: 1.8;
            margin-bottom: 1.375rem;
        }

        .q-auth {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .q-av {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid rgba(255, 255, 255, .2);
            flex-shrink: 0;
        }

        .q-in {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: #fff;
            font-size: .8125rem;
            flex-shrink: 0;
        }

        .q-nm {
            font-size: .9rem;
            font-weight: 700;
            color: #fff;
        }

        .q-rl {
            font-size: .8rem;
            color: rgba(255, 255, 255, .45);
        }

        /* ─── TESTIMONIALS ───────────────── */
        .t-sec {
            background: var(--surface);
        }

        .t-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: var(--r);
            padding: 1.875rem;
            transition: all .3s;
            height: 100%;
        }

        .t-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-md);
        }

        .t-stars {
            color: #fbbf24;
            font-size: .875rem;
            margin-bottom: .875rem;
            letter-spacing: .1em;
        }

        .t-text {
            font-size: .9375rem;
            color: var(--muted);
            line-height: 1.75;
            font-style: italic;
            margin-bottom: 1.5rem;
        }

        .t-auth {
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .t-av {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--blue-light);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            color: var(--blue-dark);
            font-size: .8125rem;
            flex-shrink: 0;
            overflow: hidden;
        }

        .t-av img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .t-nm {
            font-size: .9375rem;
            font-weight: 700;
            color: var(--ink);
        }

        .t-rl {
            font-size: .8rem;
            color: var(--muted-2);
        }

        /* ─── CTA BAND ───────────────────── */
        .cta-sec {
            background: var(--ink);
            padding: 96px 0;
            position: relative;
            overflow: hidden;
        }

        .cta-sec::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 700px;
            height: 500px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(37, 99, 235, .1) 0%, transparent 65%);
        }

        .cta-in {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .cta-in .eyepill {
            background: rgba(37, 99, 235, .15);
            color: #60a5fa;
            border-color: rgba(37, 99, 235, .25);
        }

        .cta-in .sec-h {
            color: #fff;
        }

        .cta-in .sec-sub {
            color: rgba(255, 255, 255, .55);
            margin: 0 auto 2.25rem;
        }

        /* ─── CONTACT ────────────────────── */
        .ct-sec {
            background: #fff;
        }

        .ci-row {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            margin-bottom: 1.625rem;
        }

        .ci-ic {
            width: 44px;
            height: 44px;
            background: var(--blue-light);
            border: 1px solid var(--blue-mid);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            flex-shrink: 0;
        }

        .ci-lbl {
            font-size: .8125rem;
            color: var(--muted-2);
            margin-bottom: .2rem;
            font-weight: 600;
        }

        .ci-val {
            font-size: .9375rem;
            color: var(--ink-3);
            font-weight: 500;
        }

        .soc-row {
            display: flex;
            gap: .625rem;
            margin-top: 1.875rem;
        }

        .soc-a {
            width: 40px;
            height: 40px;
            background: var(--surface);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--muted);
            transition: all .2s;
            font-size: .9rem;
        }

        .soc-a:hover {
            background: var(--blue);
            color: #fff;
        }

        .form-box {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--r-lg);
            padding: 2.25rem;
        }

        .fb-title {
            font-size: 1.0625rem;
            font-weight: 700;
            color: var(--ink);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .cf-lbl {
            font-size: .875rem;
            font-weight: 600;
            color: var(--ink-3);
            margin-bottom: .4375rem;
            display: block;
        }

        .cf-input {
            width: 100%;
            padding: .8125rem 1rem;
            border: 1.5px solid var(--border);
            border-radius: 10px;
            background: #fff;
            font-size: .9375rem;
            color: var(--ink);
            font-family: inherit;
            transition: border-color .2s, box-shadow .2s;
            outline: none;
        }

        .cf-input:focus {
            border-color: #60a5fa;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
        }

        .cf-input::placeholder {
            color: var(--muted-2);
        }

        textarea.cf-input {
            resize: vertical;
            min-height: 120px;
        }

        .cf-hint {
            font-size: .8rem;
            color: var(--muted-2);
            margin-top: .375rem;
        }

        .cf-alert {
            padding: .875rem 1.125rem;
            border-radius: 10px;
            font-size: .9rem;
            margin-bottom: 1rem;
            display: flex;
            align-items: flex-start;
            gap: .625rem;
        }

        .cf-ok {
            background: #f0fdf4;
            color: #166534;
            border: 1px solid #86efac;
        }

        .cf-err {
            background: #fef2f2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }

        .cf-wrn {
            background: #fffbeb;
            color: #92400e;
            border: 1px solid #fcd34d;
        }

        .cf-close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            color: inherit;
            opacity: .6;
            line-height: 1;
        }

        /* ─── FOOTER ─────────────────────── */
        .ft {
            background: var(--ink);
            padding: 64px 0 36px;
        }

        .ft-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 3rem;
            padding-bottom: 3rem;
            margin-bottom: 2rem;
            border-bottom: 1px solid rgba(255, 255, 255, .07);
        }

        .ft-tag {
            font-size: .9375rem;
            color: rgba(255, 255, 255, .76);
            line-height: 1.75;
            margin-top: .875rem;
            max-width: 280px;
        }

        .ft-ttl {
            font-size: .75rem;
            font-weight: 700;
            letter-spacing: .07em;
            text-transform: uppercase;
            color: rgba(255, 255, 255, .82);
            margin-bottom: 1.125rem;
        }

        .ft-list {
            list-style: none;
            padding: 0;
            margin: 0;
            display: flex;
            flex-direction: column;
            gap: .625rem;
        }

        .ft-list a {
            color: rgba(255, 255, 255, .84);
            font-size: .9rem;
            transition: color .2s;
        }

        .ft-list a:hover {
            color: #fff;
        }

        .ft-bot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 1rem;
        }

        .ft-copy {
            font-size: .875rem;
            color: rgba(255, 255, 255, .72);
        }

        .ft-links {
            display: flex;
            gap: 1.5rem;
        }

        .ft-links a {
            font-size: .875rem;
            color: rgba(255, 255, 255, .72);
            transition: color .2s;
        }

        .ft-links a:hover {
            color: rgba(255, 255, 255, .65);
        }

        /* ─── RESPONSIVE ─────────────────── */
        @media (max-width:1024px) {
            .steps {
                grid-template-columns: repeat(2, 1fr);
            }

            .steps::before {
                display: none;
            }

            .ft-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width:768px) {
            .wrap {
                padding-left: 1rem;
                padding-right: 1rem;
            }

            .nav-wrap {
                padding-left: max(0rem, env(safe-area-inset-left));
                padding-right: max(.625rem, env(safe-area-inset-right));
            }

            .nav-brand>img {
                margin-left: -.5rem;
            }

            .nav-brand>div:first-child {
                margin-left: -.25rem;
            }

            .nav-menu,
            .btn-nav {
                display: none;
            }

            .hbtn {
                display: inline-flex;
            }

            .hero-wrap .row {
                --bs-gutter-x: 1rem;
                margin-left: 0;
                margin-right: 0;
                padding: 56px 0 44px !important;
            }

            .mkp-wrap {
                max-width: 540px;
                margin: .5rem auto 0;
            }

            .fc1 {
                right: .25rem;
                top: -12px;
            }

            .fc2 {
                left: .25rem;
                bottom: -12px;
            }

            .fc {
                max-width: calc(100% - .5rem);
            }

            .ab-img-wrap {
                flex-direction: column;
                align-items: center;
                gap: .75rem;
            }

            .ab-img,
            .ab-ph {
                width: 210px;
                height: 210px;
            }

            .fstat {
                position: static;
                width: min(320px, 100%);
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: .75rem;
                padding: .75rem 1rem;
            }

            .fstat.tr,
            .fstat.bl {
                top: auto;
                right: auto;
                bottom: auto;
                left: auto;
            }

            .fstat .fsn {
                font-size: 1.45rem;
            }

            .fstat .fsl {
                font-size: .9rem;
                text-align: right;
            }

            .sec,
            .cta-sec,
            .q-sec {
                padding: 64px 0;
            }

            .sec-sm {
                padding: 56px 0;
            }

            .stat-col {
                padding: 1rem 1.5rem;
                border-right: none;
                border-bottom: 1px solid rgba(255, 255, 255, .08);
                width: 50%;
            }

            .ft-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        @media (max-width:576px) {
            .mkp-wrap {
                max-width: 100%;
            }

            .mkp-card {
                padding: 1rem;
            }

            .mkp-screen {
                min-height: 250px;
                padding: 1rem;
            }

            .mimg {
                height: 112px;
            }

            .fc {
                font-size: .72rem;
                padding: .5rem .675rem;
            }

            .fc1 {
                right: .15rem;
            }

            .fc2 {
                left: .15rem;
                bottom: -10px;
            }

            .ab-img,
            .ab-ph {
                width: 190px;
                height: 190px;
            }

            .stat-col {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <nav class="site-nav" id="siteNav">
        <div class="nav-wrap">
            <a href="#home" class="nav-brand">
                <?php
                $logo_lebar  = (int)($profile->logo_lebar  ?? 36);
                $logo_radius = (int)($profile->logo_radius ?? 9);
                $logo_teks   = !isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks;
                $font_size   = max(10, round($logo_lebar * 0.44));
                $has_logo    = !empty($profile->logo);
                $logo_nav_h  = max(36, min($logo_lebar, 72));
                $logo_meta_w = max(180, $logo_nav_h * 2);
                $logo_meta_h = $logo_nav_h;
                if ($has_logo) {
                    $logo_path = FCPATH . 'uploads/logo/' . $profile->logo;
                    if (is_file($logo_path)) {
                        $logo_size = @getimagesize($logo_path);
                        if (!empty($logo_size[0]) && !empty($logo_size[1])) {
                            $logo_meta_w = (int)$logo_size[0];
                            $logo_meta_h = (int)$logo_size[1];
                        }
                    }
                }
                ?>
                <?php if ($has_logo): ?>
                    <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>"
                        style="height:<?= $logo_nav_h ?>px;width:auto;max-width:220px;object-fit:contain;"
                        alt="<?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?>"
                        width="<?= $logo_meta_w ?>"
                        height="<?= $logo_meta_h ?>"
                        fetchpriority="high"
                        decoding="async">
                <?php else: ?>
                    <div style="width:<?= $logo_lebar ?>px;height:<?= $logo_lebar ?>px;border-radius:<?= $logo_radius ?>px;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:<?= $font_size ?>px;flex-shrink:0;">
                        <?= htmlspecialchars($profile->logo_inisial ?? 'W') ?>
                    </div>
                <?php endif; ?>
                <?php if ($logo_teks): ?>
                    <span class="nav-brand-name">
                        <?= htmlspecialchars($profile->nama_bisnis_1 ?? ($profile->nama_bisnis ?? 'WebCraft')) ?><span><?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?></span>
                    </span>
                <?php endif; ?>
            </a>
            <ul class="nav-menu">
                <li><a href="#home" class="active">Home</a></li>
                <li><a href="#services">Services</a></li>
                <li><a href="#portfolio">Portfolio</a></li>
                <li><a href="#pricing">Pricing</a></li>
                <li><a href="#about">About</a></li>
            </ul>
            <a href="#contact" class="btn-nav d-none d-md-inline-flex">
                <i class="fas fa-comments"></i> Konsultasi Gratis
            </a>
            <button class="hbtn" id="hbtn" type="button" aria-label="Buka menu navigasi" aria-controls="mobPanel" aria-expanded="false" onclick="toggleMob()"><span></span><span></span><span></span></button>
        </div>
    </nav>
    <div class="mob-bg" id="mobBg"></div>
    <div class="mob-panel" id="mobPanel">
        <a href="#home" onclick="closeMob()">Home</a>
        <a href="#services" onclick="closeMob()">Services</a>
        <a href="#portfolio" onclick="closeMob()">Portfolio</a>
        <a href="#pricing" onclick="closeMob()">Pricing</a>
        <a href="#about" onclick="closeMob()">About</a>
        <a href="#contact" class="mob-cta" onclick="closeMob()"><i class="fas fa-comments me-2"></i>Konsultasi Gratis</a>
    </div>

    <main id="main-content">
    <!-- HERO -->
    <section class="hero-wrap" id="home">
        <div class="wrap w-100">
            <div class="row align-items-center g-5" style="padding:80px 0 64px;">
                <div class="col-lg-6" data-aos="fade-right" data-aos-duration="700">
                    <div class="hero-badge">
                        <span class="dot"></span>
                        <?= htmlspecialchars($profile->hero_badge ?? 'Terbuka untuk Project Baru') ?>
                    </div>
                    <h1 class="hero-h">
                        <?= htmlspecialchars($profile->hero_title_1 ?? 'Kami Bangun Website yang') ?><br>
                        <span class="hi"><?= htmlspecialchars($profile->hero_title_2 ?? 'Menghasilkan') ?></span>
                    </h1>
                    <p class="hero-p">
                        <?= htmlspecialchars($profile->hero_desc ?? 'Dari landing page hingga sistem web kompleks — kami rancang website profesional yang tampil memukau dan mendorong pertumbuhan bisnis Anda.') ?>
                    </p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="#contact" class="btn-fill">
                            <i class="fas fa-rocket"></i> <?= htmlspecialchars($profile->hero_btn_primary ?? 'Mulai Project Sekarang') ?>
                        </a>
                        <a href="#portfolio" class="btn-ghost">
                            <i class="fas fa-eye"></i> <?= htmlspecialchars($profile->hero_btn_secondary ?? 'Lihat Portfolio') ?>
                        </a>
                    </div>
                    <?php if (!isset($profile->trust_tampil) || $profile->trust_tampil): ?>
                        <div class="trust-row">
                            <div class="avs"><span>A</span><span>B</span><span>C</span><span>+</span></div>
                            <div class="trust-txt"><?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas mempercayakan bisnis mereka kepada kami') ?></div>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="700" data-aos-delay="100">
                    <div class="mkp-wrap">
                        <div class="fc fc1"><span>⚡</span> PageSpeed: <strong>98/100</strong></div>
                        <div class="mkp-card">
                            <div class="mkp-bar">
                                <span class="d dr"></span><span class="d dy"></span><span class="d dg"></span>
                                <div class="mkp-url"><i class="fas fa-lock" style="font-size:.6rem;"></i> yourbusiness.com</div>
                            </div>
                            <div class="mkp-screen">
                                <div class="mn">
                                    <div class="ml"></div>
                                    <div class="mls"><span></span><span></span><span></span></div>
                                    <div class="mc"></div>
                                </div>
                                <div class="mhero">
                                    <div class="mtxt">
                                        <div class="mh"></div>
                                        <div class="mh2"></div>
                                        <div class="mp" style="width:90%"></div>
                                        <div class="mp" style="width:70%"></div>
                                        <div class="mb2"></div>
                                    </div>
                                    <div class="mimg"><i class="fas fa-globe"></i></div>
                                </div>
                                <div class="mcards">
                                    <?php for ($i = 0; $i < 3; $i++): ?>
                                        <div class="mcard">
                                            <div class="mct"></div>
                                            <div class="mcl"></div>
                                            <div class="mcl" style="width:65%"></div>
                                        </div>
                                    <?php endfor; ?>
                                </div>
                            </div>
                        </div>
                        <div class="fc fc2"><span>✅</span> Project selesai <strong>on time</strong></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TECH STACK MARQUEE -->
    <div class="mq-wrap">
        <div class="mq-track">
            <?php $ts_list = !empty($tech_stacks) ? $tech_stacks : []; ?>
            <?php if (empty($ts_list)):
                $fb = [['fab fa-html5', '#e44d26', 'HTML5'], ['fab fa-css3-alt', '#264de4', 'CSS3'], ['fab fa-php', '#8892be', 'PHP'], ['fab fa-laravel', '#ff2d20', 'Laravel'], ['fab fa-react', '#61dbfb', 'React'], ['fas fa-database', '#00758f', 'MySQL'], ['fab fa-js-square', '#f7df1e', 'JavaScript'], ['fab fa-wordpress', '#21759b', 'WordPress'], ['fab fa-figma', '#f24e1e', 'Figma'], ['fab fa-bootstrap', '#7952b3', 'Bootstrap']];
                foreach (array_merge($fb, $fb) as $f): ?>
                    <div class="mq-item"><i class="<?= $f[0] ?>" style="color:<?= $f[1] ?>"></i> <?= $f[2] ?></div>
                <?php endforeach;
            else:
                foreach (array_merge($ts_list, $ts_list) as $ts): ?>
                    <div class="mq-item">
                        <?php if (!empty($ts->icon)): ?>
                            <?php if (strpos($ts->icon, 'devicon-') !== false): ?>
                                <?php $abbr = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string)$ts->nama), 0, 2)); ?>
                                <span class="mq-fallback-icon" style="background:<?= htmlspecialchars($ts->warna ?: '#2563eb') ?>;"><?= $abbr ?: 'TS' ?></span>
                            <?php else: ?>
                                <i class="<?= htmlspecialchars($ts->icon) ?>" style="color:<?= htmlspecialchars($ts->warna) ?>"></i>
                            <?php endif; ?>
                        <?php endif; ?>
                        <?= htmlspecialchars($ts->nama) ?>
                    </div>
            <?php endforeach;
            endif; ?>
        </div>
    </div>

    <!-- STATS -->
    <div class="stats-sec">
        <div class="wrap">
            <div class="stats-row">
                <?php $stats = [
                    [$profile->stat_project ?? '50+', $profile->stat_project_lbl ?? 'Project Selesai'],
                    [$profile->stat_klien ?? '98%', $profile->stat_klien_lbl ?? 'Klien Puas'],
                    [$profile->stat_pengalaman ?? '3th', $profile->stat_pengalaman_lbl ?? 'Pengalaman'],
                    [$profile->stat_respon ?? '24h', $profile->stat_respon_lbl ?? 'Waktu Respon'],
                ]; ?>
                <?php foreach ($stats as $i => $s): ?>
                    <div class="stat-col" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <span class="sn"><?= htmlspecialchars($s[0]) ?></span>
                        <div class="sl"><?= htmlspecialchars($s[1]) ?></div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- SERVICES -->
    <section class="sec svc-sec" id="services">
        <div class="wrap">
            <div class="row mb-5" data-aos="fade-up">
                <div class="col-lg-7">
                    <span class="eyepill">Layanan Kami</span>
                    <h2 class="sec-h">Solusi Digital<br><span>Lengkap untuk Bisnis Anda</span></h2>
                    <p class="sec-sub">Dari desain UI/UX hingga full-stack development — semua dikerjakan dengan standar profesional.</p>
                </div>
            </div>
            <div class="row g-4">
                <?php if (!empty($services)):
                    $delays = [0, 80, 160, 0, 80, 160];
                    $i = 0;
                    foreach ($services as $svc): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $delays[$i % 6] ?>">
                            <div class="svc-card">
                                <div class="svc-ic"><i class="<?= htmlspecialchars($svc->icon) ?>"></i></div>
                                <h3 class="svc-name"><?= htmlspecialchars($svc->nama) ?></h3>
                                <p class="svc-desc"><?= htmlspecialchars($svc->deskripsi) ?></p>
                                <?php if (!empty($svc->fitur_array)): ?>
                                    <ul class="svc-list">
                                        <?php foreach (array_slice($svc->fitur_array, 0, 5) as $f): ?>
                                            <li><i class="fas fa-check-circle"></i> <?= htmlspecialchars($f) ?></li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                            </div>
                        </div>
                    <?php $i++;
                    endforeach;
                else: ?>
                    <div class="col-12 text-center py-5" style="color:var(--muted-2);">
                        <i class="fas fa-concierge-bell fa-3x mb-3 d-block opacity-25"></i>
                        <p>Layanan belum ditambahkan. Kelola di Admin → Services.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- PROCESS -->
    <section class="sec-sm proc-sec" id="process">
        <div class="wrap">
            <div class="text-center" data-aos="fade-up">
                <span class="eyepill">Cara Kerja</span>
                <h2 class="sec-h">Proses yang <span>Transparan</span></h2>
                <p class="sec-sub mx-auto">Kami percaya proses yang jelas adalah kunci kolaborasi yang sukses.</p>
            </div>
            <div class="steps">
                <?php $stps = [['01', 'Konsultasi', 'Diskusi mendalam tentang kebutuhan dan tujuan bisnis Anda — gratis, tanpa biaya tersembunyi.'], ['02', 'Proposal & Desain', 'Kami kirimkan proposal detail beserta mockup tampilan di Figma untuk persetujuan Anda.'], ['03', 'Development', 'Coding dimulai dengan laporan progres berkala. Anda bisa memantau perkembangan setiap saat.'], ['04', 'Launch & Support', 'Website diluncurkan setelah lolos QA. Kami tetap stand-by untuk support pasca-launch.']]; ?>
                <?php foreach ($stps as $i => $st): ?>
                    <div class="step" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <div class="step-n"><?= $st[0] ?></div>
                        <h3 class="step-name"><?= $st[1] ?></h3>
                        <p class="step-desc"><?= $st[2] ?></p>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- PORTFOLIO -->
    <section class="sec pf-sec" id="portfolio">
        <div class="wrap">
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-5" data-aos="fade-up">
                <div>
                    <span class="eyepill">Portfolio</span>
                    <h2 class="sec-h mb-1">Project yang Sudah<br><span>Kami Kerjakan</span></h2>
                    <p class="sec-sub">Karya terbaik kami untuk berbagai industri dan skala bisnis.</p>
                </div>
            </div>
            <div class="row g-4" data-aos="fade-up" data-aos-delay="80">
                <?php if ($projects && count($projects) > 0):
                    foreach ($projects as $idx => $project):
                        $is_extra = $idx >= 6; ?>
                        <div class="col-md-6 col-lg-4 <?= $is_extra ? 'pf-extra-hidden pf-extra-item' : '' ?>">
                            <div class="pf-card">
                                <div class="pf-thumb">
                                    <?php if ($project->gambar): ?>
                                        <img src="<?= base_url('uploads/projects/' . $project->gambar) ?>" alt="<?= htmlspecialchars($project->judul) ?>" loading="lazy" decoding="async" width="1200" height="720">
                                    <?php else: ?>
                                        <i class="fas fa-desktop pf-thumb-ico"></i>
                                    <?php endif; ?>
                                    <div class="pf-ov">
                                        <a href="<?= base_url('home/project_detail/' . $project->id) ?>"><i class="fas fa-eye"></i> Lihat Detail</a>
                                        <?php if ($project->link_demo): ?>
                                            <a href="<?= $project->link_demo ?>" target="_blank"><i class="fas fa-external-link-alt"></i> Live Demo</a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="pf-body">
                                    <span class="pf-tag"><?= isset($project->kategori) ? htmlspecialchars($project->kategori) : 'Website' ?></span>
                                    <div class="pf-name"><?= htmlspecialchars($project->judul) ?></div>
                                    <div class="pf-tech"><?= htmlspecialchars($project->teknologi ?? 'PHP · MySQL · Bootstrap') ?></div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach;
                else:
                    $ph = [['E-Commerce Fashion Store', 'E-Commerce', 'Laravel · Vue.js'], ['Company Profile Manufaktur', 'Company Profile', 'HTML · PHP'], ['Sistem Kasir & Inventory', 'Sistem Web', 'CodeIgniter'], ['Landing Page Properti', 'Landing Page', 'HTML · JS'], ['Portal Berita Online', 'CMS', 'WordPress'], ['Booking Salon Online', 'Aplikasi Web', 'PHP · MySQL']];
                    foreach ($ph as $p): ?>
                        <div class="col-md-6 col-lg-4">
                            <div class="pf-card">
                                <div class="pf-thumb"><i class="fas fa-desktop pf-thumb-ico"></i></div>
                                <div class="pf-body"><span class="pf-tag"><?= $p[1] ?></span>
                                    <div class="pf-name"><?= $p[0] ?></div>
                                    <div class="pf-tech"><?= $p[2] ?></div>
                                </div>
                            </div>
                        </div>
                <?php endforeach;
                endif; ?>
            </div>
            <?php if (!empty($projects) && count($projects) > 6): ?>
                <div class="text-center mt-4" id="portfolioToggleWrap" data-aos="fade-up">
                    <button type="button" class="btn-ghost" id="portfolioToggleBtn">
                        <i class="fas fa-plus-circle"></i> Lihat Lainnya
                    </button>
                </div>
            <?php endif; ?>
            <div class="text-center mt-5" data-aos="fade-up">
                <a href="#contact" class="btn-ghost"><i class="fas fa-briefcase"></i> Diskusikan Project Anda</a>
            </div>
        </div>
    </section>

    <!-- PRICING -->
    <section class="sec pr-sec" id="pricing">
        <div class="wrap">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="eyepill">Harga Transparan</span>
                <h2 class="sec-h">Paket yang Sesuai<br><span>Budget Anda</span></h2>
                <p class="sec-sub mx-auto">Tidak ada biaya tersembunyi. Harga yang kami tampilkan adalah harga final.</p>
            </div>
            <div class="row g-4 align-items-start justify-content-center">
                <?php if (!empty($pricing)):
                    $pd = [0, 100, 200];
                    $pi = 0;
                    foreach ($pricing as $pkg): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $pd[$pi % 3] ?>">
                            <div class="pr-card <?= $pkg->is_featured ? 'feat' : '' ?>">
                                <?php if ($pkg->badge): ?><div class="pr-badge"><?= htmlspecialchars($pkg->badge) ?></div><?php endif; ?>
                                <h3 class="pr-name"><?= htmlspecialchars($pkg->nama_paket) ?></h3>
                                <p class="pr-desc"><?= htmlspecialchars($pkg->deskripsi) ?></p>
                                <div class="pr-amt"><?= htmlspecialchars($pkg->harga) ?></div>
                                <div class="pr-note mb-2"><?= htmlspecialchars($pkg->harga_note) ?></div>
                                <hr class="pr-div">
                                <?php if (!empty($pkg->fitur_array)): ?>
                                    <ul class="pr-feats">
                                        <?php foreach ($pkg->fitur_array as $f): ?>
                                            <li class="<?= !$f['included'] ? 'off' : '' ?>">
                                                <i class="fas fa-<?= $f['included'] ? 'check-circle' : 'times-circle' ?>"></i>
                                                <?= htmlspecialchars($f['text']) ?>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                <?php endif; ?>
                                <a href="#contact" class="btn-pr"><?= $pkg->is_featured ? '🚀 Pilih Paket Ini' : 'Pilih Paket Ini' ?></a>
                            </div>
                        </div>
                    <?php $pi++;
                    endforeach;
                else: ?>
                    <div class="col-12 text-center py-5" style="color:var(--muted-2);"><i class="fas fa-tags fa-3x mb-3 d-block opacity-25"></i>
                        <p>Paket harga belum ditambahkan. Kelola di Admin → Pricing.</p>
                    </div>
                <?php endif; ?>
            </div>
            <p class="text-center mt-4" style="font-size:.875rem;color:var(--muted-2);" data-aos="fade-up">
                <i class="fas fa-info-circle me-1"></i> Harga dapat bervariasi sesuai kompleksitas. Hubungi kami untuk penawaran yang lebih tepat.
            </p>
        </div>
    </section>

    <!-- ABOUT / TEAM -->
    <section class="sec about-sec" id="about">
        <div class="wrap">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="eyepill">Tentang Kami</span>
                <h2 class="sec-h">
                    <?= htmlspecialchars($profile->about_title_1 ?? 'Tim Developer') ?><br>
                    <span><?= htmlspecialchars($profile->about_title_2 ?? 'Berpengalaman & Terpercaya') ?></span>
                </h2>
                <p class="sec-sub mx-auto"><?= htmlspecialchars($profile->deskripsi ?? 'Tim pengembang website profesional berfokus pada kualitas, ketepatan waktu, dan kepuasan klien.') ?></p>
            </div>

            <?php if (!empty($team_members)):
                foreach ($team_members as $idx => $tm):
                    $even = ($idx % 2 == 0); ?>
                    <div class="row align-items-center g-5" data-aos="fade-up">
                        <div class="col-lg-5 <?= $even ? '' : 'order-lg-2' ?>">
                            <div class="ab-img-wrap">
                                <?php if ($tm->foto): ?>
                                    <img src="<?= base_url('uploads/team/' . $tm->foto) ?>" class="ab-img" alt="<?= htmlspecialchars($tm->nama) ?>" loading="lazy" decoding="async" width="320" height="320">
                                <?php else: ?>
                                    <div class="ab-ph"><i class="fas fa-user-tie"></i></div>
                                <?php endif; ?>
                                <?php if ($tm->tahun_mulai): ?><div class="fstat tr"><span class="fsn"><?= date('Y') - $tm->tahun_mulai ?>+</span><span class="fsl">Tahun Pengalaman</span></div><?php endif; ?>
                                <?php if ($tm->total_project): ?><div class="fstat bl"><span class="fsn"><?= $tm->total_project ?>+</span><span class="fsl">Project Selesai</span></div><?php endif; ?>
                            </div>
                        </div>
                        <div class="col-lg-7 <?= $even ? '' : 'order-lg-1' ?>">
                            <span class="role-pill"><?= htmlspecialchars($tm->role) ?></span>
                            <h3 class="mem-name"><?= htmlspecialchars($tm->nama) ?></h3>
                            <?php if ($tm->deskripsi): ?><p class="mem-bio"><?= nl2br(htmlspecialchars($tm->deskripsi)) ?></p><?php endif; ?>
                            <?php if ($tm->statement): ?><blockquote class="mem-quote">"<?= htmlspecialchars($tm->statement) ?>"</blockquote><?php endif; ?>
                            <?php if (!empty($tm->skills_array)): ?>
                                <div class="sk-label">Teknologi yang Dikuasai</div>
                                <div class="sk-tags">
                                    <?php foreach ($tm->skills_array as $sk): ?>
                                        <span class="sk-tag">&lt;/&gt; <?= htmlspecialchars($sk) ?></span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <a href="#contact" class="btn-fill"><i class="fas fa-comments"></i> Diskusi Bareng</a>
                        </div>
                    </div>
                    <?php if ($idx < count($team_members) - 1): ?>
                        <hr class="team-div"><?php endif; ?>
                <?php endforeach;
            else: ?>
                <div class="row align-items-center g-5" data-aos="fade-up">
                    <div class="col-lg-5">
                        <div class="ab-img-wrap">
                            <?php if (isset($profile) && $profile->foto): ?>
                                <img src="<?= base_url('uploads/profile/' . $profile->foto) ?>" class="ab-img" alt="" loading="lazy" decoding="async" width="320" height="320">
                            <?php else: ?>
                                <div class="ab-ph"><i class="fas fa-users"></i></div>
                            <?php endif; ?>
                            <div class="fstat tr"><span class="fsn"><?= htmlspecialchars($profile->stat_project ?? '50+') ?></span><span class="fsl">Project Selesai</span></div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="eyepill">Tim Profesional</span>
                        <h3 class="mem-name"><?= htmlspecialchars($profile->about_title_1 ?? 'Tim Developer') ?><br><span style="color:var(--blue);"><?= htmlspecialchars($profile->about_title_2 ?? 'Berpengalaman & Terpercaya') ?></span></h3>
                        <p class="mem-bio"><?= nl2br(htmlspecialchars($profile->deskripsi ?? 'Kami adalah tim pengembang website profesional berfokus pada kualitas dan kepuasan klien.')) ?></p>
                        <?php if (isset($skills) && $skills): ?>
                            <div class="sk-label">Teknologi yang Kami Kuasai</div>
                            <div class="sk-tags">
                                <?php foreach ($skills as $skill): ?><span class="sk-tag">&lt;/&gt; <?= htmlspecialchars($skill->nama_skill) ?></span><?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div class="d-flex gap-3 flex-wrap">
                            <a href="#contact" class="btn-fill"><i class="fas fa-handshake"></i> Kerja Sama Sekarang</a>
                            <?php if (isset($profile) && $profile->cv_file): ?>
                                <a href="<?= base_url('home/download_cv') ?>" class="btn-ghost"><i class="fas fa-download"></i> Company Profile</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (isset($profile) && $profile->cv_file && !empty($team_members)): ?>
                <div class="text-center mt-5" data-aos="fade-up">
                    <a href="<?= base_url('home/download_cv') ?>" class="btn-ghost"><i class="fas fa-download"></i> Download Company Profile</a>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- WHY US -->
    <section class="sec why-sec">
        <div class="wrap">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="eyepill">Keunggulan Kami</span>
                <h2 class="sec-h"><?= htmlspecialchars($profile->why_title ?? 'Kenapa Memilih Kami?') ?></h2>
                <p class="sec-sub mx-auto">Kami tidak hanya membangun website — kami membangun fondasi digital jangka panjang untuk bisnis Anda.</p>
            </div>
            <div class="row g-4">
                <?php $why = [[$profile->why_1_icon ?? 'fas fa-medal', $profile->why_1_judul ?? 'Kualitas Tanpa Kompromi', $profile->why_1_desc ?? 'Setiap baris kode ditulis dengan standar tinggi untuk performa dan keamanan optimal.'], [$profile->why_2_icon ?? 'fas fa-clock', $profile->why_2_judul ?? 'Tepat Waktu, Selalu', $profile->why_2_desc ?? 'Deadline adalah komitmen kami. Setiap project diselesaikan sesuai timeline yang disepakati.'], [$profile->why_3_icon ?? 'fas fa-headset', $profile->why_3_judul ?? 'Support Responsif', $profile->why_3_desc ?? 'Tim kami siap membantu via WhatsApp & email dengan respon cepat di jam kerja.'], [$profile->why_4_icon ?? 'fas fa-shield-alt', $profile->why_4_judul ?? 'Harga Transparan', $profile->why_4_desc ?? 'Tidak ada biaya tersembunyi. Semua biaya sudah tercantum jelas di proposal.']]; ?>
                <?php foreach ($why as $i => $w): ?>
                    <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="<?= $i * 80 ?>">
                        <div class="why-card">
                            <div class="why-ic"><i class="<?= htmlspecialchars($w[0]) ?>"></i></div>
                            <div class="why-name"><?= htmlspecialchars($w[1]) ?></div>
                            <div class="why-desc"><?= htmlspecialchars($w[2]) ?></div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- DEV QUOTES -->
    <?php if (!empty($dev_quotes)): ?>
        <section class="q-sec">
            <div class="wrap">
                <div class="text-center mb-5" data-aos="fade-up">
                    <span class="eyepill" style="background:rgba(37,99,235,.15);color:#60a5fa;border-color:rgba(37,99,235,.25);">Dari Tim Kami</span>
                    <h2 class="sec-h" style="color:#fff;">Ungkapan dari<br><span>Developer Kami</span></h2>
                    <p class="sec-sub mx-auto" style="color:rgba(255,255,255,.5);">Filosofi dan semangat kerja tim kami dalam setiap project.</p>
                </div>
                <div class="row g-4">
                    <?php foreach ($dev_quotes as $qi => $dq): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($qi % 3) * 80 ?>">
                            <div class="q-card">
                                <span class="q-mark">"</span>
                                <p class="q-text"><?= htmlspecialchars($dq->quote) ?></p>
                                <div class="q-auth">
                                    <?php if ($dq->member_foto): ?><img src="<?= base_url('uploads/team/' . $dq->member_foto) ?>" class="q-av" alt="" loading="lazy" decoding="async" width="44" height="44"><?php else: ?><div class="q-in"><?= strtoupper(substr($dq->member_nama ?? 'T', 0, 1)) ?></div><?php endif; ?>
                                    <div>
                                        <div class="q-nm"><?= htmlspecialchars($dq->member_nama ?? '-') ?></div>
                                        <div class="q-rl"><?= htmlspecialchars($dq->member_role ?? '') ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <!-- TESTIMONIALS -->
    <section class="sec t-sec">
        <div class="wrap">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="eyepill">Testimoni Klien</span>
                <h2 class="sec-h">Kata Mereka yang<br><span>Sudah Percaya Kami</span></h2>
            </div>
            <div class="row g-4">
                <?php if (!empty($testimonials)):
                    $td = [0, 100, 200];
                    $ti = 0;
                    foreach ($testimonials as $t): ?>
                        <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= $td[$ti % 3] ?>">
                            <div class="t-card">
                                <div class="t-stars"><?php for ($r = 0; $r < $t->rating; $r++) echo '★';
                                                        for ($r = $t->rating; $r < 5; $r++) echo '☆'; ?></div>
                                <p class="t-text">"<?= htmlspecialchars($t->isi) ?>"</p>
                                <div class="t-auth">
                                    <div class="t-av"><?php if ($t->foto): ?><img src="<?= base_url('uploads/testimonials/' . $t->foto) ?>" alt="" loading="lazy" decoding="async" width="44" height="44"><?php else: ?><?= strtoupper(substr($t->nama, 0, 2)) ?><?php endif; ?></div>
                                    <div>
                                        <div class="t-nm"><?= htmlspecialchars($t->nama) ?></div>
                                        <div class="t-rl"><?= htmlspecialchars($t->jabatan) ?><?= $t->perusahaan ? ', ' . htmlspecialchars($t->perusahaan) : '' ?></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php $ti++;
                    endforeach;
                else: ?>
                    <div class="col-12 text-center py-5" style="color:var(--muted-2);"><i class="fas fa-star fa-3x mb-3 d-block opacity-25"></i>
                        <p>Belum ada testimoni. Tambahkan di Admin → Testimoni.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </section>

    <!-- CTA BAND -->
    <div class="cta-sec">
        <div class="wrap">
            <div class="cta-in" data-aos="fade-up">
                <span class="eyepill">Siap Memulai?</span>
                <h2 class="sec-h"><?= htmlspecialchars($profile->cta_title ?? 'Wujudkan Website Impian Bisnis Anda Hari Ini') ?></h2>
                <p class="sec-sub"><?= htmlspecialchars($profile->cta_desc ?? 'Konsultasi pertama GRATIS. Ceritakan kebutuhan Anda dan kami siapkan solusi terbaik.') ?></p>
                <div class="d-flex gap-3 justify-content-center flex-wrap">
                    <a href="#contact" class="btn-fill" style="padding:.9375rem 2.125rem;font-size:1rem;"><i class="fas fa-comments"></i> Konsultasi Gratis Sekarang</a>
                    <a href="https://wa.me/<?= isset($profile) && $profile->telepon ? preg_replace('/[^0-9]/', '', $profile->telepon) : '6281234567890' ?>" target="_blank" class="btn-ghost-lt" style="font-size:1rem;"><i class="fab fa-whatsapp"></i> Chat via WhatsApp</a>
                </div>
            </div>
        </div>
    </div>

    <!-- CONTACT -->
    <section class="sec ct-sec" id="contact">
        <div class="wrap">
            <div class="row g-5 align-items-start">
                <div class="col-lg-5" data-aos="fade-right">
                    <span class="eyepill">Hubungi Kami</span>
                    <h2 class="sec-h" style="font-size:2.125rem;">Yuk, Mulai<br><span>Diskusi!</span></h2>
                    <p class="mb-4" style="line-height:1.8;">Ceritakan kebutuhan website Anda. Kami akan respon dalam maksimal 1×24 jam di hari kerja.</p>
                    <?php if (isset($profile) && $profile->email): ?>
                        <div class="ci-row">
                            <div class="ci-ic"><i class="fas fa-envelope"></i></div>
                            <div>
                                <div class="ci-lbl">Email</div>
                                <div class="ci-val"><?= htmlspecialchars(str_replace('@', ' [at] ', (string)$profile->email)) ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($profile) && $profile->telepon): ?>
                        <div class="ci-row">
                            <div class="ci-ic"><i class="fab fa-whatsapp"></i></div>
                            <div>
                                <div class="ci-lbl">WhatsApp</div>
                                <div class="ci-val"><?= $profile->telepon ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($profile) && $profile->alamat): ?>
                        <div class="ci-row">
                            <div class="ci-ic"><i class="fas fa-map-marker-alt"></i></div>
                            <div>
                                <div class="ci-lbl">Lokasi</div>
                                <div class="ci-val"><?= $profile->alamat ?></div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <?php if (isset($social_links) && $social_links): ?>
                        <div class="soc-row">
                            <?php foreach ($social_links as $s): ?><a href="<?= $s->url ?>" target="_blank" rel="noopener noreferrer" class="soc-a" aria-label="<?= htmlspecialchars($s->platform ?: 'Social Link') ?>" title="<?= htmlspecialchars($s->platform ?: 'Social Link') ?>"><i class="<?= $s->icon ?>"></i></a><?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-lg-7" data-aos="fade-left" data-aos-delay="100">
                    <?php if ($this->session->flashdata('contact_success')): ?>
                        <div class="cf-alert cf-ok"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('contact_success') ?><button class="cf-close" onclick="this.parentElement.remove()">×</button></div>
                    <?php endif; ?>
                    <?php if ($this->session->flashdata('contact_error')): ?>
                        <div class="cf-alert cf-err"><i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('contact_error') ?><button class="cf-close" onclick="this.parentElement.remove()">×</button></div>
                    <?php endif; ?>
                    <?php
                    $this->load->model('Rate_limit_model');
                    $remaining = $this->Rate_limit_model->get_remaining_attempts($this->input->ip_address());
                    if ($remaining < 3 && $remaining > 0): ?>
                        <div class="cf-alert cf-wrn"><i class="fas fa-exclamation-triangle"></i> Sisa percobaan kirim pesan: <strong><?= $remaining ?>x</strong></div>
                    <?php endif; ?>
                    <div class="form-box">
                        <div class="fb-title"><i class="fas fa-paper-plane" style="color:var(--blue);"></i> Kirim Pesan / Request Quote</div>
                        <form action="<?= base_url('home/send_message') ?>" method="post" enctype="multipart/form-data">
                            <div class="row g-3 mb-3">
                                <div class="col-sm-6"><label class="cf-lbl" for="cf_nama">Nama Lengkap *</label><input id="cf_nama" type="text" class="cf-input" name="nama" placeholder="Nama Anda" required></div>
                                <div class="col-sm-6"><label class="cf-lbl" for="cf_email">Email *</label><input id="cf_email" type="email" class="cf-input" name="email" placeholder="email@anda.com" required></div>
                            </div>
                            <div class="mb-3">
                                <label class="cf-lbl" for="cf_subjek">Jenis Layanan</label>
                                <select id="cf_subjek" class="cf-input" name="subjek" required>
                                    <option value="">-- Pilih Layanan --</option>
                                    <option>Landing Page</option>
                                    <option>Website Company Profile</option>
                                    <option>Toko Online / E-Commerce</option>
                                    <option>Sistem Web Custom</option>
                                    <option>Desain UI/UX</option>
                                    <option>Optimasi & Maintenance</option>
                                    <option>Lainnya</option>
                                </select>
                            </div>
                            <div class="mb-3"><label class="cf-lbl" for="cf_pesan">Ceritakan Kebutuhan Anda *</label><textarea id="cf_pesan" class="cf-input" name="pesan" rows="4" placeholder="Jelaskan project Anda: fitur, timeline, referensi, dll." required></textarea></div>
                            <div class="mb-4">
                                <label class="cf-lbl" for="cf_lampiran">Lampiran (Opsional)</label>
                                <input id="cf_lampiran" type="file" class="cf-input" name="lampiran" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                <div class="cf-hint"><i class="fas fa-info-circle me-1"></i>PDF, DOC, JPG, PNG. Maks: 2MB.</div>
                            </div>
                            <button type="submit" class="btn-fill w-100 justify-content-center" style="padding:1rem;font-size:1rem;">
                                <i class="fas fa-paper-plane"></i> Kirim Pesan Sekarang
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="sec" id="seo-service">
        <div class="wrap">
            <div class="sec-head text-start mx-auto" style="max-width:920px;">
                <h2 class="sec-title">2Arah Tech - Jasa Design Web dan Jasa Pembuatan App</h2>
                <p class="sec-sub">
                    2Arah Tech melayani jasa design web, jasa design apps, jasa pembuatan web, jasa pembuatan app, jasa pembuatan website, dan jasa pembuatan aplikasi untuk bisnis, startup, serta UMKM di Indonesia.
                </p>
            </div>
            <?php if (!empty($seo_keyword_targets)): ?>
                <div style="max-width:920px;margin:0 auto;color:var(--muted);line-height:1.8;font-size:1rem;">
                    <p style="margin-bottom:.6rem;"><strong>Pencarian populer:</strong></p>
                    <p style="margin-bottom:0;"><?= html_escape(implode(', ', $seo_keyword_targets)) ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    </main>
    <!-- FOOTER -->
    <footer class="ft">
        <div class="wrap">
            <div class="ft-grid">
                <?php
                $fl = max(52, min((int)($profile->logo_lebar ?? 56), 72));
                $fr = $profile->logo_radius ?? 9;
                $lt = !isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks;
                ?>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <?php if (!empty($profile->logo)): ?>
                            <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>" style="height:<?= $fl ?>px;width:auto;max-width:120px;object-fit:contain;" alt="logo" loading="lazy" decoding="async" width="120" height="<?= $fl ?>">
                        <?php else: ?>
                            <div style="width:<?= $fl ?>px;height:<?= $fl ?>px;border-radius:<?= $fr ?>px;background:var(--blue);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:800;font-size:<?= round($fl * .45) ?>px;flex-shrink:0;">
                                <?= htmlspecialchars($profile->logo_inisial ?? 'W') ?>
                            </div>
                        <?php endif; ?>
                        <?php if ($lt): ?>
                            <span style="font-weight:800;color:#fff;font-size:1.0625rem;letter-spacing:-.02em;">
                                <?= htmlspecialchars($profile->nama_bisnis_1 ?? ($profile->nama_bisnis ?? 'WebCraft')) ?><span style="color:#60a5fa;"><?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?></span>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="ft-tag"><?= htmlspecialchars($profile->tagline ?? 'Jasa pembuatan website profesional untuk bisnis Anda.') ?></p>
                    <?php if (isset($social_links) && $social_links): ?>
                        <div class="d-flex gap-2 mt-3">
                            <?php foreach ($social_links as $s): ?>
                                <a href="<?= $s->url ?>" target="_blank"
                                    rel="noopener noreferrer"
                                    aria-label="<?= htmlspecialchars($s->platform ?: 'Social Link') ?>"
                                    title="<?= htmlspecialchars($s->platform ?: 'Social Link') ?>"
                                    style="width:34px;height:34px;background:rgba(255,255,255,.07);border-radius:8px;display:flex;align-items:center;justify-content:center;color:rgba(255,255,255,.5);font-size:.875rem;transition:all .2s;"
                                    onmouseover="this.style.background='var(--blue)';this.style.color='#fff'"
                                    onmouseout="this.style.background='rgba(255,255,255,.07)';this.style.color='rgba(255,255,255,.5)'">
                                    <i class="<?= $s->icon ?>"></i>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div>
                    <div class="ft-ttl">Layanan</div>
                    <ul class="ft-list">
                        <?php if (!empty($services)): foreach (array_slice($services, 0, 5) as $fs): ?><li><a href="#services"><?= htmlspecialchars($fs->nama) ?></a></li><?php endforeach;
                                                                                                                                                                    else: ?><li><a href="#services">Landing Page</a></li>
                            <li><a href="#services">Company Profile</a></li>
                            <li><a href="#services">E-Commerce</a></li><?php endif; ?>
                    </ul>
                </div>
                <div>
                    <div class="ft-ttl">Navigasi</div>
                    <ul class="ft-list">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#portfolio">Portfolio</a></li>
                        <li><a href="#pricing">Pricing</a></li>
                        <li><a href="#about">About</a></li>
                        <li><a href="#contact">Kontak</a></li>
                    </ul>
                </div>
                <div>
                    <div class="ft-ttl">Kontak</div>
                    <ul class="ft-list">
                        <?php if (isset($profile) && $profile->email): ?><li><a href="#" onclick="return false;"><?= htmlspecialchars(str_replace('@', ' [at] ', (string)$profile->email)) ?></a></li><?php endif; ?>
                        <?php if (isset($profile) && $profile->telepon): ?><li><a href="https://wa.me/<?= preg_replace('/[^0-9]/', '', $profile->telepon) ?>" target="_blank" rel="noopener noreferrer"><?= $profile->telepon ?></a></li><?php endif; ?>
                        <?php if (isset($profile) && $profile->alamat): ?><li><a href="#"><?= $profile->alamat ?></a></li><?php endif; ?>
                    </ul>
                </div>
            </div>
            <div class="ft-bot">
                <p class="ft-copy">© <?= date('Y') ?> <?= htmlspecialchars($profile->nama_bisnis ?? $profile->nama_lengkap ?? 'WebCraft Studio') ?>. All rights reserved.</p>
                <div class="ft-links"><a href="#">Privacy Policy</a><a href="#">Terms of Service</a></div>
            </div>
        </div>
    </footer>

    <script>
        (function() {
            var mobOpen = false;
            var touchStartX = 0;
            var touchStartY = 0;
            var nav = document.getElementById('siteNav');
            var secs = document.querySelectorAll('section[id]');
            var als = document.querySelectorAll('.nav-menu a');
            var hbtn = document.getElementById('hbtn');
            var mpan = document.getElementById('mobPanel');
            var mbg = document.getElementById('mobBg');

            function setMenuState(open) {
                mobOpen = !!open;
                if (hbtn) hbtn.classList.toggle('open', mobOpen);
                if (hbtn) hbtn.setAttribute('aria-expanded', mobOpen ? 'true' : 'false');
                if (mpan) mpan.classList.toggle('open', mobOpen);
                if (mbg) mbg.classList.toggle('open', mobOpen);
                document.documentElement.classList.toggle('menu-open', mobOpen);
                document.body.classList.toggle('menu-open', mobOpen);
            }

            function toggleMob() {
                setMenuState(!mobOpen);
            }

            function closeMob() {
                setMenuState(false);
            }

            function clampHorizontalScroll() {
                if (window.scrollX !== 0) {
                    window.scrollTo(0, window.scrollY || window.pageYOffset || 0);
                }
            }

            // Tetap global karena dipakai onclick pada elemen navbar mobile.
            window.toggleMob = toggleMob;
            window.closeMob = closeMob;

            if (mbg) {
                mbg.addEventListener('click', closeMob);
            }

            window.addEventListener('resize', function() {
                if (window.innerWidth > 768 && mobOpen) closeMob();
                clampHorizontalScroll();
            });

            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && mobOpen) closeMob();
            });

            document.addEventListener('touchstart', function(e) {
                if (!e.touches || !e.touches.length) return;
                touchStartX = e.touches[0].clientX;
                touchStartY = e.touches[0].clientY;
            }, {
                passive: true
            });

            document.addEventListener('touchmove', function(e) {
                if (mobOpen) {
                    if (mpan && mpan.contains(e.target)) return;
                    e.preventDefault();
                    return;
                }
                if (!e.touches || !e.touches.length) return;
                var dx = e.touches[0].clientX - touchStartX;
                var dy = e.touches[0].clientY - touchStartY;
                if (Math.abs(dx) > Math.abs(dy) && Math.abs(dx) > 7) {
                    e.preventDefault();
                }
            }, {
                passive: false
            });

            window.addEventListener('load', clampHorizontalScroll);
            window.addEventListener('scroll', clampHorizontalScroll, {
                passive: true
            });

            window.addEventListener('scroll', function() {
                if (nav) nav.classList.toggle('scrolled', window.scrollY > 20);
            }, {
                passive: true
            });

            if ('IntersectionObserver' in window && secs.length) {
                var secObserver = new IntersectionObserver(function(en) {
                    en.forEach(function(e) {
                        if (!e.isIntersecting) return;
                        als.forEach(function(a) {
                            a.classList.toggle('active', a.getAttribute('href') === '#' + e.target.id);
                        });
                    });
                }, {
                    threshold: 0.3,
                    rootMargin: '-10% 0px -60% 0px'
                });
                secs.forEach(function(s) {
                    secObserver.observe(s);
                });
            }

            document.querySelectorAll('a[href^="#"]').forEach(function(a) {
                a.addEventListener('click', function(e) {
                    var id = a.getAttribute('href');
                    if (id.length <= 1) return;
                    var el = document.querySelector(id);
                    if (!el) return;
                    e.preventDefault();
                    window.scrollTo({
                        top: el.offsetTop - 68,
                        behavior: 'smooth'
                    });
                });
            });

            var portfolioToggleBtn = document.getElementById('portfolioToggleBtn');
            if (portfolioToggleBtn) {
                portfolioToggleBtn.addEventListener('click', function() {
                    var hiddenItems = document.querySelectorAll('.pf-extra-item.pf-extra-hidden');
                    if (!hiddenItems.length) {
                        return;
                    }
                    hiddenItems.forEach(function(item) {
                        item.classList.remove('pf-extra-hidden');
                    });
                    portfolioToggleBtn.innerHTML = '<i class="fas fa-check-circle"></i> Semua Project Ditampilkan';
                    portfolioToggleBtn.disabled = true;
                });
            }

            function initAOS() {
                if (!window.AOS) return;
                window.AOS.init({
                    duration: 600,
                    once: true,
                    offset: 60
                });
            }

            function loadAOS() {
                if (!document.querySelector('link[data-aos-style]')) {
                    var css = document.createElement('link');
                    css.rel = 'stylesheet';
                    css.href = 'https://unpkg.com/aos@2.3.1/dist/aos.css';
                    css.setAttribute('data-aos-style', '1');
                    document.head.appendChild(css);
                }
                var s = document.createElement('script');
                s.src = 'https://unpkg.com/aos@2.3.1/dist/aos.js';
                s.async = true;
                s.onload = initAOS;
                document.body.appendChild(s);
            }

            if ('requestIdleCallback' in window) {
                requestIdleCallback(loadAOS, {
                    timeout: 1200
                });
            } else {
                window.addEventListener('load', loadAOS, {
                    once: true
                });
            }
        })();
    </script>
</body>

</html>
