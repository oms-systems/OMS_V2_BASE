<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class AttendanceController extends BaseController
{
    public function index()
    {
        return view('attendance_info/view');
    }


    public function getAllAttendance()
    {

        $model = new \App\Models\AttendanceModel();
        $Date = $this->request->getPost('date');


        $attendance = $model->where('attendance_date', $Date)->findAll();

        if ($attendance) {
            return $this->response->setJSON(['status' => 'success', 'data' => $attendance]);
        } else {
            return $this->response->setStatusCode(200)->setJSON(['status' => 'error', 'message' => 'Invoice not found',  'data' => []]);
        }
    }
}
