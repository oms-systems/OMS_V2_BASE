<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PaymentNoteModel;
use App\Models\PurchaseOrderListModel;
use App\Models\PurchaseOrderItemModel;
use App\Libraries\PurchaseOrderGenerator;

class PurchaseOrder extends BaseController
{

    protected $purchaseOrder;

    public function __construct()
    {
        $this->purchaseOrder = new PurchaseOrderListModel();
    }

    public function index()
    {
        return view('po_list/view');
    }

    public function editPoOrder($id = null)
    {
        return view('edit_po/view', ['po_id' => $id]);
    }

    public function viewPoOrder($id = null)
    {

        return view('view_po/view', ['po_id' => $id]);
    }


    public function getAllPOorder()
    {

        $getAllPo = $this->purchaseOrder->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $getAllPo]);
    }

    public function createPOorder()
    {

        $generator = new PurchaseOrderGenerator();
        $data = [
            'purchase_order_no'       => $generator->generatePONumber($this->request->getPost('ship_to_id')),
            'purchase_order_date'     => date('Y-m-d'),
            'purchase_delivery_date'  => $this->request->getPost('delivery_date') ?? '',
            'purchase_order_status'   => 'Pending',

            'vendor_name'             => $this->request->getPost('vendor_company_name') ?? '',
            'vendor_id'               => $this->request->getPost('vendor_company_id') ?? '',
            'vendor_address'          => $this->request->getPost('vendor_company_address') ?? '',
            'vendor_ph_number'        => $this->request->getPost('vendor_contact_ph_num') ?? '',
            'vendor_email'            => $this->request->getPost('vendor_email') ?? '',
            'vendor_gst_number'       => $this->request->getPost('vendor_gst_number') ?? '',
            'vendor_contact_name'     => $this->request->getPost('vendor_contact_name') ?? '',

            'ship_to_name'            => $this->request->getPost('ship_to_company_name') ?? '',
            'receiver_name'           => $this->request->getPost('receiver_name') ?? '',
            'ship_to_address'         => $this->request->getPost('ship_to_company_address') ?? '',
            'ship_to_ph_number'       => $this->request->getPost('ship_to_ph_number') ?? '',
            'ship_to_email'           => $this->request->getPost('ship_to_email') ?? '',

            'bill_to_name'            => $this->request->getPost('bill_to_company_name') ?? '',
            'bill_to_address'         => $this->request->getPost('bill_to_company_address') ?? '',
            'bill_to_ph_number'       => $this->request->getPost('bill_to_ph_number') ?? '',
            'bill_to_email'           => $this->request->getPost('bill_to_email') ?? '',

            'sales_id'                => session()->get('user_id') ?? 0,
            'sales_name'              => session()->get('user_name') ?? null,

            'purchase_order_remark'   => $this->request->getPost('purchase_order_remark') ?? '',
        ];

        if (! $data['purchase_order_no'] || ! $data['vendor_name']) {
            return $this->response->setJSON([
                'status'  => 'error',
                'error'   => true,
                'message' => 'Missing required fields: purchase_order_no or vendor_name.'
            ]);
        }

        $model = new PurchaseOrderListModel();

        try {
            $model->transStart();

            $model->insert($data);
            $insertId = $model->insertID();

            $model->transComplete();

            if ($model->transStatus() === false) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'error'   => true,
                    'message' => 'Failed to save purchase order.'
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'error'   => false,
                'message' => 'All purchase order items saved.',
                'id'      => $insertId
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'error'   => true,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    public function getPOOrderItem($id = null)
    {

        $orderModel = new PurchaseOrderListModel();  // table: purchase_order
        $itemModel  = new PurchaseOrderItemModel();

        if (!empty($id)) {
            $id = (int) $id;

            // Load the purchase order (ensure not deleted)
            $po = $orderModel->asArray()
                ->where('id', $id)
                ->where('is_deleted', 0)
                ->first();

            if (!$po) {
                return $this->response->setJSON(['data' => []]); // or 404 if you prefer
            }

            // Load items (not removed), ordered by arrange ASC
            $items = $itemModel->asArray()
                ->where('purchase_order_id', $id)
                ->where('is_removed', 0)
                ->orderBy('arrange', 'ASC')
                ->findAll();

            // Build response shape to match your original keys
            $purchase_order = [
                'id'                     => $po['id'],
                'purchase_order_no'      => $po['purchase_order_no'],
                'purchase_order_date'    => $po['purchase_order_date'],
                'purchase_delivery_date' => $po['purchase_delivery_date'],
                'purchase_order_status'  => $po['purchase_order_status'],
                'vendor_name'            => $po['vendor_name'],
                'vendor_id'              => $po['vendor_id'] ?? '-',
                'vendor_address'         => $po['vendor_address'],
                'vendor_ph_number'       => $po['vendor_ph_number'] ?? '-',
                'vendor_email'           => $po['vendor_email'],
                'vendor_gst_number'      => $po['vendor_gst_number'],
                'vendor_contact_name'    => $po['vendor_contact_name'],
                'ship_to_name'           => $po['ship_to_name'],
                'ship_to_address'        => $po['ship_to_address'],
                'ship_to_ph_number'      => $po['ship_to_ph_number'],
                'ship_to_email'          => $po['ship_to_email'],
                'bill_to_name'           => $po['bill_to_name'],
                'bill_to_address'        => $po['bill_to_address'],
                'bill_to_ph_number'      => $po['bill_to_ph_number'],
                'bill_to_email'          => $po['bill_to_email'],
                'sales_id'               => $po['sales_id'],
                'sales_name'             => $po['sales_name'],
                'approved_by_id'         => $po['approved_by_id'],
                'approved_by_name'       => $po['approved_by_name'],
                'approved_date'          => $po['approved_date'],
                'total_amount'           => $po['total_amount'],
                'total_shipping_amount'  => $po['total_shipping_amount'],
                'sub_total_amount'       => $po['sub_total_amount'],
                'total_discount'         => $po['total_discount'],
                'total_item_qty'         => $po['total_item_qty'],
                'purchase_order_remark'  => $po['purchase_order_remark'],
                'is_deleted'             => $po['is_deleted'],
                'receiver_name'          => $po['receiver_name'],
                // 'amount_balance'         => $po['amount_balance'],
                'items'                  => [],
            ];

            foreach ($items as $it) {
                $purchase_order['items'][] = [
                    'purchase_order_id' => $it['purchase_order_id'],
                    'item_id'           => $it['id'],
                    'item_name'         => $it['item_name'],
                    'qty'               => $it['qty'],
                    'unit_price'        => $it['unit_price'],
                    'item_sku'          => $it['item_sku'],
                    'vendor_sku'        => $it['vendor_sku'],
                    'category'          => $it['category'],
                    'arrange'           => $it['arrange'],
                    'is_removed'        => $it['is_removed'],
                    'brand'             => $it['brand'],
                ];
            }

            return $this->response->setJSON(['data' => $purchase_order]);
        }

        // ---- CASE 2 / 3: List POs (part:5 or all) ----
        $builder = $orderModel->asArray()
            ->where('is_deleted', 0)
            ->orderBy('id', 'DESC');

        if (!empty($part)) {
            $builder->limit(5);
        }

        $rows = $builder->findAll();
        $list = [];

        foreach ($rows as $row) {
            $list[] = [
                'id'                     => $row['id'],
                'purchase_order_no'      => $row['purchase_order_no'],
                'purchase_order_date'    => $row['purchase_order_date'],
                'purchase_delivery_date' => $row['purchase_delivery_date'],
                'purchase_order_status'  => $row['purchase_order_status'],
                'vendor_name'            => $row['vendor_name'],
                'vendor_id'              => $row['vendor_id'] ?? '-',
                'vendor_address'         => $row['vendor_address'],
                'vendor_ph_number'       => $row['vendor_ph_number'] ?? '-',
                'vendor_email'           => $row['vendor_email'],
                'vendor_gst_number'      => $row['vendor_gst_number'],
                'vendor_contact_name'    => $row['vendor_contact_name'],
                'ship_to_name'           => $row['ship_to_name'],
                'ship_to_address'        => $row['ship_to_address'],
                'ship_to_ph_number'      => $row['ship_to_ph_number'],
                'ship_to_email'          => $row['ship_to_email'],
                'bill_to_name'           => $row['bill_to_name'],
                'bill_to_address'        => $row['bill_to_address'],
                'bill_to_ph_number'      => $row['bill_to_ph_number'],
                'bill_to_email'          => $row['bill_to_email'],
                'sales_id'               => $row['sales_id'],
                'sales_name'             => $row['sales_name'],
                'approved_by_id'         => $row['approved_by_id'],
                'approved_by_name'       => $row['approved_by_name'],
                'approved_date'          => $row['approved_date'],
                'total_amount'           => $row['total_amount'],
                'total_shipping_amount'  => $row['total_shipping_amount'],
                'sub_total_amount'       => $row['sub_total_amount'],
                'total_discount'         => $row['total_discount'],
                'total_item_qty'         => $row['total_item_qty'],
                'purchase_order_remark'  => $row['purchase_order_remark'],
                'is_deleted'             => $row['is_deleted'],
                'amount_balance'         => $row['amount_balance'],
                'receiver_name'          => $row['receiver_name'],
            ];
        }
        return $this->response->setJSON(['data' => $list]);
    }

    public function createPOorderItems()
    {

        $itemsJson        = $this->request->getPost('data') ?? '';
        $purchaseOrderId  = (int) ($this->request->getPost('purchase_order_id') ?? 0);

        if ($purchaseOrderId <= 0) {
            return $this->response->setJSON(['status' => 'error', 'error' => true, 'message' => 'Missing purchase_order_id']);
        }

        $items = json_decode($itemsJson, true);

        if (!is_array($items)) {
            return $this->response->setJSON(['status' => 'error', 'error' => true, 'message' => 'Invalid data.']);
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $itemModel = new PurchaseOrderItemModel();
            $poModel   = new PurchaseOrderListModel();

            // 1) Delete existing rows for this PO
            $itemModel->where('purchase_order_id', $purchaseOrderId)->delete();

            // 2) Prepare rows for insert
            $today = date('Y-m-d');
            $rows  = [];

            foreach ($items as $index => $item) {
                $rows[] = [
                    'purchase_order_id'     => $purchaseOrderId,
                    'purchase_order_no'     => $item['purchase_order_no']      ?? '',
                    'purchase_order_date'   => $today,
                    'purchase_delivery_date' => $item['purchase_delivery_date'] ?? null,
                    'item_id'               => $item['item_id']                ?? '',
                    'vendor_sku'            => $item['vendor_sku']             ?? '',
                    'item_sku'              => $item['internal_sku']           ?? '',
                    'item_name'             => $item['product_name']           ?? '',
                    'item_description'      => '',

                    'brand'                 => $item['brand']                  ?? '',
                    'category'              => $item['category']               ?? '',
                    'sub_category'          => '',

                    'qty'                   => (int)   ($item['qty']         ?? 0),
                    'unit_price'            => (float) ($item['unit_price']  ?? 0),

                    'supplier_id'           => 0,
                    'supplier_name'         => '',
                    'item_remarks'          => '',
                    'is_removed'            => 0,

                    // keep their original order if arrange missing
                    'arrange'               => isset($item['arrange']) ? (int)$item['arrange'] : $index + 1,
                ];
            }

            // 3) Insert new rows (batch)
            if (!empty($rows)) {
                $itemModel->insertBatch($rows);
            }

            // 4) Recalculate totals once (not inside the loop)
            $builder = $db->table($itemModel->getTable());
            $agg = $builder
                ->select('SUM(qty * unit_price) AS sub_total_amount_op, SUM(qty) AS total_qty', false)
                ->where('purchase_order_id', $purchaseOrderId)
                ->where('is_removed', 0)
                ->get()
                ->getRowArray();

            $subTotal = (int)   round($agg['sub_total_amount_op'] ?? 0);
            $totalQty = (int)   ($agg['total_qty'] ?? 0);

            // 5) Update purchase_order with aggregates
            $poModel->update($purchaseOrderId, [
                'sub_total_amount' => $subTotal,
                'total_item_qty'   => $totalQty,
            ]);

            $db->transComplete();

            if ($db->transStatus() === false) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'error'   => true,
                    'message' => 'Failed to save items.'
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'error'   => false,
                'message' => 'All invoice items saved.'
            ]);
        } catch (\Throwable $e) {
            $db->transRollback();
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'error'   => true,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }


    public function softDeleteOrderItem($id = null)
    {

        $itemModel  = new PurchaseOrderItemModel();
        $approve_cn = $itemModel
            ->where('id', $id)
            ->set('is_removed', 1)
            ->set('updated_at', date('Y-m-d H:i:s'))
            ->update();

        if ($approve_cn) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Payment Verified']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function updateOrderDetails()
    {

        $data_id = $this->request->getPost('data_id');

        if (!$data_id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }

        $data = [
            'purchase_order_remark' => $this->request->getPost('purchase_order_remark'),
            'total_shipping_amount' => $this->request->getPost('edit_shipping_amount'),
            'total_discount' => $this->request->getPost('edit_discount_amount'),
            'purchase_order_status' => $this->request->getPost('edit_status'),
        ];

        if ($this->purchaseOrder->update($data_id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'deleted successfully',
                'id' => $data_id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete',
                'errors' => ''
            ]);
        }
    }


    public function approvePOOrder()
    {

        $data_id = $this->request->getPost('id');


        if (!$data_id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }


        $data = [
            'approved_by_id' => session()->get('user_id'),
            'approved_by_name' => session()->get('user_name'),
            'approved_date' => date("Y-m-d H:i:s"),
            'purchase_order_status' => 'Approved',
        ];

        if ($this->purchaseOrder->update($data_id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'deleted successfully',
                'id' => $data_id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete',
                'errors' => ''
            ]);
        }
    }


    public function cancelPOOrder()
    {

        $data_id = $this->request->getPost('id');


        if (!$data_id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }


        $data = [
            'approved_by_id' => session()->get('user_id'),
            'approved_by_name' => session()->get('user_name'),
            'approved_date' => date("Y-m-d H:i:s"),
            'purchase_order_status' => 'Canceled',
            'purchase_order_remark' => 'Manager Cancelled PO see approved by'
        ];

        if ($this->purchaseOrder->update($data_id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'deleted successfully',
                'id' => $data_id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete',
                'errors' => ''
            ]);
        }
    }


    public function selfCancelPOOrder()
    {

        $data_id = $this->request->getPost('id');


        if (!$data_id) {
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Missing item ID',
            ]);
        }


        $data = [
            'approved_by_id' => session()->get('user_id'),
            'approved_by_name' => session()->get('user_name'),
            'approved_date' => date("Y-m-d H:i:s"),
            'purchase_order_status' => 'Canceled',
            'purchase_order_remark' => 'Sales Cancelled PO see approved by'
        ];

        if ($this->purchaseOrder->update($data_id, $data)) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'deleted successfully',
                'id' => $data_id
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete',
                'errors' => ''
            ]);
        }
    }
}
