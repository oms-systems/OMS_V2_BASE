<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\Invoice;
use App\Models\InvoiceModel;
use App\Models\CustomerModel;
use App\Models\InventoryModel;
use App\Models\PurchaseOrderListModel;

class Dashboard extends BaseController
{
    public function index()
    {
        return view('dashboard/view');
    }



    public function getRecentOrder()
    {
        $model = new InvoiceModel();
        $data = $model->orderBy('id', 'DESC')->limit(5)->get()->getResult();
        return $this->response->setJSON(['data' => $data]);
    }


    public function getRecentCustomers()
    {
        $model = new CustomerModel();
        $data = $model->orderBy('id', 'DESC')->limit(5)->get()->getResult();
        return $this->response->setJSON(['data' => $data]);
    }

    public function getRecentPurchaseOrderList()
    {
        $model = new PurchaseOrderListModel();
        $data = $model->orderBy('id', 'DESC')->limit(5)->get()->getResult();
        return $this->response->setJSON(['data' => $data]);
    }

    public function getRecentStockReport()
    {
        $model = new InventoryModel();
        $data = $model->orderBy('id', 'DESC')->limit(5)->get()->getResult();
        return $this->response->setJSON(['data' => $data]);
    }
}
