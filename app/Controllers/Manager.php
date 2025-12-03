<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class Manager extends BaseController
{
    public function index()
    {
        return view('manager/po_waiting_list/view');
    }
}
