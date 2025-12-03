<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\AttendanceModel;
use App\Models\EmployeeModel;
use App\Models\LeaveModel;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;

class UserInfoController extends BaseController
{


    public function index()
    {

        return view("profile_info/view");
    }


    public function getUserInfo($id = null)
    {

        $itemModel  = new EmployeeModel();
        $data = $itemModel
            ->where('id', $id)
            ->findAll();

        if ($data) {
            return $this->response->setJSON(['status' => 'success', 'data' => $data]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => []]);;
        }
    }


    public function getUserAttendance($id = null)
    {

        $attendanceModel  = new AttendanceModel();
        $attendance = $attendanceModel
            ->where('user_id', $id)
            ->orderBy('attendance_date', 'DESC')
            ->limit(10)->findAll();

        if ($attendance) {
            return $this->response->setJSON(['status' => 'success', 'data' => $attendance]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => []]);;
        }
    }


    public function applyLeave()
    {

        $leaveModel = new LeaveModel();

        $dateRange = $this->request->getPost('leave_date_range');

        if ($dateRange) {
            [$startDate, $endDate] = explode(' - ', $dateRange);

            $startDate = trim($startDate);
            $endDate = trim($endDate);

            $start = new DateTime($startDate);
            $end = new DateTime($endDate);

            $days = $start->diff($end)->days + 1;
        }

        $data = [
            'employee_id' => session()->get('employee_id'),
            'employee_name' => session()->get('employee_name'),
            'leave_type' => $this->request->getPost('leave_reason'),
            'leave_start_date' => $startDate,
            'leave_end_date' =>  $endDate,
            'status' => 'pending',
            'employee_remarks' => $this->request->getPost('leave_remark'),
            'total_days' => $days,
        ];

        $insertedId = $leaveModel->insert($data);

        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'leave applied successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to apply',
                'errors' => $leaveModel->errors()
            ]);
        }
    }


     public function getAllLeave($id = null)
    {

        $leaveModel  = new LeaveModel();
        $leave = $leaveModel
            ->where('employee_id', $id)
            ->orderBy('leave_applied_date', 'DESC')
            ->limit(10)->findAll();

        if ($leave) {
            return $this->response->setJSON(['status' => 'success', 'data' => $leave]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => []]);;
        }
    }


    
}
