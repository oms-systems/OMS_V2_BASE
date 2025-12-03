<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
use CodeIgniter\RESTful\ResourceController;

class EmployeeController extends BaseController
{
    protected $employeeModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
    }

    public function index()
    {
        return view('employee_info/view');
    }

    public function getAllEmployee()
    {
        $employees = $this->employeeModel->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $employees]);
    }

    public function getSingleEmployee($id = null)
    {
        $employee = $this->employeeModel->find($id);
        if (!$employee) {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
        return $this->response->setJSON(['status' => 'success', 'data' => $employee]);
    }


    public function createEmployee()
    {

        $data = [
            'name' => $this->request->getPost('employee_name'),
            'full_name' => $this->request->getPost('employee_full_name'),
            'dob' => $this->request->getPost('employee_dob'),
            'email' => $this->request->getPost('employee_email'),
            'whatsapp_number' => $this->request->getPost('employee_whatsapp_number'),
            'major_in' => $this->request->getPost('major_in'),
            'phone_number' => $this->request->getPost('employee_ph_number'),
            'address' => $this->request->getPost('employee_address'),
            'emergency_contact_no' => $this->request->getPost('employee_emergency_contact_no'),
            'department' => $this->request->getPost('select_employee_department_input'),
            'designation' => $this->request->getPost('employee_designation'),
            'photo' => $this->request->getPost('employee_image_url'),
            'remarks' => $this->request->getPost('employee_remark'),
            'join_date' => $this->request->getPost('employee_join_date'),
        ];

        $insertedId = $this->employeeModel->insert($data);


        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Employee created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Employee',
                'errors' => $insertedId
            ]);
        }
    }


    public function updateEmployee($id = null)
    {
        $data = [
            'name' => $this->request->getPost('employee_name'),
            'full_name' => $this->request->getPost('employee_full_name'),
            'dob' => $this->request->getPost('employee_dob'),
            'email' => $this->request->getPost('employee_email'),
            'whatsapp_number' => $this->request->getPost('employee_whatsapp_number'),
            'major_in' => $this->request->getPost('major_in'),
            'phone_number' => $this->request->getPost('employee_ph_number'),
            'address' => $this->request->getPost('employee_address'),
            'emergency_contact_no' => $this->request->getPost('employee_emergency_contact_no'),
            'department' => $this->request->getPost('select_employee_department_input'),
            'designation' => $this->request->getPost('employee_designation'),
            'photo' => $this->request->getPost('employee_image_url'),
            'remarks' => $this->request->getPost('employee_remark'),
            'join_date' => $this->request->getPost('employee_join_date'),
        ];

        if ($this->employeeModel->update($id, $data)) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Employee updated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }

    public function deactivateEmployee($id = null)
    {

        $active = $this->request->getPost('active');

        $employee = $this->employeeModel
            ->where('id', $id)
            ->set('is_active', $active)
            ->update();

        if ($employee) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'Employee de-activated']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }
}
