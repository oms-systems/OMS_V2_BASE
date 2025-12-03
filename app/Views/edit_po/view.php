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

</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Purchase Order List</h6>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">
                        <button type="button" class="btn btn-sm btn-primary radius-8 d-inline-flex align-items-center gap-1" onclick="edit_details()">
                            <iconify-icon icon="solar:pen-line-duotone" class="text-xl"></iconify-icon>
                            Edit Details
                        </button>

                        <button type="button" class="btn btn-sm btn-success radius-8 d-inline-flex align-items-center gap-1" onclick="save_po_item()">
                            <iconify-icon icon="simple-line-icons:check" class="text-xl"></iconify-icon>
                            Save
                        </button>

                        <a onclick="open_pdf_purchase_order()" class="btn btn-sm btn-warning radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="pepicons-pencil:paper-plane" class="text-xl"></iconify-icon>
                            View PurchaseOrder
                        </a>
                    </div>
                </div>
                <div class="card-body py-40">
                    <div class="row justify-content-center" id="invoice">
                        <div class="col-lg-8">
                            <div class="shadow-4 border radius-8">
                                <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom">
                                    <div>
                                        <h3 class="text-xl" id="invoice_id">No Invoice Id</h3>
                                        <p class="mb-1 text-sm" id="invoice_issued">No Issued Date</p>
                                        <p class="mb-1 text-sm" id="expected_delivery_date">No date</p>
                                        <p class="mb-1 text-sm" id="expected_delivery_date_only" hidden>No date</p>

                                    </div>
                                    <div>
                                        <!-- <img src="assets/images/logo.png" alt="image" class="mb-8" style="max-width: 100px;" id="company_logo"> -->
                                        <h3 class="text-xl">BILL TO:</h3>
                                        <p class="mb-1 text-sm" id="company_name">No Address</p>
                                        <p class="mb-0 text-sm" id="company_address">No Address</p>
                                        <p class="mb-0 text-sm" id="company_ph_number">No Address</p>
                                    </div>
                                </div>

                                <div class="py-28 px-20">
                                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-0 col-md-12">
                                        <div class="col-md-6">
                                            <h6 class="text-md">VENDOR:</h6>
                                            <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>Name :</td>
                                                        <td class="ps-8" id="vendor_name">No Name</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Address :</td>
                                                        <td class="ps-8" id="vendor_address">No Address</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Phone number :</td>
                                                        <td class="ps-8" id="vendor_ph_number">No Ph Number</td>
                                                    </tr>
                                                    <tr>
                                                        <td>GST number :</td>
                                                        <td class="ps-8" id="vendor_gst_number">No Ph Number</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div class="col-md-6">
                                            <h6 class="text-md">SHIP TO:</h6>
                                            <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>Name :</td>
                                                        <td class="ps-8" id="ship_to_name">No Name</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Address :</td>
                                                        <td class="ps-8" id="ship_to_address">No Address</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Phone number :</td>
                                                        <td class="ps-8" id="ship_to_ph_number">No Ph num</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Receiver Name :</td>
                                                        <td class="ps-8" id="receiver_name">12345</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>

                                    <div class="mt-24">
                                        <div class="table-responsive scroll-sm">
                                            <table class="table bordered-table text-center" id="invoice_table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col no-spinner" class="text-center">Product Name</th>
                                                        <th scope="col" class="text-center" style="width: 150px;">SKU</th>
                                                        <th scope="col" class="text-center">Unit Price ($)</th>
                                                        <th scope="col" class="text-center">Qty</th>
                                                        <th scope="col" class="text-center">Price ($)</th>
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
                                                <!-- <p class="text-sm mb-0">Thanks for your business</p> -->
                                            </div>
                                            <div>
                                                <table class="text-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td class="pe-64">Subtotal:</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="subtotal_order_form_amount">$0</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="pe-64">Shipping:</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="shipping_order_form_amount">$0.00</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="pe-64 border-bottom">Discount:</td>
                                                            <td class="pe-16 border-bottom">
                                                                <span class="text-primary-light fw-semibold" id="discount_order_form_amount">$0.00</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="pe-64 pt-4">
                                                                <span class="text-primary-light fw-semibold">Total Amount:</span>
                                                            </td>
                                                            <td class="pe-16 pt-4">
                                                                <span class="text-primary-light fw-semibold" id="total_order_form_amount">$0</span>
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
                                        <div class="text-sm border-top d-inline-block px-12">Signature of Vendor</div>
                                        <div class="text-sm border-top d-inline-block px-12">Signature of Receiver</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT DETAILS -->
        <div class="modal fade" id="edit_order_form_small_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Remark Edit</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_po_order_form" autocomplete="off">
                            <div class="row">

                                <div class="col-4 mb-20">
                                    <label for="shipping_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Shipping Amount</label>
                                    <input type="number" id="shipping_amount" name="shipping_amount" class="form-control no-spinner" required min="0" />
                                </div>


                                <div class="col-4 mb-20">
                                    <label for="discount_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Discount Amount</label>
                                    <input type="number" id="discount_amount" name="discount_amount" class="form-control no-spinner" required min="0" />
                                </div>

                                <div class="col-4 mb-20">
                                    <label for="invoice_status" class="form-label fw-semibold text-primary-light text-sm mb-8">Status</label>
                                    <select name="invoice_status" id="invoice_status" class="form-select">
                                        <option value="Received">Received</option>
                                        <option value="Pending">Pending</option>
                                        <option value="Canceled">Canceled</option>
                                        <option value="Unknown">Unknown</option>
                                        <option value="No Status">No Status</option>
                                    </select>
                                </div>

                                <div class="col-12 mb-20">
                                    <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">PO Remark</label>
                                    <input id="edit_data_id" name="edit_data_id" class="form-control" required hidden />
                                    <textarea id="edit_po_remark" name="edit_po_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter PO Remark"></textarea>
                                </div>


                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="button" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Choose Product</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <div class="table-responsive">
                            <table class="table table-hover nowrap"
                                id="product_item_data_table"
                                style="width:100%;">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="text-center">Product Name</th>
                                        <th class="text-center">Category</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-center">Vendor SKU</th>
                                        <th class="text-center">Unit Price ($)</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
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
        const params = new URLSearchParams(window.location.search);
        const purchaseOrderId = <?= json_encode($po_id ?? null) ?>;

        console.log(purchaseOrderId, 'purchaseOrderId');

        if (purchaseOrderId) {

            $.ajax({
                url: "<?= site_url('purchase_order/get_po_order_item') ?>/" + purchaseOrderId,
                type: 'GET',
                success: function(response) {
                    if (response.data.length <= 0) {
                        return
                    }

                    //console.log(response, 'response 🚀');
                    $('#invoice_id').text(`# ${response.data.purchase_order_no}`);
                    $('#invoice_issued').text(`Purchase Order Date: ${response.data.purchase_order_date}`);

                    $('#company_name').text(response.data.bill_to_name);
                    $('#company_address').text(response.data.bill_to_address);
                    $('#company_ph_number').text(`${response.data.bill_to_email} , ${response.data.bill_to_ph_number}`);

                    $('#edit_data_id').val(response.data.id);

                    $('#vendor_name').text(response.data.vendor_name);
                    $('#vendor_address').text(response.data.vendor_address);
                    $('#vendor_ph_number').text(`${response.data.vendor_email} , ${response.data.vendor_ph_number}`);
                    $('#vendor_gst_number').text(response.data.vendor_gst_number);


                    $('#ship_to_name').text(response.data.ship_to_name);
                    $('#ship_to_address').text(response.data.ship_to_address);
                    $('#ship_to_ph_number').text(`${response.data.ship_to_email} , ${response.data.ship_to_ph_number}`);
                    $('#receiver_name').text(response.data.receiver_name);

                    $('#expected_delivery_date').text(`Expected Delivery Date: ${response.data.purchase_delivery_date}`);
                    $('#expected_delivery_date_only').val(response.data.purchase_delivery_date);

                    $('#sales_name_field').text(`Ordered by: ${response.data.sales_name}`);

                    $('#edit_po_remark').text(response.data.purchase_order_remark);
                    $('#shipping_amount').val(response.data.total_shipping_amount);
                    $('#discount_amount').val(response.data.total_discount);
                    $('#invoice_status').val(response.data.purchase_order_status).trigger('change');

                    $('#discount_order_form_amount').text('- $' + response.data.total_discount);
                    $('#shipping_order_form_amount').text('$ ' + response.data.total_shipping_amount);



                    let invoiceTable = $('#invoice_table').DataTable();
                    invoiceTable.clear();

                    response.data.items.forEach(function(item, index) {

                        console.log("item 👉 SKU", item.item_sku);

                        let row = invoiceTable.row.add({
                            product_name: `<div id="product_name" data-category="${item.category}" data-internal_sku="${item.item_sku}" data-internal_product_id="${item.purchase_order_id}" data-brand="${item.brand}">${item.item_name}</br><span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${item.category}</span></div>`,
                            sku: item.item_sku == 'undefined' ? item.vendor_sku : item.item_sku,
                            unit_price: item.unit_price,
                            qty: item.qty,
                            price: `<div class="price_total_amount" id="price_total_amount">${item.qty * item.unit_price}</div>`,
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

                    console.log('🚀');

                }
            });
            inventory_items();

        } else {
            console.log('No invoice_id found in URL');
        }


        $('#addRow').on('click', function() {
            inventory_items();
            $('#add_product_invoices').modal('show');
        })

    });


    function remove_item(id) {
        //console.log(id, 'remove_item');

        let table = $('#invoice_table').DataTable();
        $('#invoice_table tbody tr').each(function() {
            if ($(this).attr('data-id') == id) {
                table.row(this).remove().draw(false);
            }
        });


        $.ajax({
            url: "<?= site_url('purchase_order/soft_delete_order_item') ?>/" + id,
            type: 'GET',
            success: function(res) {

                Swal.fire({
                    title: "Item Removed Successfully",
                    icon: "success",
                    customClass: {
                        title: 'swal2-custom-title',
                        confirmButton: 'swal2-custom-confirm',
                        cancelButton: 'swal2-custom-cancel-confirm',
                        popup: 'swal2-custom-popup'
                    }
                });

            },
            error: function(err) {

                Swal.fire({
                    title: "Failed to Removed Item",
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


    var product_order_item_data_table = $('#invoice_table').DataTable({
        lengthChange: false,
        paging: false,
        searching: false,
        info: false,
        ordering: false,
        drawCallback: function() {
            // console.log('Draw triggered');
            getTotal();
            // enableSorting();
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
                data: 'price'
            },
            {
                data: 'action'
            }
        ],
        columnDefs: [{
            targets: [1, 2, 3, 4, 5],
            className: 'text-center'
        }, {
            targets: [0],
            className: 'text-start'
        }]
    });


    function inventory_items() {


        if ($.fn.DataTable.isDataTable('#product_item_data_table')) {
            $('#product_item_data_table').DataTable().clear().destroy();
        }

        $('#product_item_data_table').DataTable({
            "ajax": '<?= base_url('inventory/get_all_items') ?>',
            "lengthChange": false,
            "searching": true,
            "pageLength": 5,
            "sorting": false,
            'scrollX': true,
            'autoWidth': false,
            "responsive": true,
            "columnDefs": [{
                "targets": 0,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div>${full['product_name']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div>${full['category']}</div>`;
                }
            }, {
                "targets": 2,
                "width": '150px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">
                        <input id="product_qty" type="number" class="form-control h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter Qty">
                        </div>
                        `;
                }
            }, {
                "targets": 3,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                            <div class="fs-6 text-center">
                        <input id="vendor_sku" class="form-control h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter Vendor SKU">
                        </div>
                        `;
                }
            }, {
                "targets": 4,
                "width": '150px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">
                        <input type="number" id="unit_price" class="form-control h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter Unit Price" min="1">
                        </div>
                        `;
                }
            }, {
                "targets": 5,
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

    const purchaseOrderId = <?= json_encode($po_id ?? null) ?>;

    function add_data_table(btn) {
        const row = $(btn).closest('tr');
        const sourceTable = $('#product_item_data_table').DataTable();
        const data = sourceTable.row(row).data();

        //console.log(data, "data 💸");

        const p_qty = row.find('#product_qty');
        const productQty = p_qty.val();

        const v_sku = row.find('#vendor_sku');
        const vendorSku = v_sku.val();

        const u_p = row.find('#unit_price');
        const unitPrice = u_p.val();

        if (productQty) {
            p_qty.removeClass('is-invalid');
            v_sku.removeClass('is-invalid');
            u_p.removeClass('is-invalid');


            product_order_item_data_table.row.add({
                product_name: `<div id="product_name" class="product-info"
                    data-category="${data.category}"
                    data-internal_sku="${data.sku}"
                    data-internal_product_id="${data.id}"
                    data-brand="${data.brand}">${data.product_name}</div>
                    `,
                sku: vendorSku,
                unit_price: unitPrice,
                qty: productQty,
                price: `<div class="price_total_amount" id="price_total_amount">${productQty * unitPrice}</div>`,
                action: `<td class="text-center"><button type="button" class="remove-row" onclick="remove_item_local(this)"><iconify-icon icon="ic:twotone-close" class="text-danger-main text-xl"></iconify-icon></button></td>`
            }).draw();

        } else {
            p_qty.addClass('is-invalid');
            v_sku.addClass('is-invalid');
            u_p.addClass('is-invalid');

            // Optional: show inline feedback message if using invalid-feedback div
            if (qtyInput.next('.invalid-feedback').length === 0) {
                qtyInput.after(`<div class="invalid-feedback">Please enter a valid quantity</div>`);
            }
        }



    }


    function getTotal() {
        //console.log('KKKI 🚀');

        let table = $('#invoice_table').DataTable();
        let totals = [];

        table.rows().every(function() {
            const rowNode = $(this.node());
            //console.log(rowNode, 'rowNode');

            const total = parseFloat(rowNode.find('.price_total_amount').text()) || 0;

            totals.push(total);
        });
        //console.log(totals, 'totals');
        let grandTotal = totals.reduce((acc, val) => acc + val, 0);


        let shipping = $('#shipping_order_form_amount').text();
        let discount = $('#discount_order_form_amount').text();

        let shipping_amount = parseFloat(shipping.replace(/[^0-9.]/g, ''));
        let discount_amount = parseFloat(discount.replace(/[^0-9.]/g, ''));


        //console.log(shipping_amount, 'shipping_amount');
        //console.log(discount_amount, 'discount_amount');

        $('#subtotal_order_form_amount').text('$ ' + grandTotal);

        $('#total_order_form_amount').text(`$ ${(shipping_amount + grandTotal) - discount_amount}`);


    }

    function save_po_item() {
        var rawData = $('#invoice_table').DataTable().rows().data().toArray();
        //console.log(rawData, 'invoice_table');

        function cleanInvoiceData(rawData) {
            return rawData.map((row, index) => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = row.product_name;

                const priceDiv = document.createElement('div');
                priceDiv.innerHTML = row.price;
                const price = parseFloat(priceDiv.textContent.trim()) || 0;

                const productElement = tempDiv.querySelector('#product_name');
                const productName = productElement?.childNodes[0]?.textContent.trim() || '';
                const category = productElement?.dataset.category || '';
                const internalSku = productElement?.dataset.internal_sku || '';
                const internalProductId = productElement?.dataset.internal_product_id || '';
                const brand = productElement?.dataset.brand || '';


                tempDiv.innerHTML = row.price_total_amount;
                const vv = tempDiv.querySelector('#product_name');

                //console.log('👉 ❌', row);


                return {
                    product_name: productName,
                    vendor_sku: row.sku,
                    unit_price: row.unit_price,
                    qty: row.qty,
                    price: price,
                    purchase_order_id: purchaseOrderId,
                    purchase_order_no: $('#invoice_id').text().match(/#\s*(.+)/)[1],
                    purchase_delivery_date: $('#expected_delivery_date_only').val(),
                    item_id: internalProductId,
                    category: category,
                    internal_sku: internalSku,
                    brand: brand,
                    arrange: index
                };
            });
        }

        const cleanedData = cleanInvoiceData(rawData);
        // console.log(cleanedData, '❤️ cleanedData');

        $.ajax({
            url: '<?= base_url('purchase_order/create_po_order_item') ?>', // Change this to your actual endpoint
            type: 'POST',
            data: {
                purchase_order_id: purchaseOrderId,
                data: JSON.stringify(cleanedData)
            },
            success: function(response) {
                if (response.status == 'success') {
                    Swal.fire({
                        title: "PurchaseOrder Saved Successfully",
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
                console.error('Error posting PurchaseOrder data:', error);
            }
        });
    }


    function remove_item_local(btn) {
        let table = $('#invoice_table').DataTable();
        let row = $(btn).closest('tr');

        table.row(row).remove().draw(false);
    }


    function edit_details() {

        $('#edit_order_form_small_modal').modal('show');

        $('#edit_po_order_form').on('submit', function(e) {
            e.preventDefault();

            $.ajax({
                url: "<?= site_url('purchase_order/update_details_order_item') ?>",
                type: 'POST',
                data: {
                    data_id: $('#edit_data_id').val(),
                    purchase_order_remark: $('#edit_po_remark').val(),
                    edit_shipping_amount: $('#shipping_amount').val(),
                    edit_discount_amount: $('#discount_amount').val(),
                    edit_status: $('#invoice_status').val(),
                },
                success: function(res) {

                    Swal.fire({
                        title: "PurchaseOrder Remarks Saved Successfully",
                        icon: "success",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });
                    $('#edit_order_form_small_modal').modal('hide');
                    location.reload();
                },
                error: function(err) {
                    Swal.fire({
                        title: "Failed to Save PurchaseOrder Remarks",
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

    function open_pdf_purchase_order() {
        window.location.href = '<?= site_url('purchase_order/view_po_order/') ?>' + purchaseOrderId;
    }
</script>

<?= $this->endSection() ?>