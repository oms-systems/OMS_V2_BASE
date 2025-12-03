<?php

namespace App\Models;

use CodeIgniter\Model;

class VendorCompanyModel extends Model
{
    protected $table            = 'vendor_company';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['vendor_company_name','vendor_company_desc','vendor_company_logo','vendor_contact_name','vendor_company_address','vendor_company_code','vendor_gst_number','vendor_company_ph_num_01','vendor_company_ph_num_02','vendor_company_email','vendor_company_gst_percentage','vendor_company_qr_code_image','vendor_company_billing_address','vendor_company_remarks','vendor_company_active'];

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
