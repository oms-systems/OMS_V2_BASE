<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BrandModel;
use App\Models\CategoryModel;

class CategoryController extends BaseController
{
    protected $category;

    public function __construct()
    {
        $this->category = new CategoryModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('category/view');
    }

    public function  getAllItems()
    {
        $model = new CategoryModel();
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
            'category_title' => $this->request->getPost('category_title'),
            'category_desc'  => $this->request->getPost('category_desc'),
            'remarks'     => $this->request->getPost('category_remark'),
            'is_removed'  => 0,
        ];

        $model = new CategoryModel();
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
        $model = new \App\Models\CategoryModel();

        $invoices = $model->where('id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }



    public function update()
    {
        $id = $this->request->getPost('category_id');

        $data = [
            'category_title' => $this->request->getPost('category_name'),
            'category_desc' => $this->request->getPost('category_description'),
            'remarks' => $this->request->getPost('category_remarks'),
        ];

        if ($this->category->update($id, $data)) {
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

        if ($this->category->update($id, $data)) {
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
