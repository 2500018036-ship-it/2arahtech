<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Details - Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #1a1a1a;
            --secondary-color: #4a5568;
            --light-bg: #f9fafb;
            --white: #ffffff;
            --border: #e5e7eb;
            --text-primary: #111827;
            --text-secondary: #6b7280;
            --sidebar-width: 260px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', 'Roboto', sans-serif;
            background-color: var(--light-bg);
            color: var(--text-primary);
        }

        .main-content {
            margin-left: 0;
            min-height: 100vh;
            width: 100%;
        }


        .topbar {
            background: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 999;
        }

        .content-area {
            padding: 2rem;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 2rem;
            margin-bottom: 1.5rem;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
        }

        .page-header h2 {
            font-size: 1.75rem;
            font-weight: 800;
            color: var(--primary-color);
            margin: 0;
        }

        .content-area {
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }

        .btn-primary {
            background: var(--primary-color);
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }

        .btn-primary:hover {
            background: #2a2a2a;
            transform: translateY(-2px);
        }

        .btn-back {
            background: var(--white);
            border: 1px solid var(--border);
            color: var(--text-primary);
            padding: 0.625rem 1.25rem;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            font-weight: 600;
        }

        .btn-back:hover {
            background: var(--light-bg);
            color: var(--primary-color);
        }

        .image-preview-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
            margin-top: 1rem;
        }

        .image-preview-item {
            position: relative;
            border-radius: 12px;
            overflow: hidden;
            border: 1px solid var(--border);
        }

        .image-preview-item img {
            width: 100%;
            height: 150px;
            object-fit: cover;
        }

        .image-preview-item .btn-delete-image {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background: rgba(239, 68, 68, 0.9);
            border: none;
            color: white;
            border-radius: 50%;
            width: 32px;
            height: 32px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            background: var(--primary-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .main-content {
                margin-left: 0;
            }
        }
    </style>
</head>

<body>
    <!-- Main Content -->
    <main class="main-content">
        <div class="topbar">
            <div class="topbar-left">
                <h5>Project Details: <?= $project->judul ?></h5>
            </div>
            <div class="topbar-right">
                <a href="<?= base_url('admin/projects') ?>" class="btn-back">
                    <i class="fas fa-arrow-left"></i> Back to Projects
                </a>
            </div>
        </div>

        <div class="content-area">
            <div class="page-header">
                <h2><i class="fas fa-info-circle me-2"></i>Manage Project Detail</h2>
            </div>

            <?php if ($this->session->flashdata('project_detail_success')): ?>
                <div class="alert alert-success alert-dismissible fade show">
                    <?= $this->session->flashdata('project_detail_success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if ($this->session->flashdata('project_detail_error')): ?>
                <div class="alert alert-danger alert-dismissible fade show">
                    <?= $this->session->flashdata('project_detail_error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= form_open_multipart('admin/project_details/' . $project->id) ?>
            <input type="hidden" name="action" value="save">

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-file-alt me-2"></i>Deskripsi Lengkap</h5>
                <textarea name="content" id="content" class="form-control"><?= isset($detail->content) ? $detail->content : '' ?></textarea>
            </div>

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-list-check me-2"></i>Fitur Utama</h5>
                <textarea name="fitur" id="fitur" class="form-control"><?= isset($detail->fitur) ? $detail->fitur : '' ?></textarea>
            </div>

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-triangle-exclamation me-2"></i>Tantangan</h5>
                <textarea name="tantangan" id="tantangan" class="form-control"><?= isset($detail->tantangan) ? $detail->tantangan : '' ?></textarea>
            </div>

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-lightbulb me-2"></i>Solusi</h5>
                <textarea name="solusi" id="solusi" class="form-control"><?= isset($detail->solusi) ? $detail->solusi : '' ?></textarea>
            </div>

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-trophy me-2"></i>Hasil & Dampak</h5>
                <textarea name="hasil" id="hasil" class="form-control"><?= isset($detail->hasil) ? $detail->hasil : '' ?></textarea>
            </div>

            <div class="card">
                <h5 class="mb-3"><i class="fas fa-images me-2"></i>Gambar Tambahan</h5>
                <input type="file" name="gambar_tambahan[]" class="form-control" accept="image/*" multiple>
                <small class="text-muted">Pilih beberapa gambar sekaligus (Max 2MB per file)</small>

                <?php if (isset($detail->gambar_tambahan) && $detail->gambar_tambahan): ?>
                    <?php $images = json_decode($detail->gambar_tambahan, true); ?>
                    <?php if (is_array($images) && !empty($images)): ?>
                        <div class="image-preview-container">
                            <?php foreach ($images as $img): ?>
                                <div class="image-preview-item">
                                    <img src="<?= base_url('uploads/project_details/' . $img) ?>" alt="Detail Image">
                                    <button type="button" class="btn-delete-image" onclick="deleteImage('<?= $img ?>', <?= $project->id ?>)">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Simpan Project Detail
            </button>
            <?= form_close() ?>
        </div>
    </main>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-lite.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#content, #fitur, #tantangan, #solusi, #hasil').summernote({
                height: 200,
                toolbar: [
                    ['style', ['bold', 'italic', 'underline']],
                    ['para', ['ul', 'ol', 'paragraph']],
                    ['insert', ['link']],
                    ['view', ['fullscreen', 'codeview']]
                ]
            });
        });

        function deleteImage(imageName, projectId) {
            if (!confirm('Hapus gambar ini?')) return;

            $.ajax({
                url: '<?= base_url('admin/delete_detail_image') ?>',
                method: 'POST',
                data: {
                    image_name: imageName,
                    project_id: projectId
                },
                dataType: 'json',
                success: function(response) {
                    if (response.success) {
                        location.reload();
                    } else {
                        alert('Gagal menghapus gambar: ' + (response.message || 'Unknown error'));
                    }
                },
                error: function() {
                    alert('Terjadi kesalahan saat menghapus gambar');
                }
            });
        }

        (function() {
            const AUTO_CLOSE_MS = 10000;

            function closeAlert(el) {
                if (!el || !el.parentNode) return;
                if (window.bootstrap && window.bootstrap.Alert) {
                    window.bootstrap.Alert.getOrCreateInstance(el).close();
                } else {
                    el.remove();
                }
            }

            function setupAlert(el) {
                if (!el || el.dataset.alertSetup === '1') return;
                el.dataset.alertSetup = '1';

                if (!el.querySelector('[data-bs-dismiss=\"alert\"]')) {
                    el.classList.add('alert-dismissible', 'fade', 'show');
                    if (!el.style.paddingRight) {
                        el.style.paddingRight = '3rem';
                    }
                    const btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'btn-close';
                    btn.setAttribute('data-bs-dismiss', 'alert');
                    btn.setAttribute('aria-label', 'Close');
                    el.appendChild(btn);
                }

                window.setTimeout(function() {
                    if (el && el.parentNode) {
                        closeAlert(el);
                    }
                }, AUTO_CLOSE_MS);
            }

            document.querySelectorAll('.alert').forEach(setupAlert);
        })();
    </script>
</body>

</html>
