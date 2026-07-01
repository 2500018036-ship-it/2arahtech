<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['upload', 'form_validation', 'session']);
        $this->load->model([
            'Profile_model',
            'Project_model',
            'Skill_model',
            'Certificate_model',
            'Social_model',
            'Rate_limit_model',
            'Message_model',
            'Service_model',
            'Pricing_model',
            'Testimonial_model',
            'Team_member_model',
            'Dev_quote_model',
            'Tech_stack_model',
        ]);
        $this->load->helper(['url', 'form']);
    }

    public function index()
    {
        $data['profile']       = $this->Profile_model->get_profile();
        $data['skills']        = $this->Skill_model->get_all();
        $data['projects']      = $this->Project_model->get_published(); // only published
        $data['social_links']  = $this->Social_model->get_all();
        $data['services']      = $this->Service_model->get_all(true);  // active only
        $data['pricing']       = $this->Pricing_model->get_all(true);  // active only
        $data['testimonials']  = $this->Testimonial_model->get_all(true);

        $data['team_members']  = $this->Team_member_model->get_all(true);
        $data['dev_quotes']    = $this->Dev_quote_model->get_all(true);
        $data['tech_stacks']   = $this->Tech_stack_model->get_all(true); // active only

        // Decode JSON fitur untuk setiap service & pricing
        foreach ($data['services'] as &$svc) {
            $svc = $this->Service_model->decode_fitur($svc);
        }
        foreach ($data['pricing'] as &$pkg) {
            $pkg = $this->Pricing_model->decode_fitur($pkg);
        }

        $data['seo'] = $this->build_home_seo($data['profile'], $data['social_links']);

        $this->load->view('home', $data);
    }

    /* ──────────────────────────────────────────────────────────
     * TESTIMONIAL FORM (Client-facing)
     * ─────────────────────────────────────────────────────── */

    /**
     * Display testimonial form for client (accessed via unique token URL)
     */
    public function testimonial_form($token = null)
    {
        if (!$token) {
            show_404();
            return;
        }

        $data['profile'] = $this->Profile_model->get_profile();
        $data['token']   = $token;

        // Check if token exists in DB
        $existing = $this->Testimonial_model->get_by_token($token);

        if (!$existing) {
            // Token not found — invalid link
            $data['invalid_token'] = true;
            $data['token_used']    = false;
        } elseif (!empty($existing->isi)) {
            // Token already used (has content)
            $data['token_used']    = true;
            $data['invalid_token'] = false;
        } else {
            // Token valid, not yet used
            $data['token_used']    = false;
            $data['invalid_token'] = false;
        }

        $this->load->view('testimonial_form', $data);
    }

    /**
     * Process testimonial form submission
     */
    public function submit_testimonial()
    {
        $token = $this->input->post('token', true);

        if (!$token) {
            show_404();
            return;
        }

        // Validate token exists and is unused
        $existing = $this->Testimonial_model->get_by_token($token);
        if (!$existing || !empty($existing->isi)) {
            $this->session->set_flashdata('testi_error', 'Link testimoni tidak valid atau sudah digunakan.');
            redirect('testimoni/' . $token);
            return;
        }

        // Rate limiting
        $ip_address = $this->input->ip_address();
        if ($this->Rate_limit_model->is_blocked($ip_address)) {
            $block_time     = $this->Rate_limit_model->get_block_time($ip_address);
            $remaining_time = strtotime($block_time) - time();
            $minutes        = ceil($remaining_time / 60);
            $this->session->set_flashdata(
                'testi_error',
                "Terlalu banyak percobaan. Silakan coba lagi dalam {$minutes} menit."
            );
            redirect('testimoni/' . $token);
            return;
        }

        // Validation
        $this->form_validation->set_rules('nama', 'Nama', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('isi',  'Testimoni', 'required|trim|max_length[1000]');

        if ($this->form_validation->run() == FALSE) {
            $this->Rate_limit_model->record_attempt($ip_address);
            $this->session->set_flashdata('testi_error', validation_errors('', ''));
            redirect('testimoni/' . $token);
            return;
        }

        // Prepare data
        $data = [
            'nama'       => $this->input->post('nama',       true),
            'jabatan'    => $this->input->post('jabatan',    true),
            'perusahaan' => $this->input->post('perusahaan', true),
            'isi'        => $this->input->post('isi',        true),
            'rating'     => (int) $this->input->post('rating') ?: 5,
            'is_active'  => 0, // Needs admin approval
            'source'     => 'client',
        ];

        // Handle photo upload
        if (!empty($_FILES['foto']['name'])) {
            $upload_path = './uploads/testimonials/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|gif',
                'max_size'      => 1024,
                'encrypt_name'  => TRUE,
            ];
            $this->upload->initialize($config);
            if ($this->upload->do_upload('foto')) {
                $data['foto'] = $this->upload->data('file_name');
            }
            // Silently skip if upload fails — foto is optional
        }

        // Update the existing placeholder record with client data
        if ($this->Testimonial_model->update($existing->id, $data)) {
            $this->Rate_limit_model->reset_attempts($ip_address);

            // Show success page
            $success_data['profile'] = $this->Profile_model->get_profile();
            $this->load->view('testimonial_success', $success_data);
            return;
        }

        $this->Rate_limit_model->record_attempt($ip_address);
        $this->session->set_flashdata('testi_error', 'Gagal mengirim testimoni. Silakan coba lagi.');
        redirect('testimoni/' . $token);
    }

    /* ──────────────────────────────────────────────────────────
     * DOWNLOAD CV / COMPANY PROFILE
     * ─────────────────────────────────────────────────────── */
    public function download_cv()
    {
        $profile = $this->Profile_model->get_profile();
        if ($profile && $profile->cv_file) {
            $file_path = './uploads/cv/' . $profile->cv_file;
            if (file_exists($file_path)) {
                $this->load->helper('download');
                $ext           = pathinfo($profile->cv_file, PATHINFO_EXTENSION);
                $bisnis        = $profile->nama_bisnis ?? $profile->nama_lengkap;
                $download_name = 'CompanyProfile_' . str_replace(' ', '_', $bisnis) . '.' . $ext;
                force_download($download_name, file_get_contents($file_path));
                return;
            }
        }
        show_404();
    }
    public function send_message()
    {
        $this->load->model('Rate_limit_model');
        $ip_address = $this->input->ip_address();

        // Rate limit check
        if ($this->Rate_limit_model->is_blocked($ip_address)) {
            $block_time      = $this->Rate_limit_model->get_block_time($ip_address);
            $remaining_time  = strtotime($block_time) - time();
            $minutes         = ceil($remaining_time / 60);
            $this->session->set_flashdata(
                'contact_error',
                "Anda telah mencoba terlalu banyak. Silakan coba lagi dalam {$minutes} menit."
            );
            redirect('home#contact');
            return;
        }

        // Validation
        $this->form_validation->set_rules('nama',   'Nama',    'required|trim');
        $this->form_validation->set_rules('email',  'Email',   'required|valid_email|trim');
        $this->form_validation->set_rules('subjek', 'Layanan', 'required|trim');
        $this->form_validation->set_rules('pesan',  'Pesan',   'required|trim');

        if ($this->form_validation->run() == FALSE) {
            $this->Rate_limit_model->record_attempt($ip_address);
            $remaining  = $this->Rate_limit_model->get_remaining_attempts($ip_address);
            $error_msg  = validation_errors();
            if ($remaining > 0) {
                $error_msg .= "<br><small>Sisa percobaan: {$remaining}x</small>";
            }
            $this->session->set_flashdata('contact_error', $error_msg);
            redirect('home#contact');
            return;
        }

        $data = [
            'nama'     => $this->input->post('nama',   true),
            'email'    => $this->input->post('email',  true),
            'subjek'   => $this->input->post('subjek', true),
            'pesan'    => $this->input->post('pesan',  true),
            'status'   => 'baru',
            'lampiran' => null,
        ];

        // Handle file upload
        if (!empty($_FILES['lampiran']['name'])) {
            $upload_path = './uploads/messages/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }
            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'pdf|doc|docx|jpg|jpeg|png|gif',
                'max_size'      => 2048,
                'encrypt_name'  => true,
            ];
            $this->upload->initialize($config);
            if ($this->upload->do_upload('lampiran')) {
                $data['lampiran'] = $this->upload->data('file_name');
            } else {
                $this->Rate_limit_model->record_attempt($ip_address);
                $this->session->set_flashdata(
                    'contact_error',
                    'Upload lampiran gagal: ' . $this->upload->display_errors('', '')
                );
                redirect('home#contact');
                return;
            }
        }

        if ($this->Message_model->insert($data)) {
            $this->Rate_limit_model->reset_attempts($ip_address);
            $this->session->set_flashdata(
                'contact_success',
                'Pesan Anda berhasil dikirim! Kami akan merespon dalam 1×24 jam.'
            );
        } else {
            $this->Rate_limit_model->record_attempt($ip_address);
            $this->session->set_flashdata('contact_error', 'Gagal mengirim pesan. Silakan coba lagi.');
        }

        redirect('home#contact');
    }



    /* ──────────────────────────────────────────────────────────
     * PROJECT / PORTFOLIO DETAIL
     * ─────────────────────────────────────────────────────── */
    public function project_detail($id)
    {
        $data['project']      = $this->Project_model->get_by_id($id);
        if (!$data['project']) {
            show_404();
            return;
        }
        $this->load->model('Project_detail_model');
        $data['detail']       = $this->Project_detail_model->get_by_project_id($id);
        $data['profile']      = $this->Profile_model->get_profile();
        $data['social_links'] = $this->Social_model->get_all();
        $data['seo']          = $this->build_project_seo($data['project'], $data['profile']);

        $this->load->view('project_details', $data);
    }

    public function robots()
    {
        $sitemap = $this->absolute_url('sitemap.xml');
        $content = "User-agent: *\n";
        $content .= "Allow: /\n";
        $content .= "Disallow: /admin\n";
        $content .= "Disallow: /admin/\n";
        $content .= "Sitemap: {$sitemap}\n";

        $this->output
            ->set_content_type('text/plain', 'utf-8')
            ->set_output($content);
    }

    public function sitemap()
    {
        $urls = [];
        $urls[] = [
            'loc' => $this->absolute_url(''),
            'changefreq' => 'weekly',
            'priority' => '1.0',
            'lastmod' => date('c'),
        ];
        $landing_paths = [
            'jasa-design-web',
            'jasa-design-apps',
            'jasa-pembuatan-web',
            'jasa-pembuatan-app',
            'jasa-pembuatan-website',
            'jasa-pembuatan-aplikasi',
        ];
        foreach ($landing_paths as $path) {
            $urls[] = [
                'loc' => $this->absolute_url($path),
                'changefreq' => 'weekly',
                'priority' => '0.9',
                'lastmod' => date('c'),
            ];
        }

        $projects = $this->Project_model->get_published();
        foreach ($projects as $project) {
            $lastmod = !empty($project->created_at) ? date('c', strtotime($project->created_at)) : date('c');
            $urls[] = [
                'loc' => $this->absolute_url('home/project_detail/' . (int) $project->id),
                'changefreq' => 'monthly',
                'priority' => '0.8',
                'lastmod' => $lastmod,
            ];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $url) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($url['loc'], ENT_XML1, 'UTF-8') . "</loc>\n";
            $xml .= '    <lastmod>' . htmlspecialchars($url['lastmod'], ENT_XML1, 'UTF-8') . "</lastmod>\n";
            $xml .= '    <changefreq>' . htmlspecialchars($url['changefreq'], ENT_XML1, 'UTF-8') . "</changefreq>\n";
            $xml .= '    <priority>' . htmlspecialchars($url['priority'], ENT_XML1, 'UTF-8') . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        $this->output
            ->set_content_type('application/xml', 'utf-8')
            ->set_output($xml);
    }

    private function build_home_seo($profile, $social_links = [])
    {
        $raw_site_name = trim(($profile->nama_bisnis ?? '') ?: ($profile->nama_lengkap ?? 'Tech'));
        $site_name = $this->normalize_brand_name($raw_site_name);
        $tagline = trim(($profile->tagline ?? '') ?: 'Jasa Design Web, Apps, dan Pembuatan Website Profesional');
        $desc_raw = ($profile->hero_desc ?? '') ?: ($profile->deskripsi ?? '') ?: $tagline;
        $keyword_targets = $this->get_keyword_targets();
        $keywords_text = implode(', ', $keyword_targets);
        $primary_home_description = $site_name . ' menyediakan jasa design web, jasa design apps, jasa pembuatan web, dan jasa pembuatan app untuk UMKM dan bisnis yang ingin go digital di Indonesia.';
        $description = $this->build_meta_description(
            $primary_home_description . ' ' . $desc_raw,
            $tagline,
            160
        );
        $canonical = $this->absolute_url('');
        $og_image = !empty($profile->logo)
            ? $this->absolute_url('uploads/logo/' . $profile->logo)
            : $this->absolute_url('uploads/profile/' . ($profile->foto ?? ''));

        $same_as = [];
        if (!empty($social_links)) {
            foreach ($social_links as $social) {
                if (!empty($social->url)) {
                    $same_as[] = trim($social->url);
                }
            }
        }

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'Organization',
                    '@id' => $canonical . '#organization',
                    'name' => $site_name,
                    'alternateName' => ['2arah tech', '2 arah tech', '2arah'],
                    'url' => $canonical,
                    'logo' => $og_image,
                    'sameAs' => $same_as,
                ],
                [
                    '@type' => 'WebSite',
                    '@id' => $canonical . '#website',
                    'url' => $canonical,
                    'name' => $site_name,
                    'inLanguage' => 'id-ID',
                    'description' => $description,
                    'publisher' => ['@id' => $canonical . '#organization'],
                    'keywords' => $keywords_text,
                ],
                [
                    '@type' => 'ProfessionalService',
                    'name' => $site_name,
                    'url' => $canonical,
                    'description' => $description,
                    'areaServed' => 'Indonesia',
                    'serviceType' => [
                        'Jasa design web',
                        'Jasa design apps',
                        'Jasa pembuatan web',
                        'Jasa pembuatan app',
                        'Jasa pembuatan website',
                        'Jasa pembuatan aplikasi',
                    ],
                    'keywords' => $keywords_text,
                ],
                [
                    '@type' => 'FAQPage',
                    '@id' => $canonical . '#faq-seo',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah 2Arah Tech melayani jasa design web?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Ya, 2Arah Tech melayani jasa design web dan jasa pembuatan web untuk berbagai kebutuhan bisnis.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Apakah 2Arah Tech melayani jasa design apps dan pembuatan aplikasi?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Ya, kami melayani jasa design apps, jasa pembuatan app, dan pengembangan aplikasi sesuai kebutuhan project.',
                            ],
                        ],
                    ],
                ],
            ],
        ];

        return [
            'title' => $site_name . ' — ' . $tagline,
            'description' => $description,
            'keywords' => $keywords_text,
            'keyword_targets' => $keyword_targets,
            'canonical' => $canonical,
            'og_image' => $og_image,
            'brand_name' => $site_name,
            'schema_json' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }

    private function build_project_seo($project, $profile)
    {
        $raw_site_name = trim(($profile->nama_bisnis ?? '') ?: ($profile->nama_lengkap ?? 'Tech'));
        $site_name = $this->normalize_brand_name($raw_site_name);
        $project_title = trim($project->judul ?? 'Project');
        $keyword_targets = $this->get_keyword_targets();
        $keywords_text = implode(', ', $keyword_targets);
        $description = $this->build_meta_description(
            $project->deskripsi ?? '',
            'Detail project ' . $project_title . ' oleh ' . $site_name . '.',
            155
        );
        if ($description === '') {
            $description = 'Detail project ' . $project_title . ' oleh ' . $site_name . '.';
        }

        $canonical = $this->absolute_url('home/project_detail/' . (int) $project->id);
        $og_image = !empty($project->gambar)
            ? $this->absolute_url('uploads/projects/' . $project->gambar)
            : (
                !empty($profile->logo)
                ? $this->absolute_url('uploads/logo/' . $profile->logo)
                : $this->absolute_url('uploads/profile/' . ($profile->foto ?? ''))
            );

        $schema = [
            '@context' => 'https://schema.org',
            '@graph' => [
                [
                    '@type' => 'WebPage',
                    '@id' => $canonical . '#webpage',
                    'url' => $canonical,
                    'name' => $project_title,
                    'description' => $description,
                    'inLanguage' => 'id-ID',
                ],
                [
                    '@type' => 'CreativeWork',
                    'name' => $project_title,
                    'description' => $description,
                    'url' => $canonical,
                    'image' => $og_image,
                    'creator' => [
                        '@type' => 'Organization',
                        'name' => $site_name,
                    ],
                    'keywords' => trim(($project->kategori ?? '') . ', ' . ($project->teknologi ?? '') . ', ' . $keywords_text, ' ,'),
                ],
            ],
        ];

        return [
            'title' => $project_title . ' — ' . $site_name,
            'description' => $description,
            'keywords' => trim(($project->kategori ?? '') . ', ' . ($project->teknologi ?? '') . ', ' . $keywords_text, ' ,'),
            'canonical' => $canonical,
            'og_image' => $og_image,
            'schema_json' => json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        ];
    }

    private function get_keyword_targets()
    {
        return [
            'jasa design web',
            'jasa design apps',
            'jasa pembuatan web',
            'jasa pembuatan app',
            'jasa pembuatan website',
            'jasa pembuatan aplikasi',
            '2arah tech',
            '2arah tech jasa design',
            'jasa design 2 arah',
            'jasa design 2arah tech',
            '2arah jasa design',
        ];
    }

    private function normalize_brand_name($name)
    {
        $name = trim((string) $name);
        if ($name === '') {
            return '2Arah Tech';
        }
        if (stripos($name, '2arah') !== false) {
            return $name;
        }
        return '2Arah ' . $name;
    }

    private function clean_meta_text($text, $max_length = 160)
    {
        $text = trim((string) $text);
        $text = strip_tags($text);
        $text = preg_replace('/\s+/u', ' ', $text);
        if ($text === null) {
            $text = '';
        }

        if (function_exists('mb_strlen') && function_exists('mb_substr')) {
            if (mb_strlen($text, 'UTF-8') > $max_length) {
                $text = rtrim(mb_substr($text, 0, $max_length, 'UTF-8')) . '...';
            }
        } elseif (strlen($text) > $max_length) {
            $text = rtrim(substr($text, 0, $max_length)) . '...';
        }

        return $text;
    }

    private function build_meta_description($primary_text, $fallback_text, $max_length = 155)
    {
        $text = $this->clean_meta_text($primary_text, 1000);
        if ($text === '') {
            $text = $this->clean_meta_text($fallback_text, 1000);
        }
        if ($text === '') {
            return '';
        }

        // Hindari tanda baca dobel seperti ".." atau "??"
        $text = preg_replace('/([.,!?;:])\1+/u', '$1', $text);
        $text = preg_replace('/\s+([.,!?;:])/u', '$1', $text);
        $text = trim($text);

        if (function_exists('mb_strlen') && function_exists('mb_substr') && function_exists('mb_strrpos')) {
            if (mb_strlen($text, 'UTF-8') > $max_length) {
                $cut = mb_substr($text, 0, $max_length, 'UTF-8');
                $last_space = mb_strrpos($cut, ' ', 0, 'UTF-8');
                if ($last_space !== false && $last_space > ($max_length * 0.6)) {
                    $cut = mb_substr($cut, 0, $last_space, 'UTF-8');
                }
                $text = rtrim($cut, " \t\n\r\0\x0B.,;:-");
            }
        } elseif (strlen($text) > $max_length) {
            $cut = substr($text, 0, $max_length);
            $last_space = strrpos($cut, ' ');
            if ($last_space !== false && $last_space > ($max_length * 0.6)) {
                $cut = substr($cut, 0, $last_space);
            }
            $text = rtrim($cut, " \t\n\r\0\x0B.,;:-");
        }

        if ($text !== '' && !preg_match('/[.!?]$/u', $text)) {
            $text .= '.';
        }

        return $text;
    }

    private function absolute_url($path = '')
    {
        $path = ltrim((string) $path, '/');
        return base_url($path);
    }
}
