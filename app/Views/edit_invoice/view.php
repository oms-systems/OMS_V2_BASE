<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Portal</title>
    <link rel="icon" type="image/png" href="assets/images/favicon.png" sizes="16x16">
    <!-- remix icon font css  -->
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
    <style>
        .product-name-col {
            min-width: 150px;
            max-width: 300px;
            width: 200px;
            word-wrap: break-word;
        }
    </style>

</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Invoice List</h6>
            </div>

            <div class="card">
                <div class="card-header">

                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">

                        <div class="alert alert-danger bg-transparent text-danger-600 border-danger-600 px-24 py-1 mb-0 fw-semibold text-lg radius-8 d-flex align-items-center justify-content-between" role="alert">
                            After Adding Or Removing Item Click Save
                        </div>

                        <button type="button" class="btn btn-sm btn-primary radius-8 d-inline-flex align-items-center gap-1" onclick="edit_details()">
                            <iconify-icon icon="solar:pen-line-duotone" class="text-xl"></iconify-icon>
                            Edit Details
                        </button>

                        <button type="button" class="btn btn-sm btn-success radius-8 d-inline-flex align-items-center gap-1" onclick="save_invoice_item()">
                            <iconify-icon icon="simple-line-icons:check" class="text-xl"></iconify-icon>
                            Save
                        </button>

                        <a onclick="open_pdf_invoice()" class="btn btn-sm btn-warning radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="pepicons-pencil:paper-plane" class="text-xl"></iconify-icon>
                            View Invoice
                        </a>
                    </div>
                </div>
                <div class="card-body py-40">
                    <div class="row justify-content-center" id="invoice">
                        <div class="col-lg-8">
                            <div class="shadow-4 border radius-8">
                                <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom">
                                    <div class="w-25">
                                        <h3 class="text-xl" id="invoice_id">No Invoice Id</h3>
                                        <p class="mb-1 text-sm" id="invoice_issued">No Issued Date</p>
                                        <p class="mb-1 text-sm" id="exp_delivery_date">No Issued Date</p>
                                    </div>
                                    <div class="w-50">
                                        <img src="assets/images/logo.png" alt="Logo" class="mb-8" style="max-width: 100px;" id="company_logo">
                                        <p class="mb-1 text-sm" id="company_name">No Address</p>
                                        <p class="mb-0 text-sm" id="company_address">No Address</p>
                                        <p class="mb-0 text-sm" id="company_ph_number">No Address</p>
                                    </div>
                                </div>

                                <div class="py-28 px-20">
                                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                                        <div>
                                            <h6 class="text-md">Issus For:</h6>
                                            <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>Name :</td>
                                                        <td class="ps-8" id="customer_name">No Customer</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Address :</td>
                                                        <td class="ps-8" id="customer_address">No Address</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Phone number :</td>
                                                        <td class="ps-8" id="customer_ph_number">No Ph Number</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <!-- <div>
                                            <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>Issue Date :</td>
                                                        <td class="ps-8">No Issue Date</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Order ID :</td>
                                                        <td class="ps-8">#No Order</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shipment ID :</td>
                                                        <td class="ps-8">:#No Shipment ID</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div> -->
                                    </div>

                                    <div class="mt-24">
                                        <div class="table-responsive scroll-sm">
                                            <table class="table bordered-table text-center" id="invoice_table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col no-spinner" class="text-center">Product Name</th>
                                                        <th scope="col" class="text-center">SKU</th>
                                                        <th scope="col" class="text-center">Unit Price ($)</th>
                                                        <th scope="col" class="text-center">Qty</th>
                                                        <th scope="col" class="text-center">GST ($)</th>
                                                        <th scope="col" class="text-center">Price ($)</th>
                                                        <th scope="col" class="text-center">GST Total ($)</th>
                                                        <th scope="col" class="text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div>
                                            <button type="button" id="addRow" class="btn btn-sm btn-primary-600 radius-8 d-inline-flex align-items-center gap-1 mt-1">
                                                <iconify-icon icon="simple-line-icons:plus" class="text-xl"></iconify-icon>
                                                Add New
                                            </button>
                                        </div>

                                        <div class="d-flex flex-wrap justify-content-between gap-3 mt-24">
                                            <div>
                                                <p class="text-sm mb-0 text-primary-light fw-semibold" id="sales_name_field"></p>
                                                <p class="text-sm mb-0 text-primary-light fw-semibold" id="sales_id_field" hidden></p>
                                                <p class="text-sm mb-0">Thanks for your business</p>
                                            </div>
                                            <div>
                                                <table class="text-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td class="pe-64">Subtotal:</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="subtotal_invoice_amount">$0</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 pb-4">Tax:</td>
                                                            <td class="pe-16 pb-4">
                                                                <span class="text-primary-light fw-semibold" id="subtotal_tax_amount">0.00</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64">Shipping:</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="shipping_invoice_amount">$0.00</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 border-bottom">Discount:</td>
                                                            <td class="pe-16 border-bottom">
                                                                <span class="text-primary-light fw-semibold" id="discount_invoice_amount">$0.00</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 pt-4">
                                                                <span class="text-primary-light fw-semibold">Total:</span>
                                                            </td>
                                                            <td class="pe-16 pt-4">
                                                                <span class="text-primary-light fw-semibold" id="total_invoice_amount">$0</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="mt-64">
                                        <p class="text-center text-secondary-light text-sm fw-semibold">Thank you for your purchase!</p>
                                    </div>

                                    <div class="d-flex flex-wrap justify-content-between align-items-end mt-64">
                                        <div class="text-sm border-top d-inline-block px-12">Signature of Customer</div>
                                        <div class="text-sm border-top d-inline-block px-12">Signature of Authorized</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- EDIT DETAILS -->
        <div class="modal fade" id="edit_invoice_small_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Remark Edit</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_invoice_form" autocomplete="off">
                            <div class="row">

                                <div class="col-3 mb-20">
                                    <label for="shipping_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Shipping Amount</label>
                                    <input type="number" id="shipping_amount" name="shipping_amount" class="form-control no-spinner" required />
                                </div>


                                <div class="col-3 mb-20">
                                    <label for="discount_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Discount Amount</label>
                                    <input type="number" id="discount_amount" name="discount_amount" class="form-control no-spinner" required />
                                </div>

                                <div class="col-3 mb-20">
                                    <label for="invoice_status" class="form-label fw-semibold text-primary-light text-sm mb-8">Status</label>
                                    <select name="invoice_status" id="invoice_status" class="form-select">
                                        <option value="Unpaid">Unpaid</option>
                                        <option value="Paid">Paid</option>
                                        <option value="Draft">Draft</option>
                                    </select>
                                </div>

                                <div class="col-md-3 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Expected Delivery Date</label>
                                    <div class="position-relative">
                                        <input id="edit_expected_delivery_date" class="form-control" name="edit_expected_delivery_date" placeholder="Select Date" type="date" />
                                    </div>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                    <input id="edit_data_id" name="edit_data_id" class="form-control" required hidden />
                                    <textarea id="edit_customer_remark" name="edit_customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Remark</label>
                                    <textarea id="edit_invoice_remark" name="edit_invoice_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Invoice Remark"></textarea>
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

        <div class="modal fade" id="add_product_invoices" tabindex="-1" aria-labelledby="add_product_invoices" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <table class="table bordered-table mb-0" id="product_item_data_table" style="width:100%;">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-center">Product Name</th>
                                    <th scope="col" class="text-center">SKU</th>
                                    <th scope="col" class="text-center">Category</th>
                                    <th scope="col" class="text-center">Qty</th>
                                    <th scope="col" class="text-center">Price ($)</th>
                                    <th scope="col" class="text-center">GST ($)</th>
                                    <th scope="col" class="text-center">Purchase Qty</th>
                                    <th scope="col" class="text-center">Action</th>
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


        let today = new Date();
        let tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);
        let formattedTomorrow = tomorrow.toISOString().split('T')[0];
        $('#edit_expected_delivery_date').attr('min', formattedTomorrow);

        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;

        if (invoiceId) {
            console.log('Invoice ID:', invoiceId);
            $.ajax({
                url: `edit_invoice/get_invoice_data/${invoiceId}`,
                type: 'GET',
                success: function(response) {

                    if (response.data.length <= 0) {
                        return
                    }

                    $('#invoice_id').text(`# ${response.data[0].invoice_no}`);
                    $('#invoice_issued').text(`Date Issued: ${response.data[0].invoice_date}`);
                    $('#exp_delivery_date').text(`Exp. Delivery Date: ${response.data[0].expected_delivery_date ?? '-'}`);
                    $('#customer_name').text(response.data[0].customer_name);
                    $('#customer_address').text(response.data[0].customer_address);
                    $('#customer_ph_number').text(response.data[0].customer_ph_number);
                    $('#price_tax').text(response.data[0].tax);
                    $('#invoice_subtotal').text(response.data[0].subtotal);
                    $('#invoice_discount').text(response.data[0].discount);
                    $('#sales_name_field').text(`Sales By: ${response.data[0].sales_name}`);
                    $('#sales_id_field').text(response.data[0].sales_id);


                    $('#edit_expected_delivery_date').val(response.data[0].expected_delivery_date);
                    $('#company_logo').attr('src', response.data[0].company_logo);
                    $('#company_name').text(response.data[0].company_name);
                    $('#company_address').text(response.data[0].company_address);
                    $('#company_ph_number').text(response.data[0].company_ph_number);

                    $('#edit_data_id').val(response.data[0].id);
                    $('#edit_invoice_remark').text(response.data[0].invoice_remark);
                    $('#edit_customer_remark').text(response.data[0].customer_remark);

                    $('#shipping_amount').val(response.data[0].shipping);
                    $('#discount_amount').val(response.data[0].discount);
                    $('#invoice_status').val(response.data[0].status).trigger('change');



                    $('#discount_invoice_amount').text(`-$` + response.data[0].discount);
                    $('#shipping_invoice_amount').text(`$` + response.data[0].shipping);


                    let invoiceTable = $('#invoice_table').DataTable();
                    invoiceTable.clear();
                    response.data[0].items.forEach(function(item, index) {
                        let row = invoiceTable.row.add({
                            product_name: `<div id="product_name">${item.product_name}</br><span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${item.category}</span><span hidden id="product_inventory_id">${item.inventory_item_id}</span></div>`,
                            sku: item.product_sku,
                            unit_price: item.amount,
                            qty: item.qty,
                            gst: `<div class="total_tax" id="total_tax">${item.unit_gst}</div>`,
                            price: `<div class="price_total_amount" id="price_total_amount">${item.qty * item.amount}</div>`,
                            gst_total: `<div class="gst_total_amount" id="gst_total_amount">${item.total_gst}</div>`,
                            action: `<button type="button" class="remove-row" id="remove_id" onclick="remove_item(${item.item_id})"><iconify-icon icon="ic:twotone-close" class="text-danger-main text-xl"></iconify-icon></button>`
                        }).draw(false);

                        $(row.node()).attr({
                            'data-id': item.item_id,
                            'data-already': 'yes',
                            'data-product': item.product_name
                        });
                    });
                    invoiceTable.draw();
                    getTotal();
                }
            });
            inventory_items();

        } else {
            Swal.fire({
                title: 'Please check invoice id OR Contact Support',
                icon: 'error',
                customClass: {
                    title: 'swal2-custom-title',
                    confirmButton: 'swal2-custom-confirm',
                    cancelButton: 'swal2-custom-cancel-confirm',

                    popup: 'swal2-custom-popup'
                },
                preConfirm: () => {
                    return false;
                }
            })
        }


        $('#addRow').on('click', function() {
            inventory_items();
            $('#add_product_invoices').modal('show');
        })

        var product_item_data_table;

        function inventory_items() {


            if ($.fn.DataTable.isDataTable('#product_item_data_table')) {
                $('#product_item_data_table').DataTable().clear().destroy();
            }

            product_item_data_table = $('#product_item_data_table').DataTable({
                "ajax": "inventory/get_all_items",
                "lengthChange": false,
                // paging: false,
                "searching": true,
                // info: false,
                "sorting": false,
                "pageLength": 5,
                "columnDefs": [{
                    "targets": 0,
                    "sorting": false,
                    "className": "product-name-col",
                    "render": function(url, type, full, meta) {
                        return `<div>${full['product_name']}</div>`;
                    }
                }, {
                    "targets": 1,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `<div>${full['sku_id']}</div>`;
                    }
                }, {
                    "targets": 2,
                    "sorting": false,
                    "width": "50px",
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['category']}</div>
                        `;
                    }
                }, {
                    "targets": 3,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `<div class="fs-6 text-center">${full['qty']}</div>
                        `;
                    }
                }, {
                    "targets": 4,
                    "sorting": false,
                    "width": "150px",
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">
                        <input type="number" id="priceInput" class="form-control w-full h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter RM" value=${full['price']}>
                        </div>
                        `;
                    }
                }, {
                    "targets": 5,
                    "sorting": false,
                    "width": "30px",
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['gst_price']}</div>
                        `;
                    }
                }, {
                    "targets": 6,
                    "width": "60px",
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">
                        <input id="quantityInput" type="number" class="form-control w-full h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter Qty">
                        </div>
                        `;
                    }
                }, {
                    "targets": 7,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                            <div class="fs-6 text-center">
                            <button onclick="add_data_table(this)" class="btn btn-sm btn-success-600 radius-8 d-inline-flex align-items-center gap-1">
                            <i class="ri-add-circle-line"></i>
                            Add
                        </button>
                        </div>
                            `;
                    }
                }]
            });

        }
    });


    function edit_details() {

        $('#edit_invoice_small_modal').modal('show');

        $('#edit_invoice_form').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: 'edit_invoice/update_invoice_remark',
                type: 'POST',
                data: {
                    data_id: $('#edit_data_id').val(),
                    edit_customer_remark: $('#edit_customer_remark').val(),
                    edit_invoice_remark: $('#edit_invoice_remark').val(),
                    expected_delivery_date: $('#edit_expected_delivery_date').val(),
                    edit_shipping_amount: $('#shipping_amount').val(),
                    edit_discount_amount: $('#discount_amount').val(),
                    edit_status: $('#invoice_status').val(),
                },
                success: function(res) {
                    window.location.reload();
                    Swal.fire({
                        title: "Invoice Remarks Saved Successfully",
                        icon: "success",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });
                    $('#edit_invoice_small_modal').modal('hide');
                },
                error: function(err) {
                    Swal.fire({
                        title: "Failed to Save Invoice Remarks",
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
        })


    }


    var invoice_table = $('#invoice_table').DataTable({
        lengthChange: false,
        paging: false,
        searching: false,
        info: false,
        ordering: false,
        drawCallback: function() {
            console.log('Draw triggered');
            getTotal();
            enableSorting();
        },
        columns: [{
                data: 'product_name'
            },
            {
                data: 'sku'
            },
            {
                data: 'unit_price'
            },
            {
                data: 'qty'
            },
            {
                data: 'gst'
            },
            {
                data: 'price'
            }, {
                data: 'gst_total'
            },
            {
                data: 'action'
            }
        ],
        columnDefs: [{
            targets: [2, 3, 4, 5, 6],
            className: 'text-center'
        }, {
            targets: [0],
            className: 'text-start'
        }]
    });



    function enableSorting() {
        var $tbody = $('#invoice_table tbody');
        if ($tbody.data('ui-sortable')) {
            $tbody.sortable('destroy');
        }
        $tbody.sortable({
            helper: fixWidthHelper,
            cursor: "move",
            placeholder: "ui-state-highlight",
            axis: "y",
            stop: function(event, ui) {
                // console.log('🤑 Moved');
                updateRowOrder();
            }
        }).disableSelection();
    }


    function fixWidthHelper(e, ui) {
        ui.children().each(function() {
            $(this).width($(this).width());
        });
        return ui;
    }


    function updateRowOrder() {
        const newOrder = [];

        $('#invoice_table tbody tr').each(function(index) {
            const id = $(this).attr('data-id');

            if (id) {
                newOrder.push({
                    id: id,
                    sort_order: index + 1 // Or use `index` if 0-based
                });
            }
        });

        $.ajax({
            url: 'controller/invoice_item/update_order.php',
            type: 'POST',
            data: {
                order: JSON.stringify(newOrder)
            },
            success: function(res) {
                // console.log('Updated sort order:', res);
            },
            error: function(err) {
                console.error('Failed to update order', err);
            }
        });
    }


    const params = new URLSearchParams(window.location.search);
    const invoiceId = params.get('invoice_id');

    function add_data_table(btn) {
        const row = $(btn).closest('tr');
        const sourceTable = $('#product_item_data_table').DataTable();
        const data = sourceTable.row(row).data();
         const qtyInput = row.find('#quantityInput');
        const priceInput = row.find('#priceInput');
        const enteredQty = qtyInput.val();
        const price = priceInput.val();

        // console.log(enteredQty, 'enteredQty');
        console.log(data, 'data row');

        if (enteredQty) {
            qtyInput.removeClass('is-invalid');
            invoice_table.row.add({
                // product_name: data.product_name,
                product_name: `<div id="product_name">${data.product_name}</br>
                <span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${data.category}</span>
                <span class="text-secondary text-lowercase" style="font-size: 14px" id="product_inventory_id" hidden>${data.id}</span>
                </div>
                `,
                sku: data.sku_id,
                 unit_price: price,
                qty: enteredQty,
                gst: `<div class="total_tax" id="total_tax">${data.gst_price}</div>`,
                price: `<div class="price_total_amount" id="price_total_amount">${enteredQty * price}</div>`,
                gst_total: `<div class="gst_total_amount" id="gst_total_amount">${enteredQty * data.gst_price}</div>`,
                action: `<td class="text-center"><button type="button" class="remove-row" onclick="remove_item_local(this)"><iconify-icon icon="ic:twotone-close" class="text-danger-main text-xl"></iconify-icon></button></td>`
            }).draw();
        } else {
            qtyInput.addClass('is-invalid');

            // Optional: show inline feedback message if using invalid-feedback div
            if (qtyInput.next('.invalid-feedback').length === 0) {
                qtyInput.after(`<div class="invalid-feedback">Please enter a valid quantity</div>`);
            }
        }
    }


    function remove_item(id) {
        let table = $('#invoice_table').DataTable();
        $('#invoice_table tbody tr').each(function() {
            if ($(this).attr('data-id') == id) {
                table.row(this).remove().draw(false);
            }
        });


        $.ajax({
            url: 'edit_invoice/remove_invoice_items',
            type: 'POST',
            data: {
                id: id
            },
            success: function(res) {
                console.log('Updated sort order: 💸', res);
            },
            error: function(err) {
                console.error('Failed to update order', err);
            }
        });
    }


    function remove_item_local(btn) {
        let table = $('#invoice_table').DataTable();
        let row = $(btn).closest('tr');

        table.row(row).remove().draw(false);
    }


    function save_invoice_item() {
        var rawData = $('#invoice_table').DataTable().rows().data().toArray();
        // console.log(rawData, 'invoice_table');

        function cleanInvoiceData(rawData) {
            return rawData.map(row => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = row.product_name;
                const productName = tempDiv.querySelector('#product_name')?.childNodes[0]?.textContent.trim() || '';

                const inventoryProductId = tempDiv.querySelector('#product_inventory_id')?.childNodes[0]?.textContent.trim() || '';

                // Extract product category from the span
                const productCategory = tempDiv.querySelector('#product_category')?.textContent.trim() || '';
                const alreadyHas = tempDiv.querySelector('#data-id');

                const gstDiv = document.createElement('div');
                gstDiv.innerHTML = row.gst;
                const gst = parseFloat(gstDiv.textContent.trim()) || 0;

                const priceDiv = document.createElement('div');
                priceDiv.innerHTML = row.price;
                const price = parseFloat(priceDiv.textContent.trim()) || 0;

                const gstPriceDiv = document.createElement('div');
                gstPriceDiv.innerHTML = row.gst_total;
                // console.log(gstPriceDiv, 'gstPriceDiv');
                const gstPrice = parseFloat(gstPriceDiv.textContent.trim()) || 0;


                // console.log(gstPrice, 'gstPrice');


                return {
                    product_name: productName,
                    product_category: productCategory,
                    inventory_item_id: inventoryProductId,
                    sku: row.sku,
                    unit_price: parseFloat(row.unit_price) || 0,
                    qty: parseFloat(row.qty) || 0,
                    gst: gst,
                    total_price: price,
                    gst_total: gstPrice,
                    invoice_id: invoiceId
                };
            });
        }

        const cleanedData = cleanInvoiceData(rawData);
        // console.log(cleanedData, '❤️');

        let text = $("#exp_delivery_date").text();
        let date = '-';

        if (text) {
            const match = text.match(/\d{4}-\d{2}-\d{2}/);
            if (match) {
                date = match[0];
            }
        }

        const fd = new FormData();
        fd.append('invoice_id', invoiceId);
        fd.append('invoice_no', $("#invoice_id").text().trim().replace("#", "").trim());
        fd.append('data', JSON.stringify(cleanedData));
        fd.append('sales_name', $("#sales_name_field").text().replace("Sales By:", "").trim());
        fd.append('sales_id', $("#sales_id_field").text());
        fd.append('sub_total', $("#subtotal_invoice_amount").text().replace(/[^0-9.]/g, ""));
        fd.append('discount', $("#discount_invoice_amount").text().replace(/[^0-9.]/g, ""));
        fd.append('shipping', $("#shipping_invoice_amount").text().replace(/[^0-9.]/g, ""));
        fd.append('total_gst', $("#subtotal_tax_amount").text().replace(/[^0-9.]/g, ""));
        fd.append('exp_delivery_date', date);

        $.ajax({
            url: 'edit_invoice/save_invoice_items',
            type: 'POST',
            processData: false,
            contentType: false,
            data: fd,
            success: function(response) {
                if (response.status == 'success') {
                    Swal.fire({
                        title: "Invoice Saved Successfully",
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
                        title: "Something went wrong",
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
            error: function(xhr, status, error) {
                console.error('Error posting invoice data:', error);
            }
        });
    }


    function getTotal() {
        let table = $('#invoice_table').DataTable();
        let totals = [];
        let total_tax = [];

        table.rows().every(function() {
            const rowNode = $(this.node());
            // console.log(rowNode, 'rowNode');

            const total = parseFloat(rowNode.find('.price_total_amount').text()) || 0;
            const tax = parseFloat(rowNode.find('.gst_total_amount').text()) || 0;

            totals.push(total);
            total_tax.push(tax);
        });

        // console.log(totals, 'totals');

        let grandTotal = totals.reduce((acc, val) => acc + val, 0);
        let grandTaxes = total_tax.reduce((acc, val) => acc + val, 0);

        let price_shipping = $('#shipping_invoice_amount').text();
        let total_shipping = price_shipping.replace(/[^0-9.]/g, '');

        let price_discount = $('#discount_invoice_amount').text();
        let total_discount = price_discount.replace(/[^0-9.]/g, '');

        //console.log('Grand total_discount:', total_discount);

        $('#subtotal_invoice_amount').text('$' + grandTotal);
        $('#subtotal_tax_amount').text('$' + grandTaxes);
        $('#total_invoice_amount').text('$' + (grandTotal + grandTaxes + parseFloat(total_shipping) - parseFloat(total_discount)));



    }


    function open_pdf_invoice() {
        window.location.href = 'view_invoice/' + invoiceId;

    }
</script>
<?= $this->endSection() ?>