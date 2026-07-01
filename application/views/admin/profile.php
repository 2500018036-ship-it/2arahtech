<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
    .tab-nav {
        display: flex;
        gap: .375rem;
        border-bottom: 2px solid var(--border);
        margin-bottom: 1.75rem;
        flex-wrap: wrap;
    }

    .tab-btn {
        padding: .625rem 1.25rem;
        border: none;
        background: none;
        font-size: .9375rem;
        font-weight: 600;
        color: var(--text-secondary);
        cursor: pointer;
        border-bottom: 3px solid transparent;
        margin-bottom: -2px;
        transition: all .2s;
        border-radius: 6px 6px 0 0;
        font-family: inherit;
    }

    .tab-btn.active {
        color: #2563eb;
        border-bottom-color: #2563eb;
        background: #eff6ff;
    }

    .tab-btn:hover:not(.active) {
        color: var(--text-primary);
        background: var(--light-bg);
    }

    .tab-pane {
        display: none;
    }

    .tab-pane.active {
        display: block;
    }

    .card {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 2rem;
        margin-bottom: 1.5rem;
    }

    .card-title {
        font-size: 1rem;
        font-weight: 700;
        color: var(--primary-color);
        margin-bottom: 1.25rem;
        padding-bottom: .875rem;
        border-bottom: 1px solid var(--border);
        display: flex;
        align-items: center;
        gap: .625rem;
    }

    .form-label {
        font-weight: 600;
        color: var(--text-primary);
        font-size: .875rem;
        margin-bottom: .375rem;
    }

    .form-hint {
        font-size: .8rem;
        color: var(--text-secondary);
        margin-top: .25rem;
    }

    /* Logo preview */
    .logo-preview-wrap {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        padding: 1.25rem 1.5rem;
        background: var(--light-bg);
        border: 1px solid var(--border);
        border-radius: 12px;
        margin-top: .75rem;
        min-height: 72px;
    }

    .logo-preview-icon {
        background: #2563eb;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-weight: 800;
        font-family: 'Sora', sans-serif;
        flex-shrink: 0;
        transition: all .3s;
        overflow: hidden;
    }

    .logo-preview-icon.has-logo {
        background: transparent;
    }

    .logo-preview-icon img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .logo-preview-name {
        font-weight: 800;
        font-size: 1.125rem;
        letter-spacing: -.02em;
        color: #0f172a;
        transition: all .3s;
    }

    .logo-preview-name span {
        color: #2563eb;
    }

    /* Toggle switch */
    .toggle-wrap {
        display: flex;
        align-items: center;
        gap: .75rem;
    }

    .toggle-switch {
        position: relative;
        width: 44px;
        height: 24px;
        cursor: pointer;
    }

    .toggle-switch input {
        opacity: 0;
        width: 0;
        height: 0;
    }

    .toggle-slider {
        position: absolute;
        inset: 0;
        background: #cbd5e1;
        border-radius: 24px;
        transition: .3s;
    }

    .toggle-slider::before {
        content: '';
        position: absolute;
        width: 18px;
        height: 18px;
        left: 3px;
        top: 3px;
        background: #fff;
        border-radius: 50%;
        transition: .3s;
    }

    .toggle-switch input:checked+.toggle-slider {
        background: #2563eb;
    }

    .toggle-switch input:checked+.toggle-slider::before {
        transform: translateX(20px);
    }

    .toggle-label {
        font-size: .9375rem;
        font-weight: 600;
        color: var(--text-primary);
        cursor: pointer;
    }

    /* Range slider */
    .range-wrap {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .range-val {
        min-width: 48px;
        text-align: center;
        font-weight: 700;
        font-size: .875rem;
        color: #2563eb;
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        border-radius: 8px;
        padding: .25rem .5rem;
    }

    input[type=range] {
        flex: 1;
        accent-color: #2563eb;
        cursor: pointer;
    }

    /* Stat preview cards */
    .stat-preview-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1rem;
        margin-bottom: 1.5rem;
        background: #0f172a;
        border-radius: 12px;
        padding: 1.5rem;
    }

    .stat-prev-item {
        text-align: center;
    }

    .stat-prev-num {
        font-size: 1.625rem;
        font-weight: 900;
        color: #fff;
        letter-spacing: -.02em;
    }

    .stat-prev-num span {
        color: #60a5fa;
    }

    .stat-prev-lbl {
        font-size: .8rem;
        color: rgba(255, 255, 255, .45);
        margin-top: .25rem;
    }

    /* Hero preview */
    .hero-preview {
        background: linear-gradient(150deg, #fff 55%, #eff6ff 100%);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 2rem;
        margin-bottom: 1.5rem;
        position: relative;
    }

    .hero-preview-badge {
        display: inline-flex;
        align-items: center;
        gap: .5rem;
        background: #2563eb;
        color: #fff;
        border-radius: 50px;
        padding: .375rem 1rem;
        font-size: .8125rem;
        font-weight: 700;
        margin-bottom: 1rem;
    }

    .hero-preview-title {
        font-size: 1.75rem;
        font-weight: 900;
        color: #0f172a;
        line-height: 1.15;
        margin-bottom: .75rem;
        letter-spacing: -.02em;
    }

    .hero-preview-title span {
        color: #2563eb;
    }

    .hero-preview-desc {
        font-size: .9rem;
        color: #64748b;
        margin-bottom: 1rem;
        max-width: 400px;
        line-height: 1.7;
    }

    .hero-preview-btns {
        display: flex;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .hero-prev-btn-p {
        background: #2563eb;
        color: #fff;
        padding: .625rem 1.25rem;
        border-radius: 50px;
        font-weight: 700;
        font-size: .875rem;
        border: none;
    }

    .hero-prev-btn-s {
        background: #fff;
        color: #334155;
        padding: .625rem 1.25rem;
        border-radius: 50px;
        font-weight: 600;
        font-size: .875rem;
        border: 1.5px solid #cbd5e1;
    }

    .hero-preview-trust {
        margin-top: 1.25rem;
        display: flex;
        align-items: center;
        gap: .75rem;
        font-size: .875rem;
        color: #64748b;
        border-top: 1px solid #e2e8f0;
        padding-top: 1rem;
    }

    .trust-dots {
        display: flex;
    }

    .trust-dots span {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        background: #bfdbfe;
        border: 2.5px solid #fff;
        margin-left: -6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: .65rem;
        font-weight: 700;
        color: #1e40af;
    }

    .trust-dots span:first-child {
        margin-left: 0;
    }

    /* CV section */
    .cv-section {
        border: 2px dashed var(--border);
        border-radius: 10px;
        padding: 1.5rem;
        background: var(--light-bg);
    }

    .cv-info {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .cv-icon {
        font-size: 2.5rem;
        color: #dc2626;
        flex-shrink: 0;
    }

    .cv-details {
        flex: 1;
    }

    .cv-filename {
        font-weight: 600;
    }

    @media(max-width:640px) {
        .stat-preview-grid {
            grid-template-columns: repeat(2, 1fr);
        }

        .logo-preview-wrap {
            flex-wrap: wrap;
        }
    }
</style>

<div class="content-area">
    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle me-2"></i><?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle me-2"></i><?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?= form_open_multipart('admin/profile') ?>

    <!-- TAB NAV -->
    <div class="tab-nav">
        <button type="button" class="tab-btn active" onclick="switchTab('branding',this)">
            <i class="fas fa-palette me-1"></i>Logo & Brand
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('hero',this)">
            <i class="fas fa-home me-1"></i>Hero Section
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('stats',this)">
            <i class="fas fa-chart-bar me-1"></i>Statistik
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('about',this)">
            <i class="fas fa-user me-1"></i>About & Kontak
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('cv',this)">
            <i class="fas fa-file-pdf me-1"></i>Company Profile
        </button>
        <button type="button" class="tab-btn" onclick="switchTab('techstack',this)">
            <i class="fas fa-code me-1"></i>Tech Stack & Trust
        </button>
    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 1: LOGO & BRAND
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane active" id="tab-branding">

        <!-- ══ LIVE PREVIEW NAVBAR ══ -->
        <div class="card">
            <div class="card-title"><i class="fas fa-eye"></i> Preview Navbar — Real-time</div>

            <!-- Navbar simulasi -->
            <div style="background:#fff;border:1px solid #e2e8f0;border-radius:12px;padding:.875rem 1.5rem;display:flex;align-items:center;gap:.875rem;box-shadow:0 2px 8px rgba(0,0,0,.05);margin-bottom:.75rem;">

                <!-- Logo area — diupdate JS -->
                <div id="prevLogoArea" style="display:flex;align-items:center;gap:.625rem;flex-shrink:0;">
                    <!-- logo image (hidden by default if no logo) -->
                    <img id="prevLogoImg"
                        src="<?= !empty($profile->logo) ? base_url('uploads/logo/' . $profile->logo) : '' ?>"
                        alt="logo"
                        style="display:<?= !empty($profile->logo) ? 'block' : 'none' ?>;object-fit:contain;">
                    <!-- inisial ikon (shown if no logo) -->
                    <div id="prevInisialBox"
                        style="display:<?= !empty($profile->logo) ? 'none' : 'flex' ?>;align-items:center;justify-content:center;background:#2563eb;color:#fff;font-weight:800;font-family:'Sora',sans-serif;">
                        <span id="prevInisial"><?= htmlspecialchars($profile->logo_inisial ?? 'W') ?></span>
                    </div>
                    <!-- nama teks -->
                    <div id="prevNameWrap" style="font-family:'Sora',sans-serif;font-weight:800;font-size:1.0625rem;color:#0f172a;letter-spacing:-.02em;white-space:nowrap;<?= (!isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks) ? '' : 'display:none;' ?>">
                        <span id="prevNamaBisnis1" style="color:#0f172a;"><?= htmlspecialchars($profile->nama_bisnis_1 ?? 'Muhammad') ?></span><span id="prevNamaBisnis2" style="color:#2563eb;"><?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?></span>
                    </div>
                </div>

                <!-- Menu simulasi -->
                <div style="display:flex;gap:.625rem;margin-left:auto;align-items:center;">
                    <span style="width:42px;height:7px;background:#e2e8f0;border-radius:4px;"></span>
                    <span style="width:52px;height:7px;background:#e2e8f0;border-radius:4px;"></span>
                    <span style="width:46px;height:7px;background:#e2e8f0;border-radius:4px;"></span>
                    <span style="width:38px;height:7px;background:#e2e8f0;border-radius:4px;"></span>
                </div>
                <span style="background:#2563eb;color:#fff;border-radius:50px;padding:.4375rem 1rem;font-size:.75rem;font-weight:700;white-space:nowrap;flex-shrink:0;">Konsultasi Gratis</span>
            </div>
            <p class="form-hint"><i class="fas fa-info-circle me-1"></i>Preview berubah <strong>real-time</strong> saat Anda mengubah pengaturan di bawah.</p>
        </div>

        <!-- ══ CARD 1: FILE LOGO ══ -->
        <div class="card">
            <div class="card-title"><i class="fas fa-image"></i> File Logo</div>
            <div class="row align-items-start">
                <div class="col-md-7 mb-3">
                    <label class="form-label">Upload Gambar Logo <span style="color:#94a3b8;font-weight:400;">(PNG transparan direkomendasikan)</span></label>
                    <input type="file" class="form-control" name="logo" accept="image/*,.svg" onchange="onLogoFileChange(this)">
                    <div class="form-hint">PNG / JPG / SVG. Max 1MB. Gunakan PNG transparan agar tampil bersih tanpa background.</div>

                    <?php if (!empty($profile->logo)): ?>
                        <div class="mt-3 p-3 d-flex align-items-center gap-3" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;">
                            <img src="<?= base_url('uploads/logo/' . $profile->logo) ?>"
                                style="height:36px;max-width:120px;object-fit:contain;">
                            <div style="flex:1;">
                                <div style="font-weight:600;font-size:.875rem;color:#334155;">Logo aktif</div>
                                <small class="text-muted"><?= $profile->logo ?></small>
                            </div>
                            <a href="<?= base_url('admin/profile?delete_logo=1') ?>"
                                class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Hapus logo? Akan kembali ke tampilan inisial teks.')">
                                <i class="fas fa-trash me-1"></i>Hapus
                            </a>
                        </div>
                    <?php else: ?>
                        <div class="mt-2 p-3 text-center" style="background:#f8fafc;border:2px dashed #e2e8f0;border-radius:10px;">
                            <i class="fas fa-image" style="font-size:1.75rem;color:#cbd5e1;display:block;margin-bottom:.375rem;"></i>
                            <small class="text-muted">Belum ada logo — menggunakan inisial teks</small>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="col-md-5 mb-3">
                    <label class="form-label">Inisial Ikon <span style="color:#94a3b8;font-weight:400;">(jika tanpa gambar)</span></label>
                    <input type="text" class="form-control" name="logo_inisial" id="inpInisial"
                        maxlength="2" placeholder="W"
                        value="<?= htmlspecialchars($profile->logo_inisial ?? 'W') ?>"
                        oninput="updateInisial(this.value)">
                    <div class="form-hint">1–2 huruf yang tampil di kotak ketika tidak ada file logo</div>
                </div>
            </div>
        </div>

        <!-- ══ CARD 2: UKURAN & BENTUK ══ -->
        <div class="card">
            <div class="card-title"><i class="fas fa-expand-arrows-alt"></i> Ukuran & Bentuk Logo</div>

            <div class="mb-4">
                <label class="form-label">Tinggi Logo <span id="valLogoLebar" style="color:#2563eb;font-weight:700;"><?= ($profile->logo_lebar ?? 36) ?>px</span></label>
                <div class="range-wrap">
                    <span style="font-size:.8rem;color:#94a3b8;width:28px;">24</span>
                    <input type="range" name="logo_lebar" id="inpLogoLebar"
                        min="24" max="120" step="2"
                        value="<?= $profile->logo_lebar ?? 36 ?>"
                        oninput="onLogoLebarChange(this.value)" style="flex:1;">
                    <span style="font-size:.8rem;color:#94a3b8;width:32px;">120</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:.25rem;">
                    <small class="text-muted">⬅ Kecil (ikon)</small>
                    <small class="text-muted">Sedang (navbar)</small>
                    <small class="text-muted">Besar (header) ➡</small>
                </div>
            </div>

            <div id="radiusSection" style="<?= !empty($profile->logo) ? 'opacity:.4;pointer-events:none;' : '' ?>">
                <label class="form-label">
                    Sudut Ikon Inisial
                    <span id="valLogoRadius" style="color:#2563eb;font-weight:700;"><?= ($profile->logo_radius ?? 9) ?>px</span>
                    <?php if (!empty($profile->logo)): ?>
                        <span style="background:#fef9c3;color:#92400e;font-size:.75rem;padding:.125rem .5rem;border-radius:4px;margin-left:.5rem;">Tidak berlaku saat pakai gambar logo</span>
                    <?php endif; ?>
                </label>
                <div class="range-wrap">
                    <span style="font-size:.8rem;color:#94a3b8;width:28px;">0</span>
                    <input type="range" name="logo_radius" id="inpLogoRadius"
                        min="0" max="50" step="1"
                        value="<?= $profile->logo_radius ?? 9 ?>"
                        oninput="onLogoRadiusChange(this.value)" style="flex:1;">
                    <span style="font-size:.8rem;color:#94a3b8;width:28px;">50</span>
                </div>
                <div style="display:flex;justify-content:space-between;margin-top:.25rem;">
                    <small class="text-muted">⬛ Kotak</small>
                    <small class="text-muted">⬜ Rounded</small>
                    <small class="text-muted">⚪ Bulat</small>
                </div>
            </div>
        </div>

        <!-- ══ CARD 3: TEKS NAMA ══ -->
        <div class="card">
            <div class="card-title"><i class="fas fa-font"></i> Teks Nama di Samping Logo</div>

            <!-- Toggle ON/OFF -->
            <div class="p-3 mb-3" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-weight:700;font-size:.9375rem;color:#1e293b;" id="labelTampilTeks">
                        <?= (!isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks) ? '✅ Teks nama ditampilkan' : '❌ Hanya logo saja (tanpa teks)' ?>
                    </div>
                    <div class="form-hint mt-1">Matikan jika ingin tampil logo saja tanpa teks nama bisnis</div>
                </div>
                <label class="toggle-switch ms-3" style="flex-shrink:0;">
                    <input type="checkbox" name="logo_tampil_teks" id="inpTampilTeks" value="1"
                        <?= (!isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks) ? 'checked' : '' ?>
                        onchange="onTeksToggle(this.checked)">
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <!-- Field nama (tersembunyi jika toggle OFF) -->
            <div id="bagianNamaTeks" style="<?= (!isset($profile->logo_tampil_teks) || $profile->logo_tampil_teks) ? '' : 'display:none;' ?>">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">
                            Bagian 1
                            <span style="background:#f1f5f9;color:#475569;padding:.125rem .5rem;border-radius:4px;font-size:.75rem;font-weight:700;">HITAM</span>
                        </label>
                        <input type="text" class="form-control" name="nama_bisnis_1" id="inpNamaBisnis1"
                            value="<?= htmlspecialchars($profile->nama_bisnis_1 ?? explode(' ', $profile->nama_bisnis ?? 'Muhammad')[0]) ?>"
                            placeholder="Muhammad"
                            oninput="onNamaChange()">
                        <div class="form-hint">Teks warna hitam</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">
                            Bagian 2
                            <span style="background:#eff6ff;color:#1d4ed8;padding:.125rem .5rem;border-radius:4px;font-size:.75rem;font-weight:700;">BIRU</span>
                        </label>
                        <input type="text" class="form-control" name="nama_bisnis_2" id="inpNamaBisnis2"
                            value="<?= htmlspecialchars($profile->nama_bisnis_2 ?? 'Studio') ?>"
                            placeholder="Studio"
                            oninput="onNamaChange()">
                        <div class="form-hint">Teks warna biru</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ══ CARD 4: TAGLINE ══ -->
        <div class="card">
            <div class="card-title"><i class="fas fa-align-left"></i> Tagline Bisnis</div>
            <input type="text" class="form-control" name="tagline"
                value="<?= htmlspecialchars($profile->tagline ?? 'Jasa Pembuatan Website Profesional') ?>"
                placeholder="Jasa Pembuatan Website Profesional">
            <div class="form-hint mt-2">Muncul di footer website dan subtitle halaman.</div>
        </div>

    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 2: HERO SECTION
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane" id="tab-hero">

        <!-- Live Preview -->
        <div class="card">
            <div class="card-title"><i class="fas fa-eye"></i>Preview Hero Section</div>
            <div class="hero-preview">
                <div class="hero-preview-badge">
                    <span style="width:7px;height:7px;border-radius:50%;background:rgba(255,255,255,.7);display:inline-block;"></span>
                    <span id="prev_hero_badge"><?= htmlspecialchars($profile->hero_badge ?? 'Terbuka untuk Project Baru') ?></span>
                </div>
                <div class="hero-preview-title">
                    <span id="prev_hero_title1"><?= htmlspecialchars($profile->hero_title_1 ?? 'Kami Bangun Website yang') ?></span><br>
                    <span id="prev_hero_title2"><?= htmlspecialchars($profile->hero_title_2 ?? 'Menghasilkan') ?></span>
                </div>
                <div class="hero-preview-desc" id="prev_hero_desc"><?= htmlspecialchars($profile->hero_desc ?? 'Dari landing page hingga sistem web kompleks...') ?></div>
                <div class="hero-preview-btns">
                    <button class="hero-prev-btn-p" id="prev_btn_primary">
                        🚀 <span id="prev_hero_btn_p_txt"><?= htmlspecialchars($profile->hero_btn_primary ?? 'Mulai Project Sekarang') ?></span>
                    </button>
                    <button class="hero-prev-btn-s" id="prev_btn_secondary">
                        👁 <span id="prev_hero_btn_s_txt"><?= htmlspecialchars($profile->hero_btn_secondary ?? 'Lihat Portfolio') ?></span>
                    </button>
                </div>
                <div class="hero-preview-trust">
                    <div class="trust-dots">
                        <span>A</span><span>B</span><span>C</span><span>+</span>
                    </div>
                    <span id="prev_hero_trust"><?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas mempercayakan bisnis mereka kepada kami') ?></span>
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-heading"></i>Teks Hero</div>
            <div class="mb-3">
                <label class="form-label">Badge / Label kecil di atas judul</label>
                <input type="text" class="form-control" name="hero_badge" id="inp_hero_badge"
                    value="<?= htmlspecialchars($profile->hero_badge ?? 'Terbuka untuk Project Baru') ?>"
                    oninput="prevText('prev_hero_badge',this.value)">
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Hero — Baris 1 (hitam)</label>
                    <input type="text" class="form-control" name="hero_title_1" id="inp_hero_title1"
                        value="<?= htmlspecialchars($profile->hero_title_1 ?? 'Kami Bangun Website yang') ?>"
                        oninput="prevText('prev_hero_title1',this.value)">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul Hero — Baris 2 (biru, bold)</label>
                    <input type="text" class="form-control" name="hero_title_2" id="inp_hero_title2"
                        value="<?= htmlspecialchars($profile->hero_title_2 ?? 'Menghasilkan') ?>"
                        oninput="prevText('prev_hero_title2',this.value)">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Hero</label>
                <textarea class="form-control" name="hero_desc" id="inp_hero_desc" rows="3"
                    oninput="prevText('prev_hero_desc',this.value)"><?= htmlspecialchars($profile->hero_desc ?? 'Dari landing page hingga sistem web kompleks...') ?></textarea>
            </div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teks Tombol Utama (biru)</label>
                    <input type="text" class="form-control" name="hero_btn_primary"
                        value="<?= htmlspecialchars($profile->hero_btn_primary ?? 'Mulai Project Sekarang') ?>"
                        oninput="prevText('prev_hero_btn_p_txt',this.value)">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Teks Tombol Sekunder (outline)</label>
                    <input type="text" class="form-control" name="hero_btn_secondary"
                        value="<?= htmlspecialchars($profile->hero_btn_secondary ?? 'Lihat Portfolio') ?>"
                        oninput="prevText('prev_hero_btn_s_txt',this.value)">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Teks Trust / Social Proof</label>
                <input type="text" class="form-control" name="hero_trust_text"
                    value="<?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas mempercayakan bisnis mereka kepada kami') ?>"
                    oninput="prevText('prev_hero_trust',this.value)">
                <div class="form-hint">Muncul di bawah tombol hero bersama avatar</div>
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-heading"></i>Teks About & CTA</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul About — Baris 1</label>
                    <input type="text" class="form-control" name="about_title_1"
                        value="<?= htmlspecialchars($profile->about_title_1 ?? 'Tim Developer') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Judul About — Baris 2 (biru)</label>
                    <input type="text" class="form-control" name="about_title_2"
                        value="<?= htmlspecialchars($profile->about_title_2 ?? 'Berpengalaman & Terpercaya') ?>">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Judul CTA Section</label>
                <input type="text" class="form-control" name="cta_title"
                    value="<?= htmlspecialchars($profile->cta_title ?? 'Wujudkan Website Impian Bisnis Anda Hari Ini') ?>">
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi CTA Section</label>
                <textarea class="form-control" name="cta_desc" rows="2"><?= htmlspecialchars($profile->cta_desc ?? 'Konsultasi pertama GRATIS. Ceritakan kebutuhan Anda dan kami akan siapkan solusi terbaik.') ?></textarea>
            </div>
        </div>

        <!-- ── Kenapa Memilih Kami ── -->
        <div class="card">
            <div class="card-title"><i class="fas fa-star"></i> Section "Kenapa Memilih Kami"</div>

            <!-- Judul section -->
            <div class="mb-4">
                <label class="form-label">Judul Section</label>
                <input type="text" class="form-control" name="why_title"
                    value="<?= htmlspecialchars($profile->why_title ?? 'Kenapa Memilih Kami?') ?>"
                    placeholder="Kenapa Memilih Kami?">
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:1.25rem;">

                <!-- Item 1 -->
                <div style="background:var(--light-bg);border:1px solid var(--border);border-radius:12px;padding:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">
                        <i class="fas fa-circle-1 me-1" style="color:var(--primary-color);"></i> Item 1
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Icon FontAwesome</label>
                        <div style="display:flex;gap:.5rem;align-items:center;">
                            <input type="text" class="form-control" name="why_1_icon" id="w1_icon"
                                value="<?= htmlspecialchars($profile->why_1_icon ?? 'fas fa-medal') ?>"
                                oninput="updateWhyIcon(1,this.value)" placeholder="fas fa-medal">
                            <div style="width:40px;height:40px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i id="w1_prev" class="<?= htmlspecialchars($profile->why_1_icon ?? 'fas fa-medal') ?>" style="color:#2563eb;font-size:1.125rem;"></i>
                            </div>
                        </div>
                        <div class="form-hint">Contoh: fas fa-medal, fas fa-clock, fas fa-headset</div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="why_1_judul"
                            value="<?= htmlspecialchars($profile->why_1_judul ?? 'Kualitas Tanpa Kompromi') ?>">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="why_1_desc" rows="2"><?= htmlspecialchars($profile->why_1_desc ?? 'Setiap baris kode ditulis dengan standar tinggi untuk performa dan keamanan optimal.') ?></textarea>
                    </div>
                </div>

                <!-- Item 2 -->
                <div style="background:var(--light-bg);border:1px solid var(--border);border-radius:12px;padding:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">
                        <i class="fas fa-circle-2 me-1" style="color:var(--primary-color);"></i> Item 2
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Icon FontAwesome</label>
                        <div style="display:flex;gap:.5rem;align-items:center;">
                            <input type="text" class="form-control" name="why_2_icon" id="w2_icon"
                                value="<?= htmlspecialchars($profile->why_2_icon ?? 'fas fa-clock') ?>"
                                oninput="updateWhyIcon(2,this.value)" placeholder="fas fa-clock">
                            <div style="width:40px;height:40px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i id="w2_prev" class="<?= htmlspecialchars($profile->why_2_icon ?? 'fas fa-clock') ?>" style="color:#2563eb;font-size:1.125rem;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="why_2_judul"
                            value="<?= htmlspecialchars($profile->why_2_judul ?? 'Tepat Waktu, Selalu') ?>">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="why_2_desc" rows="2"><?= htmlspecialchars($profile->why_2_desc ?? 'Deadline adalah komitmen kami. Setiap project diselesaikan sesuai timeline yang disepakati.') ?></textarea>
                    </div>
                </div>

                <!-- Item 3 -->
                <div style="background:var(--light-bg);border:1px solid var(--border);border-radius:12px;padding:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">
                        <i class="fas fa-circle-3 me-1" style="color:var(--primary-color);"></i> Item 3
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Icon FontAwesome</label>
                        <div style="display:flex;gap:.5rem;align-items:center;">
                            <input type="text" class="form-control" name="why_3_icon" id="w3_icon"
                                value="<?= htmlspecialchars($profile->why_3_icon ?? 'fas fa-headset') ?>"
                                oninput="updateWhyIcon(3,this.value)" placeholder="fas fa-headset">
                            <div style="width:40px;height:40px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i id="w3_prev" class="<?= htmlspecialchars($profile->why_3_icon ?? 'fas fa-headset') ?>" style="color:#2563eb;font-size:1.125rem;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="why_3_judul"
                            value="<?= htmlspecialchars($profile->why_3_judul ?? 'Support Responsif') ?>">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="why_3_desc" rows="2"><?= htmlspecialchars($profile->why_3_desc ?? 'Tim kami siap membantu via WhatsApp & email dengan respon cepat di jam kerja.') ?></textarea>
                    </div>
                </div>

                <!-- Item 4 -->
                <div style="background:var(--light-bg);border:1px solid var(--border);border-radius:12px;padding:1.25rem;">
                    <div style="font-size:.8125rem;font-weight:700;color:var(--text-secondary);text-transform:uppercase;letter-spacing:.06em;margin-bottom:.875rem;">
                        <i class="fas fa-circle-4 me-1" style="color:var(--primary-color);"></i> Item 4
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Icon FontAwesome</label>
                        <div style="display:flex;gap:.5rem;align-items:center;">
                            <input type="text" class="form-control" name="why_4_icon" id="w4_icon"
                                value="<?= htmlspecialchars($profile->why_4_icon ?? 'fas fa-shield-alt') ?>"
                                oninput="updateWhyIcon(4,this.value)" placeholder="fas fa-shield-alt">
                            <div style="width:40px;height:40px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i id="w4_prev" class="<?= htmlspecialchars($profile->why_4_icon ?? 'fas fa-shield-alt') ?>" style="color:#2563eb;font-size:1.125rem;"></i>
                            </div>
                        </div>
                    </div>
                    <div class="mb-2">
                        <label class="form-label">Judul</label>
                        <input type="text" class="form-control" name="why_4_judul"
                            value="<?= htmlspecialchars($profile->why_4_judul ?? 'Harga Transparan') ?>">
                    </div>
                    <div>
                        <label class="form-label">Deskripsi</label>
                        <textarea class="form-control" name="why_4_desc" rows="2"><?= htmlspecialchars($profile->why_4_desc ?? 'Tidak ada biaya tersembunyi. Semua biaya sudah tercantum jelas di proposal.') ?></textarea>
                    </div>
                </div>

            </div><!-- /grid -->
            <div class="form-hint mt-2">
                <i class="fas fa-lightbulb me-1"></i>
                Cari icon di <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a> — contoh: <code>fas fa-rocket</code>, <code>fas fa-check-circle</code>, <code>fas fa-bolt</code>
            </div>
        </div>

    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 3: STATISTIK
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane" id="tab-stats">

        <!-- Preview stats bar -->
        <div class="card">
            <div class="card-title"><i class="fas fa-eye"></i>Preview Stats Bar (gelap)</div>
            <div class="stat-preview-grid" id="statPreviewGrid">
                <div class="stat-prev-item">
                    <div class="stat-prev-num" id="prev_stat_project_val"><?= $profile->stat_project ?? '50+' ?></div>
                    <div class="stat-prev-lbl" id="prev_stat_project_lbl">Project Selesai</div>
                </div>
                <div class="stat-prev-item">
                    <div class="stat-prev-num" id="prev_stat_klien_val"><?= $profile->stat_klien ?? '98%' ?></div>
                    <div class="stat-prev-lbl" id="prev_stat_klien_lbl">Klien Puas</div>
                </div>
                <div class="stat-prev-item">
                    <div class="stat-prev-num" id="prev_stat_peng_val"><?= $profile->stat_pengalaman ?? '3th' ?></div>
                    <div class="stat-prev-lbl" id="prev_stat_peng_lbl">Pengalaman</div>
                </div>
                <div class="stat-prev-item">
                    <div class="stat-prev-num" id="prev_stat_res_val"><?= $profile->stat_respon ?? '24h' ?></div>
                    <div class="stat-prev-lbl" id="prev_stat_res_lbl">Waktu Respon</div>
                </div>
            </div>
            <p class="form-hint"><i class="fas fa-info-circle me-1"></i>Preview berubah real-time saat Anda mengetik.</p>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-chart-bar"></i>Angka Statistik</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 1 — Nilai (e.g. 50+)</label>
                    <input type="text" class="form-control" name="stat_project"
                        value="<?= htmlspecialchars($profile->stat_project ?? '50+') ?>"
                        oninput="prevText('prev_stat_project_val',this.value)" placeholder="50+">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 1 — Label</label>
                    <input type="text" class="form-control" name="stat_project_lbl"
                        value="<?= htmlspecialchars($profile->stat_project_lbl ?? 'Project Selesai') ?>"
                        oninput="prevText('prev_stat_project_lbl',this.value)" placeholder="Project Selesai">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 2 — Nilai (e.g. 98%)</label>
                    <input type="text" class="form-control" name="stat_klien"
                        value="<?= htmlspecialchars($profile->stat_klien ?? '98%') ?>"
                        oninput="prevText('prev_stat_klien_val',this.value)" placeholder="98%">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 2 — Label</label>
                    <input type="text" class="form-control" name="stat_klien_lbl"
                        value="<?= htmlspecialchars($profile->stat_klien_lbl ?? 'Klien Puas') ?>"
                        oninput="prevText('prev_stat_klien_lbl',this.value)" placeholder="Klien Puas">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 3 — Nilai (e.g. 3th)</label>
                    <input type="text" class="form-control" name="stat_pengalaman"
                        value="<?= htmlspecialchars($profile->stat_pengalaman ?? '3th') ?>"
                        oninput="prevText('prev_stat_peng_val',this.value)" placeholder="3th">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 3 — Label</label>
                    <input type="text" class="form-control" name="stat_pengalaman_lbl"
                        value="<?= htmlspecialchars($profile->stat_pengalaman_lbl ?? 'Pengalaman') ?>"
                        oninput="prevText('prev_stat_peng_lbl',this.value)" placeholder="Pengalaman">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 4 — Nilai (e.g. 24h)</label>
                    <input type="text" class="form-control" name="stat_respon"
                        value="<?= htmlspecialchars($profile->stat_respon ?? '24h') ?>"
                        oninput="prevText('prev_stat_res_val',this.value)" placeholder="24h">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Stat 4 — Label</label>
                    <input type="text" class="form-control" name="stat_respon_lbl"
                        value="<?= htmlspecialchars($profile->stat_respon_lbl ?? 'Waktu Respon') ?>"
                        oninput="prevText('prev_stat_res_lbl',this.value)" placeholder="Waktu Respon">
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 4: ABOUT & KONTAK
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane" id="tab-about">
        <div class="card">
            <div class="card-title"><i class="fas fa-building"></i>Identitas Bisnis</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Pemilik / PIC</label>
                    <input type="text" class="form-control" name="nama_lengkap"
                        value="<?= htmlspecialchars($profile->nama_lengkap ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Tahun Berdiri</label>
                    <input type="number" class="form-control" name="tahun_berdiri"
                        value="<?= $profile->tahun_berdiri ?? '' ?>" placeholder="2022">
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label">Deskripsi Bisnis (tampil di section About)</label>
                <textarea class="form-control" name="deskripsi" rows="4"><?= htmlspecialchars($profile->deskripsi ?? '') ?></textarea>
            </div>
        </div>

        <div class="card">
            <div class="card-title"><i class="fas fa-address-card"></i>Kontak</div>
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" class="form-control" name="email"
                        value="<?= htmlspecialchars($profile->email ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">WhatsApp / Telepon</label>
                    <input type="text" class="form-control" name="telepon"
                        value="<?= htmlspecialchars($profile->telepon ?? '') ?>" placeholder="+62...">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Alamat / Kota</label>
                    <input type="text" class="form-control" name="alamat"
                        value="<?= htmlspecialchars($profile->alamat ?? '') ?>">
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label">Website</label>
                    <input type="url" class="form-control" name="website"
                        value="<?= htmlspecialchars($profile->website ?? '') ?>" placeholder="https://...">
                </div>
            </div>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 5: COMPANY PROFILE PDF
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane" id="tab-cv">
        <div class="card">
            <div class="card-title"><i class="fas fa-file-pdf"></i>Company Profile (PDF)</div>
            <?php if (!empty($profile->cv_file)): ?>
                <div class="cv-section">
                    <div class="cv-info">
                        <div class="cv-icon"><i class="fas fa-file-pdf"></i></div>
                        <div class="cv-details">
                            <div class="cv-filename"><?= $profile->cv_file ?></div>
                            <small class="text-muted"><i class="fas fa-check-circle text-success me-1"></i>File sudah terupload</small>
                        </div>
                        <div>
                            <a href="<?= base_url('uploads/cv/' . $profile->cv_file) ?>" class="btn btn-sm btn-primary me-1" target="_blank">
                                <i class="fas fa-eye"></i> View
                            </a>
                            <a href="<?= base_url('admin/profile?delete_cv=1') ?>" class="btn btn-sm btn-danger"
                                onclick="return confirm('Hapus file ini?')">
                                <i class="fas fa-trash"></i> Hapus
                            </a>
                        </div>
                    </div>
                    <hr>
                    <label class="form-label">Ganti File (Opsional)</label>
                    <input type="file" class="form-control" name="cv_file" accept=".pdf,.doc,.docx">
                </div>
            <?php else: ?>
                <div class="cv-section text-center">
                    <div style="font-size:3rem;color:var(--text-secondary);opacity:.3;margin-bottom:.75rem;"><i class="fas fa-cloud-upload-alt"></i></div>
                    <h6>Upload Company Profile</h6>
                    <p class="text-muted mb-3">Format PDF, DOC, DOCX (Max 5MB). Akan tersedia tombol download di website.</p>
                    <input type="file" class="form-control mx-auto" style="max-width:420px;" name="cv_file" accept=".pdf,.doc,.docx">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- ═══════════════════════════════════════════════════
         TAB 6: TECH STACK & TRUST TEXT
    ════════════════════════════════════════════════════ -->
    <div class="tab-pane" id="tab-techstack">

        <!-- Trust Text -->
        <div class="card">
            <div class="card-title"><i class="fas fa-users"></i> Social Proof (Hero)</div>

            <!-- Toggle tampil/sembunyikan -->
            <div class="p-3 mb-3" style="background:#f8fafc;border:1px solid #e2e8f0;border-radius:10px;display:flex;align-items:center;justify-content:space-between;">
                <div>
                    <div style="font-weight:700;font-size:.9375rem;color:#1e293b;" id="labelTrustToggle">
                        <?= (!isset($profile->trust_tampil) || $profile->trust_tampil) ? '✅ Social proof ditampilkan' : '❌ Social proof disembunyikan' ?>
                    </div>
                    <div class="form-hint mt-1">Tampilkan/sembunyikan bagian avatar + teks kepercayaan di bawah tombol Hero</div>
                </div>
                <label class="toggle-switch ms-3" style="flex-shrink:0;">
                    <input type="checkbox" name="trust_tampil" id="inpTrustToggle" value="1"
                        <?= (!isset($profile->trust_tampil) || $profile->trust_tampil) ? 'checked' : '' ?>
                        onchange="onTrustToggle(this.checked)">
                    <span class="toggle-slider"></span>
                </label>
            </div>

            <!-- Form teks (tersembunyi jika toggle OFF) -->
            <div id="bagianTrustTeks" style="<?= (!isset($profile->trust_tampil) || $profile->trust_tampil) ? '' : 'display:none;' ?>">
                <div class="mb-3">
                    <label class="form-label">Teks Trust</label>
                    <input type="text" class="form-control" name="hero_trust_text"
                        value="<?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas mempercayakan bisnis mereka kepada kami') ?>"
                        placeholder="50+ klien puas mempercayakan bisnis mereka kepada kami"
                        oninput="document.getElementById('trustPreview').textContent = this.value">
                    <div class="form-hint">Contoh: <em>50+ klien puas mempercayakan bisnis mereka kepada kami</em></div>
                </div>
                <!-- Preview -->
                <div style="background:var(--light-bg);border:1px solid var(--border);border-radius:10px;padding:1rem 1.25rem;display:flex;align-items:center;gap:.75rem;">
                    <div style="display:flex;">
                        <span style="width:28px;height:28px;border-radius:50%;background:#bfdbfe;border:2px solid #fff;margin-left:0;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#1e40af;">A</span>
                        <span style="width:28px;height:28px;border-radius:50%;background:#bfdbfe;border:2px solid #fff;margin-left:-6px;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#1e40af;">B</span>
                        <span style="width:28px;height:28px;border-radius:50%;background:#bfdbfe;border:2px solid #fff;margin-left:-6px;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#1e40af;">C</span>
                        <span style="width:28px;height:28px;border-radius:50%;background:#bfdbfe;border:2px solid #fff;margin-left:-6px;display:flex;align-items:center;justify-content:center;font-size:.65rem;font-weight:700;color:#1e40af;">+</span>
                    </div>
                    <span id="trustPreview" style="font-size:.875rem;color:#64748b;"><?= htmlspecialchars($profile->hero_trust_text ?? '50+ klien puas mempercayakan bisnis mereka kepada kami') ?></span>
                </div>
            </div>
        </div>

        <!-- Marquee Preview -->
        <div class="card">
            <div class="card-title"><i class="fas fa-eye"></i> Preview Marquee Tech Stack</div>
            <div style="overflow:hidden;background:#fff;border:1px solid var(--border);border-radius:10px;padding:1.25rem 0;margin-bottom:.75rem;">
                <div id="tsMarqueePreview" style="display:flex;gap:2.5rem;width:max-content;animation:tsmarq 16s linear infinite;">
                    <?php if (!empty($tech_stacks)): ?>
                        <?php foreach ($tech_stacks as $ts): ?>
                            <?php if ($ts->is_active): ?>
                                <div style="display:flex;align-items:center;gap:.625rem;font-size:.9375rem;font-weight:600;color:#64748b;white-space:nowrap;">
                                    <i class="<?= htmlspecialchars($ts->icon) ?>" style="font-size:1.5rem;color:<?= htmlspecialchars($ts->warna) ?>"></i>
                                    <?= htmlspecialchars($ts->nama) ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                        <?php foreach ($tech_stacks as $ts): ?>
                            <?php if ($ts->is_active): ?>
                                <div style="display:flex;align-items:center;gap:.625rem;font-size:.9375rem;font-weight:600;color:#64748b;white-space:nowrap;">
                                    <i class="<?= htmlspecialchars($ts->icon) ?>" style="font-size:1.5rem;color:<?= htmlspecialchars($ts->warna) ?>"></i>
                                    <?= htmlspecialchars($ts->nama) ?>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div style="color:#94a3b8;font-size:.875rem;padding:0 2rem;">Belum ada tech stack. Tambahkan di bawah.</div>
                    <?php endif; ?>
                </div>
            </div>
            <style>
                @keyframes tsmarq {
                    from {
                        transform: translateX(0)
                    }

                    to {
                        transform: translateX(-50%)
                    }
                }
            </style>
        </div>

        <!-- Tech Stack List + Add -->
        <div class="card">
            <div class="card-title">
                <i class="fas fa-code"></i> Kelola Tech Stack
                <button type="button" class="btn btn-sm btn-primary ms-auto" data-bs-toggle="modal" data-bs-target="#addTechModal">
                    <i class="fas fa-plus me-1"></i>Tambah
                </button>
            </div>

            <?php if (!empty($tech_stacks)): ?>
                <div style="display:flex;flex-direction:column;gap:.625rem;">
                    <?php foreach ($tech_stacks as $ts): ?>
                        <div style="display:flex;align-items:center;gap:1rem;padding:.75rem 1rem;background:var(--light-bg);border:1px solid var(--border);border-radius:10px;">
                            <div style="width:40px;height:40px;background:#fff;border:1px solid var(--border);border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                                <i class="<?= htmlspecialchars($ts->icon) ?>" style="font-size:1.375rem;color:<?= htmlspecialchars($ts->warna) ?>"></i>
                            </div>
                            <div style="flex:1;">
                                <div style="font-weight:700;font-size:.9375rem;color:var(--primary-color);"><?= htmlspecialchars($ts->nama) ?></div>
                                <div style="font-size:.75rem;color:var(--text-secondary);font-family:monospace;"><?= htmlspecialchars($ts->icon) ?></div>
                            </div>
                            <span style="display:inline-block;width:16px;height:16px;border-radius:50%;background:<?= htmlspecialchars($ts->warna) ?>;border:1px solid rgba(0,0,0,.1);"></span>
                            <span style="font-size:.75rem;padding:.2rem .625rem;border-radius:50px;font-weight:600;<?= $ts->is_active ? 'background:#dcfce7;color:#166534;' : 'background:#fee2e2;color:#991b1b;' ?>">
                                <?= $ts->is_active ? 'Aktif' : 'Nonaktif' ?>
                            </span>
                            <div style="display:flex;gap:.375rem;flex-shrink:0;">
                                <button type="button" class="btn btn-sm btn-warning"
                                    onclick="editTechInline(<?= htmlspecialchars(json_encode($ts), ENT_QUOTES) ?>)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <a href="<?= base_url('admin/tech_stack/delete/' . $ts->id) ?>"
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Hapus <?= htmlspecialchars($ts->nama) ?>?')">
                                    <i class="fas fa-trash"></i>
                                </a>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="text-center py-4" style="color:var(--text-secondary);">
                    <i class="fas fa-code" style="font-size:2.5rem;opacity:.2;margin-bottom:.75rem;display:block;"></i>
                    <p class="mb-0">Belum ada tech stack. Klik "Tambah" untuk menambahkan.</p>
                </div>
            <?php endif; ?>
        </div>

        <div class="alert alert-info" style="border-radius:10px;">
            <i class="fas fa-info-circle me-2"></i>
            Perubahan Tech Stack (tambah/edit/hapus) langsung tersimpan. Klik <strong>Simpan Semua Perubahan</strong> hanya untuk menyimpan Teks Trust.
        </div>
    </div>

    <!-- SAVE BUTTON -->
    <div class="d-flex gap-2 mt-1 mb-4">
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save me-2"></i>Simpan Semua Perubahan
        </button>
        <a href="<?= base_url() ?>" target="_blank" class="btn btn-outline-secondary">
            <i class="fas fa-external-link-alt me-2"></i>Lihat Website
        </a>
    </div>

    <?= form_close() ?>
</div>

<script>
    // ── Tab switching ─────────────────────────────────────────
    function switchTab(name, btn) {
        document.querySelectorAll('.tab-pane').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + name).classList.add('active');
        btn.classList.add('active');
    }

    // ── Generic text preview ──────────────────────────────────
    function prevText(id, val) {
        const el = document.getElementById(id);
        if (el) el.textContent = val;
    }

    // ─────────────────────────────────────────────────────────
    // LOGO PREVIEW SYSTEM
    // ─────────────────────────────────────────────────────────
    // State: apakah sedang pakai image logo atau inisial?
    let _hasLogoImg = <?= !empty($profile->logo) ? 'true' : 'false' ?>;

    function getLogoSize() {
        return parseInt(document.getElementById('inpLogoLebar').value) || 36;
    }

    function getLogoRadius() {
        return parseInt(document.getElementById('inpLogoRadius').value) || 9;
    }

    function renderLogoPreview() {
        const size = getLogoSize();
        const radius = getLogoRadius();

        const imgEl = document.getElementById('prevLogoImg');
        const inisialBox = document.getElementById('prevInisialBox');

        if (_hasLogoImg) {
            // ── Image mode: tampil gambar, sembunyikan inisial ──
            if (imgEl) {
                imgEl.style.display = 'block';
                imgEl.style.height = size + 'px';
                imgEl.style.width = 'auto';
                imgEl.style.maxWidth = (size * 5) + 'px';
            }
            if (inisialBox) inisialBox.style.display = 'none';
            // Disable radius slider
            const radSec = document.getElementById('radiusSection');
            if (radSec) {
                radSec.style.opacity = '.4';
                radSec.style.pointerEvents = 'none';
            }
        } else {
            // ── Inisial mode: tampil kotak inisial ──
            if (imgEl) imgEl.style.display = 'none';
            if (inisialBox) {
                inisialBox.style.display = 'flex';
                inisialBox.style.width = size + 'px';
                inisialBox.style.height = size + 'px';
                inisialBox.style.borderRadius = radius + 'px';
                inisialBox.style.fontSize = Math.round(size * 0.42) + 'px';
            }
            // Enable radius slider
            const radSec = document.getElementById('radiusSection');
            if (radSec) {
                radSec.style.opacity = '1';
                radSec.style.pointerEvents = '';
            }
        }
    }

    // ── Slider: ubah tinggi ───────────────────────────────────
    function onLogoLebarChange(val) {
        document.getElementById('valLogoLebar').textContent = val + 'px';
        renderLogoPreview();
    }

    // ── Slider: ubah radius ───────────────────────────────────
    function onLogoRadiusChange(val) {
        document.getElementById('valLogoRadius').textContent = val + 'px';
        renderLogoPreview();
    }

    // ── Inisial berubah ───────────────────────────────────────
    function updateInisial(val) {
        const el = document.getElementById('prevInisial');
        if (el) el.textContent = val || 'W';
    }

    // ── Upload file baru ──────────────────────────────────────
    function onLogoFileChange(input) {
        if (!input.files || !input.files[0]) return;
        const reader = new FileReader();
        reader.onload = e => {
            const imgEl = document.getElementById('prevLogoImg');
            if (imgEl) imgEl.src = e.target.result;
            _hasLogoImg = true;
            renderLogoPreview();
        };
        reader.readAsDataURL(input.files[0]);
    }

    // ── Toggle teks nama ─────────────────────────────────────
    function onTeksToggle(checked) {
        const wrap = document.getElementById('bagianNamaTeks');
        const label = document.getElementById('labelTampilTeks');
        const name = document.getElementById('prevNameWrap');

        wrap.style.display = checked ? '' : 'none';
        name.style.display = checked ? '' : 'none';
        label.textContent = checked ? '✅ Teks nama ditampilkan' : '❌ Hanya logo saja (tanpa teks)';
    }

    // ── Teks nama berubah ─────────────────────────────────────
    function onNamaChange() {
        const p1 = document.getElementById('inpNamaBisnis1')?.value || '';
        const p2 = document.getElementById('inpNamaBisnis2')?.value || '';
        const e1 = document.getElementById('prevNamaBisnis1');
        const e2 = document.getElementById('prevNamaBisnis2');
        if (e1) e1.textContent = p1;
        if (e2) e2.textContent = p2;
    }

    // ── Init ──────────────────────────────────────────────────
    document.addEventListener('DOMContentLoaded', () => {
        renderLogoPreview();
        const cb = document.getElementById('inpTampilTeks');
        if (cb) onTeksToggle(cb.checked);
        onNamaChange();
    });

    // ── Tech inline edit ──────────────────────────────────────
    // ── Trust toggle ─────────────────────────────────────────
    function onTrustToggle(checked) {
        const wrap = document.getElementById('bagianTrustTeks');
        const label = document.getElementById('labelTrustToggle');
        wrap.style.display = checked ? '' : 'none';
        label.textContent = checked ? '✅ Social proof ditampilkan' : '❌ Social proof disembunyikan';
    }

    // ── Why icon preview ─────────────────────────────────────
    function updateWhyIcon(num, cls) {
        const el = document.getElementById('w' + num + '_prev');
        if (el) el.className = cls || 'fas fa-star';
    }

    function editTechInline(t) {
        document.getElementById('editTech_id').value = t.id;
        document.getElementById('editTech_nama').value = t.nama;
        document.getElementById('editTech_icon').value = t.icon || '';
        document.getElementById('editTech_urutan').value = t.urutan;
        document.getElementById('editTech_is_active').value = t.is_active;
        const warna = t.warna || '#64748b';
        document.getElementById('editTech_warna').value = warna;
        document.getElementById('editTech_warna_hex').value = warna;
        const prev = document.getElementById('editTech_icon_prev');
        if (prev) {
            prev.className = t.icon || 'fas fa-code';
            prev.style.color = warna;
        }
        new bootstrap.Modal(document.getElementById('editTechModal')).show();
    }

    function updateTechIconPrev(mode, val) {
        const wrap = document.getElementById(mode + 'Tech_icon_prev_wrap');
        const el = document.getElementById(mode + 'Tech_icon_prev');
        if (!el) return;

        val = val.trim();
        if (!val) {
            el.className = 'fas fa-code';
            return;
        }

        // Devicon format: dimulai dengan "devicon-"
        if (val.startsWith('devicon-')) {
            el.className = val;
        } else {
            // FontAwesome format: fab fa-xxx / fas fa-xxx / far fa-xxx
            el.className = val;
        }
    }

    function setTechColor(mode, hex) {
        document.getElementById(mode + 'Tech_warna').value = hex;
        document.getElementById(mode + 'Tech_warna_hex').value = hex;
        const el = document.getElementById(mode + 'Tech_icon_prev');
        if (el) el.style.color = hex;
    }

    function syncTechColor(mode, val) {
        if (/^#[0-9a-fA-F]{6}$/.test(val)) {
            document.getElementById(mode + 'Tech_warna').value = val;
            const el = document.getElementById(mode + 'Tech_icon_prev');
            if (el) el.style.color = val;
        }
    }
</script>

<!-- ── MODAL TAMBAH TECH ── -->
<div class="modal fade" id="addTechModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Teknologi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/tech_stack') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">
                <div class="mb-3">
                    <label class="form-label">Nama Teknologi *</label>
                    <input type="text" class="form-control" name="nama" placeholder="e.g. Laravel" required>
                </div>
                <div class="row">
                    <div class="col-8 mb-3">
                        <label class="form-label">Icon FontAwesome / Devicons *</label>
                        <input type="text" class="form-control" name="icon" id="addTech_icon"
                            placeholder="fab fa-laravel  atau  devicon-tailwindcss-plain"
                            oninput="updateTechIconPrev('add', this.value)">
                        <div class="form-hint">
                            FA: <a href="https://fontawesome.com/icons" target="_blank">fontawesome.com</a> &nbsp;|&nbsp;
                            Devicons: <code>devicon-tailwindcss-plain</code>, <code>devicon-react-original</code>, <code>devicon-laravel-plain</code>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label">Preview</label>
                        <div style="padding:.75rem;background:var(--light-bg);border:1px solid var(--border);border-radius:8px;text-align:center;">
                            <i id="addTech_icon_prev" class="fas fa-code" style="font-size:2rem;color:#94a3b8;"></i>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Warna Icon</label>
                    <div style="display:flex;gap:.625rem;align-items:center;">
                        <input type="color" class="form-control form-control-color" name="warna" id="addTech_warna"
                            value="#64748b" oninput="setTechColor('add',this.value)"
                            style="width:52px;height:38px;padding:.1rem .2rem;">
                        <input type="text" class="form-control" id="addTech_warna_hex"
                            value="#64748b" placeholder="#64748b"
                            oninput="syncTechColor('add',this.value)" style="font-family:monospace;">
                    </div>
                    <!-- Preset warna -->
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-top:.625rem;">
                        <?php $presets = ['#e44d26', '#264de4', '#f7df1e', '#8892be', '#61dbfb', '#ff2d20', '#00758f', '#21759b', '#f24e1e', '#7952b3', '#3178c6', '#0db7ed', '#47a248', '#339933', '#ff9900']; ?>
                        <?php foreach ($presets as $px): ?>
                            <button type="button" onclick="setTechColor('add','<?= $px ?>')"
                                style="width:22px;height:22px;background:<?= $px ?>;border:2px solid rgba(0,0,0,.1);border-radius:50%;cursor:pointer;padding:0;"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" value="0">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save me-2"></i>Simpan</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- ── MODAL EDIT TECH ── -->
<div class="modal fade" id="editTechModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Teknologi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open('admin/tech_stack') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="editTech_id">
                <div class="mb-3">
                    <label class="form-label">Nama Teknologi *</label>
                    <input type="text" class="form-control" name="nama" id="editTech_nama" required>
                </div>
                <div class="row">
                    <div class="col-8 mb-3">
                        <label class="form-label">Icon FontAwesome / Devicons</label>
                        <input type="text" class="form-control" name="icon" id="editTech_icon"
                            oninput="updateTechIconPrev('edit', this.value)">
                        <div class="form-hint">
                            FA: <code>fab fa-laravel</code> &nbsp;|&nbsp; Devicons: <code>devicon-tailwindcss-plain</code>
                        </div>
                    </div>
                    <div class="col-4 mb-3">
                        <label class="form-label">Preview</label>
                        <div style="padding:.75rem;background:var(--light-bg);border:1px solid var(--border);border-radius:8px;text-align:center;">
                            <i id="editTech_icon_prev" class="fas fa-code" style="font-size:2rem;color:#94a3b8;"></i>
                        </div>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Warna Icon</label>
                    <div style="display:flex;gap:.625rem;align-items:center;">
                        <input type="color" class="form-control form-control-color" name="warna" id="editTech_warna"
                            oninput="setTechColor('edit',this.value)"
                            style="width:52px;height:38px;padding:.1rem .2rem;">
                        <input type="text" class="form-control" id="editTech_warna_hex"
                            oninput="syncTechColor('edit',this.value)" style="font-family:monospace;">
                    </div>
                    <div style="display:flex;gap:.375rem;flex-wrap:wrap;margin-top:.625rem;">
                        <?php foreach ($presets as $px): ?>
                            <button type="button" onclick="setTechColor('edit','<?= $px ?>')"
                                style="width:22px;height:22px;background:<?= $px ?>;border:2px solid rgba(0,0,0,.1);border-radius:50%;cursor:pointer;padding:0;"></button>
                        <?php endforeach; ?>
                    </div>
                </div>
                <div class="row">
                    <div class="col-6 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="editTech_urutan">
                    </div>
                    <div class="col-6 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="editTech_is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning"><i class="fas fa-save me-2"></i>Update</button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<?php $this->load->view('admin/templates/admin_footer'); ?>