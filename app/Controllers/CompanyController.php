<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompanyModel;

class CompanyController extends BaseController
{
    protected $company;

    public function __construct()
    {
        $this->company = new CompanyModel();
    }

    public function index()
    {
        return view('company/view');
    }

    public function createCompany()
    {

        $upsert = [
            'company_name'              => $this->request->getPost('company_name'),
            'company_desc'              => $this->request->getPost('company_desc'),
            'company_address'           => $this->request->getPost('company_address'),
            'company_code'              => $this->request->getPost('company_code'),
            'invoice_prefix'            => $this->request->getPost('invoice_prefix'),
            'company_ph_num_01'         => $this->request->getPost('company_ph_num_01'),
            'company_ph_num_02'         => $this->request->getPost('company_ph_num_02'),
            'company_email'             => $this->request->getPost('company_email'),
            'company_gst_percentage'    => $this->request->getPost('company_gst_percentage'),
            'company_billing_address'   => $this->request->getPost('company_billing_address'),
            'company_bank_account_name' => $this->request->getPost('company_bank_account_name'),
            'company_bank_account_number' => $this->request->getPost('company_bank_account_number'),
            'company_paynow_account'    => $this->request->getPost('company_paynow_account'),
            'company_logo_image'        => $this->request->getPost('company_logo'),
            'company_qr_code_image'     => $this->request->getPost('company_qr_code_image'),
        ];

        $insertedId = $this->company->insert($upsert);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Company created successfully',
                'id' => $insertedId,
                'logo' => $this->request->getPost('company_logo')
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Company',
                'errors' => ''
            ]);
        }
    }

    public function  getAllItems()
    {
        $data = $this->company->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'not found',  'data' => []]);
        }
    }


    public function softDeleteCompany()
    {

         $id = $this->request->getPost('delete_db_id');

        if (!$id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = ['is_removed' => 1];

        if ($this->company->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'data not found',  'data' => []]);
        }
    }



    public function editCompany($id = null)
    {

        $data = $this->company->where('id', $id)->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Company not found',  'data' => []]);
        }
    }



    public function updateCompany()
    {
        $id = $this->request->getPost('edit_db_id');

        $data = [
            'company_name'              => $this->request->getPost('company_name'),
            'company_desc'              => $this->request->getPost('company_desc'),
            'company_address'           => $this->request->getPost('company_address'),
            'company_code'              => $this->request->getPost('company_code'),
            'invoice_prefix'            => $this->request->getPost('invoice_prefix'),
            'company_ph_num_01'         => $this->request->getPost('company_ph_num_01'),
            'company_ph_num_02'         => $this->request->getPost('company_ph_num_02'),
            'company_email'             => $this->request->getPost('company_email'),
            'company_gst_percentage'    => $this->request->getPost('company_gst_percentage'),
            'company_billing_address'   => $this->request->getPost('company_billing_address'),
            'company_bank_account_name' => $this->request->getPost('company_bank_account_name'),
            'company_bank_account_number' => $this->request->getPost('company_bank_account_number'),
            'company_paynow_account'    => $this->request->getPost('company_paynow_account'),
            'company_logo_image'        => $this->request->getPost('company_logo'),
            'company_qr_code_image'     => $this->request->getPost('company_qr_code_image'),
        ];

        if ($this->company->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Brand updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }

  
}
