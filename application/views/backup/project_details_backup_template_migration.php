<!DOCTYPE html>
<html lang="id">
<head>
    <?php
    $fallback_title = ($project->judul ?? 'Project') . ' — ' . ($profile->nama_bisnis ?? $profile->nama_lengkap ?? 'Corporate');
    $seo_title = isset($seo['title']) ? $seo['title'] : $fallback_title;
    $seo_description = isset($seo['description']) ? $seo['description'] : strip_tags((string) ($project->deskripsi ?? 'Detail project terbaru kami.'));
    $seo_keywords = isset($seo['keywords']) ? $seo['keywords'] : 'portofolio, case study';
    $seo_canonical = isset($seo['canonical']) ? $seo['canonical'] : current_url();
    $seo_og_image = isset($seo['og_image']) ? $seo['og_image'] : '';
    ?>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= html_escape($seo_title) ?></title>
    <meta name="description" content="<?= html_escape($seo_description) ?>">
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    
    <style>
        :root {
            --brand-primary: #0f52ba;
            --brand-dark: #0a3d8c;
            --bg-white: #ffffff;
            --bg-gray: #f8fafc;
            --text-main: #0f172a;
            --text-muted: #475569;
            --border-clr: #e2e8f0;
            --font-sans: 'Plus Jakarta Sans', sans-serif;
            --font-serif: 'Playfair Display', serif;
        }

        body { font-family: var(--font-sans); color: var(--text-muted); background: var(--bg-white); line-height: 1.7; overflow-x: hidden; }
        h1, h2, h3, h4 { color: var(--text-main); font-weight: 700; letter-spacing: -0.02em; }
        
        .navbar-custom { background: rgba(255,255,255,0.95); backdrop-filter: blur(12px); border-bottom: 1px solid var(--border-clr); padding: 1.25rem 0; position: fixed; width: 100%; z-index: 1030; }
        .navbar-brand { font-weight: 800; color: var(--text-main) !important; font-size: 1.35rem; letter-spacing: -0.04em; }
        
        .project-hero { padding: 160px 0 80px; background: var(--bg-gray); text-align: center; }
        .breadcrumb-nav { font-size: 0.9rem; font-weight: 600; margin-bottom: 2rem; color: var(--text-muted); display: flex; justify-content: center; align-items: center; gap: 0.5rem; }
        .breadcrumb-nav a { color: var(--text-main); text-decoration: none; }
        
        .p-title { font-family: var(--font-serif); font-size: clamp(2.5rem, 5vw, 4.5rem); font-weight: 700; line-height: 1.1; margin-bottom: 1rem; }
        .p-meta { font-size: 0.85rem; font-weight: 700; color: var(--brand-primary); text-transform: uppercase; letter-spacing: 0.1em; display: inline-block; padding: 0.4rem 1.25rem; border: 1px solid var(--brand-primary); border-radius: 50px; margin-bottom: 2rem; }
        
        .hero-img { margin-top: -50px; border-radius: 16px; overflow: hidden; box-shadow: 0 30px 60px rgba(15,82,186,0.1); position: relative; z-index: 10; border: 1px solid var(--border-clr); background: #fff; padding: 0.5rem; }
        .hero-img img { width: 100%; height: auto; border-radius: 12px; }
        
        .content-area { padding: 100px 0; }
        .content-grid { display: grid; grid-template-columns: 1fr 340px; gap: 4rem; }
        @media (max-width: 991px) { .content-grid { grid-template-columns: 1fr; } }
        
        .content-body { font-size: 1.1rem; }
        .content-body h2 { margin: 2rem 0 1rem; font-family: var(--font-serif); }
        .content-body p { margin-bottom: 1.5rem; }
        
        .sidebar { background: var(--bg-gray); padding: 2.5rem; border-radius: 16px; border: 1px solid var(--border-clr); position: sticky; top: 120px; }
        .s-title { font-size: 0.85rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 2rem; padding-bottom: 1rem; border-bottom: 1px solid var(--border-clr); }
        .s-item { margin-bottom: 1.5rem; }
        .s-label { font-size: 0.8rem; color: var(--text-muted); display: block; margin-bottom: 0.25rem; font-weight: 700; text-transform: uppercase; }
        .s-val { font-size: 1rem; font-weight: 700; color: var(--text-main); }
        
        .btn-modern { padding: 0.875rem 2.25rem; border-radius: 50px; font-weight: 700; font-size: 0.95rem; transition: all 0.3s ease; display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem; width: 100%; text-decoration: none; }
        .btn-primary { background: var(--brand-primary); color: #fff; border: 2px solid var(--brand-primary); }
        .btn-primary:hover { background: var(--brand-dark); border-color: var(--brand-dark); transform: translateY(-2px); color: #fff; }
        .btn-outline { background: transparent; color: var(--text-main); border: 2px solid var(--border-clr); }
        .btn-outline:hover { border-color: var(--text-main); transform: translateY(-2px); }
        
        .gallery-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(250px, 1fr)); gap: 1rem; margin-top: 3rem; }
        .g-item { border-radius: 12px; overflow: hidden; border: 1px solid var(--border-clr); height: 200px; }
        .g-item img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.5s; }
        .g-item:hover img { transform: scale(1.05); }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <div class="container d-flex justify-content-between align-items-center">
            <a class="navbar-brand" href="<?= base_url() ?>">
                <?php if ($profile && $profile->logo): ?>
                    <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>" alt="Logo" height="32" class="me-2" style="border-radius: <?= ($profile->logo_radius ?? 0) ?>px;">
                <?php endif; ?>
                <?= html_escape($profile->nama_bisnis ?? 'Corporate') ?>
            </a>
            <a href="<?= base_url() ?>" class="btn-modern btn-outline" style="padding: 0.5rem 1.5rem; width: auto;">&larr; Kembali</a>
        </div>
    </nav>

    <div class="project-hero">
        <div class="container">
            <div class="breadcrumb-nav">
                <a href="<?= base_url() ?>">Beranda</a> <i class="fas fa-chevron-right" style="font-size:0.6rem; margin:0 0.2rem;"></i> Portofolio <i class="fas fa-chevron-right" style="font-size:0.6rem; margin:0 0.2rem;"></i> <?= html_escape($project->judul) ?>
            </div>
            <span class="p-meta"><?= html_escape($project->kategori) ?></span>
            <h1 class="p-title"><?= html_escape($project->judul) ?></h1>
        </div>
    </div>

    <div class="container">
        <div class="hero-img">
            <img src="<?= base_url('uploads/projects/' . $project->gambar) ?>" alt="<?= html_escape($project->judul) ?>">
        </div>
    </div>

    <div class="content-area container">
        <div class="content-grid">
            <div class="content-body">
                <?= $project->deskripsi ?>
                
                <?php if(!empty($detail)): ?>
                <div class="gallery-grid">
                    <?php foreach($detail as $d): ?>
                    <div class="g-item">
                        <img src="<?= base_url('uploads/projects/' . $d->gambar) ?>" alt="Detail Image">
                    </div>
                    <?php endforeach; ?>
                </div>
                <?php endif; ?>
            </div>
            
            <aside>
                <div class="sidebar">
                    <h3 class="s-title">Informasi Proyek</h3>
                    
                    <?php if(!empty($project->client_name)): ?>
                    <div class="s-item">
                        <span class="s-label">Klien</span>
                        <div class="s-val"><?= html_escape($project->client_name) ?></div>
                    </div>
                    <?php endif; ?>
                    
                    <div class="s-item">
                        <span class="s-label">Teknologi Terintegrasi</span>
                        <div class="s-val"><?= html_escape($project->teknologi) ?></div>
                    </div>
                    
                    <div class="s-item mt-5 d-flex flex-column gap-3">
                        <?php if(!empty($project->link_demo)): ?>
                        <a href="<?= html_escape($project->link_demo) ?>" target="_blank" class="btn-modern btn-primary">Kunjungi Aplikasi</a>
                        <?php endif; ?>
                        
                        <?php if(!empty($project->link_github)): ?>
                        <a href="<?= html_escape($project->link_github) ?>" target="_blank" class="btn-modern btn-outline"><i class="fab fa-github"></i> Repositori</a>
                        <?php endif; ?>
                    </div>
                </div>
            </aside>
        </div>
    </div>

    <footer style="background:#fff; border-top:1px solid var(--border-clr); padding: 3rem 0; margin-top:4rem;">
        <div class="container text-center fw-semibold text-muted" style="font-size:0.9rem;">
            &copy; <?= date('Y') ?> <?= html_escape($profile->nama_bisnis ?? 'Corporate') ?>.
        </div>
    </footer>

</body>
</html>
