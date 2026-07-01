<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Berikan Testimoni — <?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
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
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--pure-white);
            color: var(--dark-text);
            -webkit-font-smoothing: antialiased;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ─── NAVBAR ─────────────────────── */
        .site-nav {
            position: sticky;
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

        .nav-brand img {
            height: 32px;
            object-fit: contain;
        }

        .nav-brand-icon {
            width: 36px;
            height: 36px;
            background: var(--primary-blue);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-weight: 800;
            font-size: .875rem;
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

        .nav-back {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .1em;
            border: 1px solid #000;
            padding: .5rem .875rem;
            color: var(--dark-text);
            text-decoration: none;
            transition: all .2s;
            display: inline-flex;
            align-items: center;
            gap: .375rem;
        }

        .nav-back:hover {
            background: #000;
            color: #fff;
        }

        @media (max-width: 576px) {
            .site-nav {
                padding: 0 1rem;
            }

            .nav-back span {
                display: none;
            }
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

        .eyepill {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .4em;
            color: var(--primary-blue);
            display: block;
            margin-bottom: 1rem;
        }

        /* ─── HERO BANNER ────────────────── */
        .testi-hero {
            border-bottom: var(--border-thick);
            padding: 4rem 0 3rem;
        }

        .testi-hero-inner {
            max-width: 640px;
        }

        .testi-hero h1 {
            font-size: clamp(2rem, 5vw, 3.5rem);
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: -.04em;
            line-height: .95;
            margin-bottom: 1rem;
        }

        .testi-hero h1 .outline {
            -webkit-text-stroke: 2px var(--dark-text);
            color: transparent;
        }

        .testi-hero p {
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: var(--gray-400);
            max-width: 420px;
        }

        /* ─── FORM SECTION ───────────────── */
        .testi-sec {
            padding: 4rem 0 6rem;
            flex: 1;
        }

        .testi-layout {
            display: flex;
            gap: 4rem;
        }

        .testi-sidebar {
            flex: 0 0 280px;
        }

        .testi-main {
            flex: 1;
            max-width: 560px;
        }

        @media (max-width: 900px) {
            .testi-layout {
                flex-direction: column;
                gap: 2rem;
            }

            .testi-sidebar {
                flex: none;
            }
        }

        .sidebar-info {
            position: sticky;
            top: 96px;
        }

        .sidebar-info h3 {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .15em;
            margin-bottom: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: .75rem;
            margin-bottom: 1.5rem;
        }

        .info-item i {
            color: var(--primary-blue);
            font-size: .75rem;
            margin-top: .125rem;
            flex-shrink: 0;
        }

        .info-item div {
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-500);
            line-height: 1.6;
        }

        /* ─── FORM FIELDS ────────────────── */
        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            display: block;
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .12em;
            color: var(--dark-text);
            margin-bottom: .5rem;
        }

        .form-label .req {
            color: var(--primary-blue);
        }

        .form-input,
        .form-textarea {
            width: 100%;
            padding: .875rem 1rem;
            border: var(--border-thin);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .875rem;
            font-weight: 600;
            color: var(--dark-text);
            background: var(--pure-white);
            outline: none;
            transition: border-color .2s;
        }

        .form-input:focus,
        .form-textarea:focus {
            border-color: var(--primary-blue);
        }

        .form-input::placeholder,
        .form-textarea::placeholder {
            color: var(--gray-400);
            font-weight: 400;
        }

        .form-textarea {
            resize: vertical;
            min-height: 140px;
            line-height: 1.7;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        @media (max-width: 480px) {
            .form-row {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }

        .form-hint {
            font-size: .625rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-400);
            margin-top: .375rem;
        }

        /* ─── STAR RATING ────────────────── */
        .star-wrap {
            display: flex;
            gap: .25rem;
            flex-direction: row-reverse;
            justify-content: flex-end;
        }

        .star-wrap input {
            display: none;
        }

        .star-wrap label {
            cursor: pointer;
            font-size: 1.5rem;
            color: var(--gray-200);
            transition: all .15s;
            line-height: 1;
        }

        .star-wrap label:hover,
        .star-wrap label:hover~label,
        .star-wrap input:checked~label {
            color: #000;
        }

        /* ─── FILE UPLOAD ────────────────── */
        .file-box {
            position: relative;
            border: 2px dashed var(--gray-200);
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all .2s;
        }

        .file-box:hover {
            border-color: var(--primary-blue);
        }

        .file-box input {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
        }

        .file-box-icon {
            font-size: 1.25rem;
            color: var(--gray-400);
            margin-bottom: .5rem;
        }

        .file-box-text {
            font-size: .6875rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: var(--dark-text);
        }

        .file-box-hint {
            font-size: .625rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--gray-400);
            margin-top: .25rem;
        }

        .file-preview {
            display: none;
            margin-top: .75rem;
            text-align: center;
        }

        .file-preview img {
            width: 72px;
            height: 72px;
            object-fit: cover;
            border: var(--border-thick);
        }

        .file-preview .fname {
            font-size: .625rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--gray-500);
            margin-top: .375rem;
        }

        /* ─── SUBMIT BUTTON ──────────────── */
        .btn-submit {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: .5rem;
            width: 100%;
            padding: 1rem;
            background: var(--primary-blue);
            color: #fff;
            border: 1px solid var(--primary-blue);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .15em;
            cursor: pointer;
            transition: all .25s;
        }

        .btn-submit:hover {
            background: #000;
            border-color: #000;
        }

        .btn-submit:disabled {
            opacity: .5;
            cursor: not-allowed;
        }

        /* ─── DIVIDER ────────────────────── */
        .form-divider {
            border: none;
            border-top: var(--border-thin);
            margin: 2rem 0;
        }

        /* ─── ALERTS ─────────────────────── */
        .alert-err {
            border: 1px solid #000;
            padding: .875rem 1rem;
            font-size: .6875rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .05em;
            color: var(--dark-text);
            margin-bottom: 1.5rem;
            background: var(--gray-50);
        }

        .alert-err i {
            color: var(--primary-blue);
            margin-right: .375rem;
        }

        /* ─── TOKEN USED / INVALID ───────── */
        .msg-card {
            border: var(--border-thin);
            padding: 3rem 2rem;
            text-align: center;
            max-width: 480px;
            margin: 0 auto;
        }

        .msg-icon {
            font-size: 2rem;
            margin-bottom: 1.25rem;
        }

        .msg-icon.ok {
            color: var(--primary-blue);
        }

        .msg-icon.warn {
            color: var(--dark-text);
        }

        .msg-card h3 {
            font-size: 1rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .05em;
            margin-bottom: .75rem;
        }

        .msg-card p {
            font-size: .75rem;
            font-weight: 600;
            color: var(--gray-500);
            line-height: 1.8;
            max-width: 320px;
            margin: 0 auto;
        }

        /* ─── FOOTER ─────────────────────── */
        .ft {
            background: #000;
            color: #fff;
            padding: 3rem 0;
            margin-top: auto;
        }

        .ft-inner {
            display: flex;
            flex-direction: column;
            gap: 1rem;
            align-items: center;
            text-align: center;
        }

        .ft-brand {
            font-size: .75rem;
            font-weight: 900;
            text-transform: uppercase;
            letter-spacing: .2em;
            color: rgba(255, 255, 255, .3);
        }

        .ft-copy {
            font-size: .625rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .1em;
            color: rgba(255, 255, 255, .25);
        }

        .ft-copy a {
            color: rgba(255, 255, 255, .4);
            text-decoration: none;
            transition: color .2s;
        }

        .ft-copy a:hover {
            color: rgba(255, 255, 255, .7);
        }
    </style>
</head>

<body>
    <!-- ─── HERO BANNER ───────────────── -->
    <section class="testi-hero">
        <div class="wrap">
            <div class="testi-hero-inner">
                <span class="eyepill">Testimoni</span>
                <h1>Berikan<br><span class="outline">Feedback Anda</span></h1>
                <p>Pendapat Anda sangat berarti bagi kami untuk terus meningkatkan kualitas layanan</p>
            </div>
        </div>
    </section>

    <!-- ─── FORM SECTION ─────────────── -->
    <section class="testi-sec">
        <div class="wrap">
            <?php if (isset($token_used) && $token_used): ?>
                <!-- Token already used -->
                <div class="msg-card">
                    <div class="msg-icon ok"><i class="fas fa-check-circle"></i></div>
                    <h3>Testimoni Sudah Dikirim</h3>
                    <p>Link ini sudah pernah digunakan untuk mengirim testimoni. Terima kasih atas feedback Anda!</p>
                </div>
            <?php elseif (isset($invalid_token) && $invalid_token): ?>
                <!-- Invalid token -->
                <div class="msg-card">
                    <div class="msg-icon warn"><i class="fas fa-exclamation-triangle"></i></div>
                    <h3>Link Tidak Valid</h3>
                    <p>Link testimoni ini tidak valid atau sudah kadaluarsa. Hubungi kami untuk mendapatkan link baru.</p>
                </div>
            <?php else: ?>
                <div class="testi-layout">
                    <!-- Sidebar -->
                    <aside class="testi-sidebar">
                        <div class="sidebar-info">
                            <h3>Informasi</h3>
                            <div class="info-item">
                                <i class="fas fa-shield-alt"></i>
                                <div>Data Anda aman dan hanya digunakan untuk keperluan testimoni</div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-eye"></i>
                                <div>Testimoni akan ditinjau terlebih dahulu sebelum dipublikasikan</div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-camera"></i>
                                <div>Upload foto profil opsional untuk ditampilkan bersama testimoni Anda</div>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-star"></i>
                                <div>Berikan rating jujur sesuai pengalaman Anda</div>
                            </div>
                        </div>
                    </aside>

                    <!-- Form -->
                    <div class="testi-main">
                        <?php if ($this->session->flashdata('testi_error')): ?>
                            <div class="alert-err">
                                <i class="fas fa-exclamation-circle"></i>
                                <?= $this->session->flashdata('testi_error') ?>
                            </div>
                        <?php endif; ?>

                        <?= form_open_multipart('home/submit_testimonial', ['id' => 'testiForm']) ?>
                        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

                        <div class="form-group">
                            <label class="form-label">Nama Lengkap <span class="req">*</span></label>
                            <input type="text" class="form-input" name="nama" placeholder="Nama Anda" required
                                maxlength="150">
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label class="form-label">Jabatan</label>
                                <input type="text" class="form-input" name="jabatan" placeholder="CEO, Owner, dll"
                                    maxlength="150">
                            </div>
                            <div class="form-group">
                                <label class="form-label">Perusahaan</label>
                                <input type="text" class="form-input" name="perusahaan" placeholder="Nama perusahaan"
                                    maxlength="150">
                            </div>
                        </div>

                        <hr class="form-divider">

                        <div class="form-group">
                            <label class="form-label">Testimoni Anda <span class="req">*</span></label>
                            <textarea class="form-textarea" name="isi"
                                placeholder="Ceritakan pengalaman Anda bekerja sama dengan kami..." required
                                maxlength="1000"></textarea>
                            <div class="form-hint">Maksimal 1000 karakter</div>
                        </div>

                        <div class="form-group">
                            <label class="form-label">Rating <span class="req">*</span></label>
                            <div class="star-wrap">
                                <input type="radio" id="star5" name="rating" value="5" checked>
                                <label for="star5" title="5 bintang">★</label>
                                <input type="radio" id="star4" name="rating" value="4">
                                <label for="star4" title="4 bintang">★</label>
                                <input type="radio" id="star3" name="rating" value="3">
                                <label for="star3" title="3 bintang">★</label>
                                <input type="radio" id="star2" name="rating" value="2">
                                <label for="star2" title="2 bintang">★</label>
                                <input type="radio" id="star1" name="rating" value="1">
                                <label for="star1" title="1 bintang">★</label>
                            </div>
                        </div>

                        <hr class="form-divider">

                        <div class="form-group">
                            <label class="form-label">Foto Profil (Opsional)</label>
                            <div class="file-box" id="fileBox">
                                <input type="file" name="foto" accept="image/jpeg,image/png,image/gif"
                                    onchange="previewFile(this)">
                                <div class="file-box-icon"><i class="fas fa-cloud-upload-alt"></i></div>
                                <div class="file-box-text">Klik untuk upload foto</div>
                                <div class="file-box-hint">JPG, PNG, GIF — Max 1MB</div>
                            </div>
                            <div class="file-preview" id="filePreview">
                                <img id="previewImg" src="" alt="Preview">
                                <div class="fname" id="fileName"></div>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit" id="submitBtn">
                            Kirim Testimoni <i class="fas fa-arrow-right"></i>
                        </button>
                        <?= form_close() ?>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <!-- ─── FOOTER ─────────────────────── -->
    <footer class="ft">
        <div class="wrap">
            <div class="ft-inner">
                <div class="ft-brand"><?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?></div>
                <div class="ft-copy">
                    &copy; <?= date('Y') ?> <?= htmlspecialchars($profile->nama_bisnis ?? '2Arah Tech') ?>. All rights
                    reserved.
                    &nbsp;·&nbsp; <a href="<?= base_url() ?>">Kunjungi Website</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        function previewFile(input) {
            var preview = document.getElementById('filePreview');
            var img = document.getElementById('previewImg');
            var fname = document.getElementById('fileName');

            if (input.files && input.files[0]) {
                if (input.files[0].size > 1048576) {
                    alert('Ukuran file maksimal 1MB!');
                    input.value = '';
                    preview.style.display = 'none';
                    return;
                }

                var reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    fname.textContent = input.files[0].name;
                    preview.style.display = 'block';
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                preview.style.display = 'none';
            }
        }

        // Prevent double submit
        var form = document.getElementById('testiForm');
        if (form) {
            form.addEventListener('submit', function () {
                var btn = document.getElementById('submitBtn');
                btn.disabled = true;
                btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> MENGIRIM...';
            });
        }
    </script>

</body>

</html>