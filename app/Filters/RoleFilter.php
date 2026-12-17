<?php

namespace App\Filters;

use App\Libraries\AuditLogger;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

class RoleFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $session      = session();
        $allowedRoles = $arguments ?? [];
        $currentRole  = (string) $session->get('role');

        if (! empty($allowedRoles) && ! in_array($currentRole, $allowedRoles, true)) {
            AuditLogger::log(
                'ACCESS_DENIED',
                'Percobaan akses tidak sah ke ' . current_url() . ' oleh role: ' . $currentRole
            );

            return service('response')
                ->setStatusCode(403)
                ->setBody(view('errors/forbidden', [
                    'title'   => '403 - Akses Ditolak',
                    'message' => 'Halaman ini khusus untuk Administrator. Hak akses Anda (Pengelola Web) tidak memiliki izin untuk fitur ini.',
                ]));
        }

        return null;
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        return null;
    }
}
