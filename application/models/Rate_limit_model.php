<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Rate_limit_model extends CI_Model
{
    private $table = 'rate_limit';

    // Konfigurasi rate limit
    private $max_attempts = 3; // Maksimal 3 percobaan
    private $time_window = 300; // Dalam 5 menit (300 detik)
    private $block_duration = 900; // Blokir selama 15 menit (900 detik)

    /**
     * Cek apakah IP sedang diblokir
     */
    public function is_blocked($ip_address, $action = 'send_message')
    {
        $this->db->where('ip_address', $ip_address);
        $this->db->where('action', $action);
        $this->db->where('blocked_until >', date('Y-m-d H:i:s'));

        $result = $this->db->get($this->table)->row();

        return $result ? true : false;
    }

    /**
     * Dapatkan waktu kapan IP akan di-unblock
     */
    public function get_block_time($ip_address, $action = 'send_message')
    {
        $this->db->select('blocked_until');
        $this->db->where('ip_address', $ip_address);
        $this->db->where('action', $action);
        $this->db->where('blocked_until >', date('Y-m-d H:i:s'));

        $result = $this->db->get($this->table)->row();

        return $result ? $result->blocked_until : null;
    }

    /**
     * Catat percobaan pengiriman pesan
     */
    public function record_attempt($ip_address, $action = 'send_message')
    {
        // Bersihkan data lama terlebih dahulu
        $this->cleanup_old_records();

        // Cek apakah sudah ada record untuk IP ini
        $this->db->where('ip_address', $ip_address);
        $this->db->where('action', $action);
        $existing = $this->db->get($this->table)->row();

        if ($existing) {
            // Cek apakah masih dalam time window
            $last_attempt = strtotime($existing->last_attempt);
            $current_time = time();

            if (($current_time - $last_attempt) > $this->time_window) {
                // Reset counter jika sudah lewat time window
                $data = array(
                    'attempts' => 1,
                    'last_attempt' => date('Y-m-d H:i:s'),
                    'blocked_until' => null
                );
                $this->db->where('id', $existing->id);
                $this->db->update($this->table, $data);
            } else {
                // Tambah counter
                $new_attempts = $existing->attempts + 1;
                $data = array(
                    'attempts' => $new_attempts,
                    'last_attempt' => date('Y-m-d H:i:s')
                );

                // Jika sudah mencapai batas, blokir
                if ($new_attempts >= $this->max_attempts) {
                    $data['blocked_until'] = date('Y-m-d H:i:s', time() + $this->block_duration);

                    // Log untuk monitoring
                    log_message('warning', "IP {$ip_address} has been blocked for {$action} until {$data['blocked_until']}");
                }

                $this->db->where('id', $existing->id);
                $this->db->update($this->table, $data);
            }
        } else {
            // Buat record baru
            $data = array(
                'ip_address' => $ip_address,
                'action' => $action,
                'attempts' => 1,
                'last_attempt' => date('Y-m-d H:i:s'),
                'blocked_until' => null
            );
            $this->db->insert($this->table, $data);
        }
    }

    /**
     * Reset percobaan setelah berhasil
     */
    public function reset_attempts($ip_address, $action = 'send_message')
    {
        $this->db->where('ip_address', $ip_address);
        $this->db->where('action', $action);
        $this->db->delete($this->table);
    }

    /**
     * Dapatkan jumlah percobaan tersisa
     */
    public function get_remaining_attempts($ip_address, $action = 'send_message')
    {
        $this->db->where('ip_address', $ip_address);
        $this->db->where('action', $action);
        $result = $this->db->get($this->table)->row();

        if ($result) {
            $last_attempt = strtotime($result->last_attempt);
            $current_time = time();

            // Jika sudah lewat time window, reset
            if (($current_time - $last_attempt) > $this->time_window) {
                return $this->max_attempts;
            }

            return max(0, $this->max_attempts - $result->attempts);
        }

        return $this->max_attempts;
    }

    /**
     * Bersihkan record lama yang sudah expired
     */
    private function cleanup_old_records()
    {
        // Hapus record yang blocked_until sudah lewat dan last_attempt lebih dari 1 hari
        $this->db->where('blocked_until <', date('Y-m-d H:i:s'));
        $this->db->where('last_attempt <', date('Y-m-d H:i:s', strtotime('-1 day')));
        $this->db->delete($this->table);
    }

    /**
     * Dapatkan semua IP yang terblokir (untuk admin monitoring)
     */
    public function get_blocked_ips()
    {
        $this->db->where('blocked_until >', date('Y-m-d H:i:s'));
        $this->db->order_by('blocked_until', 'DESC');
        return $this->db->get($this->table)->result();
    }
}
