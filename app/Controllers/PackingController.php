<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Libraries\InvoiceGenerator;
use App\Models\InvoiceItemModel;
use CodeIgniter\HTTP\ResponseInterface;

class PackingController extends BaseController
{
    public function index()
    {
        return view('packing_list/view');
    }

    public function getAllPacking()
    {
        $date = $this->request->getPost('date');

        $model = new InvoiceItemModel();
        $data = $model->where('expected_delivery_date', $date)->findAll();

        return $this->response->setJSON(['data' => $data]);
    }


    public function packedSuccess()
    {

        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();
        $builder = $db->table('invoice_items');
        $builder->where('id', $id);
        $builder->set('item_status', 'packed');
        $builder->set('updated_at', date("Y-m-d h:i"));
        $builder->set('packed_date', date("Y-m-d h:i"));
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice deleted',
                'id' => $insertedId
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to deleted invoice',
                'errors' => 'error'
            ]);
        }
    }


    public function UnpackedSuccess()
    {

        $id = $this->request->getPost('id');
        $reason = $this->request->getPost('reason');
        $remarks = $this->request->getPost('remarks');

        $all = "Reason: $reason, Remark: $remarks";

        $db = \Config\Database::connect();
        $builder = $db->table('invoice_items');
        $builder->where('id', $id);
        $builder->set('item_status', 'cancelled');
        $builder->set('updated_at', date("Y-m-d h:i"));
        $builder->set('deleted_at', date("Y-m-d h:i"));
        $builder->set('remarks', $all);

        $builder->set('packed_date', null);
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice deleted',
                'id' => $insertedId
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to deleted invoice',
                'errors' => 'error'
            ]);
        }
    }

    public function getDeliveryList()
    {
        return view('delivery_list/view');
    }

    public function getAllDeliveryListItems()
    {

        $packed_date = $this->request->getPost('date');

        // $packed_date = '2025-08-23';
        $db = \Config\Database::connect();

        $builder = $db->table('invoice_items ii')
            ->select('ii.*, i.invoice_no, i.invoice_date, i.customer_id, c.customer_name AS customer_name, c.customer_email AS customer_email, c.customer_address AS customer_address, c.customer_postal_code AS customer_postal_code, c.customer_unit_number AS customer_unit_number')
            ->join('invoices i', 'i.id = ii.invoice_id')
            ->join('customers c', 'c.id = i.customer_id')
            ->where('ii.expected_delivery_date', $packed_date)
            ->orderBy('ii.expected_delivery_date','ASC');

        $data = $builder->get()->getResultArray();

        return $this->response->setJSON(['data' => $data]);
    }

    public function deliveredSuccess()
    {

        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();
        $builder = $db->table('invoice_items');
        $builder->where('id', $id);
        $builder->set('delivered_date', date("Y-m-d h:i"));
        $builder->set('item_status', 'packed');
        $builder->set('delivered_status', 1);
        $builder->set('updated_at', date("Y-m-d h:i"));
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'delivery success',
                'id' => $insertedId
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delivery item',
                'errors' => 'error'
            ]);
        }
    }


    public function deliveredFailed()
    {

        $id = $this->request->getPost('id');
        $reason = $this->request->getPost('reason');
        $remarks = $this->request->getPost('remarks');

        $all = "Reason: $reason, Remark: $remarks";

        $db = \Config\Database::connect();
        $builder = $db->table('invoice_items');
        $builder->where('id', $id);
        $builder->set('item_status', 'returned');
        $builder->set('returned_date', date("Y-m-d h:i"));
        $builder->set('returned_by_name', session()->get('user_name'));
        $builder->set('returned_by_id', session()->get('user_id'));
        $builder->set('updated_at', date("Y-m-d h:i"));
        $builder->set('remarks', $all);
        $builder->set('delivered_status', 0);
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice deleted',
                'id' => $insertedId
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to deleted invoice',
                'errors' => 'error'
            ]);
        }
    }
}
