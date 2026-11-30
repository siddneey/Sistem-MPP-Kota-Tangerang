<?php

namespace App\Controllers;

use Throwable;

class KioskAuthController extends BaseController
{
    private const ROLE_KIOSK = 3;      // roles.id untuk akun kiosk
    private const MAKS_GAGAL = 5;
    private const KUNCI_DETIK = 60;

    /** GET /kiosk/login */
    public function index()
    {
        if (session()->get('kiosk_logged_in')) {
            return redirect()->to(site_url('kiosk'));
        }

        return view('auth/kiosk_login');
    }

    /** POST /kiosk/login */
    public function login()
    {
        $session = session();

        $kunciSampai = (int) $session->get('kiosk_kunci_sampai');
        if ($kunciSampai > time()) {
            return $this->gagal('Terlalu banyak percobaan. Coba lagi dalam ' . ($kunciSampai - time()) . ' detik.');
        }

        $username = trim((string) $this->request->getPost('username'));
        $password = (string) $this->request->getPost('password');

        if ($username === '' || $password === '') {
            return $this->gagal('Username dan password wajib diisi.');
        }

        try {
            // hanya akun ber-role Kiosk yang boleh masuk lewat sini
            $akun = db_connect()->table('users')
                ->select('id, username, password, status')
                ->where('username', $username)
                ->where('role_id', self::ROLE_KIOSK)
                ->get()
                ->getRowArray();
        } catch (Throwable $e) {
            log_message('error', 'KioskAuthController::login | ' . $e->getMessage());
            return $this->gagal('Terjadi kesalahan server. Coba lagi.');
        }

        if (!$akun || !password_verify($password, $akun['password'])) {
            $gagal = (int) $session->get('kiosk_gagal') + 1;
            $session->set('kiosk_gagal', $gagal);

            if ($gagal >= self::MAKS_GAGAL) {
                $session->set('kiosk_kunci_sampai', time() + self::KUNCI_DETIK);
                $session->set('kiosk_gagal', 0);
            }

            $this->catatLog($akun['id'] ?? null, $username, 'Login Gagal');
            return $this->gagal('Username atau password salah.');
        }

        if (($akun['status'] ?? 'Aktif') !== 'Aktif') {
            return $this->gagal('Akun kiosk tidak aktif. Hubungi admin.');
        }

        $session->regenerate(false);
        $session->set([
            'kiosk_logged_in' => true,
            'kiosk_akun_id'   => (int) $akun['id'],
            'kiosk_username'  => $akun['username'],
        ]);
        $session->remove(['kiosk_gagal', 'kiosk_kunci_sampai']);

        $perbarui = ['last_login' => date('Y-m-d H:i:s')];
        if (password_needs_rehash($akun['password'], PASSWORD_DEFAULT)) {
            $perbarui['password'] = password_hash($password, PASSWORD_DEFAULT);
        }
        db_connect()->table('users')->where('id', $akun['id'])->update($perbarui);

        $this->catatLog($akun['id'], $akun['username'], 'Login Berhasil');

        return redirect()->to(site_url('kiosk'));
    }

    /** POST /kiosk/logout */
    public function logout()
    {
        $this->catatLog(session()->get('kiosk_akun_id'), (string) session()->get('kiosk_username'), 'Logout');

        session()->remove(['kiosk_logged_in', 'kiosk_akun_id', 'kiosk_username']);

        return redirect()->to(site_url('kiosk/login'))->with('info', 'Anda sudah logout.');
    }

    /** Catat ke log_user_login. Kegagalan mencatat tidak boleh mengganggu login. */
    private function catatLog($userId, string $username, string $aktivitas): void
    {
        try {
            db_connect()->table('log_user_login')->insert([
                'user_id'     => $userId !== null ? (int) $userId : null,
                'username'    => mb_substr($username, 0, 100),
                'instansi_id' => null,
                'aktivitas'   => $aktivitas,
                'alamat_ip'   => $this->request->getIPAddress(),
                'perangkat'   => mb_substr((string) $this->request->getUserAgent(), 0, 255),
                'waktu'       => date('Y-m-d H:i:s'),
            ]);
        } catch (Throwable $e) {
            log_message('error', 'KioskAuthController::catatLog | ' . $e->getMessage());
        }
    }

    private function gagal(string $pesan)
    {
        return redirect()->to(site_url('kiosk/login'))->withInput()->with('error', $pesan);
    }
}