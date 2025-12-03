<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class ViewInvoice extends BaseController
{
    public function index($id)
    {
        return view('view_invoice/view', ['invoice_id' => $id]);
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
            invoice_items.unit_gst
        ');
        $builder->join('invoice_items', 'invoices.id = invoice_items.invoice_id AND invoice_items.is_removed = 0', 'left');
        $builder->where('invoices.id', $id);
        $builder->where('invoices.is_deleted', 0);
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
                    'expected_delivery_date' => $row['expected_delivery_date'],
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
                    'is_removed' => $row['is_removed']
                ];
            }
        }

        return $this->response->setJSON(['data' => [$invoice]]);
    }
}
