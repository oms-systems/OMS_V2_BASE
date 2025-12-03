<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\VendorCompanyModel;
class VendorCompanyController extends BaseController
{
    protected $vendorCompany;

    public function __construct()
    {
        $this->vendorCompany = new VendorCompanyModel();
    }

    public function index()
    {
        return view('vendor_details/view');
    }

    public function createVendorCompany()
    {

        $upsert = [
            'vendor_company_name'              => $this->request->getPost('company_name'),
            'vendor_contact_name'              => $this->request->getPost('vendor_contact_name'),
            'vendor_gst_number'              => $this->request->getPost('vendor_gst_number'),
            'vendor_company_remarks'              => $this->request->getPost('vendor_company_remarks'),
            'vendor_company_desc'              => $this->request->getPost('company_desc'),
            'vendor_company_address'           => $this->request->getPost('company_address'),
            'vendor_company_code'              => $this->request->getPost('company_code'),
            'vendor_company_ph_num_01'         => $this->request->getPost('company_ph_num_01'),
            'vendor_company_ph_num_02'         => $this->request->getPost('company_ph_num_02'),
            'vendor_company_email'             => $this->request->getPost('company_email'),
            'vendor_company_gst_percentage'    => $this->request->getPost('company_gst_percentage'),
            'vendor_company_billing_address'   => $this->request->getPost('company_billing_address'),
            'vendor_company_logo'        => $this->request->getPost('company_logo'),
            'vendor_company_code'        => $this->request->getPost('company_code'),
            'vendor_company_qr_code_image'     => $this->request->getPost('company_qr_code_image'),
            'vendor_company_active' => 1
        ];

        $insertedId = $this->vendorCompany->insert($upsert);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Company created successfully',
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
        $data = $this->vendorCompany->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'not found',  'data' => []]);
        }
    }



    public function editCompany($id = null)
    {

        $data = $this->vendorCompany->where('id', $id)->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Company not found',  'data' => []]);
        }
    }


    public function updateVendorCompany()
    {
        $id = $this->request->getPost('edit_db_id');

        $upsert = [
            'vendor_company_name'              => $this->request->getPost('edit_company_name'),
            'vendor_contact_name'              => $this->request->getPost('edit_vendor_contact_name'),
            'vendor_gst_number'              => $this->request->getPost('edit_vendor_gst_number'),
            'vendor_company_remarks'              => $this->request->getPost('edit_vendor_company_remarks'),
            'vendor_company_desc'              => $this->request->getPost('edit_company_desc'),
            'vendor_company_address'           => $this->request->getPost('edit_company_address'),
            'vendor_company_code'              => $this->request->getPost('edit_company_code'),
            'vendor_company_ph_num_01'         => $this->request->getPost('edit_company_ph_num_01'),
            'vendor_company_ph_num_02'         => $this->request->getPost('edit_company_ph_num_02'),
            'vendor_company_email'             => $this->request->getPost('edit_company_email'),
            'vendor_company_gst_percentage'    => $this->request->getPost('edit_company_gst_percentage'),
            'vendor_company_billing_address'   => $this->request->getPost('edit_company_billing_address'),
            'vendor_company_logo'        => $this->request->getPost('edit_company_logo'),
            'vendor_company_code'        => $this->request->getPost('edit_company_code'),
            'vendor_company_qr_code_image'     => $this->request->getPost('edit_company_qr_code_image'),
            'vendor_company_active' => 1
        ];


        if ($this->vendorCompany->update($id, $upsert)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Vendor updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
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

        $data = ['vendor_company_active' => 0];

        if ($this->vendorCompany->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'data not found',  'data' => []]);
        }
    }

}
