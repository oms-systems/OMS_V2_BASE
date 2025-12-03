<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CompanyModel;
use App\Models\CustomerModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InvoiceModel;
use App\Libraries\InvoiceGenerator;

class MainController extends BaseController
{
    public function index()
    {
        return view('index');
    }
}