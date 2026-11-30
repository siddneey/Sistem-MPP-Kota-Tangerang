<?php

namespace App\Controllers;

use App\Models\IpAksesModel;
use App\Models\KelompokModel;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Database;

class AdminLayarController extends BaseController
{
    protected IpAksesModel $ipModel;
    protected KelompokModel $kelompokModel;

    public function __construct()
    {
        $this->ipModel = new IpAksesModel();
        $this->kelompokModel = new KelompokModel();
    }

    public function halaman()
    {
        return view('admin/pengaturan_layar', [
            'activeMenu' => 'pengaturan-layar',
        ]);
    }

    /**
     * GET /admin/layar/ip
     */
    public function daftarIp(): ResponseInterface
    {
        return $this->response->setJSON([
            'status' => true,
            'data'   => $this->ipModel
                ->orderBy('id', 'DESC')
                ->findAll(),
        ]);
    }

    /**
     * POST /admin/layar/ip
     */
    public function tambahIp(): ResponseInterface
    {
        $ip = trim(
            (string) $this->request->getPost('ip_address')
        );

        if (!$this->validasiIpAtauCidr($ip)) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Format IP address atau CIDR tidak valid.',
                ]);
        }

        $existing = $this->ipModel
            ->where('ip_address', $ip)
            ->first();

        if ($existing) {
            return $this->response
                ->setStatusCode(409)
                ->setJSON([
                    'status'  => false,
                    'message' => 'IP address atau jaringan sudah terdaftar.',
                ]);
        }

        if (!$this->ipModel->insert([
            'ip_address' => $ip,
        ])) {
            return $this->response
                ->setStatusCode(422)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Gagal menyimpan IP address.',
                ]);
        }

        return $this->response
            ->setStatusCode(201)
            ->setJSON([
                'status'  => true,
                'message' => 'IP address atau jaringan berhasil ditambahkan.',
            ]);
    }

    /**
     * Validasi IP tunggal dan CIDR IPv4/IPv6.
     */
    private function validasiIpAtauCidr(string $ip): bool
    {
        $ip = trim($ip);

        // IP tunggal.
        if (strpos($ip, '/') === false) {
            return filter_var($ip, FILTER_VALIDATE_IP) !== false;
        }

        // Format CIDR harus memiliki satu tanda slash.
        $bagian = explode('/', $ip);

        if (count($bagian) !== 2) {
            return false;
        }

        [$alamat, $prefix] = $bagian;

        if (
            filter_var($alamat, FILTER_VALIDATE_IP) === false ||
            !ctype_digit($prefix)
        ) {
            return false;
        }

        // IPv4 memiliki 32 bit, IPv6 memiliki 128 bit.
        $jumlahBit = filter_var(
            $alamat,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_IPV4
        ) !== false ? 32 : 128;

        $prefix = (int) $prefix;

        return $prefix >= 0 && $prefix <= $jumlahBit;
    }

    /**
     * DELETE /admin/layar/ip/{id}
     */
    public function hapusIp($id): ResponseInterface
    {
        $ip = $this->ipModel->find($id);

        if (!$ip) {
            return $this->response
                ->setStatusCode(404)
                ->setJSON([
                    'status'  => false,
                    'message' => 'IP address tidak ditemukan.',
                ]);
        }

        $this->ipModel->delete($id);

        return $this->response->setJSON([
            'status'  => true,
            'message' => 'IP address berhasil dihapus.',
        ]);
    }

    /**
     * GET /admin/layar/status
     *
     * Mengambil status Display dari heartbeat tabel kelompok.
     */
    public function statusLayar(): ResponseInterface
    {
        $kelompok = $this->kelompokModel
            ->select([
                'id',
                'nama_kelompok',
                'display_heartbeat_at',
                'display_audio_ready',
                'display_session_token',
            ])
            ->orderBy('nama_kelompok', 'ASC')
            ->findAll();

        $sekarang = time();
        $hasil = [];

        foreach ($kelompok as $item) {
            $heartbeatAt = !empty($item['display_heartbeat_at'])
                ? strtotime($item['display_heartbeat_at'])
                : false;

            $umurHeartbeat = $heartbeatAt !== false
                ? $sekarang - $heartbeatAt
                : -1;

            // Display dianggap online jika heartbeat masih aktif
            // dan session token masih tersedia.
            $online = (
                $heartbeatAt !== false
                && $umurHeartbeat >= 0
                && $umurHeartbeat <= 15
                && !empty($item['display_session_token'])
            );

            $audioReady = (
                $online
                && (int) $item['display_audio_ready'] === 1
            );

            if (!$online) {
                $status = 'OFFLINE';
            } elseif (!$audioReady) {
                $status = 'BELUM_SIAP';
            } else {
                $status = 'SIAP';
            }

            $hasil[] = [
                'kelompok_id'    => (int) $item['id'],
                'nama_kelompok'  => $item['nama_kelompok'],
                'login'          => $online,
                'aktif'          => $online,
                'audio_ready'    => $audioReady,
                'status'         => $status,
                'login_terakhir' => $item['display_heartbeat_at'],
                'last_seen'      => $item['display_heartbeat_at'],
            ];
        }

        return $this->response->setJSON([
            'status' => true,
            'data'   => $hasil,
        ]);
    }

    /**
     * POST /admin/layar/logout/{kelompokId}
     *
     * Memaksa Display keluar dari sesi yang sedang aktif.
     */
    public function logoutLayar($kelompokId): ResponseInterface
    {
        $db = Database::connect();

        $db->transBegin();

        try {
            // Kunci baris kelompok agar tidak bentrok
            // dengan proses heartbeat atau audio yang sedang berjalan.
            $kelompok = $db->query(
                'SELECT id FROM kelompok WHERE id = ? FOR UPDATE',
                [$kelompokId]
            )->getRowArray();

            if (!$kelompok) {
                $db->transRollback();

                return $this->response
                    ->setStatusCode(404)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Kelompok Display tidak ditemukan.',
                    ]);
            }

            // Cabut sesi Display dan reset kondisi audio.
            // Waktu heartbeat terakhir tetap disimpan.
            $db->table('kelompok')
                ->where('id', $kelompokId)
                ->update([
                    'display_session_token'     => null,
                    'display_audio_ready'       => 0,
                    'status_panggilan'          => 'IDLE',
                    'riwayat_panggilan_aktif_id' => null,
                    'token_panggilan'           => null,
                    'batas_kunci'                => null,
                ]);

            if (!$db->transStatus()) {
                $db->transRollback();

                return $this->response
                    ->setStatusCode(500)
                    ->setJSON([
                        'status'  => false,
                        'message' => 'Gagal mengeluarkan Display dari sesi.',
                    ]);
            }

            $db->transCommit();

            return $this->response->setJSON([
                'status'  => true,
                'message' => 'Display berhasil dikeluarkan dari sesi.',
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();

            log_message(
                'error',
                'Force logout Display gagal: ' . $e->getMessage()
            );

            return $this->response
                ->setStatusCode(500)
                ->setJSON([
                    'status'  => false,
                    'message' => 'Terjadi kesalahan saat mengeluarkan Display.',
                ]);
        }
    }
}