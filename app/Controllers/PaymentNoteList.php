<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PaymentNoteModel;
use CodeIgniter\HTTP\ResponseInterface;

class PaymentNoteList extends BaseController
{

    protected $paymentNoteModel;

    public function __construct()
    {
        $this->paymentNoteModel = new PaymentNoteModel();
    }

    public function index()
    {
        return view('accounts/payment_note_list/view');
    }

    public function getPnInvoiceId($id)
    {

        $invoices = $this->paymentNoteModel->where('invoice_id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }


    public function getAllPaymentNoteList()
    {
        $paymentNoteList = $this->paymentNoteModel->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $paymentNoteList]);
    }


    public function createPaymentNoteItem()
    {

        $db = \Config\Database::connect();
        $data = [
            'invoice_id' => $this->request->getPost('pn_invoice_id'),
            'invoice_number' => $this->request->getPost('pn_invoice_number'),
            'invoice_date' => $this->request->getPost('pn_invoice_date'),
            'customer_name' => $this->request->getPost('pn_customer_name'),
            'customer_id' => $this->request->getPost('pn_customer_id'),
            'payment_method' => $this->request->getPost('pn_payment_mode_select'),
            // 'invoice_total_amount' => $this->request->getPost('pn_invoice_total_amount'),
            'invoice_total_amount' => $this->request->getPost('pn_invoice_all_total_amount'),
            'amount_payed' => $this->request->getPost('pn_amount_payed'),
            'payed_date' => date('Y-m-d H:i:s'),
            'invoice_balance' => $this->request->getPost('pn_invoice_balance'),
            'payment_image' => $this->request->getPost('pn_invoice_image_url'),
            'pn_remark' => $this->request->getPost('pn_remark'),
            'payment_received_id' => session()->get('user_id'),
            'payment_received_by' => session()->get('user_name'),
            'invoice_sales_id' => $this->request->getPost('pn_invoice_sales_id'),
            'invoice_sales_name' => $this->request->getPost('pn_invoice_sales_name'),
            'invoice_company_name' => $this->request->getPost('pn_invoice_company_name'),
            'invoice_company_id' => $this->request->getPost('pn_invoice_company_id'),
        ];

        $db->transStart();

        $insertedId = $this->paymentNoteModel->insert($data);

        $db->table('invoices')
            ->where('id', $this->request->getPost('pn_invoice_id'))
            ->update([
                'amount_balance' => $this->request->getPost('pn_invoice_balance')
            ]);

        $db->transComplete();

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'PO created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to PO',
                'errors' => $this->paymentNoteModel->errors()
            ]);
        }
    }


    public function verifyPayment($id){


        $payment = $this->paymentNoteModel
            ->where('id', $id)
            ->set('verified', 1)
            ->set('verified_by_id', session()->get('user_id'))
            ->set('verified_by_name', session()->get('user_name'))
            ->update();

        if ($payment) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Payment Verified']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }
}
