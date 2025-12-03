<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png" sizes="16x16">
    <!-- remix icon font css  -->
    <link rel="stylesheet" href="assets/css/remixicon.css">
    <!-- BootStrap css -->
    <link rel="stylesheet" href="assets/css/lib/bootstrap.min.css">
    <!-- Apex Chart css -->
    <link rel="stylesheet" href="assets/css/lib/apexcharts.css">
    <!-- Data Table css -->
    <link rel="stylesheet" href="assets/css/lib/dataTables.min.css">
    <!-- Text Editor css -->
    <link rel="stylesheet" href="assets/css/lib/editor-katex.min.css">
    <link rel="stylesheet" href="assets/css/lib/editor.atom-one-dark.min.css">
    <link rel="stylesheet" href="assets/css/lib/editor.quill.snow.css">
    <!-- Date picker css -->
    <link rel="stylesheet" href="assets/css/lib/flatpickr.min.css">
    <!-- Calendar css -->
    <link rel="stylesheet" href="assets/css/lib/full-calendar.css">
    <!-- Vector Map css -->
    <link rel="stylesheet" href="assets/css/lib/jquery-jvectormap-2.0.5.css">
    <!-- Popup css -->
    <link rel="stylesheet" href="assets/css/lib/magnific-popup.css">
    <!-- Slick Slider css -->
    <link rel="stylesheet" href="assets/css/lib/slick.css">
    <!-- prism css -->
    <link rel="stylesheet" href="assets/css/lib/prism.css">
    <!-- file upload css -->
    <link rel="stylesheet" href="assets/css/lib/file-upload.css">

    <link rel="stylesheet" href="assets/css/lib/audioplayer.css">
    <!-- main css -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0 d-flex">Dashboard |<div class="px-2"> Hello <?= session()->get('employee_name') ?></div>👋</h6>
            </div>

            <div class="row gy-4">
                <div class="col-xxl-9 col-lg-6">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
                                <h6 class="mb-2 fw-bold text-lg mb-0">Recent Orders 👈</h6>
                                <a href="/invoice" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
                                    View All
                                    <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
                                </a>
                            </div>
                            <div class="table-responsive scroll-sm">
                                <table class="table bordered-table mb-0" id="invoice_data_table">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-center">Invoice no</th>
                                            <th scope="col" class="text-center">Invoice Date</th>
                                            <th scope="col" class="text-center">Customer Name</th>
                                            <th scope="col" class="text-center">Amount</th>
                                            <th scope="col" class="text-center">Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-3">
                    <div class="card h-100">

                        <div class="card-body">
                            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between">
                                <h6 class="mb-2 fw-bold text-lg">Customer</h6>
                                <a href="/customers" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
                                    View All
                                    <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
                                </a>
                            </div>

                            <div class="mt-12">
                                <div class="mt-4" id="customer_list_container">
                                    <!-- Customer list will be injected here -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-xxl-6">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
                                <h6 class="mb-2 fw-bold text-lg mb-0">Purchase Order List</h6>
                                <a href="index.php?page=purchase_order/view" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
                                    View All
                                    <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
                                </a>
                            </div>
                            <div class="table-responsive scroll-sm">
                                <table class="table bordered-table mb-0" id="purchase_order_list">
                                    <thead>
                                        <tr>
                                            <th scope="col" class="text-center">PO no</th>
                                            <th scope="col" class="text-center">Order Date</th>
                                            <th scope="col" class="text-center">Vendor</th>
                                            <th scope="col" class="text-center">Ship to</th>
                                            <th scope="col" class="text-center">Prepare by</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xxl-6">
                    <div class="card h-100">
                        <div class="card-body p-24">
                            <div class="d-flex align-items-center flex-wrap gap-2 justify-content-between mb-20">
                                <h6 class="mb-2 fw-bold text-lg mb-0">Stock Report</h6>
                                <a href="javascript:void(0)" class="text-primary-600 hover-text-primary d-flex align-items-center gap-1">
                                    View All
                                    <iconify-icon icon="solar:alt-arrow-right-linear" class="icon"></iconify-icon>
                                </a>
                            </div>
                            <div class="table-responsive scroll-sm">
                                <table class="table bordered-table mb-0">
                                    <thead>
                                        <tr>
                                            <th scope="col">Items</th>
                                            <th scope="col">Price</th>
                                            <th scope="col">
                                                <div class="max-w-112 mx-auto">
                                                    <span>Stock</span>
                                                </div>
                                            </th>
                                        </tr>
                                    </thead>

                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- <footer class="d-footer">
            <div class="row align-items-center justify-content-between">
                <div class="col-auto">
                    <p class="mb-0">© 2024 WowDash. All Rights Reserved.</p>
                </div>
                <div class="col-auto">
                    <p class="mb-0">Made by <span class="text-primary-600">wowtheme7</span></p>
                </div>
            </div>
        </footer> -->
    </div>

    <!-- jQuery library js -->
    <script src="assets/js/lib/jquery-3.7.1.min.js"></script>
    <!-- Bootstrap js -->
    <script src="assets/js/lib/bootstrap.bundle.min.js"></script>
    <!-- Apex Chart js -->
    <script src="assets/js/lib/apexcharts.min.js"></script>
    <!-- Data Table js -->
    <script src="assets/js/lib/dataTables.min.js"></script>
    <!-- Iconify Font js -->
    <script src="assets/js/lib/iconify-icon.min.js"></script>
    <!-- jQuery UI js -->
    <script src="assets/js/lib/jquery-ui.min.js"></script>
    <!-- Vector Map js -->
    <script src="assets/js/lib/jquery-jvectormap-2.0.5.min.js"></script>
    <script src="assets/js/lib/jquery-jvectormap-world-mill-en.js"></script>
    <!-- Popup js -->
    <script src="assets/js/lib/magnifc-popup.min.js"></script>
    <!-- Slick Slider js -->
    <script src="assets/js/lib/slick.min.js"></script>
    <!-- prism js -->
    <script src="assets/js/lib/prism.js"></script>
    <!-- file upload js -->
    <script src="assets/js/lib/file-upload.js"></script>
    <!-- audioplayer -->
    <script src="assets/js/lib/audioplayer.js"></script>

    <!-- main js -->
    <script src="assets/js/app.js"></script>

    <script src="assets/js/homeThreeChart.js"></script>

</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
   $(document).ready(function() {
            invoice_table();
            get_customer();
            purchase_order()
        });

        function invoice_table() {
            invoice_data_table = $('#invoice_data_table').DataTable({
                "ajax": "dashboard/get_recent_order",
                "lengthChange": false,
                paging: false,
                searching: false,
                info: false,
                "pageLength": 5,
                "columnDefs": [{
                    "targets": 0,
                    "render": function(url, type, full, meta) {
                        return `<div>${full['invoice_no']}</div>`;
                    }
                }, {
                    "targets": 1,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['invoice_date']}</div>
                        `;
                    }
                }, {
                    "targets": 2,
                    "render": function(url, type, full, meta) {
                        return `<div class="fs-6 text-center">${full['customer_name']}</div>
                        `;
                    }
                }, {
                    "targets": 3,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['subtotal']}</div>
                        `;
                    }
                }, {
                    "targets": 4,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 fw-bold text-center">${full['status'] == 'Paid' ? `<td class="text-center"> <span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">${full['status']}</span> </td>` : `<td class="text-center"> <span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">${full['status']}</span> </td>`}</div>
                        `;
                    }
                }]
            });
        }


        function get_customer() {
            $.ajax({
                url: 'dashboard/get_recent_customer',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    let html = '';
                    data.data.forEach(function(customer) {

                        html += `
                        <div class="py-3 mb-2 rounded d-flex justify-content-between">
                        <div class="d-flex align-items-center gap-2">
                        <iconify-icon icon="solar:user-linear" class="p-8 bg-success-focus rounded-circle text-success-main"></iconify-icon>
                        <div>
                        <div class="fw-medium">${customer.customer_name}</div>
                        <div class="fs-6 text-muted-background">${customer.customer_ph_number}</div>
                        </div>
                        </div>
                        <div>
                        <div class="fs-6 text-muted-background">#${customer.customer_postal_code}</div>
                        </div>
                        </div>`;
                    });

                    $('#customer_list_container').html(html);
                },
                error: function() {
                    $('#customer_list_container').html('<div class="text-danger">Failed to load customers.</div>');
                }
            });
        }

        function purchase_order() {
            invoice_data_table = $('#purchase_order_list').DataTable({
                "ajax": "dashboard/get_recent_purchase_order",
                "lengthChange": false,
                paging: false,
                searching: false,
                info: false,
                "pageLength": 5,
                "columnDefs": [{
                    "targets": 0,
                    // "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `<div>${full['purchase_order_no']}</div>`;
                    }
                }, {
                    "targets": 1,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['purchase_order_date']}</div>
                        `;
                    }
                }, {
                    "targets": 2,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `<div class="fs-6 text-center">${full['vendor_name']}</div>
                        `;
                    }
                }, {
                    "targets": 3,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['ship_to_name']}</div>
                        `;
                    }
                }, {
                    "targets": 4,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 fw-bold text-center">${full['sales_name']}</div>
                        `;
                    }
                }]
            });
        }
</script>
<?= $this->endSection() ?>