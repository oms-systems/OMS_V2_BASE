<?php

namespace App\Filters;

use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class PageLogger implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $uri = current_url(true)->getPath();

        if (str_starts_with($uri, 'api') || str_contains($uri, 'login')) {
            return;
        }

        $session = session();
        $userId = $session->get('user_id');
        $userName = $session->get('user_name');
        $userRole = $session->get('user_role');
        $roleId = $session->get('role_id');
        $name = $session->get('name');

        $ip = $request->getIPAddress();
        $agent = \Config\Services::request()->getUserAgent();
        $url = current_url();
        $time = date('Y-m-d H:i:s');

        $db = \Config\Database::connect();
        $builder = $db->table('page_view_history');
        $builder->insert([
            'user_id' => $userId,
            'user_name' => $userName,
            'ip_address' => $ip,
            'page_url' => $url,
            'user_agent' => $agent,
            'user_role' => $userRole,
            'role_id' => $roleId,
            'employee_name' => $name,
            'accessed_at' => $time
        ]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        // Not used
    }
}
