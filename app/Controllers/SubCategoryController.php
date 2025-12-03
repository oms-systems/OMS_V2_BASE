<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SubCategoryModel;
use CodeIgniter\HTTP\ResponseInterface;

class SubCategoryController extends BaseController
{

    protected $subcategory;

    public function __construct()
    {
        $this->subcategory = new SubCategoryModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('sub_category/view');
    }


    public function  getAllItems()
    {
        $model = new SubCategoryModel();
        $data = $model->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function createItem()
    {
        $data = [
            'sub_category_title' => $this->request->getPost('category_title'),
            'sub_category_desc'  => $this->request->getPost('category_desc'),
            'remarks'     => $this->request->getPost('category_remark'),
            'is_removed'  => 0,
        ];

        $model = new SubCategoryModel();
        $insertedId = $model->insert($data);


        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Category created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Category',
                'errors' => ''
            ]);
        }
    }

    public function edit($id = null)
    {
        $model = new SubCategoryModel();

        $invoices = $model->where('id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }



    public function update()
    {
        $id = $this->request->getPost('sub_category_id');

        $data = [
            'sub_category_title' => $this->request->getPost('sub_category_name'),
            'sub_category_desc' => $this->request->getPost('sub_category_description'),
            'remarks' => $this->request->getPost('sub_category_remarks'),
        ];

        if ($this->subcategory->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Brand updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function softDeleteBrand()
    {

        $id = $this->request->getPost('category_id');

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = ['is_removed' => 1];

        if ($this->subcategory->update($id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'deleted successfully',
                'id' => $id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete',
                'errors' => ''
            ]);
        }
    }
}
