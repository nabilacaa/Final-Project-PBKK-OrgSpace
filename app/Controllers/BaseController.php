<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

abstract class BaseController extends Controller
{
    /** @var CLIRequest|IncomingRequest */
    protected $request;

    /** Jumlah baris per halaman pada tabel. */
    protected int $perPage = 10;

    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        parent::initController($request, $response, $logger);
    }

    /** Ambil parameter pencarian/filter dari query string. */
    protected function filters(array $keys): array
    {
        $f = [];
        foreach ($keys as $k) {
            $f[$k] = trim((string) $this->request->getGet($k));
        }

        return $f;
    }

    /** Kembali ke form dengan input lama dan pesan error validasi. */
    protected function backWithErrors()
    {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    /** Hentikan akses jika user tidak berhak mengelola data departemen tersebut. */
    protected function denyUnlessCanManage($departemenId, string $redirect)
    {
        if (! can_manage($departemenId)) {
            return redirect()->to($redirect)->with('error', 'Anda hanya dapat mengelola data departemen Anda sendiri.');
        }

        return null;
    }
}
