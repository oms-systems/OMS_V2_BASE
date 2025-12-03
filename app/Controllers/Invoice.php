<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\CustomerModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InvoiceModel;
use App\Libraries\InvoiceGenerator;

class Invoice extends BaseController
{
    public function index()
    {
        if (!hasGroupAccess('invoice')) {
            return redirect()->to('/dashboard')->with('error', 'Access Denied');
        }
        
        return view('invoice/view');
    }


    public function getInvoiceData($id)
    {
        $model = new \App\Models\InvoiceModel();

        $invoices = $model->where('id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }


    public function getAllInvoice()
    {

        // $model = new InvoiceModel();
        // $data = $model->findAll();

        // return $this->response->setJSON(['data' => $data]);

        $db = \Config\Database::connect();
        $builder = $db->table('invoices i')
            ->select('i.*');
        // ->where('i.is_deleted', 0);
        $invoices = $builder->get()->getResultArray();

        $invoiceIds = array_column($invoices, 'id');

        $itemsByInvoice = [];
        if (!empty($invoiceIds)) {
            $items = $db->table('invoice_items ii')
                ->select('ii.*')
                ->whereIn('ii.invoice_id', $invoiceIds)
                ->get()
                ->getResultArray();

            foreach ($items as $item) {
                $itemsByInvoice[$item['invoice_id']][] = $item;
            }
        }

        foreach ($invoices as &$inv) {
            $inv['items'] = $itemsByInvoice[$inv['id']] ?? [];
        }

        return $this->response->setJSON(['data' => $invoices]);
    }


    public function createInvoice()

    {

        $generator = new InvoiceGenerator();
        $expectedDate = $this->request->getPost('expected_delivery_date');

        $data = [
            'is_deleted' => 0,
            'invoice_no' => $generator->generateInvoiceNumber($this->request->getPost('company_id')),
            'sales_name' => session()->get('user_name'),
            'sales_id' => session()->get('user_id'),
            'customer_id' => $this->request->getPost('customer_select_id'),
            'customer_name' => $this->request->getPost('customer_select_name'),
            'customer_ph_number' => $this->request->getPost('customer_ph_number'),
            'customer_address' => $this->request->getPost('customer_address'),
            'customer_email' => $this->request->getPost('customer_email'),
            'expected_delivery_date' => !empty($expectedDate) ? $expectedDate : null,
            'invoice_date' => date('Y-m-d'),
            'status' => 'Draft',
            'total_amount' => 0,
            'total_tax_amount' => 0,
            'shipping' => 0,
            'discount' => 0,
            'amount_paid' => 0,
            'amount_balance' => 0,
            'subtotal' => 0,
            'customer_remark' => $this->request->getPost('customer_remark'),
            'invoice_remark' => $this->request->getPost('invoice_remark'),
            'company_id' => $this->request->getPost('company_id'),
            'company_name' => $this->request->getPost('company_name'),
            'company_address' => $this->request->getPost('company_address'),
            'company_code' => $this->request->getPost('company_code'),
            'company_logo' => $this->request->getPost('company_logo'),
            'company_ph_number' => $this->request->getPost('company_ph_number')
        ];

        $model = new InvoiceModel();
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


    public function getAllCustomers()
    {
        $model = new CustomerModel();
        $data = $model->findAll();
        return $this->response->setJSON($data);
    }

    public function getAllCompany()
    {
        $model = new CompanyModel();
        $data = $model->findAll();
        return $this->response->setJSON($data);
    }

    public function viewInvoice($param1 = null)
    {
        if ($param1) {
            echo "Param 1: $param1";
        }

        return view('edit_invoice/view');
    }

    public function getCustomerInvoice($id)
    {
        return view('invoice/view', ['customer_id' => $id]);
    }

    public function getInvoiceByCustomer($id)
    {
        $model = new \App\Models\InvoiceModel();

        $invoices = $model->where('customer_id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function softDeleteInvoice()
    {
        $id = $this->request->getPost('id');
        $reason = $this->request->getPost('reason');

        $db = \Config\Database::connect();
        $db->transStart();

        $db->table('invoices')
            ->where('id', $id)
            ->update([
                'is_deleted' => 1,
                'status' => 'Cancelled',
                'deleted_at' => date("Y-m-d H:i:s"),
                'invoice_remark' => $reason
            ]);

        $db->table('invoice_items')
            ->where('invoice_id', $id)
            ->update([
                'is_removed' => 1,
                'invoice_status' => 'cancelled',
                'item_status' => 'cancelled',
                'deleted_at' => date("Y-m-d H:i:s")
            ]);

        $transactions = $db->table('inventory_transactions')
            ->where('invoice_id', $id)
            ->where('type', 'minus')
            ->get()
            ->getResultArray();

        foreach ($transactions as $row) {
            unset($row['id']);
            $row['type'] = 'add';
            $row['invoice_status'] = 'Cancelled';
            $row['deleted_at'] = date("Y-m-d H:i:s");

            $db->table('inventory_transactions')->insert($row);
        }
        $db->transComplete();


        if ($db->transStatus() === true) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice Cancelled Successful',
                'id' => ''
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
