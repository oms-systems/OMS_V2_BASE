<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeeModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;

class UserRoleController extends BaseController
{
    public function index()
    {
        return view('roles_permissions/view');
    }

    private function secure_password_hash(string $password): string
    {
        $key = getenv('APP_SECRET_KEY');
        $hashed = hash_hmac('sha256', $password, $key);
        return password_hash($hashed, PASSWORD_DEFAULT);
    }

    public function getAllUserList()
    {
        $model = new UserModel();
        $data = $model->findAll();
        return $this->response->setJSON(['data' => $data]);
    }


    public function getAllEmployeeList()
    {
        $model = new EmployeeModel();
        $data = $model->findAll();
        return $this->response->setJSON(['data' => $data]);
    }

    public function deactivateAccount()
    {
        $userModel = new UserModel();
        $userId = $this->request->getPost('user_id');

        if (!$userId) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Missing user_id',
            ]);
        }

        $updated = $userModel->update($userId, ['is_active' => 0]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User deactivated successfully',
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to deactivate user',
            ]);
        }
    }

    public function createUser()
    {
        $password = $this->request->getPost('password');

        $data = [
            'user_role' => $this->request->getPost('create_user_role_name_select'),
            'user_id' => $this->request->getPost('create_user_id'),
            'user_name' => $this->request->getPost('create_user_name'),
            'password_hash' => $this->secure_password_hash($password),
            'account_created' => date('Y-m-d H:i:s'),
            'name' => $this->request->getPost('create_name'),
            'company_code' => $this->request->getPost('create_company_code'),
            'employee_id' => $this->request->getPost('employee_id'),
            'last_known_ip' => '',
            'role_id' => $this->request->getPost('create_user_role'),
        ];

        $model = new UserModel();
        $insertedId = $model->insert($data);

        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create User',
                'errors' => $model->errors()
            ]);
        }
    }

    public function changePassword()
    {

        $userModel = new UserModel();
        $userId = $this->request->getPost('user_id');
        $password = $this->request->getPost('password');

        if (!$userId && !$password) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Missing user_id or password',
            ]);
        }

        $updated = $userModel->update($userId, ['password_hash' => $this->secure_password_hash($password)]);

        if ($updated) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User password changed successfully',
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to changed user password',
            ]);
        }
    }


    public function  createUserRole()
    {
        $role_name = $this->request->getPost('user_role_name');

        $db = \Config\Database::connect();
        $builder = $db->table('user_roles');
        $success = $builder->insert([
            'role_name' => $role_name,
        ]);

        if ($success) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'User password changed successfully',
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to changed user password',
            ]);
        }
    }


    public function getAllUserRole()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('user_roles');
        $query = $builder->get();
        $results = $query->getResultArray();

        if ($results) {
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $results
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to get roles',
            ]);
        }
    }
}
