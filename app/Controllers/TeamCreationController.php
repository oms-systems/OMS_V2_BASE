<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\UserModel;
use App\Models\TeamModel;

class TeamCreationController extends BaseController
{

    protected $userModel;
    protected $teamModel;


    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->teamModel = new TeamModel();
    }

    public function index()
    {
        return view('team_creation/view');
    }


    public function getEmployees()
    {

        $employees = $this->userModel->select('id,user_role,user_name,name,employee_id,is_active,role_id')->where('user_role', 'worker')->where('is_active', 1)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $employees]);
    }

    public function getAllTeam()
    {
        $employees = $this->teamModel->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $employees]);
    }

    public function  createTeam()
    {

        $idString = $this->request->getPost('select_team_members_ids');
        $idArray = explode(',', $idString);
        $count = count($idArray);
        $data = [
            'team_name' => $this->request->getPost('team_name'),
            'team_members_count' => $count,
            'is_active' => 1,
            'team_member_id' => $this->request->getPost('select_team_members_ids'),
            'remarks' => $this->request->getPost('team_remarks'),
            'team_member_names' => $this->request->getPost('select_team_members_names'),
            'team_type' => $this->request->getPost('team_type'),
        ];

        $model = new TeamModel();
        $insertedId = $model->insert($data);


        if ($insertedId) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Team created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Team',
                'errors' => ''
            ]);
        }
    }


    public function updateTeam()
    {
        $id = $this->request->getPost('edit_team_id');

        if (!is_numeric($id) || $id <= 0) {
            return $this->response->setStatusCode(400)->setJSON([
                'status' => 'error',
                'message' => 'Invalid Team ID provided.'
            ]);
        }

        $idString = $this->request->getPost('select_team_members_ids');
        $idArray = !empty($idString) ? explode(',', $idString) : [];
        $count = count($idArray);

        $data = [
            'team_name'             => $this->request->getPost('edit_team_name'),
            'team_members_count'    => $count,
            'team_member_id'        => $this->request->getPost('edit_select_team_members_ids'),
            'remarks'               => $this->request->getPost('edit_team_remarks'),
            'team_member_names'     => $this->request->getPost('edit_select_team_members_names'),
            'team_type'             => $this->request->getPost('edit_team_type'),
        ];

        $model = new TeamModel();
        $isUpdated = $model->update($id, $data);

        if ($isUpdated) {
            if ($model->affectedRows() > 0) {
                return $this->response->setJSON([
                    'status'  => 'success',
                    'message' => 'Team updated successfully.',
                    'id'      => $id
                ]);
            } else {
                return $this->response->setJSON([
                    'status'  => 'info',
                    'message' => 'No changes were made to the team data.',
                    'id'      => $id
                ]);
            }
        } else {

            $errors = $model->errors();
            return $this->response->setStatusCode(400)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update team. Please check your input.',
                'errors'  => $errors
            ]);
        }
    }
}
