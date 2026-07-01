<?php $this->load->view('admin/templates/admin_header'); ?>

<style>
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
        letter-spacing: -.02em;
        margin: 0;
    }

    .team-cards {
        display: flex;
        flex-direction: column;
        gap: 1.25rem;
    }

    .team-card-admin {
        background: var(--white);
        border: 1px solid var(--border);
        border-radius: 16px;
        padding: 1.5rem 2rem;
        display: flex;
        align-items: flex-start;
        gap: 1.5rem;
        transition: all .3s;
    }

    .team-card-admin:hover {
        box-shadow: 0 8px 24px rgba(0, 0, 0, .07);
    }

    .tc-foto {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid var(--border);
        flex-shrink: 0;
    }

    .tc-placeholder {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: var(--light-bg);
        border: 3px solid var(--border);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-secondary);
        flex-shrink: 0;
    }

    .tc-body {
        flex: 1;
        min-width: 0;
    }

    .tc-nama {
        font-size: 1.0625rem;
        font-weight: 800;
        color: var(--primary-color);
    }

    .tc-role {
        font-size: .875rem;
        font-weight: 600;
        color: #2563eb;
        margin-bottom: .5rem;
    }

    .tc-stats {
        display: flex;
        gap: 1.25rem;
        margin-bottom: .625rem;
    }

    .tc-stat {
        font-size: .8125rem;
        color: var(--text-secondary);
    }

    .tc-stat strong {
        color: var(--text-primary);
    }

    .tc-desc {
        font-size: .875rem;
        color: var(--text-secondary);
        margin-bottom: .5rem;
        line-height: 1.6;
    }

    .tc-statement {
        font-size: .8125rem;
        font-style: italic;
        color: var(--text-secondary);
        background: var(--light-bg);
        border-left: 3px solid #2563eb;
        padding: .5rem .875rem;
        border-radius: 0 8px 8px 0;
        margin-bottom: .5rem;
    }

    .tc-skills {
        display: flex;
        flex-wrap: wrap;
        gap: .375rem;
        margin-bottom: .625rem;
    }

    .tc-skill-pill {
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        color: #1e40af;
        border-radius: 50px;
        padding: .1875rem .625rem;
        font-size: .75rem;
        font-weight: 600;
    }

    .tc-badge {
        display: inline-block;
        font-size: .75rem;
        padding: .2rem .625rem;
        border-radius: 50px;
        font-weight: 600;
    }

    .badge-active {
        background: #dcfce7;
        color: #166534;
    }

    .badge-inactive {
        background: #fee2e2;
        color: #991b1b;
    }

    .tc-actions {
        display: flex;
        gap: .5rem;
        flex-shrink: 0;
        flex-direction: column;
    }

    .btn-warning {
        background: #fbbf24;
        border-color: #fbbf24;
        color: #78350f;
    }

    .btn-warning:hover {
        background: #f59e0b;
    }

    .btn-danger {
        background: #ef4444;
        border-color: #ef4444;
        color: #fff;
    }

    .btn-danger:hover {
        background: #dc2626;
    }

    .form-hint {
        font-size: .8125rem;
        color: var(--text-secondary);
        margin-top: .25rem;
    }

    .modal-lg {
        max-width: 700px;
    }
    .team-global-toast {
        position: fixed;
        top: 84px;
        right: 16px;
        z-index: 1080;
        width: min(520px, calc(100vw - 32px));
        background: #ffffff;
        border: 1px solid #d1fae5;
        border-left: 6px solid #16a34a;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, .14);
        padding: 16px 18px;
        display: none;
    }

    .team-global-toast.is-visible {
        display: block;
    }

    .team-global-toast .title {
        margin: 0;
        font-size: 1.0625rem;
        font-weight: 700;
        color: #111827;
    }

    .team-global-toast .meta {
        margin: .25rem 0 0;
        font-size: .95rem;
        color: #6b7280;
    }

    .team-global-toast .btn-close {
        position: absolute;
        right: .75rem;
        top: .75rem;
    }

    @media (max-width: 768px) {
        .team-global-toast {
            top: 70px;
            right: 10px;
            left: 10px;
            width: auto;
        }
    }
</style>

<?php
$flash_notice_id = (string) $this->session->flashdata('team_update_notice_id');
$team_notice = (isset($team_update_notice) && is_array($team_update_notice)) ? $team_update_notice : null;
$team_notice_id = $team_notice && isset($team_notice['id']) ? (string) $team_notice['id'] : '';
$team_notice_msg = $team_notice && isset($team_notice['message']) ? (string) $team_notice['message'] : '';
$team_notice_actor = $team_notice && isset($team_notice['actor']) ? (string) $team_notice['actor'] : 'admin';
?>

<div class="content-area">
    <div class="page-header">
        <h2><i class="fas fa-users me-2"></i>Manage Tim</h2>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fas fa-plus me-2"></i>Tambah Anggota Tim
        </button>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" data-team-flash-id="<?= htmlspecialchars($flash_notice_id, ENT_QUOTES, 'UTF-8') ?>">
            <?= $this->session->flashdata('success') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $this->session->flashdata('error') ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (!empty($team_notice_id) && !empty($team_notice_msg)): ?>
        <div id="teamGlobalNotice" class="team-global-toast" data-notice-id="<?= htmlspecialchars($team_notice_id, ENT_QUOTES, 'UTF-8') ?>">
            <button type="button" class="btn-close" id="teamGlobalNoticeClose" aria-label="Close"></button>
            <p class="title"><?= htmlspecialchars($team_notice_msg, ENT_QUOTES, 'UTF-8') ?></p>
            <p class="meta">Aksi oleh: <strong><?= htmlspecialchars($team_notice_actor, ENT_QUOTES, 'UTF-8') ?></strong></p>
        </div>
    <?php endif; ?>

    <?php if (empty($members)): ?>
        <div class="card">
            <div class="card-body text-center py-5">
                <i class="fas fa-users fa-4x mb-3" style="opacity:.2;"></i>
                <p class="text-muted">Belum ada anggota tim. Tambahkan sekarang!</p>
            </div>
        </div>
    <?php else: ?>
        <div class="team-cards">
            <?php foreach ($members as $m): ?>
                <div class="team-card-admin">
                    <?php if ($m->foto): ?>
                        <img src="<?= base_url('uploads/team/' . $m->foto) ?>" class="tc-foto" alt="">
                    <?php else: ?>
                        <div class="tc-placeholder"><?= strtoupper(substr($m->nama, 0, 1)) ?></div>
                    <?php endif; ?>

                    <div class="tc-body">
                        <div class="tc-nama"><?= htmlspecialchars($m->nama) ?></div>
                        <div class="tc-role"><?= htmlspecialchars($m->role) ?></div>
                        <div class="tc-stats">
                            <?php if ($m->tahun_mulai): ?>
                                <div class="tc-stat">
                                    <strong><?= date('Y') - $m->tahun_mulai ?>+</strong> Tahun Pengalaman
                                </div>
                            <?php endif; ?>
                            <?php if ($m->total_project): ?>
                                <div class="tc-stat">
                                    <strong><?= $m->total_project ?>+</strong> Project Selesai
                                </div>
                            <?php endif; ?>
                        </div>
                        <?php if ($m->deskripsi): ?>
                            <div class="tc-desc"><?= htmlspecialchars($m->deskripsi) ?></div>
                        <?php endif; ?>
                        <?php if ($m->statement): ?>
                            <div class="tc-statement">"<?= htmlspecialchars($m->statement) ?>"</div>
                        <?php endif; ?>
                        <?php if (!empty($m->skills_array)): ?>
                            <div class="tc-skills">
                                <?php foreach ($m->skills_array as $sk): ?>
                                    <span class="tc-skill-pill"><?= htmlspecialchars($sk) ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <span class="tc-badge <?= $m->is_active ? 'badge-active' : 'badge-inactive' ?>">
                            <?= $m->is_active ? 'Aktif' : 'Nonaktif' ?>
                        </span>
                    </div>

                    <div class="tc-actions">
                        <button class="btn btn-sm btn-warning"
                            onclick="editMember(<?= htmlspecialchars(json_encode($m), ENT_QUOTES) ?>)">
                            <i class="fas fa-edit me-1"></i>Edit
                        </button>
                        <a href="<?= base_url('admin/team/delete/' . $m->id) ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Hapus anggota ini? Quote terkait juga akan terhapus.')">
                            <i class="fas fa-trash me-1"></i>Hapus
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<!-- ── ADD MODAL ── -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-plus me-2"></i>Tambah Anggota Tim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/team') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="add">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="nama" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role / Posisi *</label>
                        <input type="text" class="form-control" name="role"
                            placeholder="e.g. Lead Developer, UI/UX Designer" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi / Bio Singkat</label>
                    <textarea class="form-control" name="deskripsi" rows="2"
                        placeholder="Deskripsi singkat tentang keahlian dan latar belakang..."></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statement / Quote Pribadi</label>
                    <textarea class="form-control" name="statement" rows="2"
                        placeholder="Ungkapan atau filosofi kerja dari anggota tim..."></textarea>
                    <div class="form-hint">Akan tampil sebagai kutipan di profil anggota tim</div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Mulai Berkarir</label>
                        <input type="number" class="form-control" name="tahun_mulai"
                            placeholder="<?= date('Y') - 3 ?>" min="2000" max="<?= date('Y') ?>">
                        <div class="form-hint">Untuk hitung pengalaman otomatis</div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Project Selesai</label>
                        <input type="number" class="form-control" name="total_project"
                            placeholder="50" min="0">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" value="0">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teknologi / Skill yang Dikuasai</label>
                    <div id="add_skills_tags" class="skills-input-wrap" style="display:flex;flex-wrap:wrap;gap:.375rem;padding:.625rem;border:1px solid var(--border);border-radius:10px;min-height:50px;cursor:text;" onclick="document.getElementById('add_skill_inp').focus()">
                    </div>
                    <div style="display:flex;gap:.5rem;margin-top:.5rem;">
                        <input type="text" id="add_skill_inp" class="form-control"
                            placeholder="Ketik skill lalu tekan Enter (e.g. PHP, Laravel, MySQL)">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addSkillTag('add')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <input type="hidden" name="skills_json" id="add_skills_json">
                    <div class="form-hint">Tekan Enter atau klik + untuk menambah skill. Klik × pada pill untuk menghapus.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Foto (Opsional)</label>
                    <input type="file" class="form-control" name="foto" accept="image/*">
                    <div class="form-hint">JPG, PNG, WEBP. Max: 2MB. Rekomendasi: foto persegi (1:1)</div>
                </div>

                <hr>
                <div class="mb-2">
                    <h6 class="fw-bold" style="color:#2563eb;">
                        <i class="fas fa-key me-1"></i> Akun Login Anggota
                    </h6>
                    <p class="form-hint mb-2">Buat akun login untuk anggota ini. Username dan password akan digunakan untuk masuk ke sistem.</p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" required
                            placeholder="e.g. azril.achdi" autocomplete="off">
                        <div class="form-hint">Username harus unik, tidak boleh menggunakan spasi.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email"
                            placeholder="email@domain.com" autocomplete="off">
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" id="add_password" required
                                placeholder="Min. 6 karakter" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="togglePassword('add_password', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password_confirm" id="add_password_confirm" required
                                placeholder="Ulangi password" autocomplete="new-password">
                            <button class="btn btn-outline-secondary" type="button"
                                onclick="togglePassword('add_password_confirm', this)">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" onclick="return validateAddForm() && prepareSkillsJson('add')" id="btnAddSubmit">
                    <i class="fas fa-save me-2"></i>Simpan
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<!-- ── EDIT MODAL ── -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"><i class="fas fa-user-edit me-2"></i>Edit Anggota Tim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <?= form_open_multipart('admin/team') ?>
            <div class="modal-body">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id" id="edit_id">

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Nama Lengkap *</label>
                        <input type="text" class="form-control" name="nama" id="edit_nama" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Role / Posisi *</label>
                        <input type="text" class="form-control" name="role" id="edit_role" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi / Bio Singkat</label>
                    <textarea class="form-control" name="deskripsi" id="edit_deskripsi" rows="2"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label">Statement / Quote Pribadi</label>
                    <textarea class="form-control" name="statement" id="edit_statement" rows="2"></textarea>
                    <div class="form-hint">Akan tampil sebagai kutipan di profil anggota tim</div>
                </div>

                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tahun Mulai Berkarir</label>
                        <input type="number" class="form-control" name="tahun_mulai" id="edit_tahun_mulai"
                            min="2000" max="<?= date('Y') ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Total Project Selesai</label>
                        <input type="number" class="form-control" name="total_project" id="edit_total_project">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Urutan</label>
                        <input type="number" class="form-control" name="urutan" id="edit_urutan">
                    </div>
                    <div class="col-md-2 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="is_active" id="edit_is_active">
                            <option value="1">Aktif</option>
                            <option value="0">Nonaktif</option>
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Teknologi / Skill yang Dikuasai</label>
                    <div id="edit_skills_tags" class="skills-input-wrap" style="display:flex;flex-wrap:wrap;gap:.375rem;padding:.625rem;border:1px solid var(--border);border-radius:10px;min-height:50px;cursor:text;" onclick="document.getElementById('edit_skill_inp').focus()">
                    </div>
                    <div style="display:flex;gap:.5rem;margin-top:.5rem;">
                        <input type="text" id="edit_skill_inp" class="form-control"
                            placeholder="Ketik skill lalu tekan Enter">
                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="addSkillTag('edit')">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <input type="hidden" name="skills_json" id="edit_skills_json">
                    <div class="form-hint">Tekan Enter atau klik + untuk menambah skill.</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ganti Foto (Opsional)</label>
                    <input type="file" class="form-control" name="foto" accept="image/*">
                    <div id="edit_foto_preview" class="mt-2"></div>
                </div>

                <hr>
                <div class="mb-2">
                    <h6 class="fw-bold" style="color:#2563eb;">
                        <i class="fas fa-key me-1"></i> Akun Login
                    </h6>
                    <p class="form-hint mb-2">Ubah username atau email login anggota ini. Password tidak dapat diubah di sini.</p>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="username" id="edit_username" required
                            placeholder="Username login" autocomplete="off">
                        <div class="form-hint">Tidak boleh mengandung spasi.</div>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="edit_email"
                            placeholder="email@domain.com" autocomplete="off">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-warning" onclick="return validateEditForm() && prepareSkillsJson('edit')">
                    <i class="fas fa-save me-2"></i>Update
                </button>
            </div>
            <?= form_close() ?>
        </div>
    </div>
</div>

<style>
    .skill-pill-tag {
        display: inline-flex;
        align-items: center;
        gap: .375rem;
        background: #eff6ff;
        border: 1px solid #93c5fd;
        color: #1e40af;
        border-radius: 50px;
        padding: .25rem .75rem;
        font-size: .8125rem;
        font-weight: 600;
    }

    .skill-pill-tag button {
        background: none;
        border: none;
        color: #93c5fd;
        cursor: pointer;
        padding: 0;
        font-size: .875rem;
        line-height: 1;
    }

    .skill-pill-tag button:hover {
        color: #1e40af;
    }
</style>

<script>
    // ── Skill tag system ──────────────────────────────────────
    const skillsData = {
        add: [],
        edit: []
    };

    function renderSkillTags(mode) {
        const wrap = document.getElementById(mode + '_skills_tags');
        wrap.innerHTML = '';
        skillsData[mode].forEach((sk, i) => {
            const pill = document.createElement('span');
            pill.className = 'skill-pill-tag';
            pill.innerHTML = `${sk} <button type="button" onclick="removeSkillTag('${mode}',${i})">×</button>`;
            wrap.appendChild(pill);
        });
    }

    function addSkillTag(mode) {
        const inp = document.getElementById(mode + '_skill_inp');
        const val = inp.value.trim();
        if (val && !skillsData[mode].includes(val)) {
            skillsData[mode].push(val);
            renderSkillTags(mode);
        }
        inp.value = '';
        inp.focus();
    }

    function removeSkillTag(mode, idx) {
        skillsData[mode].splice(idx, 1);
        renderSkillTags(mode);
    }

    // Enter key support
    ['add', 'edit'].forEach(mode => {
        document.addEventListener('DOMContentLoaded', () => {
            const inp = document.getElementById(mode + '_skill_inp');
            if (inp) {
                inp.addEventListener('keydown', e => {
                    if (e.key === 'Enter') {
                        e.preventDefault();
                        addSkillTag(mode);
                    }
                });
            }
        });
    });

    function prepareSkillsJson(mode) {
        document.getElementById(mode + '_skills_json').value = JSON.stringify(skillsData[mode]);
    }

    // ── Edit member populate ──────────────────────────────────
    function editMember(m) {
        document.getElementById('edit_id').value = m.id;
        document.getElementById('edit_nama').value = m.nama;
        document.getElementById('edit_role').value = m.role || '';
        document.getElementById('edit_deskripsi').value = m.deskripsi || '';
        document.getElementById('edit_statement').value = m.statement || '';
        document.getElementById('edit_tahun_mulai').value = m.tahun_mulai || '';
        document.getElementById('edit_total_project').value = m.total_project || 0;
        document.getElementById('edit_urutan').value = m.urutan;
        document.getElementById('edit_is_active').value = m.is_active;
        document.getElementById('edit_username').value = m.username || '';
        document.getElementById('edit_email').value = m.email || '';

        // Parse skills
        try {
            skillsData.edit = m.skills_json ? JSON.parse(m.skills_json) : [];
        } catch (e) {
            skillsData.edit = [];
        }
        renderSkillTags('edit');

        // Preview foto
        const prev = document.getElementById('edit_foto_preview');
        prev.innerHTML = m.foto ?
            `<img src="<?= base_url('uploads/team/') ?>${m.foto}" style="width:60px;height:60px;border-radius:50%;object-fit:cover;border:2px solid #e2e8f0;"> <small class="text-muted ms-2">Foto saat ini</small>` :
            '';

        new bootstrap.Modal(document.getElementById('editModal')).show();
    }

    // Validate edit form before submit
    function validateEditForm() {
        const username = document.getElementById('edit_username').value.trim();
        if (!username) {
            alert('Username wajib diisi!');
            return false;
        }
        if (/\s/.test(username)) {
            alert('Username tidak boleh mengandung spasi!');
            return false;
        }
        return true;
    }
    document.getElementById('addModal').addEventListener('show.bs.modal', () => {
        skillsData.add = [];
        renderSkillTags('add');
    });

    // Toggle show/hide password
    function togglePassword(fieldId, btn) {
        const field = document.getElementById(fieldId);
        const icon = btn.querySelector('i');
        if (field.type === 'password') {
            field.type = 'text';
            icon.classList.replace('fa-eye', 'fa-eye-slash');
        } else {
            field.type = 'password';
            icon.classList.replace('fa-eye-slash', 'fa-eye');
        }
    }

    // Validate add form before submit
    function validateAddForm() {
        const username = document.querySelector('#addModal input[name="username"]').value.trim();
        const password = document.getElementById('add_password').value;
        const confirm = document.getElementById('add_password_confirm').value;

        if (!username) {
            alert('Username wajib diisi!');
            return false;
        }
        if (/\s/.test(username)) {
            alert('Username tidak boleh mengandung spasi!');
            return false;
        }
        if (password.length < 6) {
            alert('Password minimal 6 karakter!');
            return false;
        }
        if (password !== confirm) {
            alert('Konfirmasi password tidak cocok!');
            return false;
        }
        return true;
    }

    (function setupTeamUpdateNotice() {
        const FLASH_DISMISS_PREFIX = 'team_flash_dismiss_';
        const NOTICE_SEEN_PREFIX = 'team_notice_seen_';

        const successAlert = document.querySelector('.alert.alert-success[data-team-flash-id]');
        if (successAlert) {
            const flashId = successAlert.getAttribute('data-team-flash-id') || '';
            if (flashId) {
                const dismissKey = FLASH_DISMISS_PREFIX + flashId;
                if (localStorage.getItem(dismissKey) === '1') {
                    successAlert.remove();
                } else {
                    const closeBtn = successAlert.querySelector('.btn-close');
                    if (closeBtn) {
                        closeBtn.addEventListener('click', function() {
                            localStorage.setItem(dismissKey, '1');
                        });
                    }
                }
            }
        }

        const noticeEl = document.getElementById('teamGlobalNotice');
        if (noticeEl) {
            const noticeId = noticeEl.getAttribute('data-notice-id') || '';
            if (noticeId) {
                const noticeKey = NOTICE_SEEN_PREFIX + noticeId;
                const hideNotice = function() {
                    noticeEl.classList.remove('is-visible');
                    noticeEl.remove();
                };

                if (localStorage.getItem(noticeKey) === '1') {
                    hideNotice();
                } else {
                    noticeEl.classList.add('is-visible');

                    const closeBtn = document.getElementById('teamGlobalNoticeClose');
                    if (closeBtn) {
                        closeBtn.addEventListener('click', function() {
                            localStorage.setItem(noticeKey, '1');
                            hideNotice();
                        });
                    }
                }

                window.addEventListener('storage', function(event) {
                    if (event.key === noticeKey && event.newValue === '1') {
                        hideNotice();
                    }

                    if (successAlert) {
                        const flashId = successAlert.getAttribute('data-team-flash-id') || '';
                        const dismissKey = flashId ? FLASH_DISMISS_PREFIX + flashId : '';
                        if (dismissKey && event.key === dismissKey && event.newValue === '1') {
                            successAlert.remove();
                        }
                    }
                });
            }
        }
    })();
</script>

<?php $this->load->view('admin/templates/admin_footer'); ?>