<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class LoginController extends BaseController
{
    public function index()
    {
        return view('login/view');
    }

    function secure_password_verify(string $rawPassword, string $storedHash): bool
    {
        $key = getenv('APP_SECRET_KEY');
        $hashed = hash_hmac('sha256', $rawPassword, $key);
        return password_verify($hashed, $storedHash);
    }

    public function check()
    {
        helper('cookie');
        $session = session();
        $userModel = new UserModel();

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $remember = $this->request->getPost('remember');

        $user = $userModel
            ->where('user_name', $username)
            ->where('is_active', 1)
            ->first();


        if (!$user || !$this->secure_password_verify($password, $user['password_hash'])) {
            return redirect()->back()->with('error', 'Invalid username or password or Account De-activated');
        }

        $session->set([
            'user_id'     => $user['id'],
            'user_name'   => $user['user_name'],
            'user_role'   => $user['user_role'],
            'employee_id' => $user['employee_id'],
            'employee_name' => $user['name'],
            'role_id' => $user['role_id'],
            'logged_in'   => true,
        ]);


        if ($remember) {
            helper('text');

            $token  = random_string('crypto', 64);
            $expiry = date('Y-m-d H:i:s', strtotime('+30 days'));

            $userModel->update($user['id'], [
                'remember_token'  => hash('sha256', $token),
                'remember_expiry' => $expiry,
            ]);

            $cookie = [
                'name'   => 'remember_token',
                'value'  => $token,
                'expire' => 60 * 60 * 24 * 30,
                'httponly' => true,
                'secure'   => true,
                'samesite' => 'None',
                'path'     => '/'
            ];

            set_cookie($cookie);
        }


        // set_cookie($cookie);
        return redirect()->to('/dashboard')->withCookies();
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login')->with('success', 'Logged out successfully');
    }

    public function checkLogin()
    {
        $uid   = (int) session()->get('user_id');
        $today = date('Y-m-d');

        $db = \Config\Database::connect();

        // Get the most recent punch for today
        $last = $db->table('attendance')
            ->select('id, check_in_date_time, type')
            ->where('user_id', $uid)
            ->where('DATE(check_in_date_time)', $today)
            ->orderBy('check_in_date_time', 'DESC')
            ->get()
            ->getRowArray();

        $nextAction = (!$last || $last['type'] === 'OUT') ? 'CHECK_IN' : 'CHECK_OUT';

        $todayLogs = $db->table('attendance')
            ->select('check_in_date_time,check_out_date_time,type')
            ->where('user_id', $uid)
            ->where('DATE(check_in_date_time)', $today)
            ->orderBy('check_in_date_time', 'ASC')
            ->get()
            ->getResultArray();

        return $this->response->setJSON([
            'status'      => 'success',
            'next_action' => $nextAction,
            'last_punch'  => $last,
            'logs'        => $todayLogs,
        ]);
    }

    public function dailyCheckInOut()
    {
        $model = new \App\Models\AttendanceModel();

        $type        = strtoupper((string) $this->request->getPost('type'));
        $operation = $this->request->getPost('operation');
        $device_type = (string) ($this->request->getPost('device_type') ?? 'Unknown');
        date_default_timezone_set('Asia/Singapore');
        $today       = date('Y-m-d');
        $now         = date('Y-m-d H:i:s');

        if (!in_array($type, ['CHECK_IN', 'CHECK_OUT'], true)) {
            return $this->response->setStatusCode(422)->setJSON([
                'status'  => 'error',
                'message' => 'Invalid type. Use CHECK_IN or CHECK_OUT.'
            ]);
        }

        // Build base data
        $base = [
            'user_id'         => session()->get('user_id'),
            'employee_id'     => session()->get('employee_id'),
            'employee_name'   => session()->get('employee_name'),
            'attendance_date' => $today,
            'device'          => $device_type,
            'ip_address'      => $this->getUserIpv4(),
            'type_location' => $operation
        ];

        // Find today’s record for this user
        $existing = $model->where('user_id', $base['user_id'])
            ->where('attendance_date', $today)
            ->first();

        if ($type === 'CHECK_IN') {
            $payload = $base + [
                'type'               => 'CHECK_IN',
                'check_in_date_time' => $now,
            ];

            if ($existing) {
                $model->update($existing['id'], $payload);
            } else {
                $model->insert($payload);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Checked in',
                'at'      => $now,
            ]);
        }

        // CHECK_OUT
        $payload = $base + [
            'type'                 => 'CHECK_OUT',
            'check_out_date_time'  => $now,
        ];

        if ($existing) {
            $model->update($existing['id'], $payload);
        } else {
            $model->insert($payload);
        }

        return $this->response->setJSON([
            'status'  => 'success',
            'message' => 'Checked out',
            'at'      => $now,
        ]);
    }

    private function getUserIpv4(): string
    {
        $ip = null;

        if (!empty($_SERVER['HTTP_CF_CONNECTING_IP'])) {
            $ip = $_SERVER['HTTP_CF_CONNECTING_IP'];
        } elseif (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        // Validate and force IPv4
        if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4)) {
            return $ip;
        }

        return '0.0.0.0'; // fallback
    }

    public function noAccess()
    {
        return view('no-access/view');
    }
}
