<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PageViewModel;

class PageViewController extends BaseController
{
    public function index()
    {
        return view('page_view_history/view');
    }


    public function getAllHistory()
    {
        $model = new PageViewModel();
        $data = $model->orderBy('accessed_at', 'DESC')->findAll();;

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }
}
