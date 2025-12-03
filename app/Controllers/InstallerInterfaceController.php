<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\EmployeeModel;
use App\Models\CalendarBookingModel;
use App\Models\InvoiceItemModel;
use App\Models\CustomerModel;
use \App\Models\InvoiceModel;
use App\Models\TeamReportModel;

class InstallerInterfaceController extends BaseController
{

    protected $employeeModel;
    protected $calendarModel;
    protected $invoiceItemModel;
    protected $customerModel;
    protected $invoiceModel;
    protected $teamReportModel;

    public function __construct()
    {
        $this->employeeModel = new EmployeeModel();
        $this->calendarModel = new CalendarBookingModel();
        $this->invoiceItemModel = new InvoiceItemModel();
        $this->customerModel = new CustomerModel();
        $this->invoiceModel = new InvoiceModel();
        $this->teamReportModel = new TeamReportModel();
    }


    public function index()
    {
        return view('installer_interface/view');
    }


    public function getEmployees()
    {

        $employees = $this->employeeModel->where('department', 'worker')->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $employees]);
    }

    public function  claimItem()
    {
        // $json = $this->request->getJSON();

        // $invoice_item_id = $json->invoice_item_id;
        // $invoice_id = $json->invoice_id;

        $invoice_item_id = $this->request->getPost('invoice_item_id');
        $invoice_id = $this->request->getPost('invoice_id');

        $claim = $this->invoiceItemModel
            ->where('invoice_id', $invoice_id)
            ->where('id', $invoice_item_id)
            ->set('item_status', 'collected')
            ->update();

        if ($claim) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'item claimed']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }

        // $invoice_item_id = $this->request->getPost('invoice_item_id');
    }




    public function  installedItem()
    {


        $invoice_item_id = $this->request->getPost('invoice_item_id');
        $invoice_id = $this->request->getPost('invoice_id');

        $claim = $this->invoiceItemModel
            ->where('invoice_id', $invoice_id)
            ->where('id', $invoice_item_id)
            ->set('item_status', 'installed')
            ->update();

        if ($claim) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'item installed']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function returnItem()
    {
        $invoice_item_id = $this->request->getPost('invoice_item_id');
        $invoice_id = $this->request->getPost('invoice_id');
        $remark = $this->request->getPost('remark');

        $claim = $this->invoiceItemModel
            ->where('invoice_id', $invoice_id)
            ->where('id', $invoice_item_id)
            ->set('item_status', 'returned')
            ->set('returned_remarks', $remark)
            ->update();

        if ($claim) {
            return $this->response->setJSON(['status' => 'success', 'message' => 'return item']);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function  saveInstallationReport()
    {
        $booking_id = $this->request->getPost('booking_id');
        $report_text = $this->request->getPost('report_text');
        $invoice_id = $this->request->getPost('invoice_id');
        $image_urls = $this->request->getPost('image_urls');

        // $booking_id = 4;
        // $report_text = 'ok';
        // $invoice_id = 1;
        // $image_urls = ["https://ci4.planz2b.in/uploads/1763352479_43641ebe36f9674bf3a0.mp4", "https://ci4.planz2b.in/uploads/1763352492_c5bd6fcd479604c8120a.jpg", "https://ci4.planz2b.in/uploads/1763352497_1fb65c900cb1c55ca30c.jpg"];


        if (empty($booking_id)) {
            return $this->response->setJSON(['status' => 'success', 'data' => []]);
        }


        $invoice = $this->invoiceModel->where('id', $invoice_id)->first();
        $booking = $this->calendarModel->where('id', $booking_id)->first();


        $data = [
            'team_id' => $booking["team_id"],
            'team_name'  => $booking["team_name"],
            'invoice_id'     => $invoice_id,
            'invoice_no'  => $booking["invoice_no"],
            'customer_id' => $booking["customer_id"],
            'customer_name' => $invoice["customer_name"],
            'calendar_type' => $booking["calendar_type"],
            'calendar_date' => $booking["calendar_date"],
            'start_time' => $booking["start_time"],
            'end_time' => $booking["end_time"],
            'duration' => $booking["duration"],
            'report_created_datetime' => date('Y-m-d H:i:s'),
            'sales_id' => $booking["sales_id"],
            'sales_name' => $booking["sales_name"],
            'remarks' => $report_text,
            'upload_urls' => $image_urls,
            'submitted_by_id' => session()->get('user_id'),
            'submitted_by_name' => session()->get('user_name'),
        ];



        $insertedId =  $this->teamReportModel->insert($data);

        $newData = [
            'job_done'     => 1,
            'team_report_id' => $insertedId,
        ];


        $insertedBooking = $this->calendarModel->update($booking_id, $newData);

        if ($insertedId && $insertedBooking) {
            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Report created successfully',
                'id' => $insertedId
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Report',
                'errors' => ''
            ]);
        }
    }

    public function getInstallationData()
    {
        $calendar_date = $this->request->getPost('calendar_date');
        $team_id = $this->request->getPost('team_id');

        // $calendar_date = '2025-11-13';
        // $team_id = 1;

        $bookings = $this->calendarModel->where('team_id', $team_id)
            ->where('calendar_date', $calendar_date)
            ->findAll();

        if (empty($bookings)) {
            return $this->response->setJSON(['status' => 'success', 'data' => []]);
        }


        $invoiceIds = array_unique(array_column($bookings, 'invoice_id'));
        $customerIds = array_unique(array_column($bookings, 'customer_id'));

        $allInvoices = [];
        if (!empty($invoiceIds)) {
            $allInvoices = $this->invoiceModel->whereIn('id', $invoiceIds)->findAll();
        }

        $allInvoiceItems = [];
        if (!empty($invoiceIds)) {
            $allInvoiceItems = $this->invoiceItemModel->whereIn('invoice_id', $invoiceIds)->findAll();
        }

        $allCustomers = [];
        if (!empty($customerIds)) {
            $allCustomers = $this->customerModel->whereIn('id', $customerIds)->findAll();
        }

        $invoicesById = array_column($allInvoices, null, 'id');
        $customersById = array_column($allCustomers, null, 'id');

        $itemsByInvoiceId = [];
        foreach ($allInvoiceItems as $item) {
            $itemsByInvoiceId[$item['invoice_id']][] = $item;
        }

        $finalData = [];
        foreach ($bookings as $booking) {
            $invoiceId = $booking['invoice_id'];
            $customerId = $booking['customer_id'];

            $invoice = $invoicesById[$invoiceId] ?? null;
            $invoiceItems = $itemsByInvoiceId[$invoiceId] ?? [];
            $customer = $customersById[$customerId] ?? null;
            $decoratedBooking = $booking;

            $decoratedBooking['invoice_item']     = $invoiceItems ?? [];
            $decoratedBooking['customer_details'] = $customer ?? (object)[];
            $decoratedBooking['invoice']          = $invoice ?? (object)[];

            $finalData[] = $decoratedBooking;
        }

        return $this->response->setJSON(['status' => 'success', 'data' => $finalData]);
    }
}
