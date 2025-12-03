<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\LeaveModel;

class EmployeeLeaveController extends BaseController
{
    public function index()
    {
        return view('employee_leave/view');
    }


    public function getAllHistory()
    {
        $model = new LeaveModel();
        $data = $model->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }


    public function approveLeave()
    {

        $id = $this->request->getPost('db_id');
        $userId = (int) session()->get('id');

        $leaveModel  = new LeaveModel();

        $upsert = [
            'remarks' => $this->request->getPost('remark'),
            'approved_by_name' => session()->get('user_name'),
            'approved_by_id' => $userId,
            'approved_date' => date("Y-m-d h:i"),
            'status' => 'approved'
        ];


        if ($leaveModel->update($id, $upsert)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Approved']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }

    public function disapproveLeave()
    {

        $id = $this->request->getPost('db_id');
        $userId = (int) session()->get('id');

        $leaveModel  = new LeaveModel();

        $upsert = [
            'remarks' => $this->request->getPost('remark'),
            'approved_by_name' => session()->get('user_name'),
            'approved_by_id' => $userId,
            'approved_date' => date("Y-m-d h:i"),
            'status' => 'not_approved'
        ];


        if ($leaveModel->update($id, $upsert)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Approved']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }

    
}
