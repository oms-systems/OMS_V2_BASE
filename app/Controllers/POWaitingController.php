<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class POWaitingController extends BaseController
{
    
    public function index()
    {
        return view('po_waiting_list/view');
    }
}
