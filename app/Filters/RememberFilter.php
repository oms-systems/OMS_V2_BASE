<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use CodeIgniter\Filters\FilterInterface;

class RememberFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        helper('cookie');
        $session = session();

        if ($session->get('logged_in')) {
            return;
        }

        $token = get_cookie('remember_token');

        if (!$token) return;

        $userModel = new UserModel();
        $hashed = hash('sha256', $token);

        $user = $userModel
            ->where('remember_token', $hashed)
            ->where('remember_expiry >=', date('Y-m-d H:i:s'))
            ->first();

        if ($user) {
          
            $session->set([
                'user_id'       => $user['id'],
                'user_name'     => $user['user_name'],
                'user_role'     => $user['user_role'],
                'employee_id'   => $user['employee_id'],
                'employee_name' => $user['name'],
                'role_id'       => $user['role_id'],
                'logged_in'     => true,
            ]);
        }
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null) {}
}
