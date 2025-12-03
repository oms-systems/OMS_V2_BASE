<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CustomerModel;
use CodeIgniter\HTTP\ResponseInterface;

class Customers extends BaseController
{
    public function index()
    {
        return view('customers/view');
    }



    public function getAllCustomer()
    {
        $model = new CustomerModel();
        $data = $model->findAll();

        return $this->response->setJSON(['data' => $data]);
    }


    public function  createCustomer()
    {

        $data = [
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_ph_number' => $this->request->getPost('customer_1_ph_number'),
            'customer_second_ph_number' => $this->request->getPost('customer_2_ph_number'),
            'customer_email' => $this->request->getPost('customer_email'),
            'customer_unit_number' => $this->request->getPost('customer_unit_number'),
            'customer_postal_code' => $this->request->getPost('customer_postal_code'),
            'customer_address' => $this->request->getPost('customer_address'),
            'customer_remarks' => $this->request->getPost('customer_remark'),
            'customer_created_date' => date('Y-m-d'),
        ];

        $model = new CustomerModel();
        $insertedId = $model->insert($data);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create invoice',
                'errors' => $model->errors()
            ]);
        }
    }

    public function getSingleCustomer($id)
    {
        $model = new \App\Models\CustomerModel();
        $customer = $model->find($id);

        if ($customer) {
            return $this->response->setJSON(['status' => 'success', 'data' => [$customer]]);
        } else {
            return $this->response->setStatusCode(404)->setJSON(['status' => 'error', 'message' => 'Customer not found']);
        }
    }

    public function updateCustomer()
    {

        $id = $this->request->getPost('customer_id');

        $data = [
            'customer_name' => $this->request->getPost('update_customer_name'),
            'customer_ph_number' => $this->request->getPost('update_customer_1_ph_number'),
            'customer_second_ph_number' => $this->request->getPost('update_customer_2_ph_number'),
            'customer_email' => $this->request->getPost('update_customer_email'),
            'customer_unit_number' => $this->request->getPost('update_customer_unit_number'),
            'customer_postal_code' => $this->request->getPost('update_customer_postal_code'),
            'customer_address' => $this->request->getPost('update_customer_address'),
            'customer_remarks' => $this->request->getPost('update_customer_remark'),
        ];

        $model = new CustomerModel();
        $insertedId = $model->update($id, $data);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice updated successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to updated invoice',
                'errors' => $model->errors()
            ]);
        }
    }

 
}
