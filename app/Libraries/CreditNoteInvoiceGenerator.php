<?php

namespace App\Libraries;

use App\Models\CompanyModel;
use CodeIgniter\Database\BaseConnection;
use Exception;

class CreditNoteInvoiceGenerator
{
    protected $db;

    public function __construct()
    {
        $this->db = $db ?? \Config\Database::connect();
    }

    public function generateCNInvoiceNumber(int $company_id): string
    {
        $companyModel = new CompanyModel();
        $company = $companyModel->find($company_id);

        if (!$company) {
            throw new \RuntimeException("Company not found.");
        }

        $invoice_prefix = $company['invoice_prefix'] ?? '';
        $builder = $this->db->table('credit_note_counters');

        $this->db->transStart();

        $row = $builder
            ->where('company_id', $company_id)
            // ->lock(true)
            ->get()
            ->getRowArray();

        if ($row) {
            $newNumber = $row['last_number'] + 1;
            $builder->where('company_id', $company_id)->update(['last_number' => $newNumber]);
        } else {
            $newNumber = 1;
            $builder->insert([
                'company_id' => $company_id,
                'last_number' => $newNumber
            ]);
        }

        $this->db->transComplete();

        if ($this->db->transStatus() === false) {
            throw new Exception("Failed to generate invoice number.");
        }

        // Example: INV-0001
        $invoiceNumber = $invoice_prefix . '-' . 'CN' . '-' . str_pad($newNumber, 4, '0', STR_PAD_LEFT);

        return $invoiceNumber;
    }
}
