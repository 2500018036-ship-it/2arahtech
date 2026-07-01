<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // ── Model lama (tetap dipertahankan) ──
        $this->load->model('Profile_model');
        $this->load->model('Project_model');
        $this->load->model('Skill_model');
        $this->load->model('Certificate_model');
        $this->load->model('Social_model');
        $this->load->model('Message_model');
        $this->load->model('Rate_limit_model');
        $this->load->model('Project_detail_model');
        // ── Model baru ──
        $this->load->model('Service_model');
        $this->load->model('Pricing_model');
        $this->load->model('Testimonial_model');
        $this->load->model('Team_member_model');
        $this->load->model('Dev_quote_model');
        $this->load->model('Tech_stack_model');

        $this->load->library('upload');
        $this->load->helper(['form', 'url', 'file']);

        $this->set_no_cache_headers();
    }

    // ═══════════════════════════════════════════════════════════
    // HELPER PRIVAT (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    private function set_no_cache_headers()
    {
        $this->output->set_header('Cache-Control: no-store, no-cache, must-revalidate, post-check=0, pre-check=0, max-age=0');
        $this->output->set_header('Pragma: no-cache');
        $this->output->set_header('Expires: Mon, 26 Jul 1997 05:00:00 GMT');
        $this->output->set_header('Last-Modified: ' . gmdate('D, d M Y H:i:s') . ' GMT');
    }

    private function create_upload_path($path)
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }

    private function admin_timeout_seconds()
    {
        return 1200; // 20 menit idle timeout
    }

    private function admin_login_url()
    {
        return 'https://2arah.web.id/admin';
    }

    private function gateway_host_for($type)
    {
        return $type . '.2arah.web.id';
    }

    private function current_host()
    {
        $host = strtolower((string)$this->input->server('HTTP_HOST'));
        $parts = explode(':', $host, 2);
        return $parts[0];
    }

    private function is_gateway_host($type)
    {
        return $this->current_host() === $this->gateway_host_for($type);
    }

    private function ensure_gateway_token_table()
    {
        $this->db->query("
            CREATE TABLE IF NOT EXISTS `admin_gateway_tokens` (
                `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
                `token_hash` CHAR(64) NOT NULL,
                `type` VARCHAR(10) NOT NULL,
                `admin_id` INT NOT NULL,
                `created_ip` VARCHAR(45) DEFAULT NULL,
                `created_at` DATETIME NOT NULL,
                `last_activity` DATETIME NOT NULL,
                `expires_at` DATETIME NOT NULL,
                `revoked_at` DATETIME DEFAULT NULL,
                PRIMARY KEY (`id`),
                KEY `idx_token_hash` (`token_hash`),
                KEY `idx_type` (`type`),
                KEY `idx_admin_id` (`admin_id`),
                KEY `idx_expires_at` (`expires_at`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci
        ");
    }

    private function now_sql()
    {
        return date('Y-m-d H:i:s');
    }

    private function in_seconds_sql($seconds)
    {
        return date('Y-m-d H:i:s', time() + (int)$seconds);
    }

    private function create_gateway_token($type, $admin_id)
    {
        $this->ensure_gateway_token_table();
        $token = bin2hex(random_bytes(32));
        $token_hash = hash('sha256', $token);
        $now = $this->now_sql();

        $this->db->insert('admin_gateway_tokens', [
            'token_hash'    => $token_hash,
            'type'          => $type,
            'admin_id'      => (int)$admin_id,
            'created_ip'    => (string)$this->input->ip_address(),
            'created_at'    => $now,
            'last_activity' => $now,
            'expires_at'    => $this->in_seconds_sql($this->admin_timeout_seconds()),
            'revoked_at'    => null
        ]);

        return $token;
    }

    private function gateway_session_key($type)
    {
        return 'gateway_access_' . $type;
    }

    private function touch_gateway_token($token_id)
    {
        $this->db->where('id', (int)$token_id)->where('revoked_at IS NULL', null, false)->update('admin_gateway_tokens', [
            'last_activity' => $this->now_sql(),
            'expires_at'    => $this->in_seconds_sql($this->admin_timeout_seconds()),
        ]);
    }

    private function revoke_gateway_tokens_for_admin($admin_id)
    {
        if ((int)$admin_id <= 0) {
            return;
        }
        $this->ensure_gateway_token_table();
        $this->db->where('admin_id', (int)$admin_id)
            ->where('revoked_at IS NULL', null, false)
            ->update('admin_gateway_tokens', ['revoked_at' => $this->now_sql()]);
    }

    private function revoke_gateway_token($token_id)
    {
        if ((int)$token_id <= 0) {
            return;
        }
        $this->db->where('id', (int)$token_id)
            ->where('revoked_at IS NULL', null, false)
            ->update('admin_gateway_tokens', ['revoked_at' => $this->now_sql()]);
    }

    private function get_gateway_token_row_by_hash($token_hash, $type)
    {
        $this->db->from('admin_gateway_tokens')
            ->where('token_hash', $token_hash)
            ->where('type', $type)
            ->where('revoked_at IS NULL', null, false)
            ->limit(1);
        return $this->db->get()->row();
    }

    private function get_gateway_token_row_by_id($token_id, $type)
    {
        $this->db->from('admin_gateway_tokens')
            ->where('id', (int)$token_id)
            ->where('type', $type)
            ->where('revoked_at IS NULL', null, false)
            ->limit(1);
        return $this->db->get()->row();
    }

    private function is_gateway_token_expired($row)
    {
        if (!$row || empty($row->expires_at)) {
            return true;
        }
        return strtotime($row->expires_at) < time();
    }

    private function set_gateway_user_session($admin_id)
    {
        $admin = $this->db->select('id, username')->from('admin')->where('id', (int)$admin_id)->limit(1)->get()->row();
        if (!$admin) {
            return;
        }
        $this->session->set_userdata([
            'gateway_admin_id'       => (int)$admin->id,
            'gateway_admin_username' => $admin->username
        ]);
    }

    private function clear_gateway_session($type)
    {
        $this->session->unset_userdata($this->gateway_session_key($type));
    }

    private function redirect_gateway_invalid($ajax = false)
    {
        if ($ajax) {
            $this->output->set_status_header(401)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'       => 'unauthorized',
                    'redirect_url' => $this->admin_login_url()
                ]));
            return false;
        }

        redirect($this->admin_login_url(), 'location', 302);
        return false;
    }

    private function client_side_redirect($url, $label = 'Membuka halaman...')
    {
        $safe_url = htmlspecialchars((string)$url, ENT_QUOTES, 'UTF-8');
        $safe_label = htmlspecialchars((string)$label, ENT_QUOTES, 'UTF-8');
        $script_url = json_encode((string)$url);

        $html = <<<HTML
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="refresh" content="0;url={$safe_url}">
    <title>Loading...</title>
    <style>
        html, body { height: 100%; }
        body {
            margin: 0;
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f8fafc;
            color: #0f172a;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }
        .box {
            width: min(420px, 100%);
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(2, 6, 23, .08);
            padding: 24px 22px;
            text-align: center;
        }
        .spinner {
            width: 38px;
            height: 38px;
            margin: 0 auto 14px;
            border-radius: 50%;
            border: 3px solid #dbeafe;
            border-top-color: #2563eb;
            animation: spin .8s linear infinite;
        }
        .title {
            margin: 0;
            font-size: 1rem;
            font-weight: 700;
            color: #1e293b;
        }
        .subtitle {
            margin: 6px 0 0;
            font-size: .875rem;
            color: #64748b;
        }
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
    </style>
</head>
<body>
    <div class="box">
        <div class="spinner" aria-hidden="true"></div>
        <p class="title">{$safe_label}</p>
        <p class="subtitle">Mohon tunggu sebentar...</p>
    </div>
    <script>
        window.location.replace({$script_url});
    </script>
    <noscript>
        <meta http-equiv="refresh" content="0;url={$safe_url}">
    </noscript>
</body>
</html>
HTML;

        $this->output->set_content_type('text/html', 'UTF-8')->set_output($html);
    }

    private function ensure_gateway_access($type, $ajax = false)
    {
        if (!$this->is_gateway_host($type)) {
            return $this->redirect_gateway_invalid($ajax);
        }

        $this->ensure_gateway_token_table();
        $session_key = $this->gateway_session_key($type);
        $token = trim((string)$this->input->get('token', true));

        if ($token !== '') {
            $row = $this->get_gateway_token_row_by_hash(hash('sha256', $token), $type);
            if (!$row || $this->is_gateway_token_expired($row)) {
                if ($row && isset($row->id)) {
                    $this->revoke_gateway_token($row->id);
                }
                $this->clear_gateway_session($type);
                return $this->redirect_gateway_invalid($ajax);
            }

            $this->touch_gateway_token($row->id);
            $this->session->set_userdata($session_key, [
                'token_id'      => (int)$row->id,
                'admin_id'      => (int)$row->admin_id,
                'last_activity' => time(),
            ]);
            $this->set_gateway_user_session((int)$row->admin_id);
            return $row;
        }

        $session_data = $this->session->userdata($session_key);
        if (!$session_data || empty($session_data['token_id'])) {
            return $this->redirect_gateway_invalid($ajax);
        }

        $row = $this->get_gateway_token_row_by_id((int)$session_data['token_id'], $type);
        if (!$row || $this->is_gateway_token_expired($row)) {
            if ($row && isset($row->id)) {
                $this->revoke_gateway_token($row->id);
            }
            $this->clear_gateway_session($type);
            return $this->redirect_gateway_invalid($ajax);
        }

        $this->touch_gateway_token($row->id);
        $this->session->set_userdata($session_key, [
            'token_id'      => (int)$row->id,
            'admin_id'      => (int)$row->admin_id,
            'last_activity' => time(),
        ]);
        $this->set_gateway_user_session((int)$row->admin_id);
        return $row;
    }

    private function check_login()
    {
        if (!$this->session->userdata('admin_logged_in')) {
            $this->session->sess_destroy();
            redirect('admin/login');
        }

        $last_activity = (int)$this->session->userdata('last_activity_admin');
        $now = time();
        if ($last_activity > 0 && ($now - $last_activity) > $this->admin_timeout_seconds()) {
            $admin_id = (int)$this->session->userdata('admin_id');
            $this->revoke_gateway_tokens_for_admin($admin_id);
            $this->session->sess_destroy();
            redirect('admin/login');
        }

        $this->session->set_userdata('last_activity_admin', $now);
    }

    // ═══════════════════════════════════════════════════════════
    // AUTH (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    public function index()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        } else {
            redirect('admin/login');
        }
    }

    public function login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
            return;
        }

        if ($this->input->post()) {
            $username = $this->input->post('username', true);
            $password = $this->input->post('password', true);

            $this->db->where('username', $username);
            $admin = $this->db->get('admin')->row();

            if ($admin && password_verify($password, $admin->password)) {
                $this->session->sess_regenerate(TRUE);
                $this->session->set_userdata([
                    'admin_logged_in' => TRUE,
                    'admin_id'        => $admin->id,
                    'admin_username'  => $admin->username,
                    'login_time'      => time(),
                    'last_activity_admin' => time()
                ]);
                redirect('admin/dashboard');
                return;
            } else {
                $this->session->set_flashdata('error', 'Username atau password salah!');
                redirect('admin/login');
                return;
            }
        }

        $this->load->view('login');
    }

    public function logout()
    {
        $admin_id = (int)$this->session->userdata('admin_id');
        $this->revoke_gateway_tokens_for_admin($admin_id);

        $this->session->unset_userdata('admin_logged_in');
        $this->session->unset_userdata('admin_id');
        $this->session->unset_userdata('admin_username');
        $this->session->unset_userdata('login_time');
        $this->session->unset_userdata('last_activity_admin');
        $this->session->unset_userdata('gateway_admin_id');
        $this->session->unset_userdata('gateway_admin_username');
        $this->session->unset_userdata($this->gateway_session_key('ssh'));
        $this->session->unset_userdata($this->gateway_session_key('ftp'));
        $this->session->sess_destroy();
        $this->set_no_cache_headers();
        redirect('admin/login');
    }

    // ═══════════════════════════════════════════════════════════
    // DASHBOARD (diperbarui: tambah stat baru)
    // ═══════════════════════════════════════════════════════════
    public function dashboard()
    {
        $this->check_login();

        $data['page_title']          = 'Dashboard';
        $data['active_menu']         = 'dashboard';
        $data['total_projects']      = $this->Project_model->count_all();
        $data['total_skills']        = $this->Skill_model->count_all();
        $data['total_certificates']  = $this->Certificate_model->count_all();
        $data['total_messages']      = $this->Message_model->count_all();
        $data['unread_messages']     = $this->Message_model->count_unread();
        $data['total_services']      = $this->Service_model->count_all();
        $data['total_pricing']       = $this->Pricing_model->count_all();
        $data['total_testimonials']  = $this->Testimonial_model->count_all();
        $data['total_team']          = $this->Team_member_model->count_all();
        $data['total_social']        = $this->db->count_all('social_links');

        // Recent messages (latest 5) — pakai id karena kolom created_at mungkin belum ada
        $this->db->order_by('id', 'DESC')->limit(5);
        $data['recent_messages'] = $this->db->get('messages')->result();

        $this->load->view('admin/dashboard', $data);
    }

    public function profile()
    {
        $this->check_login();

        // Delete logo
        if ($this->input->get('delete_logo') == '1') {
            $p = $this->Profile_model->get_profile();
            if ($p && $p->logo) {
                $f = './uploads/logo/' . $p->logo;
                if (file_exists($f)) unlink($f);
                $this->Profile_model->update($p->id, ['logo' => null]);
                $this->session->set_flashdata('success', 'Logo berhasil dihapus.');
            }
            redirect('admin/profile');
            return;
        }

        if ($this->input->get('delete_cv') == '1') {
            $this->_delete_cv();
            return;
        }

        if ($this->input->post()) {
            $data_profile = array(
                // Identitas
                'nama_lengkap'       => $this->input->post('nama_lengkap',       true),
                'nama_bisnis'        => trim($this->input->post('nama_bisnis_1', true) . ' ' . $this->input->post('nama_bisnis_2', true)),
                'nama_bisnis_1'      => $this->input->post('nama_bisnis_1',      true),
                'nama_bisnis_2'      => $this->input->post('nama_bisnis_2',      true),
                'logo_inisial'       => $this->input->post('logo_inisial',       true),
                'logo_lebar'         => (int)$this->input->post('logo_lebar',         true) ?: 36,
                'logo_radius'        => (int)$this->input->post('logo_radius',        true),
                'logo_tampil_teks'   => $this->input->post('logo_tampil_teks') ? 1 : 0,
                'trust_tampil'       => $this->input->post('trust_tampil') ? 1 : 0,
                'logo_tampil_teks'   => $this->input->post('logo_tampil_teks') ? 1 : 0,
                'logo_lebar'         => (int)$this->input->post('logo_lebar') ?: 36,
                'logo_radius'        => (int)$this->input->post('logo_radius'),
                'tagline'            => $this->input->post('tagline',            true),
                'deskripsi'          => $this->input->post('deskripsi',          true),
                'email'              => $this->input->post('email',              true),
                'telepon'            => $this->input->post('telepon',            true),
                'alamat'             => $this->input->post('alamat',             true),
                'website'            => $this->input->post('website',            true),
                'tahun_berdiri'      => $this->input->post('tahun_berdiri',      true),
                'total_project'      => $this->input->post('total_project',      true),
                // Hero
                'hero_badge'         => $this->input->post('hero_badge',         true),
                'hero_title_1'       => $this->input->post('hero_title_1',       true),
                'hero_title_2'       => $this->input->post('hero_title_2',       true),
                'hero_desc'          => $this->input->post('hero_desc',          true),
                'hero_btn_primary'   => $this->input->post('hero_btn_primary',   true),
                'hero_btn_secondary' => $this->input->post('hero_btn_secondary', true),
                'hero_trust_text'    => $this->input->post('hero_trust_text',    true),
                // Stats
                'stat_project'       => $this->input->post('stat_project',       true),
                'stat_project_lbl'   => $this->input->post('stat_project_lbl',   true),
                'stat_klien'         => $this->input->post('stat_klien',         true),
                'stat_klien_lbl'     => $this->input->post('stat_klien_lbl',     true),
                'stat_pengalaman'    => $this->input->post('stat_pengalaman',    true),
                'stat_pengalaman_lbl' => $this->input->post('stat_pengalaman_lbl', true),
                'stat_respon'        => $this->input->post('stat_respon',        true),
                'stat_respon_lbl'    => $this->input->post('stat_respon_lbl',    true),
                // About & CTA
                'about_title_1'      => $this->input->post('about_title_1',      true),
                'about_title_2'      => $this->input->post('about_title_2',      true),
                'cta_title'          => $this->input->post('cta_title',          true),
                'cta_desc'           => $this->input->post('cta_desc',           true),
                // Why Choose Us
                'why_title'   => $this->input->post('why_title',   true),
                'why_1_icon'  => $this->input->post('why_1_icon',  true),
                'why_1_judul' => $this->input->post('why_1_judul', true),
                'why_1_desc'  => $this->input->post('why_1_desc',  true),
                'why_2_icon'  => $this->input->post('why_2_icon',  true),
                'why_2_judul' => $this->input->post('why_2_judul', true),
                'why_2_desc'  => $this->input->post('why_2_desc',  true),
                'why_3_icon'  => $this->input->post('why_3_icon',  true),
                'why_3_judul' => $this->input->post('why_3_judul', true),
                'why_3_desc'  => $this->input->post('why_3_desc',  true),
                'why_4_icon'  => $this->input->post('why_4_icon',  true),
                'why_4_judul' => $this->input->post('why_4_judul', true),
                'why_4_desc'  => $this->input->post('why_4_desc',  true),
            );

            if (!empty($_FILES['foto']['name'])) {
                $upload_path = './uploads/profile/';
                $this->create_upload_path($upload_path);

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png';
                $config['max_size']      = 2048;
                $config['file_name']     = 'profile_' . time();

                $this->upload->initialize($config);

                if ($this->upload->do_upload('foto')) {
                    $upload_data = $this->upload->data();
                    $data_profile['foto'] = $upload_data['file_name'];

                    $old_profile = $this->Profile_model->get_profile();
                    if ($old_profile && $old_profile->foto) {
                        $old_file = './uploads/profile/' . $old_profile->foto;
                        if (file_exists($old_file)) unlink($old_file);
                    }
                } else {
                    $error = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Upload foto gagal: ' . $error);
                    redirect('admin/profile');
                    return;
                }
            }


            // Upload logo
            if (!empty($_FILES['logo']['name'])) {
                $upload_path = './uploads/logo/';
                $this->create_upload_path($upload_path);

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'jpg|jpeg|png|gif|svg|webp';
                $config['max_size']      = 1024;
                $config['file_name']     = 'logo_' . time();

                $this->upload->initialize($config);

                if ($this->upload->do_upload('logo')) {
                    $upload_data = $this->upload->data();
                    $data_profile['logo'] = $upload_data['file_name'];

                    $old_profile2 = $this->Profile_model->get_profile();
                    if ($old_profile2 && $old_profile2->logo) {
                        $old_logo = './uploads/logo/' . $old_profile2->logo;
                        if (file_exists($old_logo)) unlink($old_logo);
                    }
                }
            }
            if (!empty($_FILES['cv_file']['name'])) {
                $upload_path = './uploads/cv/';
                $this->create_upload_path($upload_path);

                $config['upload_path']   = $upload_path;
                $config['allowed_types'] = 'pdf|doc|docx';
                $config['max_size']      = 5120;
                $config['file_name']     = 'cv_' . time();

                $this->upload->initialize($config);

                if ($this->upload->do_upload('cv_file')) {
                    $upload_data = $this->upload->data();
                    $data_profile['cv_file'] = $upload_data['file_name'];

                    $old_profile = $this->Profile_model->get_profile();
                    if ($old_profile && $old_profile->cv_file) {
                        $old_file = './uploads/cv/' . $old_profile->cv_file;
                        if (file_exists($old_file)) unlink($old_file);
                    }
                } else {
                    $error = $this->upload->display_errors('', '');
                    $this->session->set_flashdata('error', 'Upload CV gagal: ' . $error);
                    redirect('admin/profile');
                    return;
                }
            }

            if ($this->Profile_model->update(1, $data_profile)) {
                $this->session->set_flashdata('success', 'Profil bisnis berhasil diupdate!');
            } else {
                $this->session->set_flashdata('error', 'Gagal update profil.');
            }
            redirect('admin/profile');
        }

        $data['page_title']      = 'Profil Bisnis';
        $data['active_menu']     = 'profile';
        $data['profile']         = $this->Profile_model->get_profile();
        $data['unread_messages'] = $this->Message_model->count_unread();
        $data['tech_stacks']     = $this->Tech_stack_model->get_all();

        $this->load->view('admin/profile', $data);
    }

    private function _delete_cv()
    {
        $profile = $this->Profile_model->get_profile();

        if ($profile && $profile->cv_file) {
            $file_path = './uploads/cv/' . $profile->cv_file;
            if (file_exists($file_path)) {
                unlink($file_path);
            }

            $data = array('cv_file' => null);
            if ($this->Profile_model->update(1, $data)) {
                $this->session->set_flashdata('success', 'CV berhasil dihapus!');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus CV.');
            }
        } else {
            $this->session->set_flashdata('error', 'CV tidak ditemukan.');
        }

        redirect('admin/profile');
    }

    // ═══════════════════════════════════════════════════════════
    // PROJECTS (identik dengan aslinya — struktur uri->segment dipertahankan)
    // ═══════════════════════════════════════════════════════════
    public function projects()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_project();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_project();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_project($this->uri->segment(4));
        }

        $data['page_title']      = 'Manage Portfolio';
        $data['active_menu']     = 'projects';
        $data['projects']        = $this->Project_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/projects', $data);
    }

    private function _add_project()
    {
        $data = array(
            'judul'       => $this->input->post('judul',       true),
            'client_name' => $this->input->post('client_name', true),
            'deskripsi'   => $this->input->post('deskripsi',   true),
            'kategori'    => $this->input->post('kategori',    true),
            'teknologi'   => $this->input->post('teknologi',   true),
            'link_demo'   => $this->input->post('link_demo',   true),
            'link_github' => $this->input->post('link_github', true),
            'featured'    => $this->input->post('featured') ? 1 : 0,
            'status'      => $this->input->post('status', true) ?: 'published',
            'urutan'      => (int)$this->input->post('urutan'),
        );

        if (!empty($_FILES['gambar']['name'])) {
            $upload_path = './uploads/projects/';
            $this->create_upload_path($upload_path);

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['file_name']     = 'project_' . time() . '_' . uniqid();
            $config['encrypt_name']  = FALSE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data    = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
                redirect('admin/projects');
                return;
            }
        }

        if ($this->Project_model->insert($data)) {
            $this->session->set_flashdata('success', 'Portfolio berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah portfolio.');
        }
        redirect('admin/projects');
    }

    private function _edit_project()
    {
        $id   = $this->input->post('id');
        $data = array(
            'judul'       => $this->input->post('judul',       true),
            'client_name' => $this->input->post('client_name', true),
            'deskripsi'   => $this->input->post('deskripsi',   true),
            'kategori'    => $this->input->post('kategori',    true),
            'teknologi'   => $this->input->post('teknologi',   true),
            'link_demo'   => $this->input->post('link_demo',   true),
            'link_github' => $this->input->post('link_github', true),
            'featured'    => $this->input->post('featured') ? 1 : 0,
            'status'      => $this->input->post('status', true) ?: 'published',
            'urutan'      => (int)$this->input->post('urutan'),
        );

        if (!empty($_FILES['gambar']['name'])) {
            $upload_path = './uploads/projects/';
            $this->create_upload_path($upload_path);

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['max_size']      = 2048;
            $config['file_name']     = 'project_' . time() . '_' . uniqid();
            $config['encrypt_name']  = FALSE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data    = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];

                $old_project = $this->Project_model->get_by_id($id);
                if ($old_project && $old_project->gambar) {
                    $old_file = './uploads/projects/' . $old_project->gambar;
                    if (file_exists($old_file)) unlink($old_file);
                }
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
                redirect('admin/projects');
                return;
            }
        }

        if ($this->Project_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Portfolio berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update portfolio.');
        }
        redirect('admin/projects');
    }

    private function _delete_project($id)
    {
        $project = $this->Project_model->get_by_id($id);
        if ($project && $project->gambar && file_exists('./uploads/projects/' . $project->gambar)) {
            unlink('./uploads/projects/' . $project->gambar);
        }

        if ($this->Project_model->delete($id)) {
            $this->session->set_flashdata('success', 'Portfolio berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus portfolio.');
        }
        redirect('admin/projects');
    }

    // ═══════════════════════════════════════════════════════════
    // SKILLS (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    public function skills()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_skill();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_skill();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_skill($this->uri->segment(4));
        }

        $data['page_title']      = 'Manage Skills';
        $data['active_menu']     = 'skills';
        $data['skills']          = $this->Skill_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/skills', $data);
    }

    private function _add_skill()
    {
        $data = array(
            'nama_skill' => $this->input->post('nama_skill', true),
            'kategori'   => $this->input->post('kategori',   true),
            'persen'     => $this->input->post('persen',     true)
        );
        if ($this->Skill_model->insert($data)) {
            $this->session->set_flashdata('success', 'Skill berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah skill.');
        }
        redirect('admin/skills');
    }

    private function _edit_skill()
    {
        $id   = $this->input->post('id');
        $data = array(
            'nama_skill' => $this->input->post('nama_skill', true),
            'kategori'   => $this->input->post('kategori',   true),
            'persen'     => $this->input->post('persen',     true)
        );
        if ($this->Skill_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Skill berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update skill.');
        }
        redirect('admin/skills');
    }

    private function _delete_skill($id)
    {
        if ($this->Skill_model->delete($id)) {
            $this->session->set_flashdata('success', 'Skill berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus skill.');
        }
        redirect('admin/skills');
    }

    // ═══════════════════════════════════════════════════════════
    // CERTIFICATES (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    public function certificates()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_certificate();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_certificate();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_certificate($this->uri->segment(4));
        }

        $data['page_title']      = 'Manage Certificates';
        $data['active_menu']     = 'certificates';
        $data['certificates']    = $this->Certificate_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/certificates', $data);
    }

    private function _add_certificate()
    {
        $data = array(
            'judul'     => $this->input->post('judul',     true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'tanggal'   => $this->input->post('tanggal',   true)
        );

        if (!empty($_FILES['gambar']['name'])) {
            $upload_path = './uploads/certificates/';
            $this->create_upload_path($upload_path);

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = 'certificate_' . time() . '_' . uniqid();
            $config['encrypt_name']  = FALSE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data    = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
                redirect('admin/certificates');
                return;
            }
        }

        if ($this->Certificate_model->insert($data)) {
            $this->session->set_flashdata('success', 'Sertifikat berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah sertifikat.');
        }
        redirect('admin/certificates');
    }

    private function _edit_certificate()
    {
        $id   = $this->input->post('id');
        $data = array(
            'judul'     => $this->input->post('judul',     true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'tanggal'   => $this->input->post('tanggal',   true)
        );

        if (!empty($_FILES['gambar']['name'])) {
            $upload_path = './uploads/certificates/';
            $this->create_upload_path($upload_path);

            $config['upload_path']   = $upload_path;
            $config['allowed_types'] = 'jpg|jpeg|png|pdf';
            $config['max_size']      = 2048;
            $config['file_name']     = 'certificate_' . time() . '_' . uniqid();
            $config['encrypt_name']  = FALSE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('gambar')) {
                $upload_data    = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];

                $old_cert = $this->Certificate_model->get_by_id($id);
                if ($old_cert && $old_cert->gambar) {
                    $old_file = './uploads/certificates/' . $old_cert->gambar;
                    if (file_exists($old_file)) unlink($old_file);
                }
            } else {
                $error = $this->upload->display_errors('', '');
                $this->session->set_flashdata('error', 'Upload gagal: ' . $error);
                redirect('admin/certificates');
                return;
            }
        }

        if ($this->Certificate_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Sertifikat berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update sertifikat.');
        }
        redirect('admin/certificates');
    }

    private function _delete_certificate($id)
    {
        $cert = $this->Certificate_model->get_by_id($id);
        if ($cert && $cert->gambar) {
            $file_path = './uploads/certificates/' . $cert->gambar;
            if (file_exists($file_path)) unlink($file_path);
        }
        if ($this->Certificate_model->delete($id)) {
            $this->session->set_flashdata('success', 'Sertifikat berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus sertifikat.');
        }
        redirect('admin/certificates');
    }

    // ═══════════════════════════════════════════════════════════
    // SOCIAL LINKS (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    public function social_links()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_social();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_social();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_social($this->uri->segment(4));
        }

        $data['page_title']      = 'Social Links';
        $data['active_menu']     = 'social_links';
        $data['social_links']    = $this->Social_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/social_links', $data);
    }

    private function _add_social()
    {
        $data = array(
            'platform' => $this->input->post('platform', true),
            'url'      => $this->input->post('url',      true),
            'icon'     => $this->input->post('icon',     true)
        );
        if ($this->Social_model->insert($data)) {
            $this->session->set_flashdata('success', 'Social link berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah social link.');
        }
        redirect('admin/social_links');
    }

    private function _edit_social()
    {
        $id   = $this->input->post('id');
        $data = array(
            'platform' => $this->input->post('platform', true),
            'url'      => $this->input->post('url',      true),
            'icon'     => $this->input->post('icon',     true)
        );
        if ($this->Social_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Social link berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update social link.');
        }
        redirect('admin/social_links');
    }

    private function _delete_social($id)
    {
        if ($this->Social_model->delete($id)) {
            $this->session->set_flashdata('success', 'Social link berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus social link.');
        }
        redirect('admin/social_links');
    }

    // ═══════════════════════════════════════════════════════════
    // MESSAGES (identik dengan aslinya — termasuk uri->segment routing)
    // ═══════════════════════════════════════════════════════════
    public function messages()
    {
        $this->check_login();

        $action = $this->uri->segment(3);
        $id     = $this->uri->segment(4);

        if ($action == 'detail' && $id) {
            $this->Message_model->mark_as_read($id);

            $data['page_title']      = 'Message Detail';
            $data['active_menu']     = 'messages';
            $data['message']         = $this->Message_model->get_by_id($id);
            $data['unread_messages'] = $this->Message_model->count_unread();

            if (!$data['message']) {
                $this->session->set_flashdata('error', 'Pesan tidak ditemukan.');
                redirect('admin/messages');
                return;
            }

            $this->load->view('admin/messages_detail', $data);
            return;
        } elseif ($action == 'delete' && $id) {
            $this->_delete_message($id);
            return;
        } elseif ($action == 'delete_all') {
            $this->_delete_all_messages();
            return;
        }

        $data['page_title']      = 'Pesan / Quote Masuk';
        $data['active_menu']     = 'messages';
        $data['messages']        = $this->Message_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/messages', $data);
    }

    private function _delete_all_messages()
    {
        if ($this->Message_model->delete_all()) {
            $this->session->set_flashdata('success', 'Semua pesan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus semua pesan.');
        }
        redirect('admin/messages');
    }

    private function _delete_message($id)
    {
        $message = $this->Message_model->get_by_id($id);
        if ($message && $message->lampiran) {
            $file_path = './uploads/messages/' . $message->lampiran;
            if (file_exists($file_path)) unlink($file_path);
        }
        if ($this->Message_model->delete($id)) {
            $this->session->set_flashdata('success', 'Pesan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pesan.');
        }
        redirect('admin/messages');
    }

    // ═══════════════════════════════════════════════════════════
    // PROJECT DETAILS (identik dengan aslinya — termasuk uri->segment)
    // ═══════════════════════════════════════════════════════════
    public function project_details()
    {
        $this->check_login();

        $project_id = $this->uri->segment(3);

        if (!$project_id) {
            redirect('admin/projects');
            return;
        }

        $data['project'] = $this->Project_model->get_by_id($project_id);

        if (!$data['project']) {
            $this->session->set_flashdata('error', 'Project tidak ditemukan.');
            redirect('admin/projects');
            return;
        }

        if ($this->input->post('action')) {
            $this->_save_project_detail($project_id);
            return;
        }

        $data['page_title']      = 'Project Details';
        $data['active_menu']     = 'projects';
        $data['detail']          = $this->Project_detail_model->get_by_project_id($project_id);
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/project_details', $data);
    }

    private function _save_project_detail($project_id)
    {
        $data = array(
            'project_id' => $project_id,
            'content'    => $this->input->post('content',   false),
            'fitur'      => $this->input->post('fitur',     false),
            'tantangan'  => $this->input->post('tantangan', false),
            'solusi'     => $this->input->post('solusi',    false),
            'hasil'      => $this->input->post('hasil',     false)
        );

        $gambar_tambahan = array();

        if (!empty($_FILES['gambar_tambahan']['name'][0])) {
            $upload_path = './uploads/project_details/';
            $this->create_upload_path($upload_path);

            $files_count = count($_FILES['gambar_tambahan']['name']);
            for ($i = 0; $i < $files_count; $i++) {
                $_FILES['file']['name']     = $_FILES['gambar_tambahan']['name'][$i];
                $_FILES['file']['type']     = $_FILES['gambar_tambahan']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['gambar_tambahan']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['gambar_tambahan']['error'][$i];
                $_FILES['file']['size']     = $_FILES['gambar_tambahan']['size'][$i];

                if ($_FILES['file']['error'] == 0) {
                    $config['upload_path']   = $upload_path;
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['max_size']      = 2048;
                    $config['file_name']     = 'detail_' . time() . '_' . $i . '_' . uniqid();
                    $config['encrypt_name']  = FALSE;

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $upload_data       = $this->upload->data();
                        $gambar_tambahan[] = $upload_data['file_name'];
                    }
                }
            }
        }

        $old_detail = $this->Project_detail_model->get_by_project_id($project_id);
        if ($old_detail && $old_detail->gambar_tambahan) {
            $old_images      = json_decode($old_detail->gambar_tambahan, true);
            if (is_array($old_images)) {
                $gambar_tambahan = array_merge($old_images, $gambar_tambahan);
            }
        }

        $data['gambar_tambahan'] = !empty($gambar_tambahan) ? json_encode($gambar_tambahan) : null;

        if ($this->Project_detail_model->exists($project_id)) {
            $result  = $this->Project_detail_model->update($project_id, $data);
            $message = 'Project detail berhasil diupdate!';
        } else {
            $result  = $this->Project_detail_model->insert($data);
            $message = 'Project detail berhasil ditambahkan!';
        }

        if ($result) {
            $this->session->set_flashdata('project_detail_success', $message);
        } else {
            $this->session->set_flashdata('project_detail_error', 'Gagal menyimpan project detail.');
        }

        redirect('admin/project_details/' . $project_id);
    }

    public function delete_detail_image()
    {
        $this->check_login();

        $project_id = $this->input->post('project_id');
        $image_name = $this->input->post('image_name');

        $detail = $this->Project_detail_model->get_by_project_id($project_id);

        if ($detail && $detail->gambar_tambahan) {
            $images = json_decode($detail->gambar_tambahan, true);
            if (($key = array_search($image_name, $images)) !== false) {
                unset($images[$key]);
                $file_path = './uploads/project_details/' . $image_name;
                if (file_exists($file_path)) unlink($file_path);

                $data = array('gambar_tambahan' => !empty($images) ? json_encode(array_values($images)) : null);
                $this->Project_detail_model->update($project_id, $data);

                echo json_encode(array('success' => true));
            } else {
                echo json_encode(array('success' => false, 'message' => 'Image not found'));
            }
        } else {
            echo json_encode(array('success' => false, 'message' => 'Detail not found'));
        }
    }

    // ═══════════════════════════════════════════════════════════
    // SERVICES — METHOD BARU
    // ═══════════════════════════════════════════════════════════
    public function services()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_service();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_service();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_service($this->uri->segment(4));
        }

        $services = $this->Service_model->get_all();
        foreach ($services as &$svc) {
            $svc = $this->Service_model->decode_fitur($svc);
        }

        $data['page_title']      = 'Manage Services';
        $data['active_menu']     = 'services';
        $data['services']        = $services;
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/services', $data);
    }

    private function _add_service()
    {
        $fitur_raw   = $this->input->post('fitur', true);
        $fitur_lines = array_filter(array_map('trim', explode("\n", $fitur_raw)));
        $data = array(
            'nama'      => $this->input->post('nama',      true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'icon'      => $this->input->post('icon',      true),
            'urutan'    => (int)$this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'fitur'     => json_encode(array_values($fitur_lines)),
        );
        if ($this->Service_model->insert($data)) {
            $this->session->set_flashdata('success', 'Service berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah service.');
        }
        redirect('admin/services');
    }

    private function _edit_service()
    {
        $id          = $this->input->post('id');
        $fitur_raw   = $this->input->post('fitur', true);
        $fitur_lines = array_filter(array_map('trim', explode("\n", $fitur_raw)));
        $data = array(
            'nama'      => $this->input->post('nama',      true),
            'deskripsi' => $this->input->post('deskripsi', true),
            'icon'      => $this->input->post('icon',      true),
            'urutan'    => (int)$this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
            'fitur'     => json_encode(array_values($fitur_lines)),
        );
        if ($this->Service_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Service berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update service.');
        }
        redirect('admin/services');
    }

    private function _delete_service($id)
    {
        if ($this->Service_model->delete($id)) {
            $this->session->set_flashdata('success', 'Service berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus service.');
        }
        redirect('admin/services');
    }

    // ═══════════════════════════════════════════════════════════
    // PRICING — METHOD BARU
    // ═══════════════════════════════════════════════════════════
    public function pricing()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_pricing();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_pricing();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_pricing($this->uri->segment(4));
        }

        $pricing = $this->Pricing_model->get_all();
        foreach ($pricing as &$pkg) {
            $pkg = $this->Pricing_model->decode_fitur($pkg);
        }

        $data['page_title']      = 'Manage Pricing';
        $data['active_menu']     = 'pricing';
        $data['pricing']         = $pricing;
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/pricing', $data);
    }

    private function _add_pricing()
    {
        $fitur_raw   = $this->input->post('fitur', true);
        $fitur_lines = array_filter(array_map('trim', explode("\n", $fitur_raw)));
        $fitur_array = array();
        foreach ($fitur_lines as $line) {
            $parts         = explode('|', $line);
            $fitur_array[] = array(
                'text'     => trim($parts[0]),
                'included' => isset($parts[1]) ? (bool)(int)trim($parts[1]) : true,
            );
        }
        $data = array(
            'nama_paket'  => $this->input->post('nama_paket',  true),
            'deskripsi'   => $this->input->post('deskripsi',   true),
            'harga'       => $this->input->post('harga',       true),
            'harga_note'  => $this->input->post('harga_note',  true) ?: 'mulai dari',
            'badge'       => $this->input->post('badge',       true),
            'is_featured' => $this->input->post('is_featured') ? 1 : 0,
            'urutan'      => (int)$this->input->post('urutan'),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'fitur'       => json_encode($fitur_array),
        );
        if ($this->Pricing_model->insert($data)) {
            $this->session->set_flashdata('success', 'Paket harga berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah paket harga.');
        }
        redirect('admin/pricing');
    }

    private function _edit_pricing()
    {
        $id          = $this->input->post('id');
        $fitur_raw   = $this->input->post('fitur', true);
        $fitur_lines = array_filter(array_map('trim', explode("\n", $fitur_raw)));
        $fitur_array = array();
        foreach ($fitur_lines as $line) {
            $parts         = explode('|', $line);
            $fitur_array[] = array(
                'text'     => trim($parts[0]),
                'included' => isset($parts[1]) ? (bool)(int)trim($parts[1]) : true,
            );
        }
        $data = array(
            'nama_paket'  => $this->input->post('nama_paket',  true),
            'deskripsi'   => $this->input->post('deskripsi',   true),
            'harga'       => $this->input->post('harga',       true),
            'harga_note'  => $this->input->post('harga_note',  true) ?: 'mulai dari',
            'badge'       => $this->input->post('badge',       true),
            'is_featured' => $this->input->post('is_featured') ? 1 : 0,
            'urutan'      => (int)$this->input->post('urutan'),
            'is_active'   => $this->input->post('is_active') ? 1 : 0,
            'fitur'       => json_encode($fitur_array),
        );
        if ($this->Pricing_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Paket harga berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update paket harga.');
        }
        redirect('admin/pricing');
    }

    private function _delete_pricing($id)
    {
        if ($this->Pricing_model->delete($id)) {
            $this->session->set_flashdata('success', 'Paket harga berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus paket harga.');
        }
        redirect('admin/pricing');
    }

    // ═══════════════════════════════════════════════════════════
    // TESTIMONIALS — REDESIGNED (Client Form System)
    // ═══════════════════════════════════════════════════════════
    public function testimonials()
    {
        $this->check_login();

        $data['page_title']      = 'Manage Testimoni';
        $data['active_menu']     = 'testimonials';
        $data['testimonials']    = $this->Testimonial_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/testimonials', $data);
    }

    /**
     * Generate a unique testimonial link for a client.
     * Creates a placeholder record in DB with just the token.
     */
    public function generate_testimonial_link()
    {
        $this->check_login();

        $token = $this->Testimonial_model->generate_token();

        // Insert a placeholder record with the token
        $data = [
            'nama'      => '',
            'isi'       => '',
            'token'     => $token,
            'source'    => 'client',
            'is_active' => 0,
            'urutan'    => 0,
            'rating'    => 5,
        ];

        if ($this->Testimonial_model->insert($data)) {
            $link = base_url('testimoni/' . $token);
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => true,
                    'link'    => $link,
                    'token'   => $token,
                ]));
        } else {
            $this->output
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'success' => false,
                    'message' => 'Gagal generate link.',
                ]));
        }
    }

    /**
     * Toggle testimonial active/inactive status
     */
    public function toggle_testimonial($id = null)
    {
        $this->check_login();

        if (!$id) {
            redirect('admin/testimonials');
            return;
        }

        $t = $this->Testimonial_model->get_by_id($id);
        if ($t) {
            $new_status = $t->is_active ? 0 : 1;
            $this->Testimonial_model->update($id, ['is_active' => $new_status]);
            $status_text = $new_status ? 'diaktifkan' : 'dinonaktifkan';
            $this->session->set_flashdata('success', 'Testimoni berhasil ' . $status_text . '!');
        } else {
            $this->session->set_flashdata('error', 'Testimoni tidak ditemukan.');
        }

        redirect('admin/testimonials');
    }

    /**
     * Delete testimonial
     */
    public function delete_testimonial($id = null)
    {
        $this->check_login();

        if (!$id) {
            redirect('admin/testimonials');
            return;
        }

        $t = $this->Testimonial_model->get_by_id($id);
        if ($t && $t->foto && file_exists('./uploads/testimonials/' . $t->foto)) {
            unlink('./uploads/testimonials/' . $t->foto);
        }
        if ($this->Testimonial_model->delete($id)) {
            $this->session->set_flashdata('success', 'Testimoni berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus testimoni.');
        }
        redirect('admin/testimonials');
    }

    public function messages_detail($id = null)
    {
        $this->check_login();

        if (!$id) {
            redirect('admin/messages');
            return;
        }

        $this->Message_model->mark_as_read($id);

        $data['page_title']      = 'Message Detail';
        $data['active_menu']     = 'messages';
        $data['message']         = $this->Message_model->get_by_id($id);
        $data['unread_messages'] = $this->Message_model->count_unread();

        if (!$data['message']) {
            $this->session->set_flashdata('error', 'Pesan tidak ditemukan.');
            redirect('admin/messages');
            return;
        }

        $this->load->view('admin/messages_detail', $data);
    }

    public function delete_message($id = null)
    {
        $this->check_login();
        if (!$id) {
            redirect('admin/messages');
            return;
        }

        $message = $this->Message_model->get_by_id($id);
        if ($message && $message->lampiran) {
            $file_path = './uploads/messages/' . $message->lampiran;
            if (file_exists($file_path)) unlink($file_path);
        }
        if ($this->Message_model->delete($id)) {
            $this->session->set_flashdata('success', 'Pesan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pesan.');
        }
        redirect('admin/messages');
    }

    public function delete_all_messages()
    {
        $this->check_login();
        if ($this->Message_model->delete_all()) {
            $this->session->set_flashdata('success', 'Semua pesan berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus semua pesan.');
        }
        redirect('admin/messages');
    }

    // ═══════════════════════════════════════════════════════════
    // RATE LIMIT MONITOR (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    // ═══════════════════════════════════════════════════════════
    // TEAM MEMBERS — METHOD BARU
    // ═══════════════════════════════════════════════════════════
    public function team()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_team();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_team();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_team($this->uri->segment(4));
        }

        $data['page_title']      = 'Manage Tim';
        $data['active_menu']     = 'team';
        $data['members']         = $this->Team_member_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/team', $data);
    }

    private function _add_team()
    {
        // ── 1. Ambil data username & password dari form ──────────
        $username         = trim($this->input->post('username'));
        $email            = trim($this->input->post('email'));
        $password         = $this->input->post('password');
        $password_confirm = $this->input->post('password_confirm');

        // ── 2. Validasi username ─────────────────────────────────
        if (empty($username)) {
            $this->session->set_flashdata('error', 'Username wajib diisi!');
            redirect('admin/team');
            return;
        }

        if (preg_match('/\s/', $username)) {
            $this->session->set_flashdata('error', 'Username tidak boleh mengandung spasi!');
            redirect('admin/team');
            return;
        }

        // Cek duplikat di tabel admin
        $cek = $this->db->where('username', $username)->count_all_results('admin');
        if ($cek > 0) {
            $this->session->set_flashdata('error', 'Username "' . htmlspecialchars($username) . '" sudah digunakan. Gunakan username lain.');
            redirect('admin/team');
            return;
        }

        // ── 3. Validasi password ─────────────────────────────────
        if (strlen($password) < 6) {
            $this->session->set_flashdata('error', 'Password minimal 6 karakter!');
            redirect('admin/team');
            return;
        }

        if ($password !== $password_confirm) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok!');
            redirect('admin/team');
            return;
        }

        // ── 4. Insert ke tabel admin (bcrypt hash) ───────────────
        $admin_data = array(
            'username' => $username,
            'password' => password_hash($password, PASSWORD_BCRYPT),
        );

        $this->db->insert('admin', $admin_data);
        $admin_id = $this->db->insert_id();

        if (!$admin_id) {
            $this->session->set_flashdata('error', 'Gagal membuat akun admin. Coba lagi.');
            redirect('admin/team');
            return;
        }

        // ── 5. Siapkan data anggota tim ──────────────────────────
        $data = array(
            'user_id'       => $admin_id,
            'nama'          => $this->input->post('nama',         true),
            'role'          => $this->input->post('role',         true),
            'email'         => $email ?: null,
            'deskripsi'     => $this->input->post('deskripsi',    true),
            'statement'     => $this->input->post('statement',    true),
            'tahun_mulai'   => $this->input->post('tahun_mulai') ?: null,
            'total_project' => (int)$this->input->post('total_project'),
            'skills_json'   => $this->input->post('skills_json', true) ?: '[]',
            'urutan'        => (int)$this->input->post('urutan'),
            'is_active'     => $this->input->post('is_active') ? 1 : 0,
        );

        // ── 6. Upload foto (opsional) ────────────────────────────
        if (!empty($_FILES['foto']['name'])) {
            $path = './uploads/team/';
            $this->create_upload_path($path);
            $cfg = array(
                'upload_path'   => $path,
                'allowed_types' => 'jpg|jpeg|png|gif|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
            );
            $this->upload->initialize($cfg);
            if ($this->upload->do_upload('foto')) {
                $data['foto'] = $this->upload->data('file_name');
            } else {
                // Rollback: hapus akun admin yang sudah dibuat
                $this->db->delete('admin', array('id' => $admin_id));
                $this->session->set_flashdata('error', 'Upload foto gagal: ' . $this->upload->display_errors('', ''));
                redirect('admin/team');
                return;
            }
        }

        // ── 7. Insert anggota tim ────────────────────────────────
        if ($this->Team_member_model->insert($data)) {
            $this->session->set_flashdata(
                'success',
                'Anggota tim <strong>' . htmlspecialchars($data['nama']) . '</strong> berhasil ditambahkan! ' .
                    'Akun admin dengan username <strong>' . htmlspecialchars($username) . '</strong> telah dibuat.'
            );
        } else {
            // Rollback: hapus akun admin yang sudah dibuat
            $this->db->delete('admin', array('id' => $admin_id));
            $this->session->set_flashdata('error', 'Gagal menambah anggota tim.');
        }

        redirect('admin/team');
    }

    private function _edit_team()
    {
        $id     = $this->input->post('id');
        $member = $this->Team_member_model->get_by_id($id);

        // ── Update username di tabel admin ───────────────────────
        if ($member && $member->user_id) {
            $new_username = trim($this->input->post('username'));

            if (empty($new_username)) {
                $this->session->set_flashdata('error', 'Username wajib diisi!');
                redirect('admin/team');
                return;
            }

            if (preg_match('/\s/', $new_username)) {
                $this->session->set_flashdata('error', 'Username tidak boleh mengandung spasi!');
                redirect('admin/team');
                return;
            }

            // Cek duplikat username di tabel admin, kecuali milik sendiri
            $existing = $this->db->where('username', $new_username)
                ->where('id !=', $member->user_id)
                ->count_all_results('admin');
            if ($existing > 0) {
                $this->session->set_flashdata('error', 'Username "' . htmlspecialchars($new_username) . '" sudah digunakan. Gunakan username lain.');
                redirect('admin/team');
                return;
            }

            $this->db->where('id', $member->user_id)
                ->update('admin', ['username' => $new_username]);
        }

        // ── Update data anggota tim ──────────────────────────────
        $data = array(
            'nama'          => $this->input->post('nama',          true),
            'role'          => $this->input->post('role',          true),
            'email'         => trim($this->input->post('email'))   ?: null,
            'deskripsi'     => $this->input->post('deskripsi',     true),
            'statement'     => $this->input->post('statement',     true),
            'tahun_mulai'   => $this->input->post('tahun_mulai')  ?: null,
            'total_project' => (int)$this->input->post('total_project'),
            'skills_json'   => $this->input->post('skills_json',  true) ?: '[]',
            'urutan'        => (int)$this->input->post('urutan'),
            'is_active'     => $this->input->post('is_active') ? 1 : 0,
        );

        // ── Upload foto baru (opsional) ──────────────────────────
        if (!empty($_FILES['foto']['name'])) {
            $path = './uploads/team/';
            $this->create_upload_path($path);
            $cfg = array(
                'upload_path'   => $path,
                'allowed_types' => 'jpg|jpeg|png|gif|webp',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
            );
            $this->upload->initialize($cfg);
            if ($this->upload->do_upload('foto')) {
                // Hapus foto lama
                if ($member && $member->foto && file_exists('./uploads/team/' . $member->foto)) {
                    unlink('./uploads/team/' . $member->foto);
                }
                $data['foto'] = $this->upload->data('file_name');
            }
        }

        if ($this->Team_member_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Data anggota tim berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update data tim.');
        }
        redirect('admin/team');
    }

    private function _delete_team($id)
    {
        $member = $this->Team_member_model->get_by_id($id);

        // Hapus foto jika ada
        if ($member && $member->foto && file_exists('./uploads/team/' . $member->foto)) {
            unlink('./uploads/team/' . $member->foto);
        }

        // Hapus data anggota tim
        if ($this->Team_member_model->delete($id)) {
            // Hapus akun admin terkait juga (jika ada)
            if ($member && $member->user_id) {
                $this->db->delete('admin', array('id' => $member->user_id));
            }
            $this->session->set_flashdata('success', 'Anggota tim berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus anggota tim.');
        }
        redirect('admin/team');
    }

    // ═══════════════════════════════════════════════════════════
    // DEV QUOTES — METHOD BARU
    // ═══════════════════════════════════════════════════════════
    public function dev_quotes()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_quote();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_quote();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_quote($this->uri->segment(4));
        }

        $data['page_title']      = 'Developer Quotes';
        $data['active_menu']     = 'dev_quotes';
        $data['quotes']          = $this->Dev_quote_model->get_all();
        $data['members']         = $this->Team_member_model->get_all();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/dev_quotes', $data);
    }

    private function _add_quote()
    {
        $data = array(
            'team_member_id' => (int)$this->input->post('team_member_id'),
            'quote'          => $this->input->post('quote', true),
            'urutan'         => (int)$this->input->post('urutan'),
            'is_active'      => $this->input->post('is_active') ? 1 : 0,
        );
        if ($this->Dev_quote_model->insert($data)) {
            $this->session->set_flashdata('success', 'Quote berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah quote.');
        }
        redirect('admin/dev_quotes');
    }

    private function _edit_quote()
    {
        $id   = $this->input->post('id');
        $data = array(
            'team_member_id' => (int)$this->input->post('team_member_id'),
            'quote'          => $this->input->post('quote', true),
            'urutan'         => (int)$this->input->post('urutan'),
            'is_active'      => $this->input->post('is_active') ? 1 : 0,
        );
        if ($this->Dev_quote_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Quote berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update quote.');
        }
        redirect('admin/dev_quotes');
    }

    private function _delete_quote($id)
    {
        if ($this->Dev_quote_model->delete($id)) {
            $this->session->set_flashdata('success', 'Quote berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus quote.');
        }
        redirect('admin/dev_quotes');
    }

    // ═══════════════════════════════════════════════════════════
    // RATE LIMIT MONITOR (identik dengan aslinya)
    // ═══════════════════════════════════════════════════════════
    // ═══════════════════════════════════════════════════════════
    // TECH STACK — METHOD BARU
    // ═══════════════════════════════════════════════════════════
    public function tech_stack()
    {
        $this->check_login();

        if ($this->input->post('action') == 'add') {
            $this->_add_tech();
        } elseif ($this->input->post('action') == 'edit') {
            $this->_edit_tech();
        } elseif ($this->uri->segment(3) == 'delete') {
            $this->_delete_tech($this->uri->segment(4));
        } else {
            // Jika akses langsung tanpa action, redirect ke profil
            redirect('admin/profile');
        }
    }

    private function _add_tech()
    {
        $data = array(
            'nama'      => $this->input->post('nama',    true),
            'icon'      => $this->input->post('icon',    true),
            'warna'     => $this->input->post('warna',   true) ?: '#64748b',
            'urutan'    => (int)$this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        );
        if ($this->Tech_stack_model->insert($data)) {
            $this->session->set_flashdata('success', 'Teknologi berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambah teknologi.');
        }
        redirect('admin/profile');
    }

    private function _edit_tech()
    {
        $id   = $this->input->post('id');
        $data = array(
            'nama'      => $this->input->post('nama',    true),
            'icon'      => $this->input->post('icon',    true),
            'warna'     => $this->input->post('warna',   true) ?: '#64748b',
            'urutan'    => (int)$this->input->post('urutan'),
            'is_active' => $this->input->post('is_active') ? 1 : 0,
        );
        if ($this->Tech_stack_model->update($id, $data)) {
            $this->session->set_flashdata('success', 'Teknologi berhasil diupdate!');
        } else {
            $this->session->set_flashdata('error', 'Gagal update teknologi.');
        }
        redirect('admin/profile');
    }

    private function _delete_tech($id)
    {
        if ($this->Tech_stack_model->delete($id)) {
            $this->session->set_flashdata('success', 'Teknologi berhasil dihapus!');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus teknologi.');
        }
        redirect('admin/profile');
    }

    public function rate_limit_monitor()
    {
        $this->check_login();

        $data['page_title']      = 'Rate Limit Monitor';
        $data['active_menu']     = 'rate_limit';
        $data['blocked_ips']     = $this->Rate_limit_model->get_blocked_ips();
        $data['unread_messages'] = $this->Message_model->count_unread();

        $this->load->view('admin/rate_limit_monitor', $data);
    }

    public function open_ssh()
    {
        $admin_id = (int)$this->session->userdata('admin_id');
        if ($admin_id <= 0) {
            $admin_id = (int)$this->session->userdata('gateway_admin_id');
        }

        if ($admin_id <= 0) {
            $this->client_side_redirect($this->admin_login_url(), 'Membuka halaman login...');
            return;
        }

        $token = $this->create_gateway_token('ssh', $admin_id);
        $this->client_side_redirect(
            'https://' . $this->gateway_host_for('ssh') . '/admin/ssh?token=' . rawurlencode($token),
            'Membuka Web SSH...'
        );
    }

    public function open_ftp()
    {
        $admin_id = (int)$this->session->userdata('admin_id');
        if ($admin_id <= 0) {
            $admin_id = (int)$this->session->userdata('gateway_admin_id');
        }

        if ($admin_id <= 0) {
            $this->client_side_redirect($this->admin_login_url(), 'Membuka halaman login...');
            return;
        }

        $token = $this->create_gateway_token('ftp', $admin_id);
        $this->client_side_redirect(
            'https://' . $this->gateway_host_for('ftp') . '/admin/ftp?token=' . rawurlencode($token),
            'Membuka Web FTP...'
        );
    }

    public function ssh()
    {
        if (!$this->ensure_gateway_access('ssh')) {
            return;
        }

        $data['page_title']      = 'Web SSH';
        $data['active_menu']     = 'ssh_gateway';
        $data['unread_messages'] = 0;
        $data['initial_cwd']     = '/var/www/portfolio';
        $this->load->view('admin/ssh', $data);
    }

    public function ssh_terminal_init()
    {
        if (!$this->ensure_gateway_access('ssh', true)) {
            return;
        }

        $cwd = $this->normalize_existing_directory((string)$this->input->post('cwd', false), '/var/www/portfolio');
        $runtime = $this->web_ssh_sync_runtime($this->web_ssh_get_runtime());
        $expired = empty($runtime['last_activity']) || (time() - (int)$runtime['last_activity']) > $this->admin_timeout_seconds();

        if (!$this->web_ssh_runtime_alive($runtime) || $expired) {
            $this->web_ssh_close_runtime(true);
            $runtime = $this->web_ssh_start_runtime($cwd);
            if (empty($runtime)) {
                $this->output->set_status_header(500)
                    ->set_content_type('application/json')
                    ->set_output(json_encode([
                        'status'  => 'error',
                        'message' => 'Gagal menyiapkan terminal interaktif.'
                    ]));
                return;
            }
        }

        $runtime['last_activity'] = time();
        $this->web_ssh_set_runtime($runtime);

        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'ok',
                'user'   => $runtime['run_as_user'],
                'cwd'    => $runtime['cwd'],
                'offset' => 0
            ]));
    }

    public function ssh_terminal_poll()
    {
        if (!$this->ensure_gateway_access('ssh', true)) {
            return;
        }

        $runtime = $this->web_ssh_sync_runtime($this->web_ssh_get_runtime());
        if (!$this->web_ssh_runtime_alive($runtime)) {
            $this->web_ssh_close_runtime(true);
            $this->output->set_status_header(410)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'ended',
                    'message' => 'Sesi terminal berakhir. Silakan reconnect.'
                ]));
            return;
        }

        $offset = (int)$this->input->get('offset', true);
        if ($offset < 0) {
            $offset = 0;
        }

        $log_path = $runtime['log_path'];
        $size = @filesize($log_path);
        if ($size === false) {
            $size = 0;
        }
        if ($offset > $size) {
            $offset = $size;
        }

        $chunk = '';
        $new_offset = $offset;
        if ($size > $offset) {
            $fp = @fopen($log_path, 'rb');
            if ($fp) {
                @fseek($fp, $offset);
                $to_read = min(262144, $size - $offset);
                $chunk = (string)@fread($fp, $to_read);
                @fclose($fp);
                $new_offset = $offset + strlen($chunk);
            }
        }

        $runtime['last_activity'] = time();
        $this->web_ssh_set_runtime($runtime);

        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status'      => 'ok',
                'alive'       => true,
                'offset'      => $new_offset,
                'chunk_base64' => base64_encode($chunk),
            ]));
    }

    public function ssh_terminal_input()
    {
        if (!$this->ensure_gateway_access('ssh', true)) {
            return;
        }

        $runtime = $this->web_ssh_sync_runtime($this->web_ssh_get_runtime());
        if (!$this->web_ssh_runtime_alive($runtime)) {
            $this->web_ssh_close_runtime(true);
            $this->output->set_status_header(410)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'ended',
                    'message' => 'Sesi terminal berakhir. Silakan reconnect.'
                ]));
            return;
        }

        $input_b64 = (string)$this->input->post('input_b64', false);
        $payload = base64_decode($input_b64, true);
        if ($payload === false || $payload === '') {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Input terminal kosong.'
                ]));
            return;
        }

        $fp = @fopen($runtime['fifo_path'], 'w');
        if (!$fp) {
            $this->web_ssh_close_runtime(true);
            $this->output->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Tidak dapat mengirim input ke terminal.'
                ]));
            return;
        }
        @stream_set_blocking($fp, false);
        @fwrite($fp, $payload);
        @fclose($fp);

        $runtime['last_activity'] = time();
        $this->web_ssh_set_runtime($runtime);

        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'ok'
            ]));
    }

    public function ssh_terminal_close()
    {
        if (!$this->ensure_gateway_access('ssh', true)) {
            return;
        }

        $this->web_ssh_close_runtime(true);
        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status' => 'ok'
            ]));
    }

    public function ssh_exec()
    {
        if (!$this->ensure_gateway_access('ssh', true)) {
            return;
        }

        $command = (string)$this->input->post('command', false);
        $cwd = (string)$this->input->post('cwd', false);
        $cwd = $this->normalize_existing_directory($cwd, '/var/www/portfolio');

        if (trim($command) === '') {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Command kosong']));
            return;
        }

        $wrapped = 'cd ' . escapeshellarg($cwd) . ' && { ' . $command . '; } 2>&1; __ci_rc=$?; printf "\n__CI_CWD__:%s\n" "$(pwd)"; printf "__CI_EXIT__:%s\n" "$__ci_rc"';
        $descriptorspec = [
            0 => ['pipe', 'r'],
            1 => ['pipe', 'w'],
            2 => ['pipe', 'w'],
        ];

        $process = @proc_open(['/bin/bash', '-lc', $wrapped], $descriptorspec, $pipes);
        if (!is_resource($process)) {
            $this->output->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode(['status' => 'error', 'message' => 'Gagal membuka shell process']));
            return;
        }

        @set_time_limit(0);
        @ignore_user_abort(false);
        @ini_set('display_errors', '0');
        @ini_set('log_errors', '1');
        while (ob_get_level() > 0) {
            @ob_end_clean();
        }
        @ini_set('output_buffering', 'off');
        @ini_set('zlib.output_compression', 0);
        @ini_set('implicit_flush', 1);

        header('Content-Type: text/plain; charset=UTF-8');
        header('Cache-Control: no-cache, no-store, must-revalidate');
        header('Pragma: no-cache');
        header('Expires: 0');
        header('X-Accel-Buffering: no');

        fclose($pipes[0]);
        stream_set_blocking($pipes[1], false);
        stream_set_blocking($pipes[2], false);

        $started = microtime(true);
        $max_runtime = 600; // Biar command lama tetap bisa jalan, tapi tidak infinite.
        $force_terminated = false;
        $term_exit_code = 137;
        $term_message = '';

        $running = true;
        while ($running) {
            $out = stream_get_contents($pipes[1]);
            if ($out !== false && $out !== '') {
                echo $out;
                @flush();
            }

            $err = stream_get_contents($pipes[2]);
            if ($err !== false && $err !== '') {
                echo $err;
                @flush();
            }

            $status = proc_get_status($process);
            $running = $status['running'];

            if ($running && connection_aborted()) {
                @proc_terminate($process);
                usleep(120000);
                $status_after = proc_get_status($process);
                if (!empty($status_after['running'])) {
                    @proc_terminate($process, 9);
                }
                $running = false;
                $force_terminated = true;
                $term_exit_code = 130;
                $term_message = "\n[terminated] Command dihentikan karena koneksi ditutup client.\n";
                break;
            }

            if ($running && (microtime(true) - $started) > $max_runtime) {
                @proc_terminate($process);
                usleep(120000);
                $status_after = proc_get_status($process);
                if (!empty($status_after['running'])) {
                    @proc_terminate($process, 9);
                }
                $running = false;
                $force_terminated = true;
                $term_exit_code = 124;
                $term_message = "\n[terminated] Command melebihi batas 600 detik.\n";
                break;
            }

            usleep(30000);
        }

        $remainingOut = stream_get_contents($pipes[1]);
        $remainingErr = stream_get_contents($pipes[2]);
        if ($remainingOut !== false && $remainingOut !== '') {
            echo $remainingOut;
        }
        if ($remainingErr !== false && $remainingErr !== '') {
            echo $remainingErr;
        }

        if ($force_terminated && $term_message !== '') {
            echo $term_message;
            $safe_cwd = str_replace(["\n", "\r"], '', $cwd);
            echo "__CI_CWD__:" . $safe_cwd . "\n__CI_EXIT__:" . $term_exit_code . "\n";
        }

        @flush();

        fclose($pipes[1]);
        fclose($pipes[2]);
        proc_close($process);
    }

    public function ftp()
    {
        if (!$this->ensure_gateway_access('ftp')) {
            return;
        }

        $path = rawurldecode((string)$this->input->get('path', false));
        $current_path = $this->normalize_existing_directory($path, '/');
        $ftp_notice_type = (string)$this->input->get('notice_type', true) === 'error' ? 'error' : 'success';
        $ftp_notice_message = '';

        $notice_raw = (string)$this->input->get('notice', false);
        $notice_nonce = (string)$this->input->get('n', true);
        if ($notice_raw !== '' && $notice_nonce !== '') {
            $expected_nonce = (string)$this->session->userdata('ftp_notice_nonce');
            if (hash_equals($expected_nonce, $notice_nonce)) {
                $decoded = base64_decode(strtr($notice_raw, '-_', '+/'), true);
                if ($decoded !== false) {
                    $ftp_notice_message = trim($decoded);
                }
                $this->session->unset_userdata('ftp_notice_nonce');
            }
        }

        $entries = @scandir($current_path);
        if ($entries === false) {
            if ($ftp_notice_message === '') {
                $ftp_notice_type = 'error';
                $ftp_notice_message = 'Tidak dapat membaca direktori: ' . $current_path;
            }
            $entries = [];
        }

        $items = [];
        foreach ($entries as $entry) {
            if ($entry === '.' || $entry === '..') {
                continue;
            }
            $full_path = $this->join_path($current_path, $entry);
            $is_dir = @is_dir($full_path);
            $items[] = [
                'name'      => $entry,
                'path'      => $full_path,
                'is_dir'    => $is_dir,
                'size'      => $is_dir ? null : @filesize($full_path),
                'modified'  => @filemtime($full_path),
                'perms'     => @substr(sprintf('%o', @fileperms($full_path)), -4),
            ];
        }

        usort($items, function ($a, $b) {
            if ($a['is_dir'] !== $b['is_dir']) {
                return $a['is_dir'] ? -1 : 1;
            }
            return strcasecmp($a['name'], $b['name']);
        });

        $parent_path = $current_path === '/' ? null : dirname($current_path);
        if ($parent_path === '\\' || $parent_path === '.') {
            $parent_path = '/';
        }

        $data['page_title']      = 'Web FTP';
        $data['active_menu']     = 'ftp_gateway';
        $data['unread_messages'] = 0;
        $data['current_path']    = $current_path;
        $data['parent_path']     = $parent_path;
        $data['items']           = $items;
        $data['ftp_notice_type'] = $ftp_notice_type;
        $data['ftp_notice_message'] = $ftp_notice_message;

        $this->load->view('admin/ftp', $data);
    }

    public function ftp_action()
    {
        if (!$this->ensure_gateway_access('ftp')) {
            return;
        }

        $action = (string)$this->input->post('action', true);
        $current_path = $this->normalize_existing_directory((string)$this->input->post('current_path', false), '/');
        $notice_type = 'success';
        $notice_message = '';

        if ($action === 'upload') {
            $files = [];
            if (isset($_FILES['upload_file'])) {
                $raw = $_FILES['upload_file'];
                if (is_array($raw['name'] ?? null)) {
                    $count = count($raw['name']);
                    for ($i = 0; $i < $count; $i++) {
                        $files[] = [
                            'name'     => (string)($raw['name'][$i] ?? ''),
                            'tmp_name' => (string)($raw['tmp_name'][$i] ?? ''),
                            'error'    => (int)($raw['error'][$i] ?? UPLOAD_ERR_NO_FILE),
                        ];
                    }
                } else {
                    $files[] = [
                        'name'     => (string)($raw['name'] ?? ''),
                        'tmp_name' => (string)($raw['tmp_name'] ?? ''),
                        'error'    => (int)($raw['error'] ?? UPLOAD_ERR_NO_FILE),
                    ];
                }
            }

            if (empty($files)) {
                $notice_type = 'error';
                $notice_message = 'Pilih file upload terlebih dahulu.';
            } else {
                $uploaded = 0;
                $replaced = 0;
                $failed = 0;

                foreach ($files as $file) {
                    $name = basename((string)$file['name']);
                    if ($name === '' || $file['error'] === UPLOAD_ERR_NO_FILE) {
                        continue;
                    }

                    if ($file['error'] !== UPLOAD_ERR_OK || !is_uploaded_file($file['tmp_name'])) {
                        $failed++;
                        continue;
                    }

                    $target = $this->join_path($current_path, $name);
                    if (@is_dir($target)) {
                        $failed++;
                        continue;
                    }

                    $is_replace = @file_exists($target);
                    if ($is_replace && !@unlink($target)) {
                        $failed++;
                        continue;
                    }

                    if (@move_uploaded_file($file['tmp_name'], $target)) {
                        $uploaded++;
                        if ($is_replace) {
                            $replaced++;
                        }
                    } else {
                        $failed++;
                    }
                }

                if ($uploaded > 0) {
                    $msg = $uploaded . ' file berhasil diupload';
                    if ($replaced > 0) {
                        $msg .= ' (' . $replaced . ' file direplace)';
                    }
                    if ($failed > 0) {
                        $msg .= ', ' . $failed . ' file gagal';
                    }
                    $notice_type = 'success';
                    $notice_message = $msg . '.';
                } else {
                    $notice_type = 'error';
                    $notice_message = 'Upload gagal. Pastikan file valid dan dapat ditulis.';
                }
            }
        } elseif ($action === 'rename') {
            $old_name = (string)$this->input->post('old_name', false);
            $new_name = (string)$this->input->post('new_name', false);
            $source = $this->join_path($current_path, ltrim($old_name, '/'));
            $target = $this->join_path($current_path, ltrim($new_name, '/'));
            if ($new_name === '') {
                $notice_type = 'error';
                $notice_message = 'Nama baru tidak boleh kosong.';
            } elseif (@rename($source, $target)) {
                $notice_type = 'success';
                $notice_message = 'Berhasil rename item.';
            } else {
                $notice_type = 'error';
                $notice_message = 'Gagal rename item.';
            }
        } elseif ($action === 'delete') {
            $target_name = (string)$this->input->post('target_name', false);
            $target = $this->join_path($current_path, ltrim($target_name, '/'));
            if ($target === '/' || $target === '') {
                $notice_type = 'error';
                $notice_message = 'Direktori root tidak bisa dihapus.';
            } elseif ($this->delete_path_recursive($target)) {
                $notice_type = 'success';
                $notice_message = 'Berhasil menghapus item.';
            } else {
                $notice_type = 'error';
                $notice_message = 'Gagal menghapus item.';
            }
        } elseif ($action === 'delete_selected') {
            $target_names = $this->input->post('target_names', false);
            if (!is_array($target_names)) {
                $target_names = [];
            }

            $target_names = array_values(array_unique(array_filter(array_map(function ($name) {
                return basename((string)$name);
            }, $target_names), function ($name) {
                return $name !== '' && $name !== '.' && $name !== '..';
            })));

            if (empty($target_names)) {
                $notice_type = 'error';
                $notice_message = 'Tidak ada item terpilih untuk dihapus.';
            } else {
                $success_count = 0;
                $failed_count = 0;

                foreach ($target_names as $target_name) {
                    $target = $this->join_path($current_path, $target_name);
                    if ($target === '/' || $target === '') {
                        $failed_count++;
                        continue;
                    }

                    if ($this->delete_path_recursive($target)) {
                        $success_count++;
                    } else {
                        $failed_count++;
                    }
                }

                if ($success_count > 0) {
                    $notice_type = 'success';
                    $notice_message = 'Berhasil menghapus ' . $success_count . ' item';
                    if ($failed_count > 0) {
                        $notice_message .= ', ' . $failed_count . ' gagal';
                    }
                    $notice_message .= '.';
                } else {
                    $notice_type = 'error';
                    $notice_message = 'Gagal menghapus item terpilih.';
                }
            }
        } else {
            $notice_type = 'error';
            $notice_message = 'Aksi tidak dikenali.';
        }

        $params = ['path' => $current_path];
        if ($notice_message !== '') {
            $nonce = bin2hex(random_bytes(8));
            $this->session->set_userdata('ftp_notice_nonce', $nonce);
            $params['notice_type'] = $notice_type;
            $params['notice'] = rtrim(strtr(base64_encode($notice_message), '+/', '-_'), '=');
            $params['n'] = $nonce;
        }

        $query = http_build_query($params);
        redirect('https://' . $this->gateway_host_for('ftp') . '/admin/ftp?' . $query, 'location', 302);
    }

    public function ftp_download()
    {
        if (!$this->ensure_gateway_access('ftp')) {
            return;
        }

        $file_path = rawurldecode((string)$this->input->get('file', false));
        $real = @realpath($file_path);

        if ($real === false || !@is_file($real) || !@is_readable($real)) {
            show_error('File tidak ditemukan atau tidak dapat diakses.', 404);
            return;
        }

        $filename = basename($real);
        $this->ftp_output_file_download($real, $filename);
    }

    public function ftp_download_selected()
    {
        if (!$this->ensure_gateway_access('ftp')) {
            return;
        }

        $path = rawurldecode((string)$this->input->get('path', false));
        $current_path = $this->normalize_existing_directory($path, '/');
        $base_real = @realpath($current_path);
        if ($base_real === false || !@is_dir($base_real)) {
            show_error('Path tidak valid.', 400);
            return;
        }

        $selected = $this->input->get('selected', false);
        if (!is_array($selected)) {
            $selected = [];
        }

        $selected = array_values(array_unique(array_filter(array_map(function ($name) {
            return basename((string)$name);
        }, $selected), function ($name) {
            return $name !== '' && $name !== '.' && $name !== '..';
        })));

        if (empty($selected)) {
            show_error('Tidak ada item terpilih untuk diunduh.', 400);
            return;
        }

        $resolved_items = [];
        foreach ($selected as $name) {
            $candidate = $this->join_path($base_real, $name);
            $real = @realpath($candidate);
            if ($real === false) {
                continue;
            }
            if (!$this->ftp_path_within_base($real, $base_real)) {
                continue;
            }
            if (!@is_readable($real)) {
                continue;
            }
            $resolved_items[] = [
                'name' => $name,
                'path' => $real,
                'is_dir' => @is_dir($real),
            ];
        }

        if (empty($resolved_items)) {
            show_error('Item tidak dapat diakses.', 404);
            return;
        }

        if (count($resolved_items) === 1 && !$resolved_items[0]['is_dir']) {
            $this->ftp_output_file_download($resolved_items[0]['path'], $resolved_items[0]['name']);
            return;
        }

        if (!class_exists('ZipArchive')) {
            show_error('ZipArchive tidak tersedia di server.', 500);
            return;
        }

        $zip_tmp = rtrim((string)sys_get_temp_dir(), '/') . '/ftp_download_' . bin2hex(random_bytes(8)) . '.zip';
        $zip = new ZipArchive();
        $open = $zip->open($zip_tmp, ZipArchive::CREATE | ZipArchive::OVERWRITE);
        if ($open !== true) {
            show_error('Gagal membuat arsip zip.', 500);
            return;
        }

        $added_count = 0;
        foreach ($resolved_items as $item) {
            $added_count += $this->ftp_add_path_to_zip($zip, $item['path'], $item['name']);
        }
        $zip->close();

        if ($added_count <= 0 || !@is_file($zip_tmp)) {
            @unlink($zip_tmp);
            show_error('Tidak ada file valid untuk diunduh.', 404);
            return;
        }

        $zip_name = 'ftp_selection_' . date('Ymd_His') . '.zip';
        header('Content-Description: File Transfer');
        header('Content-Type: application/zip');
        header('Content-Disposition: attachment; filename="' . $zip_name . '"');
        header('Content-Length: ' . filesize($zip_tmp));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        readfile($zip_tmp);
        @unlink($zip_tmp);
        exit;
    }

    public function ftp_file_read()
    {
        if (!$this->ensure_gateway_access('ftp', true)) {
            return;
        }

        $file_path = rawurldecode((string)$this->input->get('file', false));
        $real = @realpath($file_path);
        if ($real === false || !@is_file($real) || !@is_readable($real)) {
            $this->output->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'File tidak ditemukan atau tidak bisa dibaca.'
                ]));
            return;
        }

        $size = @filesize($real);
        if ($size !== false && $size > 2 * 1024 * 1024) {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'File terlalu besar untuk editor (maks 2MB).'
                ]));
            return;
        }

        $sample = (string)@file_get_contents($real, false, null, 0, 8192);
        if ($this->looks_binary($sample)) {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'File terdeteksi biner, tidak bisa diedit di text editor.'
                ]));
            return;
        }

        $content = @file_get_contents($real);
        if ($content === false) {
            $this->output->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Gagal membaca konten file.'
                ]));
            return;
        }

        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status'   => 'ok',
                'path'     => $real,
                'filename' => basename($real),
                'writable' => @is_writable($real),
                'content'  => $content
            ]));
    }

    public function ftp_file_save()
    {
        if (!$this->ensure_gateway_access('ftp', true)) {
            return;
        }

        $file_path = (string)$this->input->post('file_path', false);
        $content = (string)$this->input->post('content', false);

        $real = @realpath($file_path);
        if ($real === false || !@is_file($real)) {
            $this->output->set_status_header(404)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'File target tidak ditemukan.'
                ]));
            return;
        }

        if (!@is_writable($real)) {
            $this->output->set_status_header(403)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'File tidak punya izin tulis.'
                ]));
            return;
        }

        if (strlen($content) > 3 * 1024 * 1024) {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Konten terlalu besar (maks 3MB).'
                ]));
            return;
        }

        if ($this->looks_binary(substr($content, 0, 8192))) {
            $this->output->set_status_header(422)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Konten terdeteksi biner, simpan dibatalkan.'
                ]));
            return;
        }

        $written = @file_put_contents($real, $content, LOCK_EX);
        if ($written === false) {
            $this->output->set_status_header(500)
                ->set_content_type('application/json')
                ->set_output(json_encode([
                    'status'  => 'error',
                    'message' => 'Gagal menyimpan file.'
                ]));
            return;
        }

        $this->output->set_content_type('application/json')
            ->set_output(json_encode([
                'status'  => 'ok',
                'message' => 'File berhasil disimpan.',
                'bytes'   => $written
            ]));
    }

    private function normalize_existing_directory($path, $fallback = '/')
    {
        $path = str_replace("\0", '', (string)$path);
        if ($path === '') {
            return is_dir($fallback) ? $fallback : '/';
        }

        if ($path[0] !== '/') {
            $path = '/' . $path;
        }

        $real = @realpath($path);
        if ($real !== false && @is_dir($real)) {
            return $real;
        }

        if (@is_dir($path)) {
            return rtrim($path, '/') ?: '/';
        }

        return is_dir($fallback) ? $fallback : '/';
    }

    private function join_path($base, $name)
    {
        $base = rtrim((string)$base, '/');
        if ($base === '') {
            $base = '/';
        }
        $name = ltrim((string)$name, '/');
        if ($base === '/') {
            return '/' . $name;
        }
        return $base . '/' . $name;
    }

    private function ftp_path_within_base($path, $base_real)
    {
        $path = rtrim((string)$path, '/');
        $base_real = rtrim((string)$base_real, '/');
        if ($base_real === '') {
            $base_real = '/';
        }
        if ($path === '') {
            $path = '/';
        }
        if ($base_real === '/') {
            return strpos($path, '/') === 0;
        }
        return ($path === $base_real) || (strpos($path, $base_real . '/') === 0);
    }

    private function ftp_output_file_download($real_path, $filename)
    {
        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Content-Length: ' . filesize($real_path));
        header('Cache-Control: must-revalidate');
        header('Pragma: public');
        readfile($real_path);
        exit;
    }

    private function ftp_add_path_to_zip(ZipArchive $zip, $path, $entry_name)
    {
        $entry_name = ltrim(str_replace('\\', '/', (string)$entry_name), '/');
        if ($entry_name === '') {
            return 0;
        }

        if (@is_file($path)) {
            $zip->addFile($path, $entry_name);
            return 1;
        }

        if (!@is_dir($path)) {
            return 0;
        }

        $added = 1;
        $zip->addEmptyDir($entry_name);
        $items = @scandir($path);
        if ($items === false) {
            return $added;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $child_path = $this->join_path($path, $item);
            $child_entry = $entry_name . '/' . $item;
            $added += $this->ftp_add_path_to_zip($zip, $child_path, $child_entry);
        }

        return $added;
    }

    private function delete_path_recursive($path)
    {
        if (!file_exists($path)) {
            return false;
        }

        if (!is_dir($path) || is_link($path)) {
            return @unlink($path);
        }

        $items = @scandir($path);
        if ($items === false) {
            return false;
        }

        foreach ($items as $item) {
            if ($item === '.' || $item === '..') {
                continue;
            }
            $child = $this->join_path($path, $item);
            if (!$this->delete_path_recursive($child)) {
                return false;
            }
        }

        return @rmdir($path);
    }

    private function looks_binary($sample)
    {
        if ($sample === '') {
            return false;
        }
        if (strpos($sample, "\0") !== false) {
            return true;
        }

        $len = strlen($sample);
        $non_printable = 0;
        for ($i = 0; $i < $len; $i++) {
            $ord = ord($sample[$i]);
            $is_control = ($ord < 32 && !in_array($ord, [9, 10, 13], true));
            if ($is_control) {
                $non_printable++;
            }
        }

        return $len > 0 && (($non_printable / $len) > 0.2);
    }

    private function web_ssh_session_key()
    {
        return 'web_ssh_runtime';
    }

    private function web_ssh_base_dir()
    {
        return rtrim((string)sys_get_temp_dir(), '/') . '/portfolio_webssh';
    }

    private function web_ssh_get_runtime()
    {
        $runtime = $this->session->userdata($this->web_ssh_session_key());
        return is_array($runtime) ? $runtime : [];
    }

    private function web_ssh_set_runtime(array $runtime)
    {
        $this->session->set_userdata($this->web_ssh_session_key(), $runtime);
    }

    private function web_ssh_is_pid_running($pid)
    {
        $pid = (int)$pid;
        if ($pid <= 0) {
            return false;
        }

        if (function_exists('posix_kill')) {
            return @posix_kill($pid, 0);
        }

        $check = trim((string)@shell_exec('kill -0 ' . $pid . ' >/dev/null 2>&1; echo $?'));
        return $check === '0';
    }

    private function web_ssh_find_terminal_pid(array $runtime)
    {
        if (empty($runtime['log_path'])) {
            return 0;
        }
        $log_path = (string)$runtime['log_path'];
        if ($log_path === '') {
            return 0;
        }

        $pattern = 'script -qf ' . $log_path . ' -c ';
        $raw = trim((string)@shell_exec('pgrep -f ' . escapeshellarg($pattern) . ' 2>/dev/null'));
        if ($raw === '') {
            return 0;
        }

        $parts = preg_split('/\s+/', $raw);
        if (!is_array($parts)) {
            return 0;
        }
        foreach ($parts as $part) {
            $pid = (int)$part;
            if ($pid > 0 && $this->web_ssh_is_pid_running($pid)) {
                return $pid;
            }
        }

        return 0;
    }

    private function web_ssh_sync_runtime(array $runtime)
    {
        if (empty($runtime)) {
            return [];
        }

        $pid = isset($runtime['pid']) ? (int)$runtime['pid'] : 0;
        if ($pid > 0 && $this->web_ssh_is_pid_running($pid)) {
            return $runtime;
        }

        $fallback_pid = $this->web_ssh_find_terminal_pid($runtime);
        if ($fallback_pid > 0) {
            $runtime['pid'] = $fallback_pid;
        }

        return $runtime;
    }

    private function web_ssh_runtime_alive(array $runtime)
    {
        if (empty($runtime['pid']) || empty($runtime['fifo_path']) || empty($runtime['log_path'])) {
            return false;
        }
        if (!file_exists($runtime['fifo_path']) || !file_exists($runtime['log_path'])) {
            return false;
        }
        $pid = (int)$runtime['pid'];
        if ($pid > 0 && $this->web_ssh_is_pid_running($pid)) {
            return true;
        }

        return $this->web_ssh_find_terminal_pid($runtime) > 0;
    }

    private function web_ssh_start_runtime($cwd)
    {
        $base = $this->web_ssh_base_dir();
        if (!is_dir($base) && !@mkdir($base, 0711, true)) {
            return [];
        }
        @chmod($base, 0711);

        $session_id = bin2hex(random_bytes(16));
        $dir = $base . '/' . $session_id;
        if (!@mkdir($dir, 0711, true) && !is_dir($dir)) {
            return [];
        }
        @chmod($dir, 0711);

        $fifo = $dir . '/input.fifo';
        $log = $dir . '/output.log';
        $rc = $dir . '/bashrc';

        @touch($log);
        @chmod($log, 0666);

        $rc_content = implode("\n", [
            'export TERM=xterm-256color',
            'export COLORTERM=truecolor',
            'set -o ignoreeof',
            'exit(){ echo "[blocked] Command exit dinonaktifkan di Web SSH."; }',
            'cd ' . escapeshellarg($cwd),
            ''
        ]);
        @file_put_contents($rc, $rc_content);
        @chmod($rc, 0644);

        $mkfifo_cmd = 'mkfifo ' . escapeshellarg($fifo) . ' >/dev/null 2>&1';
        @exec($mkfifo_cmd, $mkfifo_out, $mkfifo_code);
        if ((int)$mkfifo_code !== 0) {
            $this->delete_path_recursive($dir);
            return [];
        }
        @chmod($fifo, 0666);

        $run_as_user = trim((string)@shell_exec('id -un 2>/dev/null'));
        $runner = '/bin/bash -lc ';

        $sudo_available = trim((string)@shell_exec('sudo -n -u panha_chan /usr/bin/env true >/dev/null 2>&1; echo $?')) === '0';
        if ($sudo_available) {
            $runner = 'sudo -n -u panha_chan /bin/bash -lc ';
            $run_as_user = 'panha_chan';
        }

        $shell_cmd = '/bin/bash --noprofile --rcfile ' . escapeshellarg($rc) . ' -i';
        $pipeline = 'cat ' . escapeshellarg($fifo) . ' | script -qf ' . escapeshellarg($log) . ' -c ' . escapeshellarg($shell_cmd) . ' >/dev/null 2>&1';
        $start_cmd = 'nohup ' . $runner . escapeshellarg($pipeline) . ' >/dev/null 2>&1 & echo $!';
        $pid = (int)trim((string)@shell_exec($start_cmd));

        if ($pid <= 0) {
            $this->delete_path_recursive($dir);
            return [];
        }

        $alive = false;
        for ($i = 0; $i < 20; $i++) {
            if ($this->web_ssh_is_pid_running($pid)) {
                $alive = true;
                break;
            }
            usleep(100000);
        }
        if (!$alive) {
            $this->delete_path_recursive($dir);
            return [];
        }

        // Pegang writer FIFO agar pembaca tidak EOF saat request input buka/tutup FD berulang.
        $hold_cmd = 'nohup /bin/bash -lc ' . escapeshellarg('exec 3>' . escapeshellarg($fifo) . '; while true; do sleep 3600; done') . ' >/dev/null 2>&1 & echo $!';
        $fifo_hold_pid = (int)trim((string)@shell_exec($hold_cmd));

        return [
            'id'            => $session_id,
            'dir'           => $dir,
            'fifo_path'     => $fifo,
            'log_path'      => $log,
            'pid'           => $pid,
            'fifo_hold_pid' => $fifo_hold_pid,
            'cwd'           => $cwd,
            'run_as_user'   => $run_as_user ?: 'unknown',
            'started_at'    => time(),
            'last_activity' => time(),
        ];
    }

    private function web_ssh_close_runtime($clear_session = false)
    {
        $runtime = $this->web_ssh_sync_runtime($this->web_ssh_get_runtime());
        $terminal_pid = $this->web_ssh_find_terminal_pid($runtime);
        $pid_alive = (!empty($runtime['pid']) && $this->web_ssh_is_pid_running((int)$runtime['pid'])) || ($terminal_pid > 0);

        if ($pid_alive && !empty($runtime['fifo_path']) && @file_exists($runtime['fifo_path'])) {
            $fp = @fopen($runtime['fifo_path'], 'w');
            if ($fp) {
                @fwrite($fp, "builtin exit\n");
                @fclose($fp);
            }
        }

        $pids_to_kill = [];
        if (!empty($runtime['pid'])) {
            $pids_to_kill[] = (int)$runtime['pid'];
        }
        if ($terminal_pid > 0) {
            $pids_to_kill[] = (int)$terminal_pid;
        }
        $pids_to_kill = array_values(array_unique(array_filter($pids_to_kill)));

        foreach ($pids_to_kill as $pid) {
            @exec('kill ' . $pid . ' >/dev/null 2>&1');
            usleep(120000);
            if ($this->web_ssh_is_pid_running($pid)) {
                @exec('kill -9 ' . $pid . ' >/dev/null 2>&1');
            }
        }

        if (!empty($runtime['fifo_hold_pid'])) {
            $hold_pid = (int)$runtime['fifo_hold_pid'];
            if ($hold_pid > 0) {
                @exec('kill ' . $hold_pid . ' >/dev/null 2>&1');
            }
        }

        if (!empty($runtime['dir']) && strpos($runtime['dir'], $this->web_ssh_base_dir()) === 0) {
            $this->delete_path_recursive($runtime['dir']);
        }

        if ($clear_session) {
            $this->session->unset_userdata($this->web_ssh_session_key());
        }
    }
}
