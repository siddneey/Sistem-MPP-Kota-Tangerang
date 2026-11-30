<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Wajib login kiosk. Request JSON dijawab 401, halaman diarahkan ke /kiosk/login. */
class KioskAuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        if (session()->get('kiosk_logged_in')) {
            return;
        }

        helper('url');

        // semua endpoint /masyarakat/* adalah API: selalu dijawab JSON
        $json = str_starts_with(trim(uri_string(), '/'), 'masyarakat')
            || $request->getHeaderLine('X-Requested-With') === 'XMLHttpRequest'
            || str_contains($request->getHeaderLine('Accept'), 'application/json')
            || str_contains($request->getHeaderLine('Content-Type'), 'application/json');

        if ($json) {
            return service('response')->setStatusCode(401)->setJSON([
                'status'  => false,
                'message' => 'Sesi kiosk berakhir. Silakan login kembali.',
            ]);
        }

        return redirect()->to(site_url('kiosk/login'));
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}