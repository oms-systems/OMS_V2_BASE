<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing List</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png" sizes="16x16">
    <!-- remix icon font css  -->
    <link rel="stylesheet" href="<?= base_url("assets/css/remixicon.css") ?>">
    <!-- BootStrap css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/bootstrap.min.css") ?>">
    <!-- Apex Chart css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/apexcharts.css") ?>">
    <!-- Data Table css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/dataTables.min.css") ?>">
    <!-- Text Editor css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/editor-katex.min.css") ?>">
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/editor.atom-one-dark.min.css") ?>">
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/editor.quill.snow.css") ?>">
    <!-- Date picker css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/flatpickr.min.css") ?>">
    <!-- Calendar css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/full-calendar.css") ?>">
    <!-- Vector Map css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/jquery-jvectormap-2.0.5.css") ?>">
    <!-- Popup css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/magnific-popup.css") ?>">
    <!-- Slick Slider css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/slick.css") ?>">
    <!-- prism css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/prism.css") ?>">
    <!-- file upload css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/lib/file-upload.css") ?>">

    <link rel="stylesheet" href="<?= base_url("assets/css/lib/audioplayer.css") ?>">
    <!-- main css -->
    <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/utc.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/timezone.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/customParseFormat.js"></script>

    <style>
        :root {
            --hour-height: 60px;
            --column-width: 150px;
        }

        #calendar-wrapper {
            flex: 1;
            overflow: auto;
            position: relative;
        }

        #calendar-container {
            display: flex;
            flex-direction: column;
            font-family: var(--bs-body-font-family);
            border: 1px solid var(--bs-border-color);
            border-radius: var(--bs-card-border-radius);
        }

        #calendar-header {
            display: flex;
            background-color: var(--bs-gray-50);
            border-bottom: 1px solid var(--bs-border-color);
            position: sticky;
            top: 0;
            z-index: 10;
        }

        #calendar-header>div {
            padding: 15px;
            font-weight: 500;
            text-align: center;
            border-right: 1px solid var(--bs-border-color);
            width: var(--column-width);
            flex: none;
        }

        #calendar-header>div:first-child {
            flex: 0 0 80px;
            border-right: none;
        }

        #calendar-body {
            display: flex;
        }

        #time-column {
            flex: 0 0 80px;
            background-color: #fff;
            position: sticky;
            left: 0;
            z-index: 99;
        }

        .time-slot {
            height: calc(var(--hour-height) / 2);
            border-bottom: 1px solid var(--bs-border-color);
            padding: 2px 10px 2px 5px;
            text-align: right;
            font-size: 11px;
            color: var(--bs-secondary-color);
        }

        #events-grid-container {
            flex: 1;
            display: flex;
            position: relative;
        }

        .event-column {
            position: relative;
            border-right: 1px solid var(--bs-border-color);
            background-image: linear-gradient(to bottom, transparent calc(calc(var(--hour-height) / 2) - 1px), var(--bs-border-color) calc(calc(var(--hour-height) / 2) - 1px));
            background-size: 100% calc(var(--hour-height) / 2);
            width: var(--column-width);
            flex: none;
            min-width: var(--column-width);
        }

        .event-column:last-child {
            border-right: none;
        }

        .event {
            position: absolute;
            left: 5px;
            right: 5px;
            background-color: var(--bs-primary);
            color: white;
            padding: 5px 8px;
            border-radius: var(--bs-border-radius);
            font-size: 13px;
            cursor: pointer;
            overflow: hidden;
            z-index: 5;
            transition: transform 0.1s, box-shadow 0.1s;
            border: 1px solid rgba(0, 0, 0, 0.1);
        }

        .event:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
            z-index: 20;
        }

        .event .invoice-info {
            font-weight: 500;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .event .time-info {
            font-size: 11px;
            opacity: 0.9;
        }

        .event .delete-btn {
            position: absolute;
            top: 2px;
            right: 2px;
            background: rgba(255, 255, 255, 0.7);
            border: none;
            color: var(--bs-dark);
            border-radius: 50%;
            width: 20px;
            height: 20px;
            cursor: pointer;
            display: none;
            font-size: 14px;
            line-height: 20px;
            text-align: center;
        }

        .event:hover .delete-btn {
            display: hide;
        }

        #time-column,
        .event-column {
            padding-bottom: 100px;
        }
    </style>

</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Installation Calendar</h6>


                <div class="d-flex gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="current_date()">
                            <iconify-icon icon="hugeicons:calendar-01" width="24" height="24"></iconify-icon> Today View
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('previous')">
                            <iconify-icon icon="hugeicons:arrow-left-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <input id="packing_list_date" name="packing_list_date" class="form-control radius-8" type="date">
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('next')">
                            <iconify-icon icon="hugeicons:arrow-right-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>

                    <!-- <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-success-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="open_new_booking_modal()">
                            <iconify-icon icon="hugeicons:calendar-add-02" width="24" height="24"></iconify-icon> Add Booking
                        </button>
                    </div> -->

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-lilac-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="zoom_in_timeline()">
                            <iconify-icon icon="hugeicons:zoom-in-area" width="24" height="24"></iconify-icon> Zoom
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-lilac-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="zoom_out_timeline()">
                            <iconify-icon icon="hugeicons:zoom-out-area" width="24" height="24"></iconify-icon> Zoom
                        </button>
                    </div>

                    <!-- filter team option need to add later (dropped becoz of tom select issue) -->
                    <!-- <div class="d-flex flex-wrap align-items-center gap-3">
                        <label for="team-filter-select" class="form-label mb-2 fw-semibold">Filter Teams:</label>
                        <select id="team-filter-select" name="states[]" multiple placeholder="Select teams to display...">
                        </select>
                    </div> -->

                </div>
            </div>
            <div class="card">
                <div class="row gy-4">
                    <div class="card-body p-0">

                        <div id="calendar-wrapper">
                            <div id="calendar-container">
                                <div id="calendar-header">

                                </div>
                                <div id="calendar-body">
                                    <div id="time-column">

                                    </div>
                                    <div id="events-grid-container">

                                        <div class="text-center p-4 text-muted" id="loading-spinner">
                                            <div class="spinner-border" role="status">
                                                <span class="visually-hidden">Loading...</span>
                                            </div>
                                            <div>Loading Calendar...</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal for Task Entry -->
    <div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="taskModalLabel">Create / Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="taskForm">
                        <input type="hidden" id="task_id">
                        <div class="mb-3">
                            <label for="team_id" class="form-label">Team:</label>
                            <select id="team_id" class="form-select" required>

                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="invoice_date" class="form-label">Invoice Info:</label>
                            <input type="text" id="invoice_date" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">Start Time:</label>
                                <input type="time" id="start_time" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label">End Time:</label>
                                <input type="time" id="end_time" class="form-control" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="taskForm" class="btn btn-primary">Save Task</button>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="openInvoiceModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog modal-dialog-centered modal-dialog-scrollable">
            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body" style="min-height: 100vh">
                    <iframe id="modalIframe" width="100%" height="1000" frameborder="0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Create Booking -->
    <div class="modal fade" id="create_calendar_booking_modal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
            <div class="modal-content radius-16 bg-base">
                <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Create Booking</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-24">
                    <form id="create_booking_modal" autocomplete="off" method="post" action="invoice/create_invoice">

                        <div class="row">

                            <div class="col-4 mb-20">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice No</label>
                                <input id="create_booking_date" name="booking_slot_date" type="date" class="form-control radius-8" placeholder="Choose the Booking Date">
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Customer</label>
                                <div class="position-relative">
                                    <input id="customer_select_name" name="customer_select_name" class="form-control" hidden required />
                                    <input id="customer_select_id" name="customer_select_id" class="form-control" hidden required />
                                    <select id="customer_select" class="ts-height-adjust radius-8" placeholder="Select a customer" style="width: 100%;"></select>
                                </div>
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Ph Number</label>
                                <div class="position-relative">
                                    <input id="customer_ph_number" name="customer_ph_number" class="form-control" placeholder="Enter Customer Ph num" />
                                </div>
                            </div>


                            <div class="col-md-4 mb-20">
                                <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                <div class="position-relative">
                                    <input id="customer_email" name="customer_email" class="form-control" placeholder="Enter Customer Email" />
                                </div>
                            </div>


                            <div class="col-md-8 mb-20">
                                <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                <div class="position-relative">
                                    <input id="customer_address" class="form-control" name="customer_address" placeholder="Enter Customer Address" />
                                </div>
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Expected Delivery Date</label>
                                <div class="position-relative">
                                    <input id="expected_delivery_date" class="form-control" name="expected_delivery_date" placeholder="Select Date" type="date" />
                                </div>
                            </div>

                            <div class="col-md-6 mb-20">
                                <label for="invoice_company" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Company</label>
                                <div class="position-relative">
                                    <select id="invoice_company" class="ts-height-adjust radius-8" placeholder="Select a Company" style="width: 100%;"></select>
                                </div>
                            </div>

                            <div class="col-md-6 mb-20">
                                <label for="company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Address</label>
                                <div class="position-relative">
                                    <input id="company_code" name="company_code" class="form-control" hidden required />
                                    <input id="company_logo" name="company_logo" class="form-control" hidden required />
                                    <input id="company_id" name="company_id" class="form-control" hidden required />
                                    <input id="company_name" name="company_name" class="form-control" hidden required />
                                    <input id="company_ph_number" name="company_ph_number" class="form-control" hidden required />

                                    <input id="company_address" name="company_address" class="form-control" placeholder="Enter Company Address" />
                                </div>
                            </div>

                            <div class="col-6 mb-20">
                                <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                <textarea id="customer_remark" name="customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
                            </div>


                            <div class="col-6 mb-20">
                                <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Remark</label>
                                <textarea id="invoice_remark" name="invoice_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Invoice Remark"></textarea>
                            </div>


                            <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                    Cancel
                                </button>
                                <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                    Save
                                </button>
                            </div>

                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <!-- jQuery library js -->
    <script src="<?= base_url('assets/js/lib/jquery-3.7.1.min.js') ?>"></script>
    <!-- Bootstrap js -->
    <script src="<?= base_url('assets/js/lib/bootstrap.bundle.min.js') ?>"></script>
    <!-- Apex Chart js -->
    <script src="<?= base_url('assets/js/lib/apexcharts.min.js') ?>"></script>
    <!-- Data Table js -->
    <script src="<?= base_url('assets/js/lib/dataTables.min.js') ?>"></script>
    <!-- Iconify Font js -->
    <script src="<?= base_url('assets/js/lib/iconify-icon.min.js') ?>"></script>
    <!-- jQuery UI js -->
    <script src="<?= base_url('assets/js/lib/jquery-ui.min.js') ?>"></script>
    <!-- Vector Map js -->
    <script src="<?= base_url('assets/js/lib/jquery-jvectormap-2.0.5.min.js') ?>"></script>
    <script src="<?= base_url('assets/js/lib/jquery-jvectormap-world-mill-en.js') ?>"></script>
    <!-- Popup js -->
    <script src="<?= base_url('assets/js/lib/magnifc-popup.min.js') ?>"></script>
    <!-- Slick Slider js -->
    <script src="<?= base_url('assets/js/lib/slick.min.js') ?>"></script>

    <script src="<?= base_url('assets/js/full-calendar.js') ?>"></script>
    <!-- prism js -->
    <script src="<?= base_url('assets/js/lib/prism.js') ?>"></script>
    <!-- file upload js -->
    <script src="<?= base_url('assets/js/lib/file-upload.js') ?>"></script>
    <!-- audioplayer -->
    <script src="<?= base_url('assets/js/lib/audioplayer.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <!-- main js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    dayjs.extend(window.dayjs_plugin_utc);
    dayjs.extend(window.dayjs_plugin_timezone);
    dayjs.extend(window.dayjs_plugin_relativeTime);
    dayjs.extend(window.dayjs_plugin_customParseFormat);


    const zoomLevels = [{
            name: 'zoom-out',
            width: 100
        },
        {
            name: 'default',
            width: 150
        },
        {
            name: 'zoom-in-1',
            width: 180
        },
        {
            name: 'zoom-in-2',
            width: 250
        },
        {
            name: 'zoom-in-3',
            width: 350
        },
    ];
    let currentZoomIndex = 1
    let tomSelectInstance;
    $(document).ready(function() {
        const HOUR_HEIGHT = 60;
        const START_HOUR = 8;
        const END_HOUR = 22;
        const SLOTS_PER_HOUR = 2;
        let allTeams = [];

        applyZoom();


        const colors = {
            "lunch-time": "#ffc107",
            "installation": "#28a745",
            "measurement": "#17a2b8",
            "reserve_block": "#6c757d",
            "touch-up": "#007bff",
            "reschedule": "#dc3545"
        };



        function parseTimeToMinutes(timeStr) {
            const formats = ['h:mm A', 'H:mm A', 'h:mm a', 'H:mm a'];
            for (const format of formats) {
                const parsedTime = dayjs(timeStr, format, true);
                if (parsedTime.isValid()) {
                    return parsedTime.diff(dayjs().startOf('day'), 'minute');
                }
            }
            console.error("Could not parse time string:", timeStr);
            return NaN;
        }

        function calculateEventPosition(startTimeStr, endTimeStr) {


            const startMinutes = parseTimeToMinutes(startTimeStr);
            const endMinutes = parseTimeToMinutes(endTimeStr);

            if (isNaN(startMinutes) || isNaN(endMinutes)) {
                console.error("Invalid time resulted in NaN calculation:", startTimeStr, endTimeStr);
                return {
                    top: 0,
                    height: 0
                };
            }

            const pixelsPerMinute = HOUR_HEIGHT / 60;
            const viewStartMinutes = START_HOUR * 60;
            const viewEndMinutes = END_HOUR * 60;

            const effectiveStartMinutes = Math.max(startMinutes, viewStartMinutes);
            const effectiveEndMinutes = Math.min(endMinutes, viewEndMinutes);

            const top = (effectiveStartMinutes - viewStartMinutes) * pixelsPerMinute;
            const height = (effectiveEndMinutes - effectiveStartMinutes) * pixelsPerMinute;

            return {
                top: Math.max(0, top),
                height: Math.max(0, height)
            };
        }



        function loadCalendarData() {
            $('#loading-spinner').show();
            $.ajax({
                url: '/calendar/get_current_data',
                type: 'POST',
                data: {
                    date: $('#packing_list_date').val()
                }, // Send the selected date to the server
                dataType: 'json',
                success: function(response) {
                    const data = response.data || response;
                    allTeams = data;

                    console.log('🦕 -> 🔥', response);

                    renderCalendar(data);
                    $('#loading-spinner').hide();
                },
                error: function(xhr, status, error) {
                    console.error("Error fetching data:", error);
                    $('#events-grid-container').html('<p class="text-center text-danger p-4">Could not load calendar data.</p>');
                    $('#loading-spinner').hide();
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Could not load calendar data!'
                    });
                }
            });
        }

        function renderCalendar(data) {

            $('#calendar-header, #time-column, #events-grid-container').empty();
            const $header = $('#calendar-header');
            const $eventsGrid = $('#events-grid-container');

            $header.append('<div>Time</div>');
            data.forEach(team => {
                $header.append(`<div title="${team.team_name}">${team.team_name}</div>`);
                $eventsGrid.append(`<div class="event-column" data-team-id="${team.team_id}"></div>`);
            });

            const $timeColumn = $('#time-column');
            for (let i = START_HOUR * SLOTS_PER_HOUR; i <= END_HOUR * SLOTS_PER_HOUR; i++) {
                const hour = Math.floor(i / SLOTS_PER_HOUR);
                const minute = (i % SLOTS_PER_HOUR) * 30;
                const displayHour = hour > 12 ? hour - 12 : hour;
                const suffix = hour >= 12 ? 'PM' : 'AM';
                $timeColumn.append(`<div class="time-slot">${displayHour}:${minute === 0 ? '00' : minute} ${suffix}</div>`);
            }

            data.forEach(team => {
                const $column = $(`.event-column[data-team-id="${team.team_id}"]`);
                if (!team.calendar_data || team.calendar_data.length === 0) return;

                team.calendar_data.forEach(task => {
                    const adjustedTask = {
                        ...task
                    };
                    if (task.start_time === "1:00 AM" && task.end_time === "2:00 PM") {
                        adjustedTask.start_time = "1:00 PM";
                    }

                    const position = calculateEventPosition(adjustedTask.start_time, adjustedTask.end_time);
                    if (position.height > 0) {

                        console.log(task, "task ->")

                        const $event = $(` 
                            <div onclick="open_invoice_redirect(${task.invoice_id})" class="event" data-task-id="${task.team_id}-${task.start_time.replace(/[\s:]/g, '')}" style="background:${colors[task.calendar_type]}">
                            <div class="invoice-info">${task.invoice_date}</div>
                                <div class="time-info">${task.start_time} - ${task.end_time}</div>
                                <button class="delete-btn" title="Delete">&times;</button>
                            </div>
                        `);
                        $event.css('top', position.top + 'px');
                        $event.css('height', position.height + 'px');
                        $column.append($event);
                    }
                });
            });
        }


        $('#packing_list_date').on('change', loadCalendarData);

        function current_date() {
            const tomorrow = dayjs().add(1, 'day').format('YYYY-MM-DD');
            $('#packing_list_date').val(tomorrow).trigger('change');
        }



        function open_new_booking_modal() {
            $('#create_calendar_booking_modal').modal('show');
        }


        current_date();

    });



    function open_invoice_redirect(invoice_id) {
        // window.open(`/view_invoice/${invoice_id}`, '_blank');
        $('#modalIframe').attr('src', `/view_invoice/${invoice_id}`);
        $('#openInvoiceModal').modal('show');
    }

    function previous_day(type) {
        const currentDateStr = $('#packing_list_date').val();
        if (!currentDateStr) return;
        const date = dayjs(currentDateStr).add(type === 'next' ? 1 : -1, 'day').format('YYYY-MM-DD');
        $('#packing_list_date').val(date).trigger('change');
    }

    function zoom_in_timeline() {
        console.log('🚀');

        if (currentZoomIndex < zoomLevels.length - 1) {
            currentZoomIndex++;
            applyZoom();
        } else {
            // Optional: Alert user that they are at max zoom
            Swal.fire({
                icon: 'info',
                text: 'You are at the maximum zoom level.'
            });
        }
    }

    function applyZoom() {
        const currentLevel = zoomLevels[currentZoomIndex];
        $('#calendar-container').css('--column-width', currentLevel.width + 'px');
        console.log(`Zoom Level: ${currentLevel.name} (${currentLevel.width}px)`);
    }


    function zoom_out_timeline() {
        if (currentZoomIndex > 0) {
            currentZoomIndex--;
            applyZoom();
        } else {

            Swal.fire({
                icon: 'info',
                text: 'You are at the minimum zoom level.'
            });
        }
    }
</script>


<?= $this->endSection() ?>