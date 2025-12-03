<?php

namespace App\Models;

use CodeIgniter\Model;


class PaymentNoteModel extends Model
{
    protected $table            = 'payment_note';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'invoice_id',
        'invoice_number',
        'invoice_date',
        'customer_name',
        'customer_id',
        'payment_method',
        'invoice_total_amount',
        'amount_payed',
        'payed_date',
        'invoice_balance',
        'payment_image',
        'pn_remark',
        'payment_received_id',
        'payment_received_by',
        'invoice_sales_id',
        'invoice_sales_name',
        'invoice_company_name',
        'invoice_company_id',
        'verified',
        'verified_by_id',
        'verified_by_name'
    ];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = true;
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
