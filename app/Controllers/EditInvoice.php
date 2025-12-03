<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InvoiceItemModel;

class EditInvoice extends BaseController
{
    public function index()
    {
        $invoiceId = $this->request->getGet('invoice_id');
        return view('edit_invoice/view', ['invoice_id' => $invoiceId]);
    }


    public function getInvoiceData($id)
    {

        $db = \Config\Database::connect();
        $builder = $db->table('invoices');

        $builder->select('invoices.*, 
            invoice_items.id AS item_id,
            invoice_items.product_name,
            invoice_items.qty,
            invoice_items.unit_price,
            invoice_items.product_desc,
            invoice_items.product_image,
            invoice_items.product_sku,
            invoice_items.gst_price,
            invoice_items.category,
            invoice_items.sub_category,
            invoice_items.arrange,
            invoice_items.remarks AS item_remarks,
            invoice_items.is_removed,
            invoice_items.inventory_item_id,
            invoice_items.unit_gst
        ');
        $builder->join('invoice_items', 'invoices.id = invoice_items.invoice_id AND invoice_items.is_removed = 0', 'left');
        $builder->where('invoices.id', $id);
        $builder->where('invoices.is_deleted', 0);
        $builder->where('invoice_items.is_updated_removed', 0);
        $builder->orderBy('invoice_items.arrange', 'ASC');

        $result = $builder->get();
        $invoice = null;

        foreach ($result->getResultArray() as $row) {
            if (!$invoice) {
                $invoice = [
                    'id' => $row['id'],
                    'invoice_no' => $row['invoice_no'],
                    'customer_name' => $row['customer_name'],
                    'customer_id' => $row['customer_id'] ?? "-",
                    'invoice_date' => $row['invoice_date'],
                    'status' => $row['status'],
                    'total_amount' => $row['total_amount'] ?? "-",
                    'tax' => $row['total_tax_amount'],
                    'shipping' => $row['shipping'] ?? "-",
                    'discount' => $row['discount'],
                    'amount_paid' => $row['amount_paid'],
                    'customer_address' => $row['customer_address'],
                    'subtotal' => $row['subtotal'],
                    'customer_remark' => $row['customer_remark'],
                    'invoice_remark' => $row['invoice_remark'],
                    'customer_ph_number' => $row['customer_ph_number'],
                    'customer_email' => $row['customer_email'],
                    'sales_name' => $row['sales_name'],
                    'sales_id' => $row['sales_id'],
                    'company_logo' => $row['company_logo'],
                    'company_code' => $row['company_code'],
                    'company_address' => $row['company_address'],
                    'company_ph_number' => $row['company_ph_number'],
                    'company_name' => $row['company_name'],
                    'company_id' => $row['company_id'],
                    'amount_balance' => $row['amount_balance'],
                    'expected_delivery_date' => $row['expected_delivery_date'],
                    'items' => []
                ];
            }

            if ($row['item_id']) {
                $invoice['items'][] = [
                    'item_id' => $row['item_id'],
                    'product_name' => $row['product_name'],
                    'qty' => $row['qty'],
                    'amount' => $row['unit_price'],
                    'total_gst' => $row['gst_price'],
                    'unit_gst' => $row['unit_gst'],
                    'product_desc' => $row['product_desc'],
                    'product_image' => $row['product_image'],
                    'product_sku' => $row['product_sku'],
                    'category' => $row['category'],
                    'sub_category' => $row['sub_category'],
                    'remarks' => $row['item_remarks'],
                    'arrange' => $row['arrange'],
                    'is_removed' => $row['is_removed'],
                    'inventory_item_id' => $row['inventory_item_id'],
                ];
            }
        }

        return $this->response->setJSON(['data' => [$invoice]]);
    }

    public function saveInvoiceItems()
    {
        try {

            $invoiceId = $this->request->getPost('invoice_id');
            $invoiceNo = $this->request->getPost('invoice_no');
            $salesName = $this->request->getPost('sales_name');
            $expDeliveryDate = $this->request->getPost('exp_delivery_date');
            $salesId = $this->request->getPost('sales_id');
            $subTotal = (float) $this->request->getPost('sub_total');
            $totalGst = (float) $this->request->getPost('total_gst');
            $discount = (float) $this->request->getPost('discount');
            $shipping = (float) $this->request->getPost('shipping');

            $totalAmount = ($subTotal + $totalGst + $shipping) - $discount;

            $dataListRaw = $this->request->getPost('data');

            $dataList = json_decode($dataListRaw, true);

            if (!is_array($dataList)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Invalid data format: expected JSON array',
                    'data' => $dataListRaw,
                    'invoiceId' => $invoiceId,
                    'invoiceNo' => $invoiceNo
                ]);
            }
            $db = \Config\Database::connect();
            $db->transException(true)->transStart();

            // 1) delete invoice_items
            $db->table('invoice_items')->where('invoice_id', $invoiceId)->set('is_updated_removed', 1)->update();
            if ($db->error()['code']) {
                throw new \RuntimeException('Delete invoice_items failed: ' . json_encode($db->error()));
            }

            // 2) soft-delete inventory_transactions (only if column exists)
            $db->table('inventory_transactions')
                ->set('deleted_at', date('Y-m-d H:i:s'))
                ->where('invoice_id', $invoiceId)
                ->where('deleted_at IS NULL', null, false)
                ->update();
            if ($db->error()['code']) {
                throw new \RuntimeException('Soft-delete inventory_transactions failed: ' . json_encode($db->error()));
            }

            $itemModel     = new \App\Models\InvoiceItemModel();
            $invItemsTable = $db->table('inventory_items');
            $txnTable      = $db->table('inventory_transactions');

            $insertedIds = [];
            $now    = date('Y-m-d H:i:s');
            $userId = (string) (session('user_id') ?? 'system');

            foreach ($dataList as $index => $item) {
                foreach (['invoice_id', 'product_name', 'qty', 'unit_price', 'sku'] as $f) {
                    if (!isset($item[$f])) {
                        throw new \RuntimeException("Row #{$index}: Missing field '{$f}'");
                    }
                }

                // Insert invoice_items
                $newId = $itemModel->insert([
                    'invoice_id'    => $item['invoice_id'],
                    'is_removed'    => 0,
                    'product_name'  => $item['product_name'],
                    'qty'           => (int) $item['qty'],
                    'unit_price'    => (float) $item['unit_price'],
                    'product_desc'  => '',
                    'product_image' => '',
                    'product_sku'   => $item['sku'],
                    'category'      => $item['product_category'] ?? null,
                    'sub_category'  => '',
                    'remarks'       => '',
                    'arrange'       => $index,
                    'gst_price'     => isset($item['gst_total']) ? (float)$item['gst_total'] : 0,
                    'unit_gst'      => isset($item['gst']) ? (float)$item['gst'] : 0,
                    'invoice_no' => $invoiceNo,
                    'sales_id' => $salesId,
                    'sales_name' => $salesName,
                    'expected_delivery_date' => $expDeliveryDate,
                    'inventory_item_id' =>$item['inventory_item_id'],
                ], true);

                if (!$newId) {
                    throw new \RuntimeException('InvoiceItem insert failed: ' . json_encode($itemModel->errors()));
                }

                $insertedIds[] = $newId;

                // Lookup inventory item id by SKU
                $q = $invItemsTable->select('id')->where('sku_id', $item['sku'])->get();
                if ($q === false) {
                    throw new \RuntimeException('Inventory lookup SQL error: ' . json_encode($db->error()));
                }
                $invRow = $q->getRow();
                if (!$invRow) {
                    throw new \RuntimeException("Row #{$index}: SKU not found: {$item['sku']}");
                }

                // Insert inventory_transactions
                $txnTable->insert([
                    'item_id'        => (int)$invRow->id,
                    'type'           => 'minus',   // enum must allow this
                    'qty'            => (int)$item['qty'],
                    'invoice_id'     => (string)$invoiceId,
                    'invoice_status' => 'Draft',
                    'invoice_no'     => (string)($invoiceNo ?? ''),
                    'remarks'        => 'Created from saveInvoiceItems',
                    'sales_id'       => (string)$salesId,
                    'sales_name'     => (string)$salesName,
                    'created_by'     => $userId,
                    'created_at'     => $now,
                ]);

                if ($db->error()['code']) {
                    throw new \RuntimeException('Insert inventory_transactions failed: ' . json_encode($db->error()));
                }
            }

            $db->transComplete();


            $db->table('invoices')
                ->set('total_amount', $totalAmount)
                ->set('total_tax_amount', $totalGst)
                ->set('subtotal', $subTotal)
                ->where('id', $invoiceId)
                ->update();

            if ($db->error()['code']) {
                throw new \RuntimeException('Invoice total update issue: ' . json_encode($db->error()));
            }


            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'All invoice items & inventory transactions saved successfully',
                'ids'     => $insertedIds
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'saveInvoiceItems error: {msg} @ {file}:{line}', [
                'msg'  => $e->getMessage(),
                'file' => $e->getFile(),
                'line' => $e->getLine(),
            ]);
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => $e->getMessage(),
            ]);
        }
    }


    public function removeInvoiceItem()
    {

        $id = $this->request->getPost('id');

        $db = \Config\Database::connect();
        $builder = $db->table('invoice_items');
        $builder->where('invoice_items.id', $id);
        $builder->set('is_removed', 1);
        $insertedId =  $builder->update();


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice item marked as removed',
                'id' => $insertedId
            ]);
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create one or more invoice items',
                'errors' => 'error'
            ]);
        }
    }


    public function updateInvoiceRemark()
    {
        $data_id = $this->request->getPost('data_id');
        $edit_customer_remark = $this->request->getPost('edit_customer_remark');
        $edit_invoice_remark = $this->request->getPost('edit_invoice_remark');
        $edit_shipping_amount = $this->request->getPost('edit_shipping_amount');
        $edit_discount_amount = $this->request->getPost('edit_discount_amount');
        $edit_status = $this->request->getPost('edit_status');
        $expected_delivery_date = $this->request->getPost('expected_delivery_date');

        $updates = [
            'customer_remark' => $edit_customer_remark,
            'invoice_remark' => $edit_invoice_remark,
            'shipping' => $edit_shipping_amount,
            'discount' => $edit_discount_amount,
            'status' => $edit_status,
            'expected_delivery_date' => $expected_delivery_date
        ];

        $db = \Config\Database::connect();

        $db->transStart();

        $db->table('invoices')
            ->where('id', $data_id)
            ->update($updates);

        $db->table('invoice_items')
            ->where('invoice_id', $data_id)
            ->update(['expected_delivery_date' => $expected_delivery_date]);

        $db->transComplete();

        if ($db->transStatus() === true) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Invoice item marked as removed',
                'id' => ''
            ]);
            
        } else {

            return $this->response->setStatusCode(200)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create one or more invoice items',
                'errors' => 'error'
            ]);
        }
    }
}
