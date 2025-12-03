<?php

namespace App\Models;

use CodeIgniter\Model;

class PurchaseOrderListModel extends Model
{
    protected $table            = 'purchase_order';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'purchase_order_no', 'purchase_order_date','purchase_delivery_date',
        'purchase_order_status', 'vendor_name', 'vendor_id', 'vendor_address',
        'vendor_ph_number', 'vendor_email', 'vendor_gst_number', 'vendor_contact_name',
        'ship_to_name','receiver_name', 'ship_to_address', 'ship_to_ph_number',
        'ship_to_email', 'bill_to_name', 'bill_to_address', 'bill_to_ph_number',
        'bill_to_email', 'sales_id', 'sales_name', 'approved_by_id', 'approved_by_name',
        'approved_date', 'total_amount', 'total_shipping_amount', 'sub_total_amount',
        'total_discount', 'total_item_qty', 'purchase_order_remark', 'is_deleted','created_by_id','created_by_name'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];
}
