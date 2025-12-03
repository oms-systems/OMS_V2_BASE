<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance Info</title>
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
                <h6 class="fw-semibold mb-0">Attendance List</h6>
            </div>

            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <input id="attendance_date" name="attendance_date" class="form-control radius-8" type="date">
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-danger-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="current_date()">
                            <iconify-icon icon="hugeicons:undo-02" width="24" height="24"></iconify-icon>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('previous')">
                            <iconify-icon icon="hugeicons:arrow-left-01" width="24" height="24"></iconify-icon> Previous Day
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('next')">
                            Next Day <iconify-icon icon="hugeicons:arrow-right-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="attendance_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">👇</th>
                                    <th scope="col">Employee Name</th>
                                    <th scope="col">Attendance Date</th>
                                    <th scope="col">Check In Time</th>
                                    <th scope="col">Check Out Time</th>
                                    <th scope="col">Device</th>
                                    <th scope="col">Ip Address</th>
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
        current_date();
        fetch_attendance_info();
    });

    function current_date() {
        const today = new Date();        
        today.setDate(today.getDate());
        const tomorrow = today.toISOString().split('T')[0];
        $('#attendance_date').val(tomorrow);
    }


    function previous_day(type) {

        if (type == 'previous') {
            const currentDate = $('#attendance_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = -1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#attendance_date').val(formattedDate).trigger('change');

        } else {

            const currentDate = $('#attendance_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = +1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#attendance_date').val(formattedDate).trigger('change');
        }

    }

    $('#attendance_date').on('change', function() {
        if ($.fn.DataTable.isDataTable('#attendance_data_table')) {
            $('#attendance_data_table').DataTable().clear().destroy();
        }
        fetch_attendance_info();

    })


    function fetch_attendance_info() {

        attendance_notes_table = $('#attendance_data_table').DataTable({
            ajax: {
                url: 'attendance_info/get_attendance',
                type: 'POST',
                data: function(d) {
                    d.date = $('#attendance_date').val();
                }
            },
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
                    return `<div>${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['employee_name']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['attendance_date']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['check_in_date_time']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['check_out_date_time']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['device']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['ip_address']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <td>
                        <a onclick="show_payment_img('${full['id']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                        <iconify-icon icon="mynaui:image"></iconify-icon>
                        </a>
                        </td>
                        `;
                }
            }]
        });
    }
</script>
<?= $this->endSection() ?>