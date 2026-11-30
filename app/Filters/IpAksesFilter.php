<?php

namespace App\Filters;

use App\Models\IpAksesModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class IpAksesFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $ipPengunjung = $request->getIPAddress();

        if (filter_var($ipPengunjung, FILTER_VALIDATE_IP) === false) {
            return service('response')
                ->setStatusCode(403)
                ->setBody('Akses ditolak: alamat IP tidak valid.');
        }

        $daftarIp = (new IpAksesModel())->findAll();

        foreach ($daftarIp as $data) {
            $ipTerdaftar = trim($data['ip_address'] ?? '');

            if ($ipTerdaftar !== '' && $this->ipCocok($ipPengunjung, $ipTerdaftar)) {
                return;
            }
        }

        return service('response')
            ->setStatusCode(403)
            ->setBody('
                <!DOCTYPE html>
                <html lang="id">
                <head>
                    <meta charset="UTF-8">
                    <meta name="viewport" content="width=device-width, initial-scale=1">
                    <title>Akses Ditolak</title>
                </head>
                <body style="font-family: Arial, sans-serif; text-align: center; padding: 80px 20px;">
                    <h2>Akses Ditolak</h2>
                    <p>Alamat IP Anda tidak terdaftar dalam whitelist sistem MPP Kota Tangerang.</p>
                    <p>Silakan hubungi administrator untuk mendapatkan akses.</p>
                </body>
                </html>
            ');
    }

    /**
     * Memeriksa IP tunggal atau jaringan CIDR.
     */
    private function ipCocok(string $ipPengunjung, string $ipTerdaftar): bool
    {
        $ipBiner = @inet_pton($ipPengunjung);

        if ($ipBiner === false) {
            return false;
        }

        // IP tunggal.
        if (strpos($ipTerdaftar, '/') === false) {
            $terdaftarBiner = @inet_pton($ipTerdaftar);

            return $terdaftarBiner !== false
                && $ipBiner === $terdaftarBiner;
        }

        // Format CIDR.
        $bagian = explode('/', $ipTerdaftar);

        if (count($bagian) !== 2) {
            return false;
        }

        [$alamatJaringan, $prefix] = $bagian;

        $jaringanBiner = @inet_pton($alamatJaringan);

        if (
            $jaringanBiner === false ||
            !ctype_digit($prefix) ||
            strlen($ipBiner) !== strlen($jaringanBiner)
        ) {
            return false;
        }

        $totalBit = strlen($ipBiner) * 8;
        $prefix = (int) $prefix;

        if ($prefix < 0 || $prefix > $totalBit) {
            return false;
        }

        $bytePenuh = intdiv($prefix, 8);
        $sisaBit = $prefix % 8;

        // Periksa byte penuh.
        if (
            $bytePenuh > 0 &&
            substr($ipBiner, 0, $bytePenuh) !==
            substr($jaringanBiner, 0, $bytePenuh)
        ) {
            return false;
        }

        // Periksa sisa bit.
        if ($sisaBit > 0) {
            $mask = (0xFF << (8 - $sisaBit)) & 0xFF;

            $ipByte = ord($ipBiner[$bytePenuh]) & $mask;
            $jaringanByte = ord($jaringanBiner[$bytePenuh]) & $mask;

            if ($ipByte !== $jaringanByte) {
                return false;
            }
        }

        return true;
    }

    public function after(
        RequestInterface $request,
        ResponseInterface $response,
        $arguments = null
    ) {
        // Tidak ada proses setelah response.
    }
}