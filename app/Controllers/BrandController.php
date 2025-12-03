<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BrandModel;

class BrandController extends BaseController
{
    protected $brand;

    public function __construct()
    {
        $this->brand = new BrandModel();
        helper(['form', 'url']);
    }

    public function index()
    {
        return view('brands/view');
    }

    public function createBrandItem()
    {
        $data = [
            'brand_title' => $this->request->getPost('brand_name'),
            'brand_desc'  => $this->request->getPost('brand_description'),
            'remarks'     => $this->request->getPost('brand_remarks'),
            'is_removed'  => 0,
        ];

        $model = new BrandModel();
        $insertedId = $model->insert($data);


        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Brand created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Brand',
                'errors' => ''
            ]);
        }
    }

    public function edit($id = null)
    {
        $model = new \App\Models\BrandModel();

        $invoices = $model->where('id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function update()
    {
        $id = $this->request->getPost('brand_id');

        $data = [
            'brand_title' => $this->request->getPost('brand_name'),
            'brand_description' => $this->request->getPost('brand_description'),
            'remarks' => $this->request->getPost('brand_remarks'),
        ];

        if ($this->brand->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Brand updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function  getAllItems()
    {
        $model = new BrandModel();
        $data = $model->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function softDeleteBrand()
    {

        $id = $this->request->getPost('brand_id');

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = ['is_removed' => 1];

        if ($this->brand->update($id, $data)) {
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
