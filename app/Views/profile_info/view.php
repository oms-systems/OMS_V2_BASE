<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<!-- meta tags and other links -->
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order Portal</title>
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
    <link rel="stylesheet" href="<?= base_url("assets/css/style.css") ?>">
    <!-- main css -->
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/litepicker/dist/css/litepicker.css" />
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/litepicker.js"></script>
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">View Profile</h6>
            </div>

            <div class="row gy-4">
                <div class="col-lg-4">
                    <div class="user-grid-card position-relative border radius-16 overflow-hidden bg-base h-100">
                        <img src="assets/images/user-grid/user-grid-bg1.png" alt="" class="w-100 object-fit-cover">
                        <div class="pb-24 ms-16 mb-24 me-16">
                            <div class="text-center border border-top-0 border-start-0 border-end-0">
                                <img src="assets/images/user-grid/user-grid-img14.png" id="user_image_profile" alt="" class="border br-white border-width-2-px w-200-px h-200-px rounded-circle object-fit-cover">
                            </div>
                            <div class="mt-24">
                                <h6 class="text-xl mb-16">Personal Info</h6>
                                <ul>
                                    <li class="d-flex align-items-center gap-1 mb-12">
                                        <span class="w-30 text-md fw-semibold text-primary-light">Full Name :</span>
                                        <span class="w-70 text-secondary-light fw-medium" id="full_name">:</span>
                                    </li>

                                    <li class="d-flex align-items-center gap-1 mb-12">
                                        <span class="w-30 text-md fw-semibold text-primary-light"> Department :</span>
                                        <span class="w-70 text-secondary-light fw-medium" id="department">:</span>
                                    </li>

                                    <li class="d-flex align-items-center gap-1 mb-12">
                                        <span class="w-30 text-md fw-semibold text-primary-light"> Designation :</span>
                                        <span class="w-70 text-secondary-light fw-medium" id="designation">:</span>
                                    </li>



                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <ul class="nav border-gradient-tab nav-pills mb-20 d-inline-flex" id="pills-tab" role="tablist">
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link d-flex align-items-center px-24 active" id="pills-edit-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-edit-profile" type="button" role="tab" aria-controls="pills-edit-profile" aria-selected="true">
                                        Attendance
                                    </button>
                                </li>
                                <li class="nav-item" role="presentation">
                                    <button class="nav-link d-flex align-items-center px-24" id="pills-change-passwork-tab" data-bs-toggle="pill" data-bs-target="#pills-change-passwork" type="button" role="tab" aria-controls="pills-change-passwork" aria-selected="false" tabindex="-1">
                                        Leave Apply
                                    </button>
                                </li>
                                <!-- <li class="nav-item" role="presentation">
                                    <button class="nav-link d-flex align-items-center px-24" id="pills-notification-tab" data-bs-toggle="pill" data-bs-target="#pills-notification" type="button" role="tab" aria-controls="pills-notification" aria-selected="false" tabindex="-1">
                                        Notification Settings
                                    </button>
                                </li> -->
                            </ul>

                            <div class="tab-content" id="pills-tabContent">
                                <div class="tab-pane fade show active" id="pills-edit-profile" role="tabpanel" aria-labelledby="pills-edit-profile-tab" tabindex="0">
                                    <div class="table-responsive">
                                        <table class="table bordered-table mb-0" id="attendance_data_table">
                                            <thead>
                                                <tr>
                                                    <th scope="col text-center">Attendance Date</th>
                                                    <th scope="col">Type</th>
                                                    <th scope="col">Check In</th>
                                                    <th scope="col">Check Out</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>

                                </div>

                                <div class="tab-pane fade" id="pills-change-passwork" role="tabpanel" aria-labelledby="pills-change-passwork-tab" tabindex="0">

                                    <div class="d-flex flex-wrap align-items-center gap-3 justify-content-end">
                                        <a id="apply_leave_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i><i class="hugeicons:user-warning-03"></i> Apply Leave</a>
                                    </div>

                                    <div class="table-responsive mt-3" style="width: 100%;">
                                        <table class="table bordered-table mb-0" id="leave_data_table" class="table w-100">
                                            <thead>
                                                <tr>
                                                    <th scope="col text-center">Leave Date</th>
                                                    <th scope="col">Type</th>
                                                    <th scope="col">Status</th>
                                                    <th scope="col">Decision by</th>
                                                </tr>
                                            </thead>
                                            <tbody>

                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="leave_ask_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0 justify-content-between">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Apply Leave</h1>
                    </div>
                    <div class="modal-body p-0">
                        <form id="leave_create_form" autocomplete="off">

                            <div class="row py-16 px-24">
                                <div class="col-6 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Leave date</label>
                                    <input id="leave_date_range" type="text" name="leave_date_range" class="form-control radius-8" required>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="pn_invoice_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Reason</label>
                                    <div class="position-relative">
                                        <select id="leave_reason" name="leave_reason" placeholder="Select a Reason..." autocomplete="off" class="form-select text-start" required>
                                            <option value="">Select One ...</option>
                                            <option value="annual_leave">Annual leave</option>
                                            <option value="medical_leave">Medical leave</option>
                                            <option value="compassionate_leave">Compassionate leave</option>
                                            <option value="maternity_paternity_leave">Maternity / Paternity Leave</option>
                                            <option value="marriage_leave">Marriage Leave</option>
                                            <option value="unpaid_leave">Unpaid Leave</option>
                                            <option value="ns_reporting_in_camp_training">NS Reporting / In-camp Training</option>
                                            <option value="childcare_leave">Childcare Leave</option>
                                            <option value="hospitalization_leave">Hospitalization Leave</option>
                                            <option value="birthday_leave">Birthday Leave</option>
                                            <option value="home_leave">Home Leave</option>
                                            <option value="off_in_lieu">Off-in-Lieu</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-12 mb-20">
                                    <label for="leave_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Leave Remark</label>
                                    <div class="position-relative">
                                        <textarea id="leave_remark" name="leave_remark" class="form-control"> </textarea>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Apply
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
    $(document).ready(function() {

        getUserData();
        getEmployeeAttendance();
        getLeaveUser();

        const picker = new Litepicker({
            element: document.getElementById('leave_date_range'),
            singleMode: false,
            format: 'YYYY-MM-DD',
            autoApply: true,
            minDate: dayjs().format('YYYY-MM-DD')
        });
    });

    function getUserData() {
        $.ajax({
            url: '/get_user_info/get_user_details/<?= session()->get('user_id') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    console.log(response.data, 'data 👈');

                    $('#user_image_profile').attr('src', response.data[0].photo);
                    $('#full_name').text(response.data[0].full_name);
                    $('#department').text(response.data[0].department);
                    $('#designation').text(response.data[0].designation);



                } else {
                    console.log("Something went wrong in the getUserData")
                }
            },
            error: function() {

            }
        });
    }



    function getEmployeeAttendance() {
        attendance_data_table = $('#attendance_data_table').DataTable({
            "ajax": 'get_user_info/get_employee_attendance/<?= session()->get('user_id') ?>',
            "responsive": true,
            "pageLength": 10,
            "lengthChange": false,
            "searching": false,
            "paging": false,
            "info": false,
            "sorting": false,
            "columnDefs": [{
                "targets": 0,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div>${full['attendance_date']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['type']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['check_in_date_time']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['check_out_date_time']}</div>
                        `;
                }
            }]
        });
    }

    function getLeaveUser() {
        leave_data_table = $('#leave_data_table').DataTable({
            "ajax": 'get_user_info/get_all_leave/<?= session()->get('employee_id') ?>',
            "responsive": true,
            "pageLength": 10,
            "lengthChange": false,
            "searching": false,
            "paging": false,
            "info": false,
            "autoWidth": false,
            "sorting": false,
            "columnDefs": [{
                "targets": 0,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div>${full['leave_start_date']} - ${full["leave_end_date"]} / (${full["total_days"]} days)</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['leave_type']}</div>
                        `;
                }

            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['status'] == 'approved') {

                        return `<div class="badge rounded-pill text-bg-success">APPROVED</div>`;

                    } else if (full['status'] == 'not_approved') {

                        return `<div class="badge rounded-pill text-bg-danger">NOT APPROVED</div>`;

                    } else {

                        return `<div class="badge rounded-pill text-bg-warning">PENDING</div>`;
                    }

                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['approved_by_name'] ? full['approved_by_name']  : "-"}</div>
                        `;
                }
            }]
        });
    }

    $('#apply_leave_btn').on('click', function() {
        $('#leave_ask_modal').modal('show');
    })

    $('#leave_create_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#leave_create_form').serialize();

        console.log(formData, '👈 formData');

        $.ajax({
            url: `get_user_info/apply_leave`,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Applied for leave',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#leave_ask_modal').modal('hide');
                    $('#leave_data_table').DataTable().ajax.reload();


                } else {

                    Swal.fire({
                        title: 'Something went wrong. Contact Support',
                        icon: 'error',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    })
                }
            },
            error: function() {
                $('#messageBox').removeClass('d-none alert-success').addClass(
                    'alert-danger').text('Unexpected error occurred.');
            }
        });
    })
</script>
<?= $this->endSection() ?>