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
    <title>
        <?= html_escape($seo_title) ?>
    </title>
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
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-blue: #0055FF;
            --pure-white: #FFFFFF;
            --dark-text: #0A0A0A;
            --gray-50: #F9F9F9;
            --gray-100: #F4F4F4;
            --gray-200: #E2E2E2;
            --gray-400: #9CA3AF;
            --gray-500: #6B7280;
            --border-thick: 2px solid #000000;
            --border-thin: 1px solid #E2E2E2;
            --border-blue: 1px solid var(--primary-blue);
        }

        *,
        *::before,
        *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            scroll-behavior: smooth;
            overflow-x: hidden;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--pure-white);
            color: var(--dark-text);
            cursor: none;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        @media (max-width: 768px) {
            body {
                cursor: default;
            }

            #cursor,
            #cursor-follower {
                display: none;
            }
        }

        /* ─── CUSTOM CURSOR ──────────────── */
        #cursor {
            width: 10px;
            height: 10px;
            background: var(--primary-blue);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 99999;
            transform: translate(-50%, -50%);
            transition: width .2s, height .2s, background .2s;
        }

        #cursor-follower {
            width: 30px;
            height: 30px;
            border: 1px solid var(--primary-blue);
            border-radius: 50%;
            position: fixed;
            pointer-events: none;
            z-index: 99998;
            transform: translate(-50%, -50%);
            transition: left .08s ease, top .08s ease;
        }

        /* ─── NAVBAR ─────────────────────── */
        .site-nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 9999;
            background: rgba(255, 255, 255, .92);
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #000;
            padding: 0 2.5rem;
            height: 64px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-brand {
            display: flex;
            align-items: center;
            gap: .5rem;
            text-decoration: none;
            color: var(--dark-text);
        }

        .nav-brand-name {
            font-size: 1.25rem;
            font-weight: 900;
            letter-spacing: -.05em;
            text-transform: uppercase;
            color: var(--dark-text);
        }

        .nav-brand-name span {
            color: var(--primary-blue);
        }

        .nav-menu {
            display: flex;
            align-items: center;
            gap: 2rem;
            list-style: none;
        }

        .nav-menu a {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--dark-text);
            text-decoration: none;
            transition: color .2s;
        }

        .nav-menu a:hover,
        .nav-menu a.active {
            color: var(--primary-blue);
        }

        .btn-nav {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .1em;
            border: 1px solid #000;
            padding: .5rem .875rem;
            color: var(--dark-text);
            text-decoration: none;
            transition: all .2s;
            display: none;
        }

        .btn-nav:hover {
            background: #000;
            color: #fff;
        }

        @media (min-width: 576px) {
            .btn-nav {
                display: block;
            }
        }

        /* Hamburger */
        .hbtn {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            background: none;
            border: none;
            padding: .5rem;
        }

        .hbtn span {
            display: block;
            width: 22px;
            height: 2px;
            background: #000;
            transition: all .3s;
        }

        .hbtn.open span:nth-child(1) {
            transform: translateY(7px) rotate(45deg);
        }

        .hbtn.open span:nth-child(2) {
            opacity: 0;
        }

        .hbtn.open span:nth-child(3) {
            transform: translateY(-7px) rotate(-45deg);
        }

        @media (max-width: 1023px) {
            .nav-menu {
                display: none;
            }

            .hbtn {
                display: flex;
            }
        }

        /* Mobile Panel */
        .mob-panel {
            position: fixed;
            top: 64px;
            left: 0;
            right: 0;
            z-index: 9990;
            background: #fff;
            border-bottom: var(--border-thick);
            padding: 1.5rem 2.5rem 2rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-8px);
            transition: all .25s ease;
        }

        .mob-panel.open {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mob-panel a {
            display: block;
            padding: .875rem 0;
            border-bottom: 1px solid #f0f0f0;
            font-size: .9rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--dark-text);
            text-decoration: none;
        }

        .mob-panel a:last-child {
            border: none;
        }

        .mob-cta {
            margin-top: 1rem !important;
            background: var(--primary-blue) !important;
            color: #fff !important;
            text-align: center;
            padding: .875rem 0 !important;
            border: none !important;
        }

        .mob-bg {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, .4);
            z-index: 9980;
        }

        .mob-bg.open {
            display: block;
        }

        /* ─── SHARED ─────────────────────── */
        .wrap {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2.5rem;
        }

        @media (max-width: 768px) {
            .wrap {
                padding: 0 1rem;
            }
        }

        .text-outline {
            -webkit-text-stroke: 2px var(--dark-text);
            color: transparent;
        }

        .eyepill {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .4em;
            color: var(--primary-blue);
            display: block;
            margin-bottom: 1rem;
        }

        .bento-card {
            border: var(--border-thin);
            background: #fff;
            transition: all .4s cubic-bezier(.16, 1, .3, 1);
            height: 100%;
        }

        .bento-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
        }

        /* Reveal */
        .reveal {
            opacity: 0;
            transform: translateY(20px);
            transition: all .6s ease-out;
        }

        .reveal.active {
            opacity: 1;
            transform: translateY(0);
        }

        /* Buttons */
        .btn-fill {
            background: var(--primary-blue);
            color: #fff;
            padding: .75rem 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .75rem;
            border: 1px solid var(--primary-blue);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .25s;
            cursor: none;
        }

        .btn-fill:hover {
            background: #000;
            border-color: #000;
            color: #fff;
        }

        .btn-ghost {
            background: transparent;
            color: var(--dark-text);
            padding: .75rem 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .75rem;
            border: 1px solid #000;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .25s;
            cursor: none;
        }

        .btn-ghost:hover {
            background: #000;
            color: #fff;
        }

        /* Sections */
        .sec {
            padding: 6rem 0;
        }

        .sec-sm {
            padding: 4.5rem 0;
        }

        .sec-h {
            font-size: clamp(2rem, 5vw, 4rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .9;
            margin-bottom: 1.5rem;
        }

        .sec-h .blue {
            color: var(--primary-blue);
        }

        .sec-sub {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-400);
            max-width: 360px;
        }

        /* Grid utility */
        .row {
            display: flex;
            flex-wrap: wrap;
            gap: 1.5rem;
        }

        .col-2 {
            flex: 1 1 calc(50% - .75rem);
            min-width: 260px;
        }

        .col-3 {
            flex: 1 1 calc(33.33% - 1rem);
            min-width: 220px;
        }

        .col-4 {
            flex: 1 1 calc(25% - 1.125rem);
            min-width: 180px;
        }

        @media (max-width: 768px) {

            .col-2,
            .col-3,
            .col-4 {
                flex: 1 1 100%;
            }
        }

        @media (min-width: 769px) and (max-width: 1023px) {
            .col-3 {
                flex: 1 1 calc(50% - .75rem);
            }

            .col-4 {
                flex: 1 1 calc(50% - .75rem);
            }
        }

        /* ─── HERO ───────────────────────── */
        .hero-wrap {
            min-height: 90vh;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 8rem 0 3rem;
            position: relative;
        }

        @media (max-width: 768px) {
            .hero-wrap {
                min-height: auto;
                justify-content: flex-start;
                padding: 6rem 0 2.5rem;
            }
        }

        .hero-h {
            font-size: clamp(3rem, 10vw, 8rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .85;
            margin-bottom: 2.5rem;
        }

        @media (max-width: 768px) {
            .hero-h {
                font-size: clamp(2.25rem, 9vw, 3.5rem);
                line-height: .92;
                margin-bottom: 1.75rem;
                word-break: break-word;
                overflow-wrap: break-word;
            }
        }

        .hero-h .outline {
            -webkit-text-stroke: 2px var(--dark-text);
            color: transparent;
        }

        @media (max-width: 768px) {
            .hero-h .outline {
                -webkit-text-stroke: 1.5px var(--dark-text);
            }
        }

        .hero-h .blue {
            color: var(--primary-blue);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: flex-end;
        }

        @media (max-width: 768px) {
            .hero-grid {
                grid-template-columns: 1fr;
                gap: 1.5rem;
            }
        }

        .hero-p {
            font-size: 1rem;
            color: var(--gray-400);
            font-weight: 500;
            line-height: 1.6;
            max-width: 380px;
        }

        .hero-btns {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
            justify-content: flex-end;
        }

        @media (max-width: 768px) {
            .hero-btns {
                justify-content: flex-start;
            }
        }

        /* Trust Row */
        .trust-row {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 1px solid #eee;
        }

        .avs {
            display: flex;
        }

        .avs span {
            width: 28px;
            height: 28px;
            border-radius: 50%;
            background: #e0e8ff;
            border: 2px solid #fff;
            margin-left: -6px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .6rem;
            font-weight: 900;
            color: var(--primary-blue);
        }

        .avs span:first-child {
            margin-left: 0;
        }

        .trust-txt {
            font-size: .75rem;
            font-weight: 700;
            color: var(--gray-500);
            text-transform: uppercase;
            letter-spacing: .05em;
        }

        /* ─── MARQUEE ─────────────────────── */
        .mq-wrap {
            overflow: hidden;
            border-top: var(--border-thick);
            border-bottom: var(--border-thick);
            background: #fff;
            padding: 1rem 0;
        }

        .mq-track {
            display: inline-flex;
            gap: 2rem;
            align-items: center;
            white-space: nowrap;
            animation: marquee 28s linear infinite;
            font-size: 1.25rem;
            font-weight: 900;
            text-transform: uppercase;
        }

        @keyframes marquee {
            0% {
                transform: translateX(0);
            }

            100% {
                transform: translateX(-50%);
            }
        }

        .mq-sep {
            color: var(--primary-blue);
        }

        .mq-item {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: 1.125rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.01em;
        }

        /* ─── STATS ──────────────────────── */
        .stats-sec {
            padding: 3.5rem 0;
            border-bottom: 1px solid #000;
            background: var(--gray-50);
        }

        .stats-row {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
        }

        @media (max-width: 768px) {
            .stats-row {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        .stat-col {
            border-left: 2px solid var(--primary-blue);
            padding-left: 1rem;
        }

        .stat-col:nth-child(even) {
            border-left-color: #000;
        }

        .sn {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            color: var(--primary-blue);
            display: block;
            letter-spacing: -.04em;
            line-height: 1;
        }

        .stat-col:nth-child(even) .sn {
            color: var(--dark-text);
        }

        .sl {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-500);
            margin-top: .375rem;
        }

        /* ─── SERVICES ───────────────────── */
        .svc-sec {
            background: #fff;
        }

        .svc-card {
            border: var(--border-thin);
            padding: 2.5rem;
            background: #fff;
            transition: all .4s cubic-bezier(.16, 1, .3, 1);
            height: 100%;
            position: relative;
        }

        .svc-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
        }

        .svc-ic {
            width: 40px;
            height: 40px;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .875rem;
            margin-bottom: 2rem;
            transition: background .25s;
        }

        .svc-card:hover .svc-ic {
            background: var(--primary-blue);
        }

        .svc-name {
            font-size: 1.125rem;
            font-weight: 900;
            text-transform: uppercase;
            margin-bottom: 1rem;
            letter-spacing: -.02em;
        }

        .svc-desc {
            font-size: .75rem;
            color: var(--gray-400);
            line-height: 1.75;
            margin-bottom: 1.5rem;
        }

        .svc-list {
            list-style: none;
            display: flex;
            flex-wrap: wrap;
            gap: .5rem;
        }

        .svc-list li {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            border: 1px solid #eee;
            padding: .25rem .625rem;
            letter-spacing: .04em;
        }

        /* ─── PROCESS ────────────────────── */
        .proc-sec {
            background: #fff;
            border-top: var(--border-thick);
            border-bottom: var(--border-thick);
        }

        .steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 2rem;
        }

        @media (max-width: 1023px) {
            .steps {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 576px) {
            .steps {
                grid-template-columns: 1fr;
            }
        }

        .step-n {
            font-size: 2.5rem;
            font-weight: 900;
            font-style: italic;
            color: var(--primary-blue);
            line-height: 1;
            margin-bottom: 1rem;
        }

        .step:nth-child(even) .step-n {
            color: #000;
        }

        .step-name {
            font-size: .875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .04em;
            margin-bottom: .75rem;
        }

        .step-desc {
            font-size: .75rem;
            color: var(--gray-500);
            line-height: 1.7;
        }

        /* ─── PORTFOLIO ──────────────────── */
        .pf-sec {
            background: var(--gray-50);
        }

        .pf-card {
            border: var(--border-thin);
            background: #fff;
            overflow: hidden;
            transition: all .4s cubic-bezier(.16, 1, .3, 1);
        }

        .pf-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
        }

        .pf-thumb {
            aspect-ratio: 16/10;
            background: var(--gray-100);
            overflow: hidden;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .pf-thumb img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform .7s cubic-bezier(.16, 1, .3, 1);
        }

        .pf-card:hover .pf-thumb img {
            transform: scale(1.06);
        }

        .pf-thumb-ico {
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: #ccc;
            font-style: italic;
        }

        .pf-ov {
            position: absolute;
            inset: 0;
            background: rgba(0, 85, 255, .9);
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: .75rem;
            opacity: 0;
            transition: opacity .3s;
        }

        .pf-card:hover .pf-ov {
            opacity: 1;
        }

        .pf-ov a {
            background: #fff;
            color: var(--primary-blue);
            padding: .375rem 1.125rem;
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            text-decoration: none;
            transition: all .2s;
            display: flex;
            align-items: center;
            gap: .375rem;
        }

        .pf-ov a:hover {
            background: #000;
            color: #fff;
        }

        .pf-extra-hidden {
            display: none;
        }

        .pf-body {
            padding: 1.5rem 2rem;
        }

        .pf-tag {
            display: inline-block;
            font-size: .6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .3em;
            color: var(--primary-blue);
            margin-bottom: .625rem;
        }

        .pf-name {
            font-size: 1.125rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.02em;
            margin-bottom: .625rem;
        }

        .pf-tech {
            font-size: .6875rem;
            color: var(--gray-400);
            font-weight: 700;
        }

        .pf-actions {
            display: flex;
            gap: 1.5rem;
            margin-top: 1rem;
        }

        .pf-actions a {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            text-decoration: underline;
            text-underline-offset: 3px;
            color: var(--dark-text);
            transition: color .2s;
        }

        .pf-actions a:hover {
            color: var(--primary-blue);
        }

        /* ─── PRICING ────────────────────── */
        .pr-sec {
            background: #fff;
            border-bottom: var(--border-thick);
        }

        .pr-card {
            border: var(--border-thin);
            padding: 3rem;
            background: #fff;
            transition: all .3s;
            height: 100%;
            display: flex;
            flex-direction: column;
        }

        .pr-card.feat {
            border: var(--border-thick);
        }

        .pr-card:hover {
            transform: translateY(-3px);
        }

        .pr-name {
            font-size: 1.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            margin-bottom: .5rem;
        }

        .pr-desc {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-400);
            margin-bottom: 2rem;
            font-style: italic;
        }

        .pr-amt {
            font-size: 3rem;
            font-weight: 900;
            letter-spacing: -.06em;
            line-height: 1;
            margin-bottom: 2rem;
        }

        .pr-amt small {
            font-size: .875rem;
            font-weight: 700;
            vertical-align: super;
        }

        .pr-amt sub {
            font-size: .875rem;
            font-weight: 700;
            vertical-align: baseline;
        }

        .pr-div {
            border: none;
            border-top: 1px solid #eee;
            margin: 0 0 2rem;
        }

        .pr-card.feat .pr-div {
            border-color: #000;
        }

        .pr-feats {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 1rem;
            flex-grow: 1;
            margin-bottom: 3rem;
        }

        .pr-feats li {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            display: flex;
            align-items: center;
            gap: .75rem;
        }

        .pr-feats li.off {
            color: var(--gray-200);
        }

        .pr-feats li i {
            color: var(--primary-blue);
            font-size: .625rem;
        }

        .pr-feats li.off i {
            color: var(--gray-200);
        }

        .btn-pr {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 1rem;
            font-weight: 900;
            font-size: .6875rem;
            text-transform: uppercase;
            letter-spacing: .15em;
            border: 1px solid #000;
            background: transparent;
            color: #000;
            text-decoration: none;
            transition: all .25s;
            cursor: none;
        }

        .btn-pr:hover,
        .pr-card.feat .btn-pr {
            background: var(--primary-blue);
            border-color: var(--primary-blue);
            color: #fff;
        }

        .pr-card.feat .btn-pr:hover {
            background: #000;
            border-color: #000;
        }

        .pr-badge {
            display: inline-block;
            background: var(--primary-blue);
            color: #fff;
            font-size: .6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .15em;
            padding: .25rem .75rem;
            margin-bottom: 1.5rem;
        }

        /* ─── ABOUT / TEAM ───────────────── */
        .about-sec {
            background: #fff;
            overflow: hidden;
        }

        .team-list {
            display: flex;
            flex-direction: column;
        }

        .team-row {
            border-bottom: 1px solid #eee;
            padding: 2rem 0;
            display: flex;
            align-items: center;
            justify-content: space-between;
            transition: all .3s;
            cursor: pointer;
        }

        .team-row:hover {
            border-bottom-color: var(--primary-blue);
            padding-left: 1.25rem;
        }

        .team-row:hover .team-role {
            color: var(--primary-blue);
        }

        /* Mobile team expand card */
        .team-mob-card {
            display: none;
        }

        .team-row-toggle-icon {
            display: none;
        }

        @media (max-width: 1023px) {
            .team-row-toggle-icon {
                display: inline-block;
                font-size: .7rem;
                color: var(--gray-400);
                transition: transform .3s, color .3s;
                margin-left: .5rem;
            }

            .team-row.mob-active .team-row-toggle-icon {
                transform: rotate(180deg);
                color: var(--primary-blue);
            }

            .team-row.mob-active {
                border-bottom-color: var(--primary-blue);
            }

            .team-row.mob-active .team-name {
                color: var(--primary-blue);
            }

            .team-mob-card {
                display: none;
                overflow: hidden;
                border: 1px solid #000;
                background: #fff;
                padding: 0;
                max-height: 0;
                opacity: 0;
                margin-bottom: 1.5rem;
                transition: max-height .4s ease, opacity .3s ease, padding .3s ease;
            }

            .team-mob-card.open {
                display: block;
                max-height: 900px;
                opacity: 1;
                padding: 1.5rem;
            }

            .team-mob-card-photo {
                width: 100%;
                aspect-ratio: 4/5;
                overflow: hidden;
                border: 1px solid #eee;
                margin-bottom: 1.25rem;
                background: var(--gray-100);
                display: flex;
                align-items: center;
                justify-content: center;
            }

            .team-mob-card-photo img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }

            .team-mob-card-photo-placeholder {
                font-size: .75rem;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: .2em;
                color: #ccc;
                font-style: italic;
            }

            .team-mob-card-name {
                font-size: 1.75rem;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: -.04em;
                margin-bottom: .5rem;
                line-height: 1;
            }

            .team-mob-card-role {
                font-size: .6rem;
                font-weight: 900;
                text-transform: uppercase;
                letter-spacing: .3em;
                color: var(--primary-blue);
                font-style: italic;
                margin-bottom: 1rem;
            }

            .team-mob-card-bio {
                font-size: .8rem;
                color: var(--gray-500);
                line-height: 1.75;
                margin-bottom: 1.25rem;
            }

            .team-mob-card-skills {
                display: flex;
                flex-wrap: wrap;
                gap: .375rem;
                margin-bottom: 1.25rem;
            }

            .team-mob-card-stats {
                display: flex;
                gap: 2.5rem;
                padding-top: 1rem;
                border-top: 1px solid #eee;
            }

            .team-mob-card-stat-n {
                font-size: 1.5rem;
                font-weight: 900;
                display: block;
                line-height: 1;
            }

            .team-mob-card-stat-l {
                font-size: .55rem;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: .2em;
                color: var(--gray-400);
                margin-top: .25rem;
            }
        }

        .team-name {
            font-size: clamp(1.5rem, 3vw, 3rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
        }

        .team-role {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .3em;
            color: var(--gray-400);
            font-style: italic;
            transition: color .3s;
        }

        .team-preview-panel {
            width: 40%;
            position: sticky;
            top: 6rem;
            border-left: var(--border-thick);
            padding-left: 3rem;
            opacity: 0;
            transform: translateX(30px);
            transition: all .4s ease;
        }

        .team-preview-panel.visible {
            opacity: 1;
            transform: translateX(0);
        }

        @media (max-width: 1023px) {
            .team-preview-panel {
                display: none;
            }
        }

        .team-preview-photo {
            aspect-ratio: 4/5;
            background: var(--gray-100);
            border: 1px solid #000;
            margin-bottom: 1.5rem;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .team-preview-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .team-preview-photo-placeholder {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: #ccc;
        }

        .team-preview-name {
            font-size: 2rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            margin-bottom: .75rem;
        }

        .team-preview-bio {
            font-size: .75rem;
            color: var(--gray-500);
            line-height: 1.75;
            margin-bottom: 1.5rem;
        }

        .sk-tags {
            display: flex;
            flex-wrap: wrap;
            gap: .375rem;
            margin-bottom: 2rem;
        }

        .sk-tag {
            font-size: .6rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            border: 1px solid #eee;
            padding: .25rem .625rem;
        }

        .team-preview-stats {
            display: flex;
            gap: 2.5rem;
            border-top: 1px solid #eee;
            padding-top: 1.5rem;
        }

        .team-preview-stat-n {
            font-size: 1.5rem;
            font-weight: 900;
            display: block;
            line-height: 1;
        }

        .team-preview-stat-l {
            font-size: .55rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-400);
            margin-top: .25rem;
        }

        /* About fallback (no team) */
        .about-grid {
            display: grid;
            grid-template-columns: 2fr 3fr;
            gap: 4rem;
            align-items: start;
        }

        @media (max-width: 1023px) {
            .about-grid {
                grid-template-columns: 1fr;
            }
        }

        .ab-ph {
            aspect-ratio: 4/5;
            background: var(--gray-100);
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ccc;
            font-size: 4rem;
        }

        .ab-img {
            width: 100%;
            aspect-ratio: 4/5;
            object-fit: cover;
            display: block;
            border: 1px solid #000;
        }

        .mem-name {
            font-size: 2.5rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            margin-bottom: 1rem;
        }

        .mem-name span {
            color: var(--primary-blue);
        }

        .mem-bio {
            font-size: .9rem;
            color: var(--gray-500);
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .mem-quote {
            border-left: 3px solid var(--primary-blue);
            padding: 1rem 1.5rem;
            background: var(--gray-50);
            font-style: italic;
            font-size: .875rem;
            color: var(--gray-500);
            line-height: 1.75;
            margin-bottom: 2rem;
        }

        .role-pill {
            display: inline-block;
            background: var(--primary-blue);
            color: #fff;
            font-size: .6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            padding: .25rem .875rem;
            margin-bottom: 1.25rem;
        }

        /* ─── WHY US ─────────────────────── */
        .why-sec {
            background: #000;
            color: #fff;
        }

        .why-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        @media (max-width: 1023px) {
            .why-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        .why-cards {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: .5rem;
        }

        .why-card {
            border: 1px solid rgba(255, 255, 255, .1);
            padding: 2rem;
            transition: border-color .3s;
        }

        .why-card:hover {
            border-color: var(--primary-blue);
        }

        .why-num {
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .15em;
            margin-bottom: .625rem;
        }

        .why-name {
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .1em;
            margin-bottom: .5rem;
        }

        .why-desc {
            font-size: .6875rem;
            color: rgba(255, 255, 255, .4);
            line-height: 1.6;
        }

        .why-quote-wrap {
            border-left: 1px solid rgba(255, 255, 255, .2);
            padding-left: 2.5rem;
        }

        .q-mark {
            font-size: 3rem;
            color: var(--primary-blue);
            line-height: 1;
            font-family: Georgia, serif;
            display: block;
            margin-bottom: .5rem;
        }

        .q-text {
            font-size: 1.25rem;
            font-weight: 300;
            color: rgba(255, 255, 255, .85);
            font-style: italic;
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .q-source {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .3em;
            color: var(--primary-blue);
        }

        /* Dev Quotes (full section) */
        .q-sec {
            background: #000;
            color: #fff;
            padding: 5rem 0;
        }

        .q-card {
            border: 1px solid rgba(255, 255, 255, .1);
            padding: 2rem;
            transition: all .3s;
            height: 100%;
        }

        .q-card:hover {
            border-color: var(--primary-blue);
            transform: translateY(-3px);
        }

        .q-text-sm {
            font-size: .9375rem;
            color: rgba(255, 255, 255, .8);
            font-style: italic;
            line-height: 1.8;
            margin-bottom: 1.5rem;
        }

        .q-auth {
            display: flex;
            align-items: center;
            gap: .75rem;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, .1);
        }

        .q-in {
            width: 36px;
            height: 36px;
            background: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 900;
            color: #fff;
            font-size: .75rem;
            flex-shrink: 0;
        }

        .q-av {
            width: 36px;
            height: 36px;
            object-fit: cover;
            flex-shrink: 0;
        }

        .q-nm {
            font-size: .8rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .04em;
        }

        .q-rl {
            font-size: .65rem;
            color: rgba(255, 255, 255, .4);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
        }

        /* ─── TESTIMONIALS ───────────────── */
        .t-sec {
            background: #fff;
        }

        .t-scroll {
            display: flex;
            gap: 1.5rem;
            overflow-x: auto;
            padding-bottom: 1.5rem;
        }

        .t-scroll::-webkit-scrollbar {
            display: none;
        }

        .t-card {
            min-width: 300px;
            border: var(--border-thin);
            padding: 2.5rem;
            background: #fff;
            flex-shrink: 0;
            transition: border-color .3s;
        }

        .t-card:hover {
            border-color: var(--primary-blue);
        }

        .t-stars {
            color: var(--primary-blue);
            font-size: .75rem;
            letter-spacing: .2em;
            margin-bottom: 1.5rem;
        }

        .t-text {
            font-size: .875rem;
            color: var(--gray-500);
            line-height: 1.8;
            font-style: italic;
            margin-bottom: 2.5rem;
        }

        .t-auth {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .t-av {
            width: 40px;
            height: 40px;
            background: #000;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            overflow: hidden;
            flex-shrink: 0;
        }

        .t-av img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .t-nm {
            font-size: .875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.01em;
        }

        .t-rl {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--gray-400);
        }

        /* ─── CTA BAND ───────────────────── */
        .cta-sec {
            background: var(--primary-blue);
            color: #fff;
            padding: 4rem 0;
        }

        .cta-in {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .cta-in {
                flex-direction: row;
                align-items: center;
                justify-content: space-between;
            }
        }

        .cta-h {
            font-size: clamp(2rem, 4vw, 3.5rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .9;
        }

        .cta-btns {
            display: flex;
            flex-wrap: wrap;
            gap: .75rem;
        }

        .btn-cta-white {
            background: #fff;
            color: var(--primary-blue);
            padding: .875rem 1.875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .75rem;
            border: 1px solid #fff;
            text-decoration: none;
            transition: all .25s;
            cursor: none;
        }

        .btn-cta-white:hover {
            background: #000;
            border-color: #000;
            color: #fff;
        }

        .btn-cta-dark {
            background: #000;
            color: #fff;
            padding: .875rem 1.875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .08em;
            font-size: .75rem;
            border: 1px solid #000;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            transition: all .25s;
            cursor: none;
        }

        .btn-cta-dark:hover {
            background: #fff;
            color: var(--primary-blue);
            border-color: #fff;
        }

        /* ─── CONTACT ────────────────────── */
        .ct-sec {
            background: #fff;
        }

        .ct-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 5rem;
        }

        @media (max-width: 1023px) {
            .ct-grid {
                grid-template-columns: 1fr;
                gap: 3rem;
            }
        }

        .ct-h {
            font-size: clamp(3rem, 6vw, 6rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .9;
            margin-bottom: 3rem;
        }

        .ct-h .blue {
            color: var(--primary-blue);
        }

        .ci-row {
            display: flex;
            align-items: center;
            gap: 1.5rem;
            margin-bottom: 1.75rem;
        }

        .ci-ic {
            width: 48px;
            height: 48px;
            border: 1px solid #000;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .875rem;
            font-weight: 900;
            flex-shrink: 0;
            transition: all .2s;
        }

        .ci-row:hover .ci-ic {
            background: var(--primary-blue);
            color: #fff;
            border-color: var(--primary-blue);
        }

        .ci-lbl {
            font-size: .6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-400);
            margin-bottom: .25rem;
        }

        .ci-val {
            font-size: .9375rem;
            font-weight: 600;
            color: var(--dark-text);
        }

        .soc-row {
            display: flex;
            gap: .5rem;
            margin-top: 2rem;
        }

        .soc-a {
            width: 36px;
            height: 36px;
            background: var(--gray-50);
            border: 1px solid #eee;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: .8rem;
            color: var(--gray-500);
            text-decoration: none;
            transition: all .2s;
        }

        .soc-a:hover {
            background: var(--primary-blue);
            color: #fff;
            border-color: var(--primary-blue);
        }

        /* Form */
        .form-box {
            background: var(--gray-50);
            border: 1px solid #000;
            padding: 2.5rem;
            position: relative;
        }

        .fb-title {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            margin-bottom: 2rem;
        }

        .cf-lbl {
            display: block;
            font-size: .6rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            margin-bottom: .5rem;
        }

        .cf-input {
            width: 100%;
            background: transparent;
            border: none;
            border-bottom: 1px solid #000;
            padding: .75rem 0;
            font-size: .875rem;
            color: var(--dark-text);
            font-family: inherit;
            outline: none;
            transition: border-color .2s;
        }

        .cf-input:focus {
            border-color: var(--primary-blue);
        }

        .cf-input::placeholder {
            color: var(--gray-400);
            font-size: .875rem;
        }

        textarea.cf-input {
            resize: vertical;
            min-height: 100px;
        }

        .cf-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 576px) {
            .cf-row {
                grid-template-columns: 1fr;
            }
        }

        .mb-field {
            margin-bottom: 1.5rem;
        }

        .cf-hint {
            font-size: .65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-400);
            margin-top: .5rem;
        }

        .cf-alert {
            padding: .875rem 1.125rem;
            font-size: .8rem;
            font-weight: 600;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: .75rem;
            border-left: 3px solid;
        }

        .cf-ok {
            background: #f0fdf4;
            color: #166534;
            border-color: #22c55e;
        }

        .cf-err {
            background: #fef2f2;
            color: #991b1b;
            border-color: #ef4444;
        }

        .cf-wrn {
            background: #fffbeb;
            color: #92400e;
            border-color: #f59e0b;
        }

        .cf-close {
            margin-left: auto;
            background: none;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            color: inherit;
            opacity: .6;
        }

        /* ─── FOOTER ─────────────────────── */
        .ft {
            background: #000;
            color: #fff;
            padding: 3rem 0;
        }

        .ft-inner {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .ft-inner {
                flex-direction: row;
                justify-content: space-between;
                align-items: center;
            }
        }

        .ft-brand {
            font-size: .875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: rgba(255, 255, 255, .3);
        }

        .ft-copy {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255, 255, 255, .35);
        }

        .ft-links {
            display: flex;
            gap: 1.5rem;
        }

        .ft-links a {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: rgba(255, 255, 255, .35);
            text-decoration: none;
            transition: color .2s;
        }

        .ft-links a:hover {
            color: rgba(255, 255, 255, .7);
        }

        /* ─── SEO SECTION ─────────────────── */
        .seo-sec {
            background: #fff;
            padding: 3rem 0;
            border-top: 1px solid #eee;
        }

        .seo-sec h2 {
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--dark-text);
            margin-bottom: .75rem;
        }

        .seo-sec p {
            font-size: .875rem;
            color: var(--gray-500);
            line-height: 1.75;
        }
    </style>
</head>

<body>
    <!-- Custom Cursor -->
    <div id="cursor"></div>
    <div id="cursor-follower"></div>

    <!-- NAVBAR -->
    <nav class="site-nav" id="siteNav">
        <a href="#home" class="nav-brand">
            <?php
            $logo_lebar = (int) ($profile->logo_lebar ?? 36);
            $logo_radius = (int) ($profile->logo_radius ?? 0);
            $logo_teks = !isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks;
            $font_size = max(10, round($logo_lebar * 0.44));
            $has_logo = !empty($profile->logo);
            $logo_nav_h = max(36, min($logo_lebar, 56));
            $logo_meta_w = max(180, $logo_nav_h * 2);
            $logo_meta_h = $logo_nav_h;
            if ($has_logo) {
                $logo_path = FCPATH . 'uploads/logo/' . $profile->logo;
                if (is_file($logo_path)) {
                    $logo_size = @getimagesize($logo_path);
                    if (!empty($logo_size[0]) && !empty($logo_size[1])) {
                        $logo_meta_w = (int) $logo_size[0];
                        $logo_meta_h = (int) $logo_size[1];
                    }
                }
            }
            ?>
            <?php if ($has_logo): ?>
                <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>"
                    style="height:<?= $logo_nav_h ?>px;width:auto;max-width:180px;object-fit:contain;"
                    alt="<?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?>" width="<?= $logo_meta_w ?>"
                    height="<?= $logo_meta_h ?>" fetchpriority="high" decoding="async">
            <?php else: ?>
                <div
                    style="width:<?= $logo_lebar ?>px;height:<?= $logo_lebar ?>px;background:#000;display:flex;align-items:center;justify-content:center;color:#fff;font-weight:900;font-size:<?= $font_size ?>px;flex-shrink:0;letter-spacing:-.02em;">
                    <?= htmlspecialchars($profile->logo_inisial ?? 'W') ?>
                </div>
            <?php endif; ?>
            <?php if ($logo_teks): ?>
                <span class="nav-brand-name">
                    <?= htmlspecialchars($profile->nama_bisnis_1 ?? ($profile->nama_bisnis ?? 'WebCraft')) ?><span>
                        <?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?>
                    </span>
                </span>
            <?php endif; ?>
        </a>

        <ul class="nav-menu" id="navMenu">
            <li><a href="#home" class="active">Home</a></li>
            <li><a href="#services">Services</a></li>
            <li><a href="#portfolio">Portfolio</a></li>
            <li><a href="#pricing">Pricing</a></li>
            <li><a href="#about">About</a></li>
            <li><a href="#contact">Contact</a></li>
        </ul>

        <a href="https://wa.me/<?= isset($profile) && $profile->telepon ? preg_replace('/[^0-9]/', '', $profile->telepon) : '6281234567890' ?>"
            target="_blank" class="btn-nav">WhatsApp</a>
        <button class="hbtn" id="hbtn" onclick="toggleMob()" type="button" aria-label="Menu">
            <span></span><span></span><span></span>
        </button>
    </nav>

    <div class="mob-bg" id="mobBg" onclick="closeMob()"></div>
    <div class="mob-panel" id="mobPanel">
        <a href="#home" onclick="closeMob()">Home</a>
        <a href="#services" onclick="closeMob()">Services</a>
        <a href="#portfolio" onclick="closeMob()">Portfolio</a>
        <a href="#pricing" onclick="closeMob()">Pricing</a>
        <a href="#about" onclick="closeMob()">About</a>
        <a href="#contact" onclick="closeMob()">Contact</a>
        <a href="https://wa.me/<?= isset($profile) && $profile->telepon ? preg_replace('/[^0-9]/', '', $profile->telepon) : '6281234567890' ?>"
            target="_blank" class="mob-cta">WhatsApp</a>
    </div>

    <main id="main-content">

        <!-- ─── HERO ─────────────────────── -->
        <section class="hero-wrap" id="home">
            <div class="wrap">
                <h1 class="hero-h reveal active">
                    <?= htmlspecialchars($profile->hero_title_1 ?? 'Kami Bangun') ?> <br>
                    <span class="outline">
                        <?= htmlspecialchars($profile->hero_title_2 ?? 'Website') ?>
                    </span>
                </h1>
                <div class="hero-grid">
                    <div>
                        <p class="hero-p">
                            <?= htmlspecialchars($profile->hero_desc ?? 'Dari landing page hingga sistem web kompleks — kami rancang website profesional yang tampil memukau dan mendorong pertumbuhan bisnis Anda.') ?>
                        </p>
                        <?php if (!isset($profile->trust_tampil) || $profile->trust_tampil): ?>
                            <div class="trust-row">
                                <div class="avs"><span>A</span><span>B</span><span>C</span><span>+</span></div>
                                <div class="trust-txt">
                                    <?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas') ?>
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="hero-btns">
                        <a href="#contact" class="btn-fill">
                            <?= htmlspecialchars($profile->hero_btn_primary ?? 'Mulai Project Sekarang') ?>
                        </a>
                        <a href="#portfolio" class="btn-ghost">
                            <?= htmlspecialchars($profile->hero_btn_secondary ?? 'Lihat Portfolio') ?>
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── TECH STACK MARQUEE ─────────── -->
        <div class="mq-wrap">
            <div class="mq-track">
                <?php $ts_list = !empty($tech_stacks) ? $tech_stacks : []; ?>
                <?php if (empty($ts_list)):
                    $fb = ['HTML5', 'CSS3', 'PHP', 'Laravel', 'React', 'MySQL', 'JavaScript', 'WordPress', 'Figma', 'Bootstrap'];
                    foreach (array_merge($fb, $fb) as $f): ?>
                        <?php if (strpos($ts->icon, 'devicon-') !== false): ?>
                            <?php $abbr = strtoupper(substr(preg_replace('/[^a-zA-Z0-9]/', '', (string) $ts->nama), 0, 2)); ?>
                            <span class="mq-fallback-icon"
                                style="background:<?= htmlspecialchars($ts->warna ?: '#03a4ed') ?>;"><?= $abbr ?: 'TS' ?></span>
                        <?php else: ?>
                            <span class="mq-item">
                                <?= $f ?>
                            </span>
                        <?php endif; ?>
                        <span class="mq-sep">/</span>
                    <?php endforeach;
                else:
                    foreach (array_merge($ts_list, $ts_list) as $ts): ?>
                        <span class="mq-item">
                            <?= htmlspecialchars($ts->nama) ?>
                        </span>
                        <span class="mq-sep">/</span>
                    <?php endforeach;
                endif; ?>
            </div>
        </div>

        <!-- ─── STATS ─────────────────────── -->
        <div class="stats-sec">
            <div class="wrap">
                <div class="stats-row">
                    <?php $stats = [
                        [$profile->stat_project ?? '50+', $profile->stat_project_lbl ?? 'Project Selesai'],
                        [$profile->stat_klien ?? '98%', $profile->stat_klien_lbl ?? 'Klien Puas'],
                        [$profile->stat_pengalaman ?? '3th', $profile->stat_pengalaman_lbl ?? 'Pengalaman'],
                        [$profile->stat_respon ?? '24h', $profile->stat_respon_lbl ?? 'Waktu Respon'],
                    ]; ?>
                    <?php foreach ($stats as $s): ?>
                        <div class="stat-col">
                            <span class="sn">
                                <?= htmlspecialchars($s[0]) ?>
                            </span>
                            <div class="sl">
                                <?= htmlspecialchars($s[1]) ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <!-- ─── SERVICES ─────────────────── -->
        <section class="sec svc-sec reveal" id="services">
            <div class="wrap">
                <div
                    style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:2rem;margin-bottom:4rem;">
                    <div>
                        <span class="eyepill">Core Specialty.</span>
                        <h2 class="sec-h">Solusi Digital<br><span class="blue">Lengkap.</span></h2>
                    </div>
                    <p class="sec-sub">Dari desain UI/UX hingga full-stack development — semua dikerjakan dengan standar
                        profesional.</p>
                </div>
                <div class="row">
                    <?php if (!empty($services)):
                        foreach ($services as $svc): ?>
                            <div class="col-3">
                                <div class="svc-card">
                                    <div class="svc-ic"><i class="<?= htmlspecialchars($svc->icon) ?>"></i></div>
                                    <h3 class="svc-name">
                                        <?= htmlspecialchars($svc->nama) ?>
                                    </h3>
                                    <p class="svc-desc">
                                        <?= htmlspecialchars($svc->deskripsi) ?>
                                    </p>
                                    <?php if (!empty($svc->fitur_array)): ?>
                                        <ul class="svc-list">
                                            <?php foreach (array_slice($svc->fitur_array, 0, 5) as $f): ?>
                                                <li>
                                                    <?= htmlspecialchars($f) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div style="width:100%;text-align:center;padding:4rem 0;color:#ccc;">
                            <p style="font-size:.875rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;">
                                Layanan belum ditambahkan. Kelola di Admin → Services.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- ─── PROCESS ──────────────────── -->
        <section class="sec-sm proc-sec reveal" id="process">
            <div class="wrap">
                <div style="margin-bottom:3rem;">
                    <span class="eyepill">The Process.</span>
                    <h2 class="sec-h">Cara Kerja<br><span class="blue">Kami.</span></h2>
                </div>
                <div class="steps">
                    <?php $stps = [
                        ['01.', 'Konsultasi', 'Analisis mendalam terhadap kebutuhan dan tujuan bisnis Anda — gratis, tanpa biaya tersembunyi.'],
                        ['02.', 'Desain & Blueprint', 'Penyusunan kerangka teknis dan tampilan visual eksklusif untuk persetujuan Anda.'],
                        ['03.', 'Development', 'Eksekusi kode efisien dengan laporan progres berkala — transparan setiap saat.'],
                        ['04.', 'Launch & Support', 'Deployment setelah lolos QA. Kami tetap stand-by untuk support pasca-launch.'],
                    ]; ?>
                    <?php foreach ($stps as $i => $st): ?>
                        <div class="step">
                            <div class="step-n">
                                <?= $st[0] ?>
                            </div>
                            <h3 class="step-name">
                                <?= $st[1] ?>
                            </h3>
                            <p class="step-desc">
                                <?= $st[2] ?>
                            </p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- ─── PORTFOLIO ─────────────────── -->
        <section class="sec pf-sec reveal" id="portfolio">
            <div class="wrap">
                <div
                    style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:flex-end;gap:2rem;margin-bottom:4rem;">
                    <div>
                        <span class="eyepill">Selected Works.</span>
                        <h2 class="sec-h">Project yang Sudah<br><span class="blue">Kami Kerjakan.</span></h2>
                    </div>
                    <p class="sec-sub">Karya terbaik kami untuk berbagai industri dan skala bisnis.</p>
                </div>
                <div class="row">
                    <?php if ($projects && count($projects) > 0):
                        foreach ($projects as $idx => $project):
                            $is_extra = $idx >= 6; ?>
                            <div class="col-3 <?= $is_extra ? 'pf-extra-hidden pf-extra-item' : '' ?>">
                                <div class="pf-card">
                                    <div class="pf-thumb">
                                        <?php if ($project->gambar): ?>
                                            <img src="<?= base_url('uploads/projects/' . $project->gambar) ?>"
                                                alt="<?= htmlspecialchars($project->judul) ?>" loading="lazy" decoding="async"
                                                width="1200" height="720">
                                        <?php else: ?>
                                            <span class="pf-thumb-ico">[
                                                <?= htmlspecialchars($project->judul) ?>]
                                            </span>
                                        <?php endif; ?>
                                        <div class="pf-ov">
                                            <a href="<?= base_url('home/project_detail/' . $project->id) ?>"><i
                                                    class="fas fa-eye"></i> Lihat Detail</a>
                                            <?php if ($project->link_demo): ?>
                                                <a href="<?= $project->link_demo ?>" target="_blank"><i
                                                        class="fas fa-external-link-alt"></i> Live Demo</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="pf-body">
                                        <div class="pf-tag">
                                            <?= isset($project->kategori) ? htmlspecialchars($project->kategori) : 'Website' ?>
                                        </div>
                                        <div class="pf-name">
                                            <?= htmlspecialchars($project->judul) ?>
                                        </div>
                                        <div class="pf-tech">
                                            <?= htmlspecialchars($project->teknologi ?? 'PHP · MySQL · Bootstrap') ?>
                                        </div>
                                        <div class="pf-actions">
                                            <a href="<?= base_url('home/project_detail/' . $project->id) ?>">Lihat Detail</a>
                                            <?php if ($project->link_demo): ?>
                                                <a href="<?= $project->link_demo ?>" target="_blank">Live Demo</a>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else:
                        $ph = [['E-Commerce Fashion', 'E-Commerce'], ['Company Profile', 'Company Profile'], ['Sistem Kasir', 'Sistem Web'], ['Landing Page Properti', 'Landing Page'], ['Portal Berita', 'CMS'], ['Booking Salon', 'Aplikasi Web']];
                        foreach ($ph as $p): ?>
                            <div class="col-3">
                                <div class="pf-card">
                                    <div class="pf-thumb"><span class="pf-thumb-ico">[
                                            <?= $p[0] ?>]
                                        </span></div>
                                    <div class="pf-body">
                                        <div class="pf-tag">
                                            <?= $p[1] ?>
                                        </div>
                                        <div class="pf-name">
                                            <?= $p[0] ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    endif; ?>
                </div>

                <?php if (!empty($projects) && count($projects) > 6): ?>
                    <div style="text-align:center;margin-top:2.5rem;">
                        <button type="button" class="btn-ghost" id="portfolioToggleBtn">
                            Lihat Lainnya
                        </button>
                    </div>
                <?php endif; ?>

                <div style="text-align:center;margin-top:3rem;">
                    <a href="#contact" class="btn-ghost">Diskusikan Project Anda</a>
                </div>
            </div>
        </section>

        <!-- ─── PRICING ──────────────────── -->
        <section class="sec pr-sec reveal" id="pricing">
            <div class="wrap">
                <div style="text-align:center;margin-bottom:4rem;">
                    <span class="eyepill" style="display:inline-block;">Pricing Engine.</span>
                    <h2 class="sec-h">Paket yang Sesuai<br><span class="blue">Budget Anda.</span></h2>
                    <p class="sec-sub" style="margin:1rem auto 0;text-align:center;">Tidak ada biaya tersembunyi. Semua
                        sudah tercantum jelas.</p>
                </div>
                <div class="row" style="align-items:stretch;">
                    <?php if (!empty($pricing)):
                        $pi = 0;
                        foreach ($pricing as $pkg): ?>
                            <div class="col-3">
                                <div class="pr-card <?= $pkg->is_featured ? 'feat' : '' ?>">
                                    <?php if ($pkg->badge): ?>
                                        <div class="pr-badge">
                                            <?= htmlspecialchars($pkg->badge) ?>
                                        </div>
                                    <?php endif; ?>
                                    <h3 class="pr-name">
                                        <?= htmlspecialchars($pkg->nama_paket) ?>
                                    </h3>
                                    <p class="pr-desc">
                                        <?= htmlspecialchars($pkg->deskripsi) ?>
                                    </p>
                                    <div class="pr-amt"><small>IDR</small>
                                        <?= htmlspecialchars($pkg->harga) ?>
                                    </div>
                                    <hr class="pr-div">
                                    <?php if (!empty($pkg->fitur_array)): ?>
                                        <ul class="pr-feats">
                                            <?php foreach ($pkg->fitur_array as $f): ?>
                                                <li class="<?= !$f['included'] ? 'off' : '' ?>">
                                                    <i class="fas fa-<?= $f['included'] ? 'check' : 'times' ?>"></i>
                                                    <?= htmlspecialchars($f['text']) ?>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                    <a href="#contact" class="btn-pr">
                                        <?= $pkg->is_featured ? '🚀 Pilih Paket Ini' : 'Pilih Paket Ini' ?>
                                    </a>
                                </div>
                            </div>
                            <?php $pi++;
                        endforeach;
                    else: ?>
                        <div style="width:100%;text-align:center;padding:4rem 0;color:#ccc;">
                            <p style="font-size:.875rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;">Paket
                                harga belum ditambahkan. Kelola di Admin → Pricing.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- ─── ABOUT / TEAM ─────────────── -->
        <section class="sec about-sec reveal" id="about">
            <div class="wrap">
                <div style="margin-bottom:4rem;">
                    <span class="eyepill">// The Architects</span>
                    <h2 class="sec-h">
                        <?= htmlspecialchars($profile->about_title_1 ?? 'Tim Developer') ?><br>
                        <span class="blue">
                            <?= htmlspecialchars($profile->about_title_2 ?? 'Berpengalaman.') ?>
                        </span>
                    </h2>
                </div>

                <?php if (!empty($team_members)): ?>
                    <div style="display:flex;gap:4rem;align-items:flex-start;">
                        <!-- Team List -->
                        <div style="flex:1;">
                            <div class="team-list" id="teamList">
                                <?php foreach ($team_members as $idx => $tm): ?>
                                    <div class="team-row" data-id="<?= $idx ?>" data-name="<?= htmlspecialchars($tm->nama) ?>"
                                        data-role="<?= htmlspecialchars($tm->role) ?>"
                                        data-bio="<?= htmlspecialchars($tm->deskripsi ?? '') ?>"
                                        data-foto="<?= $tm->foto ? base_url('uploads/team/' . $tm->foto) : '' ?>"
                                        data-skills="<?= htmlspecialchars(implode(',', $tm->skills_array ?? [])) ?>"
                                        data-projects="<?= htmlspecialchars($tm->total_project ?? '0') ?>"
                                        data-exp="<?= $tm->tahun_mulai ? (date('Y') - $tm->tahun_mulai) : '0' ?>"
                                        onmouseenter="updateTeamPreview(this)" onclick="toggleMobCard(this)">
                                        <div>
                                            <span class="team-name">
                                                <?= htmlspecialchars($tm->nama) ?>
                                            </span>
                                            <i class="fas fa-chevron-down team-row-toggle-icon"></i>
                                        </div>
                                        <span class="team-role">
                                            <?= htmlspecialchars($tm->role) ?>
                                        </span>
                                    </div>
                                    <!-- Mobile expand card -->
                                    <div class="team-mob-card" id="mobCard<?= $idx ?>">
                                        <div class="team-mob-card-photo">
                                            <?php if ($tm->foto): ?>
                                                <img src="<?= base_url('uploads/team/' . $tm->foto) ?>"
                                                    alt="<?= htmlspecialchars($tm->nama) ?>" loading="lazy">
                                            <?php else: ?>
                                                <span class="team-mob-card-photo-placeholder">[Foto Profil]</span>
                                            <?php endif; ?>
                                        </div>
                                        <div class="team-mob-card-name"><?= htmlspecialchars($tm->nama) ?></div>
                                        <div class="team-mob-card-role"><?= htmlspecialchars($tm->role) ?></div>
                                        <?php if (!empty($tm->deskripsi)): ?>
                                            <div class="team-mob-card-bio"><?= htmlspecialchars($tm->deskripsi) ?></div>
                                        <?php endif; ?>
                                        <?php if (!empty($tm->skills_array)): ?>
                                            <div class="team-mob-card-skills">
                                                <?php foreach ($tm->skills_array as $sk): ?>
                                                    <span class="sk-tag"><?= htmlspecialchars($sk) ?></span>
                                                <?php endforeach; ?>
                                            </div>
                                        <?php endif; ?>
                                        <div class="team-mob-card-stats">
                                            <div>
                                                <span
                                                    class="team-mob-card-stat-n"><?= htmlspecialchars($tm->total_project ?? '0') ?></span>
                                                <div class="team-mob-card-stat-l">Projects</div>
                                            </div>
                                            <div>
                                                <span
                                                    class="team-mob-card-stat-n"><?= $tm->tahun_mulai ? (date('Y') - $tm->tahun_mulai) : '0' ?></span>
                                                <div class="team-mob-card-stat-l">Tahun Exp.</div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                            <div style="margin-top:2rem;">
                                <a href="#contact" class="btn-fill"><i class="fas fa-comments"></i> Diskusi Bareng</a>
                            </div>
                        </div>
                        <!-- Preview Panel (desktop) -->
                        <div class="team-preview-panel" id="teamPreviewPanel">
                            <div class="team-preview-photo" id="teamPreviewPhoto">
                                <span class="team-preview-photo-placeholder">Hover a Name</span>
                            </div>
                            <h3 class="team-preview-name" id="teamPreviewName">---</h3>
                            <p class="team-preview-bio" id="teamPreviewBio"></p>
                            <div class="sk-tags" id="teamPreviewSkills"></div>
                            <div class="team-preview-stats">
                                <div>
                                    <span class="team-preview-stat-n" id="teamPreviewProjects">0</span>
                                    <div class="team-preview-stat-l">Projects</div>
                                </div>
                                <div>
                                    <span class="team-preview-stat-n" id="teamPreviewExp">0</span>
                                    <div class="team-preview-stat-l">Experience</div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php else: ?>
                    <!-- No team members - fallback layout -->
                    <div class="about-grid">
                        <div>
                            <?php if (isset($profile) && $profile->foto): ?>
                                <img src="<?= base_url('uploads/profile/' . $profile->foto) ?>" class="ab-img" alt=""
                                    loading="lazy" decoding="async">
                            <?php else: ?>
                                <div class="ab-ph"><i class="fas fa-users"></i></div>
                            <?php endif; ?>
                        </div>
                        <div>
                            <span class="role-pill">Tim Profesional</span>
                            <h3 class="mem-name">
                                <?= htmlspecialchars($profile->about_title_1 ?? 'Tim Developer') ?><br>
                                <span>
                                    <?= htmlspecialchars($profile->about_title_2 ?? 'Berpengalaman & Terpercaya') ?>
                                </span>
                            </h3>
                            <p class="mem-bio">
                                <?= nl2br(htmlspecialchars($profile->deskripsi ?? 'Kami adalah tim pengembang website profesional berfokus pada kualitas dan kepuasan klien.')) ?>
                            </p>
                            <?php if (isset($skills) && $skills): ?>
                                <div class="sk-tags" style="margin-bottom:2rem;">
                                    <?php foreach ($skills as $skill): ?><span class="sk-tag">&lt;/&gt;
                                            <?= htmlspecialchars($skill->nama_skill) ?>
                                        </span>
                                    <?php endforeach; ?>
                                </div>
                            <?php endif; ?>
                            <div style="display:flex;flex-wrap:wrap;gap:.75rem;">
                                <a href="#contact" class="btn-fill"><i class="fas fa-handshake"></i> Kerja Sama Sekarang</a>
                                <?php if (isset($profile) && $profile->cv_file): ?>
                                    <a href="<?= base_url('home/download_cv') ?>" class="btn-ghost"><i
                                            class="fas fa-download"></i> Company Profile</a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <?php if (isset($profile) && $profile->cv_file && !empty($team_members)): ?>
                    <div style="text-align:center;margin-top:3rem;">
                        <a href="<?= base_url('home/download_cv') ?>" class="btn-ghost"><i class="fas fa-download"></i>
                            Download Company Profile</a>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <!-- ─── WHY US ────────────────────── -->
        <section class="sec why-sec reveal">
            <div class="wrap">
                <div class="why-grid">
                    <div>
                        <h2 class="sec-h" style="color:#fff;margin-bottom:2.5rem;">Why Us?</h2>
                        <div class="why-cards">
                            <?php $why = [
                                ['01 / KUALITAS', $profile->why_1_judul ?? 'Kualitas', $profile->why_1_desc ?? 'Standar kode tingkat tinggi & aman.'],
                                ['02 / TIMELINE', $profile->why_2_judul ?? 'Tepat Waktu', $profile->why_2_desc ?? 'Deadline adalah komitmen kami.'],
                                ['03 / SUPPORT', $profile->why_3_judul ?? 'Support', $profile->why_3_desc ?? 'Respon cepat di jam kerja.'],
                                ['04 / HARGA', $profile->why_4_judul ?? 'Harga', $profile->why_4_desc ?? 'Transparansi penuh tanpa biaya siluman.'],
                            ]; ?>
                            <?php foreach ($why as $w): ?>
                                <div class="why-card">
                                    <div class="why-num">
                                        <?= htmlspecialchars($w[0]) ?>
                                    </div>
                                    <div class="why-name">
                                        <?= htmlspecialchars($w[1]) ?>
                                    </div>
                                    <div class="why-desc">
                                        <?= htmlspecialchars($w[2]) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <div class="why-quote-wrap">
                        <?php if (!empty($dev_quotes) && isset($dev_quotes[0])): ?>
                            <span class="q-mark">"</span>
                            <p class="q-text">
                                <?= htmlspecialchars($dev_quotes[0]->quote) ?>
                            </p>
                            <div class="q-source">//
                                <?= htmlspecialchars($dev_quotes[0]->member_nama ?? 'Lead Developer') ?>
                            </div>
                        <?php else: ?>
                            <span class="q-mark">"</span>
                            <p class="q-text">Seorang developer tidak hanya menulis kode — mereka membangun fondasi masa
                                depan digital bisnis Anda.</p>
                            <div class="q-source">// Lead Developer</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>

        <!-- ─── DEV QUOTES (additional) ───── -->
        <?php if (!empty($dev_quotes) && count($dev_quotes) > 1): ?>
            <section class="q-sec">
                <div class="wrap">
                    <div style="text-align:center;margin-bottom:3rem;">
                        <span class="eyepill" style="color:var(--primary-blue);">Dari Tim Kami.</span>
                        <h2 class="sec-h" style="color:#fff;">Ungkapan dari<br><span class="blue">Developer Kami.</span>
                        </h2>
                    </div>
                    <div class="row">
                        <?php foreach (array_slice($dev_quotes, 1) as $dq): ?>
                            <div class="col-3">
                                <div class="q-card">
                                    <span class="q-mark">"</span>
                                    <p class="q-text-sm">
                                        <?= htmlspecialchars($dq->quote) ?>
                                    </p>
                                    <div class="q-auth">
                                        <?php if ($dq->member_foto): ?>
                                            <img src="<?= base_url('uploads/team/' . $dq->member_foto) ?>" class="q-av" alt=""
                                                loading="lazy">
                                        <?php else: ?>
                                            <div class="q-in">
                                                <?= strtoupper(substr($dq->member_nama ?? 'T', 0, 1)) ?>
                                            </div>
                                        <?php endif; ?>
                                        <div>
                                            <div class="q-nm">
                                                <?= htmlspecialchars($dq->member_nama ?? '-') ?>
                                            </div>
                                            <div class="q-rl">
                                                <?= htmlspecialchars($dq->member_role ?? '') ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </section>
        <?php endif; ?>

        <!-- ─── TESTIMONIALS ─────────────── -->
        <section class="sec t-sec">
            <div class="wrap">
                <div style="margin-bottom:3rem;">
                    <h2 class="sec-h">Client <span class="blue">Feedback.</span></h2>
                </div>
                <div class="t-scroll">
                    <?php if (!empty($testimonials)):
                        foreach ($testimonials as $t): ?>
                            <div class="t-card">
                                <div class="t-stars">
                                    <?php for ($r = 0; $r < $t->rating; $r++)
                                        echo '★';
                                    for ($r = $t->rating; $r < 5; $r++)
                                        echo '☆'; ?>
                                </div>
                                <p class="t-text">"
                                    <?= htmlspecialchars($t->isi) ?>"
                                </p>
                                <div class="t-auth">
                                    <div class="t-av">
                                        <?php if ($t->foto): ?><img src="<?= base_url('uploads/testimonials/' . $t->foto) ?>"
                                                alt="" loading="lazy">
                                        <?php else: ?>
                                            <?= strtoupper(substr($t->nama, 0, 1)) ?>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <div class="t-nm">
                                            <?= htmlspecialchars($t->nama) ?>
                                        </div>
                                        <div class="t-rl">
                                            <?= htmlspecialchars($t->jabatan) ?>
                                            <?= $t->perusahaan ? ', ' . htmlspecialchars($t->perusahaan) : '' ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach;
                    else: ?>
                        <div style="width:100%;text-align:center;padding:4rem 0;color:#ccc;">
                            <p style="font-size:.875rem;font-weight:700;text-transform:uppercase;letter-spacing:.1em;">Belum
                                ada testimoni.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </section>

        <!-- ─── CTA BAND ─────────────────── -->
        <div class="cta-sec">
            <div class="wrap">
                <div class="cta-in">
                    <div>
                        <h2 class="cta-h">Ready for <br> Innovation?</h2>
                    </div>
                    <div class="cta-btns">
                        <a href="#contact" class="btn-cta-white">Konsultasi Gratis</a>
                        <a href="https://wa.me/<?= isset($profile) && $profile->telepon ? preg_replace('/[^0-9]/', '', $profile->telepon) : '6281234567890' ?>"
                            target="_blank" class="btn-cta-dark"><i class="fab fa-whatsapp"></i> WA Chat</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- ─── CONTACT ───────────────────── -->
        <section class="sec ct-sec" id="contact">
            <div class="wrap">
                <div class="ct-grid">
                    <div>
                        <h2 class="ct-h">Get <br> In Touch<span class="blue">.</span></h2>
                        <p style="font-size:.875rem;color:var(--gray-500);margin-bottom:2.5rem;line-height:1.8;">
                            Ceritakan kebutuhan website Anda. Kami akan respon dalam maksimal 1×24 jam di hari kerja.
                        </p>

                        <?php if (isset($profile) && $profile->email): ?>
                            <div class="ci-row">
                                <div class="ci-ic">@</div>
                                <div>
                                    <div class="ci-lbl">Email</div>
                                    <div class="ci-val">
                                        <?= htmlspecialchars(str_replace('@', ' [at] ', (string) $profile->email)) ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($profile) && $profile->telepon): ?>
                            <div class="ci-row">
                                <div class="ci-ic">W</div>
                                <div>
                                    <div class="ci-lbl">WhatsApp</div>
                                    <div class="ci-val">
                                        <?= $profile->telepon ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($profile) && $profile->alamat): ?>
                            <div class="ci-row">
                                <div class="ci-ic"><i class="fas fa-map-marker-alt" style="font-size:.7rem;"></i></div>
                                <div>
                                    <div class="ci-lbl">Lokasi</div>
                                    <div class="ci-val">
                                        <?= $profile->alamat ?>
                                    </div>
                                </div>
                            </div>
                        <?php endif; ?>

                        <?php if (isset($social_links) && $social_links): ?>
                            <div class="soc-row">
                                <?php foreach ($social_links as $s): ?>
                                    <a href="<?= $s->url ?>" target="_blank" rel="noopener noreferrer" class="soc-a"
                                        aria-label="<?= htmlspecialchars($s->platform ?: 'Social') ?>">
                                        <i class="<?= $s->icon ?>"></i>
                                    </a>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div>
                        <?php if ($this->session->flashdata('contact_success')): ?>
                            <div class="cf-alert cf-ok"><i class="fas fa-check-circle"></i>
                                <?= $this->session->flashdata('contact_success') ?><button class="cf-close"
                                    onclick="this.parentElement.remove()">×</button>
                            </div>
                        <?php endif; ?>
                        <?php if ($this->session->flashdata('contact_error')): ?>
                            <div class="cf-alert cf-err"><i class="fas fa-exclamation-circle"></i>
                                <?= $this->session->flashdata('contact_error') ?><button class="cf-close"
                                    onclick="this.parentElement.remove()">×</button>
                            </div>
                        <?php endif; ?>
                        <?php
                        $this->load->model('Rate_limit_model');
                        $remaining = $this->Rate_limit_model->get_remaining_attempts($this->input->ip_address());
                        if ($remaining < 3 && $remaining > 0): ?>
                            <div class="cf-alert cf-wrn"><i class="fas fa-exclamation-triangle"></i> Sisa percobaan kirim
                                pesan: <strong>
                                    <?= $remaining ?>x
                                </strong></div>
                        <?php endif; ?>

                        <div class="form-box">
                            <div class="fb-title">// Kirim Pesan / Request Quote</div>
                            <form action="<?= base_url('home/send_message') ?>" method="post"
                                enctype="multipart/form-data">
                                <div class="cf-row">
                                    <div>
                                        <label class="cf-lbl" for="cf_nama">Nama Lengkap *</label>
                                        <input id="cf_nama" type="text" class="cf-input" name="nama"
                                            placeholder="Nama Anda" required>
                                    </div>
                                    <div>
                                        <label class="cf-lbl" for="cf_email">Email *</label>
                                        <input id="cf_email" type="email" class="cf-input" name="email"
                                            placeholder="email@anda.com" required>
                                    </div>
                                </div>
                                <div class="mb-field">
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
                                <div class="mb-field">
                                    <label class="cf-lbl" for="cf_pesan">Ceritakan Kebutuhan Anda *</label>
                                    <textarea id="cf_pesan" class="cf-input" name="pesan" rows="4"
                                        placeholder="Jelaskan project Anda: fitur, timeline, referensi, dll."
                                        required></textarea>
                                </div>
                                <div class="mb-field">
                                    <label class="cf-lbl" for="cf_lampiran">Lampiran (Opsional)</label>
                                    <input id="cf_lampiran" type="file" class="cf-input" name="lampiran"
                                        accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                                    <div class="cf-hint">PDF, DOC, JPG, PNG. Maks: 2MB.</div>
                                </div>
                                <button type="submit" class="btn-fill"
                                    style="width:100%;justify-content:center;padding:1rem;font-size:.8125rem;">
                                    Kirim Pesan Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- ─── FOOTER ───────────────────── -->
    <footer class="ft">
        <div class="wrap">
            <div class="ft-inner">
                <div class="ft-brand">
                    <?= htmlspecialchars($profile->nama_bisnis ?? 'WebCraft Studio') ?> // No Templates // No Compromise
                </div>
                <div class="ft-copy">©
                    <?= date('Y') ?>
                    <?= htmlspecialchars($profile->nama_bisnis ?? 'WebCraft Studio') ?>. All rights reserved.
                </div>
                <div class="ft-links">
                    <a href="#">Privacy Policy</a>
                    <a href="#">Terms</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            var mobOpen = false;

            function setMenuState(open) {
                mobOpen = !!open;
                var hbtn = document.getElementById('hbtn');
                var mpan = document.getElementById('mobPanel');
                var mbg = document.getElementById('mobBg');
                if (hbtn) hbtn.classList.toggle('open', mobOpen);
                if (mpan) mpan.classList.toggle('open', mobOpen);
                if (mbg) mbg.classList.toggle('open', mobOpen);
                document.body.style.overflow = mobOpen ? 'hidden' : '';
            }

            window.toggleMob = function () { setMenuState(!mobOpen); };
            window.closeMob = function () { setMenuState(false); };

            window.addEventListener('resize', function () {
                if (window.innerWidth > 1023 && mobOpen) window.closeMob();
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && mobOpen) window.closeMob();
            });

            // Smooth scroll
            document.querySelectorAll('a[href^="#"]').forEach(function (a) {
                a.addEventListener('click', function (e) {
                    var id = a.getAttribute('href');
                    if (id.length <= 1) return;
                    var el = document.querySelector(id);
                    if (!el) return;
                    e.preventDefault();
                    window.scrollTo({ top: el.offsetTop - 64, behavior: 'smooth' });
                    if (mobOpen) window.closeMob();
                });
            });

            // Portfolio toggle
            var portfolioToggleBtn = document.getElementById('portfolioToggleBtn');
            if (portfolioToggleBtn) {
                portfolioToggleBtn.addEventListener('click', function () {
                    document.querySelectorAll('.pf-extra-item.pf-extra-hidden').forEach(function (item) {
                        item.classList.remove('pf-extra-hidden');
                    });
                    portfolioToggleBtn.textContent = 'Semua Ditampilkan';
                    portfolioToggleBtn.disabled = true;
                });
            }

            // Reveal on scroll
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) entry.target.classList.add('active');
                });
            }, { threshold: 0.08 });
            document.querySelectorAll('.reveal').forEach(function (el) { observer.observe(el); });

            // Custom cursor
            var cursor = document.getElementById('cursor');
            var follower = document.getElementById('cursor-follower');
            if (cursor && follower) {
                var fx = 0, fy = 0;
                document.addEventListener('mousemove', function (e) {
                    cursor.style.left = e.clientX + 'px';
                    cursor.style.top = e.clientY + 'px';
                    fx += (e.clientX - fx) * .12;
                    fy += (e.clientY - fy) * .12;
                    follower.style.left = e.clientX + 'px';
                    follower.style.top = e.clientY + 'px';
                });
            }

            // Team preview (desktop hover)
            window.updateTeamPreview = function (row) {
                if (window.innerWidth <= 1023) return; // skip on mobile
                var panel = document.getElementById('teamPreviewPanel');
                if (!panel) return;
                panel.classList.add('visible');

                document.getElementById('teamPreviewName').textContent = row.dataset.name || '---';
                document.getElementById('teamPreviewBio').textContent = row.dataset.bio || '';
                document.getElementById('teamPreviewProjects').textContent = row.dataset.projects || '0';
                document.getElementById('teamPreviewExp').textContent = row.dataset.exp || '0';

                var photoEl = document.getElementById('teamPreviewPhoto');
                var foto = row.dataset.foto;
                if (foto) {
                    photoEl.innerHTML = '<img src="' + foto + '" alt="" style="width:100%;height:100%;object-fit:cover;">';
                } else {
                    photoEl.innerHTML = '<span class="team-preview-photo-placeholder">[' + row.dataset.name + ']</span>';
                }

                var skillsEl = document.getElementById('teamPreviewSkills');
                skillsEl.innerHTML = '';
                var skills = row.dataset.skills ? row.dataset.skills.split(',') : [];
                skills.forEach(function (s) {
                    if (s.trim()) {
                        var span = document.createElement('span');
                        span.className = 'sk-tag';
                        span.textContent = s.trim();
                        skillsEl.appendChild(span);
                    }
                });
            };

            // Team mobile card toggle (click to expand)
            window.toggleMobCard = function (row) {
                if (window.innerWidth > 1023) return; // desktop uses hover preview
                var id = row.dataset.id;
                var card = document.getElementById('mobCard' + id);
                if (!card) return;

                var isOpen = card.classList.contains('open');

                // Close all open cards first
                document.querySelectorAll('.team-mob-card.open').forEach(function (c) {
                    c.classList.remove('open');
                });
                document.querySelectorAll('.team-row.mob-active').forEach(function (r) {
                    r.classList.remove('mob-active');
                });

                // Toggle this card (if it wasn't already open)
                if (!isOpen) {
                    card.classList.add('open');
                    row.classList.add('mob-active');
                    // Smooth scroll into view
                    setTimeout(function () {
                        card.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
                    }, 100);
                }
            };

        })();
    </script>
</body>

</html>