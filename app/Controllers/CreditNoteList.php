<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Libraries\CreditNoteInvoiceGenerator;
use App\Models\CreditNoteList as ModelsCreditNoteList;

class CreditNoteList extends BaseController
{

    public function getAllCreditNoteList()
    {
        return view('credit_list_view/view');
    }

    public function index($id = null)
    {
        if ($id) {
            return view('credit_note/view', ['invoice_id' => $id]);
        } else {
            return view('/no-access/view');
        }
    }


    public function getAllCn()
    {
        $model = new \App\Models\CreditNoteList();

        $invoices = $model->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function approveCreditNote($id)
    {
        $model = new \App\Models\CreditNoteList();
        $approve_cn = $model
            ->where('id', $id)
            ->set('approved', 1)
            ->set('approved_by_id', session()->get('user_id'))
            ->set('approved_by_name', session()->get('user_name'))
            ->set('date_approved', date('Y-m-d H:i:s'))
            ->update();

        if ($approve_cn) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Payment Verified']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }

    public function getCnInvoiceIdv2($id)
    {
        $model = new \App\Models\CreditNoteList();

        $invoices = $model->where('id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function getCnInvoiceId($id)
    {

        $db = \Config\Database::connect();
        $builder = $db->table('credit_note');

        $builder->select('credit_note.*, 
            credit_note_item.id AS item_id,
            credit_note_item.invoice_number,
            credit_note_item.item_name,
            credit_note_item.item_qty,
            credit_note_item.unit_price,
            credit_note_item.item_sku,
            credit_note_item.gst_price,
            credit_note_item.item_category,
            credit_note_item.item_sub_category,
            credit_note_item.item_brand,
            credit_note_item.unit_price,
            credit_note_item.is_removed,
            credit_note_item.gst_price
        ');
        $builder->join('credit_note_item', 'credit_note.id = credit_note_item.credit_note_id AND credit_note_item.is_removed = 0', 'left');
        $builder->where('credit_note.id', $id);
        $builder->where('credit_note.is_deleted', 0);

        $result = $builder->get();
        $credit_note_invoice = null;

        // morning need to get the cn data and show in the cn invoice
        foreach ($result->getResultArray() as $row) {
            if (!$credit_note_invoice) {
                $credit_note_invoice = [
                    'id' => $row['id'],
                    'credit_note_no' => $row['credit_note_no'],
                    'invoice_name' => $row['invoice_name'],
                    'invoice_id' => $row['invoice_id'],
                    'invoice_date' => $row['invoice_date'],
                    'invoice_sales_name' => $row['invoice_sales_name'],
                    'invoice_sales_id' => $row['invoice_sales_id'],
                    'invoice_amount' => $row['invoice_amount'],
                    'cn_amount' => $row['cn_amount'],
                    'cn_status' => $row['cn_status'],
                    'cn_created_by' => $row['cn_created_by'],
                    'cn_created_by_id' => $row['cn_created_by_id'],
                    'cn_created_date' => $row['cn_created_date'],
                    'is_deleted' => $row['is_deleted'],
                    'approved' => $row['approved'],
                    'approved_by_name' => $row['approved_by_name'],
                    'approved_by_id' => $row['approved_by_id'],
                    'invoice_company_code' => $row['invoice_company_code'],
                    'invoice_company_name' => $row['invoice_company_name'],
                    'invoice_company_address' => $row['invoice_company_address'],
                    'invoice_company_logo' => $row['invoice_company_logo'],
                    'invoice_company_ph_number' => $row['invoice_company_ph_number'],
                    'customer_name' => $row['customer_name'],
                    'customer_address' => $row['customer_address'],
                    'customer_ph_number' => $row['customer_ph_number'],
                    'customer_id' => $row['customer_id'],
                    'cn_remarks' => $row['cn_remarks'],
                    'items' => []
                ];
            }

            if ($row['item_id']) {
                $credit_note_invoice['items'][] = [
                    'item_id' => $row['item_id'],
                    'product_name' => $row['item_name'],
                    'qty' => $row['item_qty'],
                    'unit_price' => $row['unit_price'],
                    'unit_gst' => $row['gst_price'],
                    'item_sku' => $row['item_sku'],
                    'item_category' => $row['item_category'],
                    'item_sub_category' => $row['item_sub_category'],
                    'item_brand' => $row['item_brand'],
                    'is_removed' => $row['is_removed']
                ];
            }
        }

        return $this->response->setJSON(['data' => $credit_note_invoice]);
    }


    public function createCreditNoteInvoice()

    {

        $generator = new CreditNoteInvoiceGenerator();

        $data = [
            'credit_note_no' => $generator->generateCNInvoiceNumber($this->request->getPost('company_id')),
            'invoice_name' => $this->request->getPost('invoice_name'),
            'invoice_id' => $this->request->getPost('invoice_id'),
            'invoice_date' => $this->request->getPost('invoice_date'),
            'invoice_sales_name' => $this->request->getPost('invoice_sales_name'),
            'invoice_sales_id' => $this->request->getPost('invoice_sales_id'),
            'invoice_amount' => $this->request->getPost('invoice_amount'),
            'invoice_status' => $this->request->getPost('invoice_status'),
            'customer_id' => $this->request->getPost('customer_id'),
            'company_id' => $this->request->getPost('company_id'),
            'invoice_company_code' => $this->request->getPost('invoice_company_code'),
            'invoice_company_name' => $this->request->getPost('invoice_company_name'),
            'invoice_company_address' => $this->request->getPost('invoice_company_address'),
            'invoice_company_logo' => $this->request->getPost('invoice_company_logo'),
            'invoice_company_ph_number' => $this->request->getPost('invoice_company_ph_number'),
            'customer_name' => $this->request->getPost('customer_name'),
            'customer_address' => $this->request->getPost('customer_address'),
            'customer_ph_number' => $this->request->getPost('customer_ph_number'),
            'cn_amount' => 0,
            'cn_created_by' => session()->get('user_name'),
            'cn_created_by_id' => session()->get('user_id'),
            'cn_created_date' => date("Y-m-d H:i:s"),
            'is_deleted' => 0,
            'approved' => 0,
            'approved_by_name' => '',
            'approved_by_id' => '',
            'date_approved' => null,
            'cn_status' => 'Draft',
        ];

        $model = new ModelsCreditNoteList();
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


    public function getAllCreditNoteItems($id)
    {
        $model = new \App\Models\CreditNoteList();

        $invoices = $model->where('invoice_id', $id)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

        public function removeCreditNoteItem()
    {

        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();
        $builder = $db->table('credit_note_item');
        $builder->where('credit_note_item.id', $id);
        $builder->set('is_removed', 1);
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'CN item marked as removed',
                'id' => $insertedId
            ]);
            
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create one or more CN items',
                'errors' => 'error'
            ]);
        }
    }

    public function getAllCreditNoteItem()
    {
        $model = new \App\Models\CreditNoteList();

        $invoices = $model->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }


    public function getInvoiceItems($id)
    {
        $model = new \App\Models\InvoiceItemModel();

        $invoices = $model->where('invoice_id', $id)->where('is_removed', 0)->findAll();

        if ($invoices) {
            return $this->response->setJSON(['status' => 'success', 'data' => $invoices]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }

    public function updateCreditNoteItems()
    {
        $json = $this->request->getJSON(true);

        $invoice_new_total = $json['invoice_new_total'] ?? null;
        $credit_note_total = $json['credit_note_total'] ?? null;
        $credit_note_items = $json['credit_note_items'] ?? [];
        $credit_note_id = $json['credit_note_id'] ?? [];
        $credit_note_no = $json['credit_note_no'] ?? [];
        $credit_note_total = $json['credit_note_total'] ?? [];
        $invoice_date = $json['invoice_date'] ?? [];
        $invoice_id = $json['invoice_id'] ?? [];
        $invoice_new_total = $json['invoice_new_total'] ?? [];
        $invoice_number = $json['invoice_number'] ?? [];


        if (empty($invoice_id)) {
            return $this->response->setStatusCode(422)
                ->setJSON(['status' => 'error', 'message' => 'invoice_id is required']);
        }

        if (count($credit_note_items) === 0) {
            return $this->response->setStatusCode(422)
                ->setJSON(['status' => 'error', 'message' => 'No credit note items provided']);
        }



        $invoiceItemModel            = new \App\Models\InvoiceItemModel();
        $inventoryTransactionsModel  = new \App\Models\InventoryTransactionsModel();
        $creditNoteItemModel         = new \App\Models\CreditNoteItemModel();
        $invoiceModel                = new \App\Models\InvoiceModel();


        $inventoryIds = array_values(array_unique(array_map(
            static fn($it) => (int) $it['inventory_item_id'],
            $credit_note_items
        )));

        $existing = $invoiceItemModel
            ->where('invoice_id', (int) $invoice_id)
            ->whereIn('inventory_item_id', $inventoryIds)
            ->findAll();

        $byInventoryId = [];

        foreach ($existing as $row) {
            $byInventoryId[(int) $row['inventory_item_id']] = $row;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        $preparedForCNItems = [];


        foreach ($credit_note_items as $it) {

            $invItemId   = (int) ($it['inventory_item_id'] ?? 0);
            $productName = (string) ($it['product_name'] ?? '');
            $sku         = (string) ($it['sku'] ?? '');
            $category    = (string) ($it['product_category'] ?? '');
            $qtyInput    = (int)    ($it['qty'] ?? 0);
            $unitPrice   = (float)  ($it['unit_price'] ?? 0);
            $gstPrice    = (float)  ($it['gst'] ?? 0);

            $preparedForCNItems[] = [
                'credit_note_id'   => $credit_note_id,
                'credit_note_no'   => $credit_note_no,
                'invoice_id'       => $invoice_id,
                'invoice_number'   => $invoice_number,
                'invoice_date'     => $invoice_date,
                'item_id'          => $invItemId,
                'item_name'        => $productName,
                'item_sku'         => $sku,
                'item_category'    => $category,
                'item_qty'         => $qtyInput,
                'unit_price'       => $unitPrice,
                'gst_price'        => $gstPrice,
            ];

            if (isset($byInventoryId[$invItemId])) {
                $row   = $byInventoryId[$invItemId];
                $rowId = (int) $row['id'];
                $dbQty = (int) $row['qty'];

                if ($dbQty === $qtyInput) {

                    $invoiceItemModel->update($rowId, [
                        'is_removed' => 1,
                        'remarks'    => "Item removed via CN {$credit_note_no}. Qty = {$qtyInput}",
                    ]);
                } else {

                    $invoiceItemModel->update($rowId, [
                        'qty'     => $qtyInput,
                        'remarks' => "Item qty changed via CN {$credit_note_no}. CN qty = {$qtyInput}, old qty = {$dbQty}",
                    ]);
                }

                $inventoryTransactionsModel->insert([
                    'item_id'        => $invItemId,
                    'type'           => 'add',
                    'qty'            => $qtyInput,
                    'invoice_id'     => $credit_note_no,
                    'invoice_status' => '',
                    'invoice_no'     => $credit_note_id,
                    'remarks'        => "Credit Note for Invoice {$invoice_number}",
                    'created_by'     => session()->get('user_id'),
                ]);
            }
        }

        if (!empty($preparedForCNItems)) {
            $creditNoteItemModel->insertBatch($preparedForCNItems);
        }

        if (!is_null($invoice_new_total) && $invoice_id) {
            $invoiceModel->update((int) $invoice_id, [
                'total_amount' => $invoice_new_total,
            ]);
        }

        $db->transComplete();

        if ($db->transStatus() === false) {
            return $this->response->setStatusCode(500)
                ->setJSON(['status' => 'error', 'message' => 'Database transaction failed']);
        }

        return $this->response->setJSON([
            'status'              => 'ok',
            'inserted_items'      => count($preparedForCNItems),
            'invoice_id'          => (int) $invoice_id,
            'invoice_new_total'   => (float) ($invoice_new_total ?? 0),
            'credit_note_total'   => (float) ($credit_note_total ?? 0),
        ]);
    }

    public function viewCreditNote($id = null)
    {
        if ($id) {
            return view('view_credit_note/view', ['invoice_id' => $id]);
        } else {
            return view('/no-access/view');
        }
    }
}
