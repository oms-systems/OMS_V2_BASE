<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery List</title>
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
                <h6 class="fw-semibold mb-0">Delivery List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <!-- <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="show_all_list()">
                            <iconify-icon icon="hugeicons:package-process" width="24" height="24"></iconify-icon> Show All List
                        </button>
                    </div> -->

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <input id="delivery_list_date" name="delivery_list_date" class="form-control radius-8" type="date">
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
                        <table class="table bordered-table mb-0" id="delivery_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">Invoice No</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Exp Delivery Date</th>
                                    <th scope="col">Delivery Status</th>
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
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/utc.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/timezone.js"></script>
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
        getDeliveryListItem();
        dayjs.extend(dayjs_plugin_relativeTime);
        dayjs.extend(window.dayjs_plugin_utc);
        dayjs.extend(window.dayjs_plugin_timezone);
    });


    function current_date() {
        const today = new Date();
        today.setDate(today.getDate() + 1);
        const tomorrow = today.toISOString().split('T')[0];
        $('#delivery_list_date').val(tomorrow);
    }

    function previous_day(type) {

        if (type == 'previous') {
            const currentDate = $('#delivery_list_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = -1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#delivery_list_date').val(formattedDate).trigger('change');

        } else {

            const currentDate = $('#delivery_list_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = +1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#delivery_list_date').val(formattedDate).trigger('change');
        }

    }

    $('#delivery_list_date').on('change', function() {
        if ($.fn.DataTable.isDataTable('#delivery_data_table')) {
            $('#delivery_data_table').DataTable().clear().destroy();
        }
        getDeliveryListItem();

    })


    function getDeliveryListItem() {
        delivery_data_table = $('#delivery_data_table').DataTable({
            "ajax": {
                url: '/delivery_list/get_all_items',
                type: 'POST',
                data: function(d) {
                    d.date = $('#delivery_list_date').val();
                }
            },
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '150px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['invoice_no']}</div>`;
                }
            }, {
                "targets": 1,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['customer_name']}</div>
                    <span class="fs-6 text-start">${full['customer_unit_number']} - ${full['customer_address']}, ${full['customer_postal_code']}</span>
                        `;

                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-start">${full['product_name']}</div>
                        <span class="fs-6 text-start text-secondary">${full['product_sku']}</span>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['qty']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['category']}</div>
                        `;
                }
            }, {
                "targets": 5,
                // "sorting": false,
                "render": function(url, type, full, meta) {
                    const delivery_date = dayjs(full['expected_delivery_date']);
                    const today = dayjs();

                    return `
                    <div class="fs-6 text-center">${full['expected_delivery_date']}</div>
                        <div class="fs-6 text-center">${delivery_date.from(today)}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['item_status'] == 'packed' && full['delivered_status'] == 0) {

                        return `
                        <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">PACKED</span>
                        `;

                    } else if (full['item_status'] == 'packed' && full['delivered_status'] == 1) {

                        return `
                        <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">DELIVERED</span>
                        `;
                    } else if (full['item_status'] == 'cancelled') {

                        return `
                        <span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">CANCELLED</span>
                        `;
                    } else {
                        return `
                        <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm text-uppercase">${full['item_status']}</span>
                        `;
                    }

                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['item_status'] == 'un_packed') {
                        return `<span class="text-center text-warning fw-bold">Contact Store Manger Urgent</span>`
                    } else if (full['delivered_status'] == 1) {
                        return `<span class="text-center text-success fw-bold">DELIVERED</span>`
                    } else if (full['item_status'] == 'cancelled') {
                        return `<span class="text-center text-danger fw-bold">CANCELLED BY STORE</span>`
                    } else if (full['item_status'] == 'returned') {
                        return `<span class="text-center text-warning">Returned at ${dayjs.utc(full['returned_date']).tz("Asia/Singapore").format("ddd, MMM D, YY h:mm A")} by ${full['returned_by_name']}</span>`
                    } else {
                        return `<td>
                     <a onclick="delivery_success(${full['id']},'${full['qty']}','${full['product_name']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-delivered" width="24" height="24"></iconify-icon>
                     </a>

                     <a onclick="undelivered_item(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-remove" width="24" height="24"></iconify-icon>
                     </a>

                   </td>
                        `;
                    }
                }
            }]
        });
    }

    function delivery_success($id, $qty, $product_name) {

        Swal.fire({
            title: `Do you Delivery the ${$qty} Quantity of ${$product_name}`,
            text: "Please double check the Invoice with customer",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delivered!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: '/delivery_list/delivery_success',
                    type: 'POST',
                    data: {
                        'id': $id
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#delivery_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Successfully Delivered",
                                text: "Item has been marked as Delivered.",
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
                                title: "Failed to Delivered",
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
                        console.log(`Error in the delivery_success function`)
                    }
                });


            }
        });
    }


    function undelivered_item($id) {

        Swal.fire({
            title: `Please State Reason for Not Delivering`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Submit",
            html: `

            <div class="col-lg-12 text-start mt-20">
            <label class="form-label">Choose Reason</label>
            <select id="select-reason" placeholder="Select a Reason..." autocomplete="off" class="form-select text-start" required>
			<option value="customer_issue">Customer Issue</option>
			<option value="damaged_item">Damaged Item</option>
            <option value="wrong_item">Wrong Item</option>
			<option value="other">Other</option>
            </select>
            </div>
            
            <div class="col-lg-12 text-start mt-20">
            <label class="form-label">Remarks</label>
            <textarea name="remark_unpacked" id="remark_unpacked" class="form-control" rows="4" cols="50" placeholder="Enter a reason..."></textarea>
            </div>
  
            `,

            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: '/delivery_list/delivery_failed',
                    type: 'POST',
                    data: {
                        'id': $id,
                        'reason': $('#select-reason').val(),
                        'remark': $('#remark_unpacked').val(),
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {
                            $('#delivery_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Returned Item Successfully",
                                text: "Item has been marked as Returned.",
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
                                title: "Failed to Return",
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
                        console.log(`Error in the undelivered_item function`)
                    }
                });


            }
        })
    }
</script>
<?= $this->endSection() ?>