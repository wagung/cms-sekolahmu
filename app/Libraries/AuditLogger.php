<?php

namespace App\Libraries;

use CodeIgniter\HTTP\RequestInterface;

class AuditLogger
{
    public static function log(string $action, string $description, ?int $userId = null, ?string $username = null): void
    {
        try {
            $db      = db_connect();
            $request = service('request');
            $session = session();

            $db->table('audit_logs')->insert([
                'user_id'     => $userId ?? $session->get('user_id'),
                'username'    => $username ?? ($session->get('username') ?? 'guest'),
                'action'      => substr($action, 0, 80),
                'description' => $description,
                'ip_address'  => $request instanceof RequestInterface ? $request->getIPAddress() : '127.0.0.1',
                'user_agent'  => $request instanceof RequestInterface ? substr((string) $request->getUserAgent()->getAgentString(), 0, 255) : 'CLI',
                'created_at'  => date('Y-m-d H:i:s'),
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'AuditLogger error: ' . $e->getMessage());
        }
    }
}
