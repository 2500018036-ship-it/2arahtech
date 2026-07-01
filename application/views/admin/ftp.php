<?php $this->load->view('admin/templates/admin_header'); ?>

<?php
$format_bytes = function ($bytes) {
    if ($bytes === null) {
        return '-';
    }
    $bytes = (float)$bytes;
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $i = 0;
    while ($bytes >= 1024 && $i < count($units) - 1) {
        $bytes /= 1024;
        $i++;
    }
    return round($bytes, $i === 0 ? 0 : 2) . ' ' . $units[$i];
};

$existing_file_names = [];
if (!empty($items) && is_array($items)) {
    foreach ($items as $it) {
        if (!empty($it['is_dir'])) {
            continue;
        }
        $existing_file_names[] = strtolower((string)($it['name'] ?? ''));
    }
}
?>

<style>
    .content-area {
        position: relative;
    }

    .ftp-toolbar {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        padding: 1rem;
        margin-bottom: 1rem;
        display: grid;
        gap: .8rem;
    }

    .ftp-path {
        display: flex;
        align-items: center;
        gap: .55rem;
        flex-wrap: wrap;
        font-size: .9rem;
    }

    .ftp-path code {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: .2rem .45rem;
        color: #0f172a;
    }

    .ftp-path-form {
        display: inline-flex;
        align-items: center;
        gap: .45rem;
        flex-wrap: wrap;
    }

    .ftp-path-input {
        min-width: min(600px, 70vw);
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: .32rem .55rem;
        font-size: .85rem;
        color: #0f172a;
        background: #fff;
    }

    .ftp-path-input:focus {
        outline: none;
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .12);
    }

    .ftp-actions {
        display: flex;
        gap: .6rem;
        flex-wrap: wrap;
    }

    .ftp-upload-form {
        display: flex;
        gap: .5rem;
        align-items: center;
        flex-wrap: wrap;
        width: 100%;
    }

    .ftp-drag-overlay {
        position: absolute;
        inset: 0;
        z-index: 65;
        display: none;
        align-items: center;
        justify-content: center;
        padding: 1rem;
        border-radius: 12px;
        background: rgba(15, 23, 42, .15);
        backdrop-filter: blur(1px);
    }

    .ftp-drag-overlay.active {
        display: flex;
    }

    .ftp-drag-box {
        width: min(1080px, 96%);
        min-height: 320px;
        border: 3px dashed #93c5fd;
        border-radius: 18px;
        background: rgba(239, 246, 255, .94);
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        padding: 2rem 1.5rem;
        color: #1e3a8a;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .12);
    }

    .ftp-drag-box i {
        font-size: 3.1rem;
        margin-bottom: .65rem;
        color: #2563eb;
    }

    .ftp-drag-box h4 {
        margin: 0;
        font-size: 1.5rem;
        font-weight: 800;
    }

    .ftp-drag-box p {
        margin: .4rem 0 0;
        color: #475569;
        font-size: .95rem;
    }

    .ftp-table-wrap {
        background: #fff;
        border: 1px solid var(--border);
        border-radius: 14px;
        overflow: hidden;
    }

    .ftp-table {
        width: 100%;
        border-collapse: collapse;
        font-size: .875rem;
    }

    .ftp-table-wrap,
    .ftp-table-wrap .ftp-item-row,
    .ftp-table-wrap .ftp-item-row td,
    .ftp-table-wrap .ftp-item-row strong,
    .ftp-table-wrap .ftp-row-actions,
    .ftp-table-wrap .ftp-row-actions .btn-mini,
    .ftp-table-wrap .tag-type {
        -webkit-user-select: none;
        user-select: none;
    }

    .ftp-table th,
    .ftp-table td {
        border-bottom: 1px solid #f1f5f9;
        padding: .72rem .8rem;
        vertical-align: middle;
    }

    .ftp-table th {
        background: #f8fafc;
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .06em;
        color: #64748b;
        font-weight: 700;
    }

    .ftp-item-row {
        cursor: pointer;
        transition: background .14s ease;
    }

    .ftp-item-row:hover {
        background: #f8fafc;
    }

    .ftp-item-row.is-selected {
        background: #eaf2ff;
    }

    .ftp-row-actions {
        display: flex;
        gap: .45rem;
        flex-wrap: wrap;
    }

    .btn-mini {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        background: #fff;
        color: #334155;
        font-size: .78rem;
        font-weight: 600;
        padding: .28rem .52rem;
        text-decoration: none;
    }

    .btn-mini:hover {
        border-color: #93c5fd;
        color: #1d4ed8;
    }

    .tag-type {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-size: .76rem;
        font-weight: 700;
        border-radius: 999px;
        padding: .18rem .5rem;
    }

    .tag-dir {
        background: #eff6ff;
        color: #1d4ed8;
    }

    .tag-file {
        background: #f8fafc;
        color: #475569;
    }

    .editor-modal .modal-dialog {
        max-width: min(1000px, 96vw);
    }

    .editor-modal textarea {
        width: 100%;
        min-height: 56vh;
        border: 1px solid #cbd5e1;
        border-radius: 10px;
        padding: .75rem .85rem;
        font-size: .9rem;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;
        line-height: 1.55;
        resize: vertical;
    }

    .editor-meta {
        font-size: .8rem;
        color: #64748b;
        margin-top: .45rem;
    }

    @media (max-width: 768px) {
        .ftp-table-wrap {
            overflow-x: auto;
        }

        .ftp-table {
            min-width: 860px;
        }
    }
</style>

<?php if (!empty($ftp_notice_message)): ?>
    <div class="alert alert-<?= ($ftp_notice_type ?? 'success') === 'error' ? 'danger' : 'success' ?>">
        <?= htmlspecialchars($ftp_notice_message) ?>
    </div>
<?php endif; ?>

<div class="ftp-toolbar">
    <div class="ftp-path">
        <strong><i class="fas fa-folder-tree me-1"></i>Current Path:</strong>
        <form method="get" action="/admin/ftp" class="ftp-path-form">
            <input
                type="text"
                name="path"
                class="ftp-path-input"
                value="<?= htmlspecialchars($current_path, ENT_QUOTES) ?>"
                spellcheck="false"
                autocomplete="off">
            <button type="submit" class="btn-mini"><i class="fas fa-arrow-right me-1"></i>Go</button>
        </form>
        <?php if (!empty($parent_path)): ?>
            <a class="btn-mini" href="/admin/ftp?path=<?= rawurlencode($parent_path) ?>"><i class="fas fa-arrow-up me-1"></i>Naik ke Parent</a>
        <?php endif; ?>
    </div>

    <div class="ftp-actions">
        <form method="post" action="/admin/ftp_action" enctype="multipart/form-data" class="ftp-upload-form" id="ftpUploadForm">
            <input type="hidden" name="action" value="upload">
            <input type="hidden" name="current_path" value="<?= htmlspecialchars($current_path) ?>">
            <input type="hidden" name="replace_existing" value="1">
            <input type="file" name="upload_file[]" id="ftpUploadInput" multiple required>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-upload me-1"></i>Upload</button>
        </form>
    </div>
</div>

<div class="ftp-drag-overlay" id="ftpDragOverlay" aria-hidden="true">
    <div class="ftp-drag-box">
        <div>
            <i class="fas fa-cloud-arrow-down" aria-hidden="true"></i>
            <h4>Drop file untuk upload</h4>
            <p>Lepaskan file di area ini untuk langsung upload.</p>
        </div>
    </div>
</div>

<div class="ftp-table-wrap">
    <table class="ftp-table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Ukuran</th>
                <th>Modified</th>
                <th>Perm</th>
                <th style="width:340px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($items)): ?>
                <tr>
                    <td colspan="6" class="text-center text-muted">Folder kosong atau tidak bisa dibaca.</td>
                </tr>
            <?php else: ?>
                <?php foreach ($items as $item): ?>
                    <?php $row_open_url = $item['is_dir'] ? '/admin/ftp?path=' . rawurlencode($item['path']) : ''; ?>
                    <tr
                        class="ftp-item-row"
                        data-item-name="<?= htmlspecialchars($item['name'], ENT_QUOTES) ?>"
                        data-item-type="<?= $item['is_dir'] ? 'dir' : 'file' ?>"
                        data-open-url="<?= htmlspecialchars($row_open_url, ENT_QUOTES) ?>"
                        data-file-path="<?= !$item['is_dir'] ? htmlspecialchars($item['path'], ENT_QUOTES) : '' ?>">
                        <td>
                            <strong><?= htmlspecialchars($item['name']) ?></strong>
                        </td>
                        <td>
                            <?php if ($item['is_dir']): ?>
                                <span class="tag-type tag-dir"><i class="fas fa-folder"></i>Folder</span>
                            <?php else: ?>
                                <span class="tag-type tag-file"><i class="fas fa-file"></i>File</span>
                            <?php endif; ?>
                        </td>
                        <td><?= $format_bytes($item['size']) ?></td>
                        <td><?= $item['modified'] ? date('Y-m-d H:i:s', $item['modified']) : '-' ?></td>
                        <td><?= htmlspecialchars($item['perms'] ?? '-') ?></td>
                        <td>
                            <div class="ftp-row-actions">
                                <?php if (!$item['is_dir']): ?>
                                    <a
                                        class="btn-mini download-btn"
                                        href="/admin/ftp_download?file=<?= rawurlencode($item['path']) ?>"
                                        data-file-name="<?= htmlspecialchars($item['name'], ENT_QUOTES) ?>">
                                        <i class="fas fa-download me-1"></i>Download
                                    </a>
                                <?php endif; ?>

                                <button
                                    type="button"
                                    class="btn-mini"
                                    onclick="renameItem('<?= htmlspecialchars($item['name'], ENT_QUOTES) ?>')">
                                    <i class="fas fa-i-cursor me-1"></i>Rename
                                </button>

                                <form method="post" action="/admin/ftp_action" style="display:inline-block;" class="delete-item-form">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="current_path" value="<?= htmlspecialchars($current_path, ENT_QUOTES) ?>">
                                    <input type="hidden" name="target_name" value="<?= htmlspecialchars($item['name'], ENT_QUOTES) ?>">
                                    <button type="submit" class="btn-mini" style="border-color:#fecaca;color:#b91c1c;">
                                        <i class="fas fa-trash me-1"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<form id="renameForm" method="post" action="/admin/ftp_action" style="display:none;">
    <input type="hidden" name="action" value="rename">
    <input type="hidden" name="current_path" value="<?= htmlspecialchars($current_path, ENT_QUOTES) ?>">
    <input type="hidden" name="old_name" id="renameOldName" value="">
    <input type="hidden" name="new_name" id="renameNewName" value="">
</form>

<form id="bulkDeleteForm" method="post" action="/admin/ftp_action" style="display:none;">
    <input type="hidden" name="action" value="delete_selected">
    <input type="hidden" name="current_path" value="<?= htmlspecialchars($current_path, ENT_QUOTES) ?>">
    <div id="bulkDeleteTargets"></div>
</form>

<div class="modal fade editor-modal" id="fileEditorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-file-code me-2"></i>Text Editor FTP</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div id="editorLoading" class="text-muted">Membaca file...</div>
                <div id="editorError" class="alert alert-danger d-none"></div>
                <input type="hidden" id="editorFilePath" value="">
                <div id="editorWrap" class="d-none">
                    <div><strong id="editorFileName">-</strong></div>
                    <div class="editor-meta" id="editorMeta"></div>
                    <textarea id="editorContent" spellcheck="false"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="saveEditorBtn"><i class="fas fa-save me-1"></i>Save</button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        function initFtpPage() {
            try {
                const url = new URL(window.location.href);
                if (url.searchParams.has('notice') || url.searchParams.has('notice_type')) {
                    url.searchParams.delete('notice');
                    url.searchParams.delete('notice_type');
                    const query = url.searchParams.toString();
                    const next = url.pathname + (query ? ('?' + query) : '');
                    window.history.replaceState({}, document.title, next);
                }
            } catch (e) {}

            const uploadInput = document.getElementById('ftpUploadInput');
            const uploadForm = document.getElementById('ftpUploadForm');
            const dragOverlay = document.getElementById('ftpDragOverlay');
            const contentArea = document.querySelector('.content-area');
            const modalEl = document.getElementById('fileEditorModal');
            const editorLoading = document.getElementById('editorLoading');
            const editorError = document.getElementById('editorError');
            const editorWrap = document.getElementById('editorWrap');
            const editorFilePath = document.getElementById('editorFilePath');
            const editorFileName = document.getElementById('editorFileName');
            const editorMeta = document.getElementById('editorMeta');
            const editorContent = document.getElementById('editorContent');
            const saveEditorBtn = document.getElementById('saveEditorBtn');

            if (!modalEl || !editorLoading || !editorError || !editorWrap || !editorFilePath || !editorFileName || !editorMeta || !editorContent || !saveEditorBtn) {
                return;
            }

            const editorModal = (window.bootstrap && window.bootstrap.Modal) ? new window.bootstrap.Modal(modalEl) : null;
            const ftpTableBody = document.querySelector('.ftp-table tbody');
            const bulkDeleteForm = document.getElementById('bulkDeleteForm');
            const bulkDeleteTargets = document.getElementById('bulkDeleteTargets');
            const currentPath = <?= json_encode((string)$current_path) ?>;
            let editorMetaBase = '';
            const existingFileNames = new Set(<?= json_encode(array_values(array_unique($existing_file_names))) ?>);
            let skipNextSubmitConfirm = false;
            let dragDepth = 0;
            const selectedRows = new Set();

            function selectRow(row) {
                if (!row) return;
                selectedRows.add(row);
                row.classList.add('is-selected');
            }

            function deselectRow(row) {
                if (!row) return;
                selectedRows.delete(row);
                row.classList.remove('is-selected');
            }

            function clearSelectedRows() {
                Array.from(selectedRows).forEach(function(row) {
                    row.classList.remove('is-selected');
                });
                selectedRows.clear();
            }

            function clearTextSelection() {
                if (!window.getSelection) return;
                const selection = window.getSelection();
                if (selection && selection.rangeCount > 0) {
                    selection.removeAllRanges();
                }
            }

            function getSelectedRows() {
                return Array.from(selectedRows).filter(function(row) {
                    return row && row.isConnected;
                });
            }

            function getSelectedNames() {
                return getSelectedRows().map(function(row) {
                    return row.getAttribute('data-item-name') || '';
                }).filter(function(name) {
                    return name !== '';
                });
            }

            function buildBulkDownloadUrl(names) {
                const params = new URLSearchParams();
                params.set('path', currentPath);
                names.forEach(function(name) {
                    params.append('selected[]', name);
                });
                return '/admin/ftp_download_selected?' + params.toString();
            }

            function submitBulkDelete(names) {
                if (!bulkDeleteForm || !bulkDeleteTargets) return;
                bulkDeleteTargets.innerHTML = '';
                names.forEach(function(name) {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'target_names[]';
                    input.value = name;
                    bulkDeleteTargets.appendChild(input);
                });
                bulkDeleteForm.submit();
            }

            function fileListToArray(list) {
                if (!list || typeof list.length !== 'number') return [];
                return Array.prototype.slice.call(list);
            }

            function findReplaceConflicts(files) {
                return fileListToArray(files).filter(function(file) {
                    return existingFileNames.has(String(file.name || '').toLowerCase());
                }).map(function(file) {
                    return file.name;
                });
            }

            function confirmReplaceIfNeeded(files) {
                const conflicts = findReplaceConflicts(files);
                if (!conflicts.length) return true;

                if (conflicts.length === 1) {
                    return window.confirm('Apakah kamu yakin ingin mereplace file "' + conflicts[0] + '"?');
                }

                const preview = conflicts.slice(0, 8).map(function(name) {
                    return '- ' + name;
                }).join('\n');
                const more = conflicts.length > 8 ? '\n... dan ' + (conflicts.length - 8) + ' file lainnya' : '';
                return window.confirm(
                    'Ada ' + conflicts.length + ' file yang akan direplace:\n' + preview + more + '\n\nLanjutkan replace?'
                );
            }

            function assignFilesToInput(list) {
                if (!uploadInput) return;
                if (!window.DataTransfer) return;
                const items = fileListToArray(list);
                const dt = new DataTransfer();
                items.forEach(function(file) {
                    dt.items.add(file);
                });
                uploadInput.files = dt.files;
            }

            if (uploadForm && uploadInput) {
                uploadForm.addEventListener('submit', function(e) {
                    if (skipNextSubmitConfirm) {
                        skipNextSubmitConfirm = false;
                        return;
                    }
                    if (!confirmReplaceIfNeeded(uploadInput.files)) {
                        e.preventDefault();
                    }
                });
            }

            function isFileDrag(e) {
                const types = e && e.dataTransfer && e.dataTransfer.types;
                if (!types) return false;
                return Array.prototype.indexOf.call(types, 'Files') !== -1;
            }

            function showDragOverlay() {
                if (!dragOverlay) return;
                dragOverlay.classList.add('active');
                dragOverlay.setAttribute('aria-hidden', 'false');
            }

            function hideDragOverlay() {
                if (!dragOverlay) return;
                dragOverlay.classList.remove('active');
                dragOverlay.setAttribute('aria-hidden', 'true');
            }

            function isInsideContentArea(target) {
                if (!contentArea || !target || !target.closest) return false;
                return !!target.closest('.content-area');
            }

            if (uploadInput && uploadForm && dragOverlay && contentArea) {
                document.addEventListener('dragenter', function(e) {
                    if (!isFileDrag(e)) return;
                    dragDepth++;
                    if (isInsideContentArea(e.target)) {
                        showDragOverlay();
                    }
                    e.preventDefault();
                });

                document.addEventListener('dragover', function(e) {
                    if (!isFileDrag(e)) return;
                    if (isInsideContentArea(e.target)) {
                        showDragOverlay();
                    } else {
                        hideDragOverlay();
                    }
                    e.preventDefault();
                });

                document.addEventListener('dragleave', function(e) {
                    if (!isFileDrag(e)) return;
                    dragDepth = Math.max(0, dragDepth - 1);
                    if (dragDepth === 0) {
                        hideDragOverlay();
                    }
                });

                document.addEventListener('drop', function(e) {
                    if (!isFileDrag(e)) return;
                    const files = e.dataTransfer ? e.dataTransfer.files : null;
                    const droppedInside = isInsideContentArea(e.target) || (e.target === dragOverlay);
                    dragDepth = 0;
                    hideDragOverlay();
                    e.preventDefault();

                    if (!droppedInside || !files || !files.length) {
                        return;
                    }

                    assignFilesToInput(files);
                    const selected = fileListToArray(uploadInput.files);
                    if (!selected.length) {
                        return;
                    }

                    if (!confirmReplaceIfNeeded(selected)) {
                        return;
                    }

                    skipNextSubmitConfirm = true;
                    if (typeof uploadForm.requestSubmit === 'function') {
                        uploadForm.requestSubmit();
                    } else {
                        uploadForm.submit();
                    }
                });
            }

            if (ftpTableBody) {
                ftpTableBody.addEventListener('click', function(e) {
                    const row = e.target.closest('.ftp-item-row');
                    if (!row) return;
                    if (e.target.closest('.ftp-row-actions')) return;
                    if (e.shiftKey) {
                        selectRow(row);
                        clearTextSelection();
                        return;
                    }
                    if (e.ctrlKey || e.metaKey) {
                        if (selectedRows.has(row)) {
                            deselectRow(row);
                        } else {
                            selectRow(row);
                        }
                        clearTextSelection();
                        return;
                    }
                    clearSelectedRows();
                    selectRow(row);
                    clearTextSelection();
                });

                ftpTableBody.addEventListener('dblclick', function(e) {
                    const row = e.target.closest('.ftp-item-row');
                    if (!row) return;
                    if (e.target.closest('.ftp-row-actions')) return;
                    selectRow(row);

                    const itemType = row.getAttribute('data-item-type');
                    const openUrl = row.getAttribute('data-open-url') || '';
                    const filePath = row.getAttribute('data-file-path') || '';

                    if (itemType === 'dir' && openUrl) {
                        clearTextSelection();
                        window.location.href = openUrl;
                        return;
                    }

                    if (itemType === 'file' && filePath) {
                        clearTextSelection();
                        window.openEditor(filePath);
                    }
                });
            }

            document.addEventListener('click', function(e) {
                if (e.target.closest('.ftp-item-row')) return;
                clearSelectedRows();
            });

            document.addEventListener('keydown', function(e) {
                const isSelectAll = (e.key === 'a' || e.key === 'A') && (e.ctrlKey || e.metaKey);
                if (!isSelectAll) return;

                const target = e.target;
                if (target && (target.tagName === 'INPUT' || target.tagName === 'TEXTAREA' || target.isContentEditable)) {
                    return;
                }

                const rows = ftpTableBody ? ftpTableBody.querySelectorAll('.ftp-item-row') : [];
                if (!rows.length) return;

                e.preventDefault();
                clearSelectedRows();
                rows.forEach(function(row) {
                    selectRow(row);
                });
            });

            document.addEventListener('click', function(e) {
                const downloadBtn = e.target.closest('.download-btn');
                if (!downloadBtn) return;

                const selected = getSelectedRows();
                if (selected.length <= 1) {
                    return;
                }

                e.preventDefault();
                const names = getSelectedNames();
                if (!names.length) return;
                window.location.href = buildBulkDownloadUrl(names);
            });

            document.addEventListener('submit', function(e) {
                const deleteForm = e.target.closest('.delete-item-form');
                if (!deleteForm) return;

                const selected = getSelectedRows();
                if (selected.length > 1) {
                    e.preventDefault();
                    const names = getSelectedNames();
                    if (!names.length) return;
                    if (!window.confirm('Yakin menghapus ' + names.length + ' item terpilih?')) {
                        return;
                    }
                    submitBulkDelete(names);
                    return;
                }

                const nameInput = deleteForm.querySelector('input[name=\"target_name\"]');
                const targetName = nameInput ? String(nameInput.value || '') : 'item ini';
                if (!window.confirm('Yakin hapus \"' + targetName + '\"?')) {
                    e.preventDefault();
                }
            });

            function setEditorState(state, message) {
                if (state === 'loading') {
                    editorLoading.classList.remove('d-none');
                    editorWrap.classList.add('d-none');
                    editorError.classList.add('d-none');
                    editorError.textContent = '';
                    editorLoading.textContent = message || 'Membaca file...';
                    saveEditorBtn.disabled = true;
                } else if (state === 'error') {
                    editorLoading.classList.add('d-none');
                    editorWrap.classList.add('d-none');
                    editorError.classList.remove('d-none');
                    editorError.textContent = message || 'Terjadi kesalahan';
                    saveEditorBtn.disabled = true;
                } else {
                    editorLoading.classList.add('d-none');
                    editorError.classList.add('d-none');
                    editorError.textContent = '';
                    editorWrap.classList.remove('d-none');
                    saveEditorBtn.disabled = false;
                }
            }

            function renderEditorMeta(saved) {
                if (!editorMetaBase) {
                    editorMeta.textContent = '';
                    return;
                }
                editorMeta.textContent = saved ? (editorMetaBase + ' • tersimpan') : editorMetaBase;
            }

            window.openEditor = async function(filePath) {
                if (editorModal) {
                    editorModal.show();
                } else {
                    modalEl.style.display = 'block';
                    modalEl.classList.add('show');
                }

                setEditorState('loading', 'Membaca file...');
                editorFilePath.value = filePath;
                editorContent.value = '';

                try {
                    const response = await fetch('/admin/ftp_file_read?file=' + encodeURIComponent(filePath), {
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        let data = {};
                        try {
                            data = await response.json();
                        } catch (e) {}
                        window.location.href = (data && data.redirect_url) ? data.redirect_url : 'https://2arah.web.id/admin';
                        return;
                    }

                    const data = await response.json();
                    if (!response.ok || data.status !== 'ok') {
                        setEditorState('error', data.message || 'Gagal membuka file.');
                        return;
                    }

                    editorFileName.textContent = data.filename || filePath;
                    editorMetaBase = (data.path || filePath) + (data.writable ? ' • writable' : ' • read-only');
                    renderEditorMeta(false);
                    editorContent.value = data.content || '';
                    editorContent.readOnly = !data.writable;
                    saveEditorBtn.disabled = !data.writable;
                    setEditorState('ready');
                } catch (error) {
                    setEditorState('error', error.message || 'Gagal membuka file.');
                }
            };

            saveEditorBtn.addEventListener('click', async function() {
                const filePath = editorFilePath.value;
                if (!filePath) return;

                saveEditorBtn.disabled = true;
                saveEditorBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...';

                try {
                    const formData = new FormData();
                    formData.append('file_path', filePath);
                    formData.append('content', editorContent.value);

                    const response = await fetch('/admin/ftp_file_save', {
                        method: 'POST',
                        body: formData,
                        credentials: 'same-origin'
                    });

                    if (response.status === 401) {
                        let data = {};
                        try {
                            data = await response.json();
                        } catch (e) {}
                        window.location.href = (data && data.redirect_url) ? data.redirect_url : 'https://2arah.web.id/admin';
                        return;
                    }

                    const data = await response.json();
                    if (!response.ok || data.status !== 'ok') {
                        setEditorState('error', data.message || 'Gagal menyimpan file.');
                        return;
                    }

                    setEditorState('ready');
                    renderEditorMeta(true);
                } catch (error) {
                    setEditorState('error', error.message || 'Gagal menyimpan file.');
                } finally {
                    if (!editorContent.readOnly) {
                        saveEditorBtn.disabled = false;
                    }
                    saveEditorBtn.innerHTML = '<i class="fas fa-save me-1"></i>Save';
                }
            });
        }

        window.renameItem = function(oldName) {
            var newName = prompt('Rename item:', oldName);
            if (newName === null) return;
            newName = (newName || '').trim();
            if (!newName) return;

            document.getElementById('renameOldName').value = oldName;
            document.getElementById('renameNewName').value = newName;
            document.getElementById('renameForm').submit();
        };

        if (document.readyState === 'complete') {
            initFtpPage();
        } else {
            window.addEventListener('load', initFtpPage);
        }
    })();
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>
