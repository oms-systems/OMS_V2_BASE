<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\SupplierModel;

class SupplierController extends BaseController
{
    protected $supplierModel;

    public function __construct()
    {
        $this->supplierModel = new SupplierModel();
    }

    public function index()
    {
        return view('supplier/view');
    }

    public function createSupplier()
    {

        $upsert = [
            'supplier_name'              => $this->request->getPost('supplier_name'),
            'supplier_contact_number_01'              => $this->request->getPost('supplier_ph_num_01'),
            'supplier_contact_number_02'              => $this->request->getPost('supplier_ph_num_02'),
            'supplier_contact_email'              => $this->request->getPost('supplier_contact_email'),
            'supplier_address'              => $this->request->getPost('supplier_add'),
            'supplier_contact_name'           => $this->request->getPost('supplier_contact_name'),
            'supplier_remarks'              => $this->request->getPost('supplier_remarks'),
            'is_removed' => 0
        ];

        $insertedId = $this->supplierModel->insert($upsert);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Supplier created successfully',
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Supplier',
                'errors' => ''
            ]);
        }
    }

    public function  getAllItems()
    {
        $data = $this->supplierModel->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'not found',  'data' => []]);
        }
    }



    public function editCompany($id = null)
    {

        $data = $this->supplierModel->where('id', $id)->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Company not found',  'data' => []]);
        }
    }


    public function updateSupplier()
    {
        $id = $this->request->getPost('edit_supplier_id');

        $upsert = [
            'supplier_name'              => $this->request->getPost('edit_supplier_name'),
            'supplier_contact_number_01'              => $this->request->getPost('edit_supplier_ph_num_01'),
            'supplier_contact_number_02'              => $this->request->getPost('edit_supplier_ph_num_02'),
            'supplier_contact_email'              => $this->request->getPost('edit_supplier_contact_email'),
            'supplier_address'              => $this->request->getPost('edit_supplier_add'),
            'supplier_contact_name'           => $this->request->getPost('edit_supplier_contact_name'),
            'supplier_remarks'              => $this->request->getPost('edit_supplier_remarks'),
            'is_removed' => 0
        ];


        if ($this->supplierModel->update($id, $upsert)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Vendor updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }




    public function softDeleteSupplier()
    {

        $id = $this->request->getPost('delete_db_id');

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = ['is_removed' => 1];

        if ($this->supplierModel->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'data not found',  'data' => []]);
        }
    }
}
