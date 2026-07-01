<?php
/*
| ─────────────────────────────────────────────────────────────────
| ROUTES — application/config/routes.php
| Tambahkan / ganti isi routes.php dengan konten ini.
| ─────────────────────────────────────────────────────────────────
*/
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override']       = '';
$route['translate_uri_dashes'] = FALSE;

// ─── Frontend ─────────────────────────────────────────────────
$route['home']                      = 'Home/index';
$route['jasa-design-web']           = 'Home/index';
$route['jasa-design-apps']          = 'Home/index';
$route['jasa-pembuatan-web']        = 'Home/index';
$route['jasa-pembuatan-app']        = 'Home/index';
$route['jasa-pembuatan-website']    = 'Home/index';
$route['jasa-pembuatan-aplikasi']   = 'Home/index';
$route['home/send_message']         = 'Home/send_message';
$route['home/download_cv']          = 'Home/download_cv';
$route['home/project_detail/(:num)']= 'Home/project_detail/$1';
$route['robots\.txt']               = 'Home/robots';
$route['sitemap\.xml']              = 'Home/sitemap';

// ─── Admin: Auth ──────────────────────────────────────────────
$route['admin']                     = 'Admin/login';
$route['admin/login']               = 'Admin/login';
$route['admin/logout']              = 'Admin/logout';
$route['admin/open/ssh']            = 'Admin/open_ssh';
$route['admin/open/ftp']            = 'Admin/open_ftp';
$route['admin/ssh']                 = 'Admin/ssh';
$route['admin/ssh_exec']            = 'Admin/ssh_exec';
$route['admin/ftp']                 = 'Admin/ftp';
$route['admin/ftp_action']          = 'Admin/ftp_action';
$route['admin/ftp_download']        = 'Admin/ftp_download';
$route['admin/ftp_download_selected'] = 'Admin/ftp_download_selected';

// ─── Admin: Core ──────────────────────────────────────────────
$route['admin/dashboard']           = 'Admin/dashboard';
$route['admin/profile']             = 'Admin/profile';

// ─── Admin: Services (NEW) ────────────────────────────────────
$route['admin/services']            = 'Admin/services';
$route['admin/services_delete/(:num)'] = 'Admin/services_delete/$1';

// ─── Admin: Portfolio / Projects ─────────────────────────────
$route['admin/projects']            = 'Admin/projects';
$route['admin/projects_delete/(:num)'] = 'Admin/projects_delete/$1';
$route['admin/project_details/(:num)'] = 'Admin/project_details/$1';
$route['admin/delete_detail_image'] = 'Admin/delete_detail_image';

// ─── Admin: Pricing (NEW) ─────────────────────────────────────
$route['admin/pricing']             = 'Admin/pricing';
$route['admin/pricing_delete/(:num)'] = 'Admin/pricing_delete/$1';

// ─── Admin: Testimonials (NEW) ────────────────────────────────
$route['admin/testimonials']        = 'Admin/testimonials';
$route['admin/testimonials/generate_link'] = 'Admin/generate_testimonial_link';
$route['admin/testimonials/toggle/(:num)'] = 'Admin/toggle_testimonial/$1';
$route['admin/testimonials/delete/(:num)'] = 'Admin/delete_testimonial/$1';

// ─── Client: Testimonial Form ─────────────────────────────────
$route['testimoni/(:any)']          = 'Home/testimonial_form/$1';
$route['home/submit_testimonial']   = 'Home/submit_testimonial';

// ─── Admin: Skills ────────────────────────────────────────────
$route['admin/skills']              = 'Admin/skills';
$route['admin/skills_delete/(:num)']= 'Admin/skills_delete/$1';

// ─── Admin: Certificates ─────────────────────────────────────
$route['admin/certificates']        = 'Admin/certificates';
$route['admin/certificates_delete/(:num)'] = 'Admin/certificates_delete/$1';

// ─── Admin: Social Links ──────────────────────────────────────
$route['admin/social_links']        = 'Admin/social_links';
$route['admin/social_links_delete/(:num)'] = 'Admin/social_links_delete/$1';

// ─── Admin: Messages ─────────────────────────────────────────
$route['admin/messages']            = 'Admin/messages';
$route['admin/messages/messages_detail/(:num)'] = 'Admin/messages_detail/$1';
$route['admin/messages/delete/(:num)']          = 'Admin/messages_delete/$1';
$route['admin/messages/delete_all']             = 'Admin/messages_delete_all';
