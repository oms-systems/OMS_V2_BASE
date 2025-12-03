<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CalendarBookingModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\InvoiceModel;

class InstallationController extends BaseController
{
    public function index()
    {
        return view('inst_calendar/view');
    }


    public function  getInvoiceBooking($id = null)
    {
        $calendarBooking = new CalendarBookingModel();

        $getBooking = $calendarBooking->where('invoice_id', $id)->findAll();
        return $this->response->setJSON(['status' => 'success', 'data' => $getBooking]);
    }

    public function createSlotBooking()
    {

        $invoiceModal = new InvoiceModel();

        $slotTeamId = $this->request->getPost('slotTeamId');
        $slotDate = $this->request->getPost('slotDate');
        $startTime = $this->request->getPost('slotStartTime');
        $endTime = $this->request->getPost('slotEndTime');
        $invoiceNo = $this->request->getPost('slotInvoice');
        $duration = $this->request->getPost('bookingDuration');
        $teamName = $this->request->getPost('slotTeamName');
        $bookingType = $this->request->getPost('bookingType');
        $teamMem = $this->request->getPost('teamMem');
        $teamMemId = $this->request->getPost('teamMemId');


        $invoice = $invoiceModal->where('id', $invoiceNo)->first();

        if ($invoice) {
            $id = $invoice['id'];
            $customer_id = $invoice['customer_id'];
            $sales_id = $invoice['sales_id'];
            $sales_name = $invoice['sales_name'];
            $invoice_no = $invoice['invoice_no'];
        }


        $data = [
            'team_id' => $slotTeamId,
            'team_name' => $teamName,
            'is_removed' => 0,
            'calendar_type' => $bookingType,
            'calendar_date' => $slotDate,
            'team_members' => $teamMem,
            'team_member_id' => $teamMemId,
            'invoice_id' => $id,
            'invoice_no' => $invoice_no,
            'scheduled_date' => $slotDate,
            'start_time' => $startTime,
            'end_time' => $endTime,
            'customer_id' => $customer_id,
            'created_by' => session()->get('user_name'),
            'created_by_id' => session()->get('user_id'),
            'sales_id' => $sales_id,
            'sales_name' => $sales_name,
            'duration' => $duration,
        ];

        $model = new CalendarBookingModel();
        $insertedId = $model->insert($data);

        $invoiceModal->update($id, [
                'is_calendar_booked' => 1,
                'calendar_id' => $insertedId
            ]);


        if ($insertedId) {

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Slot Booking successfully',
                'id' => $insertedId,
                'invoiceModal' => $invoiceModal
            ]);
        } else {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create Slot',
                'errors' => ''
            ]);
        }
    }

    public function fetchDailyWork()
    {
        $calendar_date = $this->request->getPost('date');

        $model = new CalendarBookingModel();
        $bookings = $model->where('calendar_date', $calendar_date)->where('is_removed', 0)->findAll();


        $groupedData = [];
        foreach ($bookings as $booking) {
            $teamId = $booking['team_id'];


            if (!isset($groupedData[$teamId])) {
                $groupedData[$teamId] = [
                    'team_name'     => $booking['team_name'],
                    'team_id'       => (int)$booking['team_id'],
                    'calendar_date' => $booking['calendar_date'],
                    'calendar_data' => []
                ];
            }


            $startTime = date("g:i A", strtotime($booking['start_time']));
            $endTime   = date("g:i A", strtotime($booking['end_time']));


            $task = [
                'invoice_date'   => "Invoice No: " . $booking['invoice_no'],
                'scheduled_date' => $booking['scheduled_date'],
                'start_time'     => $startTime,
                'end_time'       => $endTime,
                'calendar_type' => $booking['calendar_type'],
                'invoice_id' => $booking['invoice_id'],
            ];

            $groupedData[$teamId]['calendar_data'][] = $task;
        }

        if ($groupedData) {
            return $this->response->setJSON(['status' => 'success', 'data' => array_values($groupedData)]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }


    public function checkDateSlots()
    {

        $json = $this->request->getJSON();

        $startDate = $json->startdate;
        $endDate = $json->enddate;


        $calendarBooking = new CalendarBookingModel();

        $bookings = $calendarBooking
            ->where('calendar_date >=', $startDate)
            ->where('calendar_date <=', $endDate)
            ->findAll();


        if ($bookings) {
            return $this->response->setJSON(['status' => 'success', 'data' => $bookings]);
        } else {
            return $this->response->setJSON(['status' => 'error', 'data' => 'not found']);;
        }
    }



    public function getCurrentDayTeam()
    {

        $json = $this->request->getJSON();

        $date = $json->date;

        $calendarBooking = new CalendarBookingModel();

        $bookings = $calendarBooking
            ->where('calendar_date', $date)
            ->findAll();

        return $this->response->setJSON(['status' => 'success', 'data' => $bookings]);
    }
}
