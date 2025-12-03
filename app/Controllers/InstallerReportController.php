<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\TeamReportModel;
use \App\Models\InvoiceModel;
use App\Models\CustomerModel;

class InstallerReportController extends BaseController
{

    // protected $employeeModel;
    // protected $calendarModel;
    // protected $invoiceItemModel;
    protected $customerModel;
    protected $invoiceModel;
    protected $teamReportModel;

    public function __construct()
    {
        // $this->employeeModel = new EmployeeModel();
        // $this->calendarModel = new CalendarBookingModel();
        // $this->invoiceItemModel = new InvoiceItemModel();
        $this->customerModel = new CustomerModel();
        $this->invoiceModel = new InvoiceModel();
        $this->teamReportModel = new TeamReportModel();
    }
    public function index()
    {
        return view('installer_report/view');
    }



    public function getReport()
    {
        $team_id = $this->request->getPost('team_id');
        $calendar_date = $this->request->getPost('calendar_date');
        $calendar_type = $this->request->getPost('calendar_type');

        $reports = $this->teamReportModel
            ->where('team_id', $team_id)
            ->where('calendar_date', $calendar_date)
            ->where('calendar_type', $calendar_type)->findAll();


        if ($reports) {
            $enrichedReports = [];

            foreach ($reports as $report) {
                $invoice = $this->invoiceModel
                    ->where('id', $report['invoice_id'])
                    ->first();

                $customer = $this->customerModel
                    ->where('id', $report['customer_id'])
                    ->first();

                $report['invoice'] = $invoice;
                $report['customer_details'] = $customer;

                $enrichedReports[] = $report;
            }

            return $this->response->setJSON(['status' => 'success', 'data' => $enrichedReports]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);
        }
    }
}
