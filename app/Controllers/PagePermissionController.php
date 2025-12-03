<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PageListModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserRoleModel;

class PagePermissionController extends BaseController
{
    public function index()
    {
        return view('page_permissions/view');
    }


    public function getAllUserRoles()
    {
        $model = new UserRoleModel();
        $data = $model->findAll();
        return $this->response->setJSON($data);
    }

    public function getUserList()
    {
        $model = new UserRoleModel();
        $data = $model->findAll();
        return $this->response->setJSON($data);
    }

    public function getAllPages()
    {
        $model = new PageListModel();
        $data = $model->where('type', 'group')->findAll();
        return $this->response->setJSON($data);
    }

    public function createPagePermission()
    {
        $select_role_id = $this->request->getPost('select_role_id');
        $select_role_name = $this->request->getPost('selected_role_name');

        $selected_page_ids = $this->request->getPost('selected_page_ids');

        // $select_role_name = '2';
        // $selected_page_ids = '8,13,22,26';

        $ids_array = explode(',', $selected_page_ids);

        $model = new PageListModel();

        $slugs = $model->select('slug')->whereIn('id', $ids_array)->findAll();

        if ($slugs) {
            $db = \Config\Database::connect();
            $builder = $db->table('role_permissions');

            foreach ($slugs as $slugRow) {
                $builder->insert([
                    'role_id' => $select_role_id,
                    'page_slug' => $slugRow['slug'],
                    'role_name' => $select_role_name
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'insert success',
                'id' => ''
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to inserting',
                'errors' => 'error'
            ]);
        }

        // insert to the role_permission
    }


    public function editPagePermission()
    {
        try {
            $role_id = $this->request->getPost('select_role_id');
            $select_role_name = $this->request->getPost('selected_role_name');
            $selected_page_ids = $this->request->getPost('selected_page_ids');


            if (empty($role_id) || empty($select_role_name) || empty($selected_page_ids)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Missing required fields',
                    'details' => [
                        'role_id' => $role_id,
                        'role_name' => $select_role_name,
                        'page_ids' => $selected_page_ids
                    ]
                ]);
            }


            $db = \Config\Database::connect();

            try {
                $testQuery = $db->query("SELECT 1");
                log_message('info', 'Database connection test passed');
            } catch (\Exception $e) {
                log_message('error', 'Database connection failed: ' . $e->getMessage());
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Database connection failed: ' . $e->getMessage()
                ]);
            }


            $ids_array = explode(',', $selected_page_ids);
            $ids_array = array_filter($ids_array);
            $ids_array = array_unique($ids_array);


            $pageModel = new \App\Models\PageListModel();
            $pages = $pageModel->select('id, slug')->whereIn('id', $ids_array)->findAll();

            if (empty($pages)) {
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'No valid pages found for the provided IDs'
                ]);
            }


            try {
                $builder = $db->table('role_permissions');
                $builder->where('role_id', $role_id);
                $deleteResult = $builder->delete();
            } catch (\Exception $e) {
                log_message('error', 'Delete failed: ' . $e->getMessage());
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to delete existing permissions: ' . $e->getMessage()
                ]);
            }

            try {
                $builder = $db->table('role_permissions');
                $insertData = [];

                foreach ($pages as $page) {
                    $insertData[] = [
                        'role_id' => $role_id,
                        'page_slug' => $page['slug'],
                        'role_name' => $select_role_name
                    ];
                }

                if (!empty($insertData)) {
                    $insertResult = $builder->insertBatch($insertData);
                    log_message('info', 'Inserted ' . count($insertData) . ' new permissions');
                } else {
                    log_message('info', 'No new permissions to insert');
                }
            } catch (\Exception $e) {

                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to insert new permissions: ' . $e->getMessage()
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Permissions updated successfully',
                'details' => [
                    'role_id' => $role_id,
                    'total_permissions' => count($insertData),
                    'processed_pages' => count($pages)
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'Unexpected error' . $e->getMessage());

            return $this->response->setJSON([
                'status' => 'error',
                'message' => 'Unexpected error occurred: ' . $e->getMessage()
            ]);
        }
    }


    public function getAllPagesInRole()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('role_permissions');

        $builder->select('role_id, GROUP_CONCAT(page_slug) as pages, role_name, id');
        $builder->where('is_removed', 0);
        $builder->groupBy('role_id');

        $query = $builder->get();
        $result = $query->getResult();

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'insert success',
                'data' => $result
            ]);
        } else {
            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to get data',
                'errors' => 'error',
                'data' => []
            ]);
        }
    }


    public function getPagePermission($id)
    {

        $db = \Config\Database::connect();
        $builder = $db->table('role_permissions');
        $builder->select('*');
        $builder->where('role_id', $id);
        $builder->where('is_removed', 0);

        $query = $builder->get();
        $result = $query->getResult();

        if ($result) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'data success',
                'data' => $result
            ]);
        } else {
            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to get data',
                'errors' => 'error',
                'data' => []
            ]);
        }
    }


    public function removePagePermission()
    {

        $table_id = $this->request->getPost('table_id');


        $db = \Config\Database::connect();
        $builder = $db->table('role_permissions');

        $updated = $builder->where('id', $table_id)->update(['is_removed' => 1]);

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
}
