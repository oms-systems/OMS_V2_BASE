<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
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
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/utc.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/timezone.js"></script>

</head>

<body>
    <div>
        <?= view('header') ?>


        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">PO Waiting List</h6>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="purchase_order_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">ID</th>
                                    <th scope="col">Invoice</th>
                                    <th scope="col">Order Date</th>
                                    <th scope="col">Delivery Date</th>
                                    <th scope="col">Vendor</th>
                                    <th scope="col">Ship to</th>
                                    <th scope="col">Bill to</th>
                                    <th scope="col">Prepare by</th>
                                    <th scope="col">Approved by</th>
                                    <th scope="col">Approved Date</th>
                                    <th scope="col">Invoice Remark</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Total (SGD)</th>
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
        dayjs.extend(window.dayjs_plugin_utc);
        dayjs.extend(window.dayjs_plugin_timezone);
        get_purchase_order_items();
    });



    function get_purchase_order_items() {
        purchase_order_data_table = $('#purchase_order_data_table').DataTable({
            "ajax": "purchase_order/get_all_po_order",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                // "width": '120px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['purchase_order_no']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['purchase_order_date']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['purchase_delivery_date']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['vendor_name']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['ship_to_name']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['bill_to_name']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['sales_name']}</div>
                        `;
                }
            }, {
                // check
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['approved_by_name'] ? full['approved_by_name'] : '-'}</div>
                        `;
                }
            }, {
                // check
                "targets": 9,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['approved_date'] ? full['approved_date'] : '-'}</div>
                        `;
                }
            }, {
                "targets": 10,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['purchase_order_remark'] ?? '-'}</div>
                        `;
                }
            }, {
                "targets": 11,

                "render": function(url, type, full, meta) {
                    return `
                       <div class="fs-6 text-center">${
        full['purchase_order_status'] === 'Approved' 
            ? '<span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">Approved</span>' 
    
        : full['purchase_order_status'] === 'Canceled' 
            ? `<span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">${full['purchase_order_status']}</span>` 
    
        : full['purchase_order_status'] === 'Received'
            ? `<span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">${full['purchase_order_status']}</span>`
    
        : `<span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">${full['purchase_order_status']}</span>`
                        }
                    </div>
                        `;
                }
            }, {
                "targets": 12,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${Number(full['total_shipping_amount'] || 0) + Number(full['sub_total_amount'] || 0) - Number(full['total_discount'] || 0)}</div>
                        `;
                }
            }, {
                "targets": 13,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['purchase_order_status'] == 'Approved') {
                        return `<span class="text-center text-success">Approved at ${dayjs.utc(full['approved_date']).tz("Asia/Singapore").format("ddd, MMM D, YY h:mm A")} by ${full['approved_by_name']}</span>`;
                    } else {
                        return `
                        <td>
                <a onclick="approve_po_order(${full['id']})" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="hugeicons:checkmark-circle-02"></iconify-icon>
                </a>
                <a onclick="cancel_po_order(${full['id']})" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="hugeicons:cancel-circle"></iconify-icon>
                </a>
                <a href="purchase_order/view_po_order/${full['id']}" target="_blank" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="hugeicons:link-square-02"></iconify-icon>
                </a> `;
                    }
                }
            }]
        });

        $('#invoice_search_field').on('keyup', function() {
            invoice_data_table.search(this.value).draw();
        });
    }

    function approve_po_order($id) {

        Swal.fire({
            title: `Do you Approve this Purchase Order`,
            text: "Please double check the PO Items",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, checked!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'purchase_order/approve_po_order',
                    type: 'POST',
                    data: {
                        'id': $id
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {
                            $('#purchase_order_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "PO Approved Successfully",
                                text: "Purchase Order has been approved",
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
                                title: "Failed to Approve PO",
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
                        console.log(`Error in the packed_success function`)
                    }
                });


            }
        });
    }

    function cancel_po_order($id) {

        Swal.fire({
            title: `Are you sure want to cancel the Purchase Order`,
            text: "Please double check",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, cancel!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'purchase_order/cancel_po_order',
                    type: 'POST',
                    data: {
                        'id': $id
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {
                            $('#purchase_order_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "PO Cancelled Successfully",
                                text: "Purchase Order has been Cancelled",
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
                                title: "Failed to Cancelled PO",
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
                        console.log(`Error in the packed_success function`)
                    }
                });


            }
        });
    }
</script>

<?= $this->endSection() ?>