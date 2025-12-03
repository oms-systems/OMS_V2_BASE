<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave List</title>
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

</head>

<body>
    <div>
        <?= view('header') ?>
        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Employee Leave List</h6>
            </div>

            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="employee_details_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">Employee Name</th>
                                    <th scope="col text-center">Applied date</th>
                                    <th scope="col text-center">Leave Start date</th>
                                    <th scope="col text-center">Leave End date</th>
                                    <th scope="col text-center">Total days</th>
                                    <th scope="col text-center">Type</th>
                                    <th scope="col text-center">Status</th>
                                    <th scope="col text-center">Employee remark</th>
                                    <th scope="col text-center">Your remark</th>
                                    <th scope="col text-center">Action</th>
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
        get_employee_leave()
    });

    function get_employee_leave() {

        employee_details_table = $('#employee_details_table').DataTable({
            "ajax": `leave_info/get_all_history`,
            "responsive": true,
            "pageLength": 6,
            "searching": false,
            "lengthChange": false,
            "paging": false,
            "ordering": false,
            "info": false,
            "columnDefs": [{
                "targets": 0,
                "width": '120px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['employee_name']}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `<div>${full['leave_applied_date']}</div>`;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['leave_start_date']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['leave_end_date']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['total_days']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['leave_type']}</div>
                        `;

                }
            }, {
                "targets": 6,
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
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['employee_remarks'] ? full['employee_remarks'] : '-'}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    return `
                        <div class="fs-6 text-center">${full['remarks'] ? full['remarks'] : '-'}</div>
                        `;
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['status'] == 'pending') {

                        return `
                       <td class="text-center" id="action_bar"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                <button onclick="approve_leave(${full['id']})" type="button" class="remove-item-btn bg-success-focus bg-hover-success-200 text-success-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                  <iconify-icon icon="hugeicons:checkmark-circle-01" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>

                                <button onclick="disapprove_leave(${full['id']})" type="button" class="remove-item-btn bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                  <iconify-icon icon="hugeicons:cancel-circle" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>
                            </div>
                          </td>
                        `;

                    } else {
                        return `
                        <div class="fs-6 text-center">Action Already Taken</div>
                        `;
                    }
                }
            }]
        });
    }


    function approve_leave($id) {

        Swal.fire({
            title: "Do you approve this leave",
            icon: "warning",
            title: "Do you approve this leave",
            input: "textarea",
            inputPlaceholder: "Enter Your Private Remark",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Approve leave",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            },

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: 'leave_info/approve_leave',
                    type: 'POST',
                    data: {
                        'db_id': $id,
                        'remark': result.value
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#employee_details_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Leave Approved!",
                                icon: "success",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'
                                }
                            });

                        } else {
                            Swal.fire({
                                title: "Failed to Approve contact support",
                                text: "contact support.",
                                icon: "error",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'

                                }
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: "Failed to Approve contact support",
                            text: "contact support.",
                            icon: "error",
                            customClass: {
                                title: 'swal2-custom-title',
                                confirmButton: 'swal2-custom-confirm',
                                cancelButton: 'swal2-custom-cancel-confirm',
                                popup: 'swal2-custom-popup'

                            }
                        });
                    }
                });
            }
        });

    }


      function disapprove_leave($id) {

        Swal.fire({
            title: "Do you disapprove this leave",
            icon: "warning",
            title: "Do you disapprove this leave",
            input: "textarea",
            inputPlaceholder: "Enter Your Private Remark",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Disapprove leave",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            },

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: 'leave_info/disapprove_leave',
                    type: 'POST',
                    data: {
                        'db_id': $id,
                        'remark': result.value
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#employee_details_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Leave DisApproved!",
                                icon: "success",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'
                                }
                            });

                        } else {
                            Swal.fire({
                                title: "Failed to DisApproved contact support",
                                text: "contact support.",
                                icon: "error",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'

                                }
                            });
                        }
                    },
                    error: function() {
                        Swal.fire({
                            title: "Failed to DisApproved contact support",
                            text: "contact support.",
                            icon: "error",
                            customClass: {
                                title: 'swal2-custom-title',
                                confirmButton: 'swal2-custom-confirm',
                                cancelButton: 'swal2-custom-cancel-confirm',
                                popup: 'swal2-custom-popup'

                            }
                        });
                    }
                });
            }
        });

    }
</script>
<?= $this->endSection() ?>