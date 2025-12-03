<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Note</title>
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
    <style>
        .product-name-col {
            min-width: 200px;
            max-width: 300px;
            width: 300px;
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
                        <button type="button" class="btn btn-sm btn-success radius-8 d-inline-flex align-items-center gap-1" onclick="save_cn_item()">
                            <iconify-icon icon="simple-line-icons:check" class="text-xl"></iconify-icon>
                            Save CN
                        </button>

                        <a onclick="open_pdf_invoice()" class="btn btn-sm btn-warning radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="pepicons-pencil:paper-plane" class="text-xl"></iconify-icon>
                            View CN
                        </a>
                    </div>
                </div>
                <div class="card-body py-40">
                    <div class="row justify-content-center" id="invoice">
                        <div class="col-lg-8">
                            <div class="shadow-4 border radius-8">
                                <h3 class="w-full d-flex justify-content-center mt-2">CREDIT NOTE</h3>
                                <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom">
                                    <div class="w-25">
                                        <h3 class="text-xl" id="invoice_id">No Invoice Id</h3>
                                        <p class="mb-1 text-sm" id="invoice_issued">No Issued Date</p>
                                        <p class="mb-0 text-sm" id="cn_gen_date">No Due Date</p>
                                    </div>
                                    <div class="w-50">
                                        <img src="assets/images/logo.png" alt="image" class="mb-8" style="max-width: 100px;" id="company_logo">
                                        <p class="mb-1 text-sm" id="company_name">No Address</br>
                                            No Address</p>
                                        <p class="mb-0 text-sm" id="company_address">No Address</p>
                                        <p class="mb-0 text-sm" id="company_ph_number">No Address</p>
                                    </div>
                                </div>

                                <div class="py-28 px-20">
                                    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3">
                                        <div>
                                            <h6 class="text-md">Issued For:</h6>
                                            <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>Invoice ID :</td>
                                                        <td class="ps-8" id="invoice_id_cn">:No ID</td>
                                                        <td class="ps-8" id="main_invoice_id" hidden>:No ID</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Name :</td>
                                                        <td class="ps-8" id="customer_name">:No Customer</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Address :</td>
                                                        <td class="ps-8" id="customer_address">:No Address</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Phone number :</td>
                                                        <td class="ps-8" id="customer_ph_number">:No Ph Number</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                        <div>
                                            <!-- <table class="text-sm text-secondary-light">
                                                <tbody>
                                                    <tr>
                                                        <td>CN Issued Date</td>
                                                        <td class="ps-8">:No Issue Date</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Invoice Issued Date</td>
                                                        <td class="ps-8">:#No Order</td>
                                                    </tr>
                                                    <tr>
                                                        <td>Shipment ID</td>
                                                        <td class="ps-8">:#No Shipment ID</td>
                                                    </tr>
                                                </tbody>
                                            </table> -->
                                        </div>
                                    </div>

                                    <div class="mt-24">
                                        <div class="table-responsive scroll-sm">
                                            <table class="table bordered-table text-center" id="credit_note_invoice_table">
                                                <thead>
                                                    <tr>
                                                        <th scope="col no-spinner" class="text-center">Product Name</th>
                                                        <th scope="col" class="text-center">SKU</th>
                                                        <th scope="col" class="text-center">Unit Price ($)</th>
                                                        <th scope="col" class="text-center">Qty</th>
                                                        <th scope="col" class="text-center">GST ($)</th>
                                                        <th scope="col" class="text-center">GST Total ($)</th>
                                                        <th scope="col" class="text-center">Price ($)</th>
                                                        <th scope="col" class="text-center">Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                </tbody>
                                            </table>
                                        </div>

                                        <div>
                                            <button type="button" id="add_existing_item" class="btn btn-sm btn-primary-600 radius-8 d-inline-flex align-items-center gap-1 mt-1">
                                                <iconify-icon icon="simple-line-icons:plus" class="text-xl"></iconify-icon>
                                                Add New
                                            </button>
                                        </div>

                                        <div class="d-flex flex-wrap justify-content-between gap-3 mt-24">
                                            <div>
                                                <p class="text-sm mb-0 text-primary-light fw-semibold" id="sales_name_field"></p>
                                                <p class="text-sm mb-0 text-primary-light fw-semibold mt-2" id="cn_field_by"></p>
                                                <p class="text-sm mb-0 mt-5">Thanks for your business</p>
                                            </div>
                                            <div>
                                                <table class="text-sm">
                                                    <tbody>
                                                        <tr>
                                                            <td class="pe-64">CN sub total ($):</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="cn_sub_total">$0</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td class="pe-64 pb-4">CN total tax ($):</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold pb-4" id="cn_sub_total_tax">$0</span>
                                                            </td>
                                                        </tr>
                                                        <tr class="border-bottom">
                                                            <td class="pe-64 text-primary-light fw-semibold pt-4 pb-4">CN total amount:</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold  pt-4 pb-4" id="cn_total_amount">$0</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 pt-4">Invoice total amount ($):</td>
                                                            <td class="pe-16">
                                                                <span class="text-primary-light fw-semibold" id="invoice_total_amount">$0</span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="pe-48 border-bottom pb-4 text-end mt-3">
                                                                <span class="text-primary-light fw-semibold" id="maths_here">0.00</span>
                                                            </td>
                                                            <td class="pe-16 border-bottom pb-4">
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class="pe-64 pt-4">
                                                                <span class="text-primary-light fw-semibold">Invoice new total ($):</span>
                                                            </td>
                                                            <td class="pe-16 pt-4">
                                                                <span class="text-primary-light fw-semibold" id="final_total_cn_amount">$0</span>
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
                                    <th scope="col" class="text-center">Unit Price ($)</th>
                                    <th scope="col" class="text-center">Invoice Qty</th>
                                    <th scope="col" class="text-center">Unit GST ($)</th>
                                    <th scope="col" class="text-center">CreditNote Qty</th>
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
        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;
        getInvoiceCreditNoteById(invoiceId)
        console.log(invoiceId, "👈 Inv");
    })


    function open_pdf_invoice() {
        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;
        window.open(`view_credit_note/${invoiceId}`, '_blank');
    }

    function getInvoiceCreditNoteById(invoiceId) {
        $.ajax({
            url: `get_credit_note_all/${invoiceId}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response) {
                    console.log(response, '👈 get values');

                    console.log(response.data, 'data data');

                    console.log(response.data.credit_note_no, 'credit_note_no');


                    $('#invoice_id').text(response.data.credit_note_no);
                    $('#invoice_issued').text('Invoice Date:' + response.data.invoice_date);
                    $('#cn_gen_date').text('CN Date:' + response.data.cn_created_date);


                    $('#company_logo').attr('src', response.data.invoice_company_logo);
                    $('#company_name').text(response.data.invoice_company_name);
                    $('#company_address').text(response.data.invoice_company_address);
                    $('#company_ph_number').text(response.data.invoice_company_ph_number);

                    $('#invoice_id_cn').text(response.data.invoice_name);
                    $('#main_invoice_id').text(response.data.id);

                    $('#customer_name').text(response.data.customer_name);
                    $('#customer_address').text(response.data.customer_address);
                    $('#customer_ph_number').text(response.data.customer_ph_number);
                    $('#sales_name_field').text(response.data.invoice_sales_name);
                    $('#invoice_total_amount').text(`$${response.data.invoice_amount}`);

                    let creditNoteTable = $('#credit_note_invoice_table').DataTable();
                    creditNoteTable.clear();
                    response.data.items.forEach(function(item, index) {
                        let row = invoiceTable.row.add({
                            product_name: `<div id="product_name">${item.product_name}</br><span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${item.item_category}</span></div>`,
                            sku: item.item_sku,
                            unit_price: item.unit_price,
                            qty: item.qty,
                            gst: `<div class="total_tax" id="total_tax">${item.unit_gst}</div>`,
                            price: `<div class="price_total_amount" id="price_total_amount">${item.qty * item.unit_price}</div>`,
                            gst_total: `<div class="gst_total_amount" id="gst_total_amount">${item.unit_gst}</div>`,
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

                } else {
                    console.log('Error');
                }
            },
            error: function() {
                console.log("Error in the getInvoiceCreditNoteById");
            }
        });
    }


    function remove_item(id) {

        let table = $('#credit_note_invoice_table').DataTable();
        $('#credit_note_invoice_table tbody tr').each(function() {
            if ($(this).attr('data-id') == id) {
                table.row(this).remove().draw(false);
            }
        });


        $.ajax({
            url: 'remove_credit_note_items',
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


    function getTotal() {

        let totalGST = 0;
        $('.gst_total_amount').each(function() {
            const value = parseFloat($(this).text()) || 0;
            totalGST += value;
        });

        let CnSubTotal = 0;
        $('.price_total_amount').each(function() {
            const value = parseFloat($(this).text()) || 0;
            CnSubTotal += value;
        });


        $('#cn_sub_total_tax').text('$' + totalGST);
        $('#cn_sub_total').text('$' + CnSubTotal);

        console.log(totalGST + CnSubTotal);

        const invoice_amt = $('#invoice_total_amount').text().replace(/[$,]/g, '');

        $('#maths_here').text(`$${invoice_amt} - $${(CnSubTotal + totalGST)}`);

        $('#final_total_cn_amount').text(`$${invoice_amt - (CnSubTotal + totalGST)}`);


        $('#cn_total_amount').text(`$` + (totalGST + CnSubTotal));

    }

    const invoiceId = <?= json_encode($invoice_id ?? null) ?>;
    $('#add_existing_item').on('click', function() {
        console.log('🚀');
        $('#add_product_invoices').modal('show');
        inventory_items()
    });

    var product_item_data_table;

    function inventory_items() {


        if ($.fn.DataTable.isDataTable('#product_item_data_table')) {
            $('#product_item_data_table').DataTable().clear().destroy();
        }



        product_item_data_table = $('#product_item_data_table').DataTable({
            "ajax": {
                url: `/credit_note/get_credit_note_items/${invoiceId}`,
                type: 'GET',
            },
            "lengthChange": false,
            searching: true,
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
                    return `<div>${full['product_sku']}</div>`;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['unit_price']}</div>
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
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['unit_gst']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">
                        <input type="number" class="form-control h-46-px bg-neutral-50 radius-12 no-spinner" placeholder="Enter CN Qty" min=0 max=${full['qty']} oninput="this.classList.toggle('is-invalid', this.value > this.max || this.value < this.min); document.getElementById('${full['id']}_add_btn').disabled = (this.value > this.max || this.value < this.min || this.value==='')">
                        </div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                            <div class="fs-6 text-center">
                            <button id="${full['id']}_add_btn" onclick="add_data_table(this)" class="btn btn-sm btn-success-600 radius-8 d-inline-flex align-items-center gap-1">
                            <i class="ri-add-circle-line"></i>
                            Add
                        </button>
                        </div>
                            `;
                }
            }]
        });

    }


    const invoiceTable = $('#credit_note_invoice_table').DataTable({
        searching: false,
        paging: false,
        info: false,
        sorting: false,
        columns: [{
                data: 'product_name',
                sorting: false,
                className: 'product-name-col'
            }, // Product Name
            {
                data: 'sku',
                sorting: false,
            }, // SKU
            {
                data: 'unit_price',
                sorting: false,
            }, // Unit Price (RM)
            {
                data: 'qty',
                sorting: false,
            }, // Qty
            {
                data: 'gst',
                sorting: false,
            }, // GST (RM) // Price (RM)
            {
                data: 'gst_total',
                sorting: false,
            }, // GST Total (RM)
            {
                data: 'price',
                sorting: false,
            },
            {
                data: 'action',
                orderable: false,
                searchable: false,
                sorting: false,
            } // Action
        ],
        // optional polish
        pageLength: 10,
        ordering: true
    });


    function get_credit_note_items() {

    }


    function add_data_table(btn) {
        const row = $(btn).closest('tr');
        const sourceTable = $('#product_item_data_table').DataTable();
        const data = sourceTable.row(row).data();
        const qtyInput = row.find('input[type="number"]');
        const enteredQty = qtyInput.val();

        console.log(data, 'data');
        console.log(row, 'row');
        console.log(enteredQty, 'enteredQty');


        if (enteredQty) {
            console.log('❌');
            qtyInput.removeClass('is-invalid');
            invoiceTable.row.add({
                product_name: `<div id="product_name">${data.product_name}</br>
                <span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${data.category}</span>
                <span class="text-secondary text-lowercase" style="font-size: 14px" id="inventory_item_id" hidden>${data.inventory_item_id}</span>
                </div>`,
                sku: data.product_sku,
                unit_price: data.unit_price,
                qty: enteredQty,
                gst: `<div class="total_tax" id="total_tax">${data.unit_gst}</div>`,
                gst_total: `<div class="gst_total_amount" id="gst_total_amount">${enteredQty * data.unit_gst}</div>`,
                price: `<div class="price_total_amount" id="price_total_amount">${enteredQty * data.unit_price}</div>`,
                action: `<td class="text-center"><button type="button" class="remove-row" onclick="remove_item_local(this)"><iconify-icon icon="ic:twotone-close" class="text-danger-main text-xl"></iconify-icon></button></td>`
            }).draw();
        } else {
            qtyInput.addClass('is-invalid');

            // Optional: show inline feedback message if using invalid-feedback div
            if (qtyInput.next('.invalid-feedback').length === 0) {
                qtyInput.after(`<div class="invalid-feedback">Please enter a valid quantity</div>`);
            }
        }

        let total = invoiceTable.rows({
                search: 'applied'
            }).nodes().to$()
            .find('.price_total_amount')
            .toArray()
            .reduce((acc, el) => acc + (parseFloat($(el).text()) || 0), 0);

        $('#cn_sub_total').text(`$${total}`)


        let total_gst = invoiceTable.rows({
                search: 'applied'
            }).nodes().to$()
            .find('.gst_total_amount')
            .toArray()
            .reduce((acc, el) => acc + (parseFloat($(el).text()) || 0), 0);

        $('#cn_sub_total_tax').text(`$${total_gst}`);

        $('#cn_total_amount').text(`$${total + total_gst}`);

        const invoice_amt = $('#invoice_total_amount').text().replace(/[$,]/g, '');
        console.log(invoice_amt, '👈');

        $('#maths_here').text(`$${invoice_amt} - $${(total + total_gst)}`);

        $('#final_total_cn_amount').text(`$${invoice_amt - (total + total_gst)}`);

    }

    function remove_item_local(btn) {
        let table = $('#credit_note_invoice_table').DataTable();
        let row = $(btn).closest('tr');

        table.row(row).remove().draw(false);
    }

    // Strip HTML tags & trim
    function stripHtml(str) {
        return String(str).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
    }

    // Convert numeric-looking strings to Number, else return original string
    function toNumberIfNumeric(val) {
        const s = String(val).replace(/[$,]/g, '').trim();
        return s !== '' && !isNaN(s) ? Number(s) : val;
    }


    function save_cn_item() {

        const rawData = invoiceTable.rows().data().toArray();

        function cleanInvoiceData(rawData) {
            return rawData.map(row => {
                const tempDiv = document.createElement('div');
                tempDiv.innerHTML = row.product_name;
                const productName = tempDiv.querySelector('#product_name')?.childNodes[0]?.textContent.trim() || '';

                const inventoryItemId = tempDiv.querySelector('#inventory_item_id')?.childNodes[0]?.textContent.trim() || '';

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
                    inventory_item_id: inventoryItemId,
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
        console.log(cleanedData, '🥲');

        // Send to backend
        payload = {
            credit_note_id: invoiceId,
            credit_note_no: $('#invoice_id').text(),
            invoice_id: $('#main_invoice_id').text(),
            invoice_number: $('#invoice_id_cn').text(),
            invoice_date: $('#invoice_issued').text(),
            credit_note_items: cleanedData,
            invoice_new_total: $('#final_total_cn_amount').text().replace(/[^0-9.]/g, ''),
            credit_note_total: $('#cn_total_amount').text().replace(/[^0-9.]/g, ''),
        };

        $.ajax({
            url: '/credit_note/update_credit_note_item',
            method: 'POST',
            contentType: 'application/json',
            data: JSON.stringify(payload),
            success: function(response) {

                Swal.fire({
                    title: 'Successfully Updated Item',
                    icon: 'success',
                    timer: 1500,
                    customClass: {
                        title: 'swal2-custom-title',
                        confirmButton: 'swal2-custom-confirm',
                        cancelButton: 'swal2-custom-cancel-confirm',
                        popup: 'swal2-custom-popup'
                    }
                });
            },
            error: function(response) {
                Swal.fire({
                    title: "Failed to update credit note",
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
</script>
<?= $this->endSection() ?>