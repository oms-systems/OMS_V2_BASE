<?php

namespace App\Models;

use CodeIgniter\Model;

class CreditNoteList extends Model
{
    protected $table            = 'credit_note';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'credit_note_no',
        'invoice_name',
        'invoice_id',
        'invoice_date',
        'invoice_sales_name',
        'invoice_sales_id',
        'invoice_amount',
        'cn_amount',
        'cn_status',
        'cn_created_by',
        'cn_created_by_id',
        'cn_created_date',
        'is_deleted',
        'approved',
        'approved_by_name',
        'approved_by_id',
        'date_approved',
        'invoice_company_code',
        'invoice_company_name',
        'invoice_company_address',
        'invoice_company_logo',
        'invoice_company_ph_number',
        'customer_name',
        'customer_address',
        'customer_ph_number',
        'customer_id',
        'cn_remarks'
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
