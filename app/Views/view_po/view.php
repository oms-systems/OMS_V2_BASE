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
    <style>
        .invoice-preview {
            width: 210mm;
            /* A4 width */
            min-height: 297mm;
            /* A4 height */
            margin: auto;
            background: white;
            margin: 0px;
        }

        #invoice table thead {
            display: table-header-group;
        }

        #invoice table tr {
            page-break-inside: avoid;
        }
    </style>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0" id="header_info"></h6>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">
                        <a onclick="generateInvoicePDF('download')" class="btn btn-sm btn-warning radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="solar:download-linear" class="text-xl"></iconify-icon>
                            Download
                        </a>
                        <a onclick="edit_invoice()" class="btn btn-sm btn-success radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="uil:edit" class="text-xl"></iconify-icon>
                            Edit
                        </a>
                        <button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1" onclick="generateInvoicePDF('print')">
                            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
                            Print
                        </button>
                    </div>
                </div>
                <div class="card-body py-40">
                    <div class="row justify-content-center" id="invoice">
                        <div class="invoice-preview">
                            <div class="col-lg-12" id="invoice">
                                <div class="shadow-4 border radius-8" id="invoice_table_full">
                                    <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom" id="header_invoice_page">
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
                                                <table class="table bordered-table text-sm" id="invoice_table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="text-sm text-center" style="width: 100px;">Product Name</th>
                                                            <th scope="col" class="text-sm text-center" style="width: 100px;">SKU</th>
                                                            <th scope="col" class="text-sm text-center" style="width: 100px;">Unit Price ($)</th>
                                                            <th scope="col" class="text-sm text-center">Qty</th>
                                                            <th scope="col" class="text-sm text-center">Total Price ($)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <!-- <div>
                                            <button type="button" id="addRow" class="btn btn-sm btn-primary-600 radius-8 d-inline-flex align-items-center gap-1 mt-1">
                                                <iconify-icon icon="simple-line-icons:plus" class="text-xl"></iconify-icon>
                                                Add New
                                            </button>
                                        </div> -->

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
    <script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js" integrity="sha512-GsLlZN/3F2ErC5ifS5QtgpiJtWd43JWSuIgh7mbzZ8zBps+dvLusV+eNQATqgA/HdeKFVgA5v3S/cIrLF7QnIg==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="
https://cdn.jsdelivr.net/npm/html2canvas@1.4.1/dist/html2canvas.min.js
"></script>

</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    $(document).ready(function() {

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


                    $('#header_info').text(`# Purchase Order ID ${response.data.purchase_order_no}`);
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

                    $('#discount_order_form_amount').text('-$' + response.data.total_discount);
                    $('#shipping_order_form_amount').text('$ ' + response.data.total_shipping_amount);



                    let invoiceTable = $('#invoice_table').DataTable();
                    invoiceTable.clear();
                    response.data.items.forEach(function(item, index) {
                        //console.log("item 👉", item);

                        let row = invoiceTable.row.add({
                            product_name: `<div id="product_name" data-category="${item.category}" data-internal_sku="${item.item_sku}" data-internal_product_id="${item.purchase_order_id}" data-brand="${item.brand}">${item.item_name}</br><span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${item.category}</span></div>`,
                            sku: item.item_sku == 'undefined' ? item.vendor_sku : item.item_sku,
                            unit_price: item.unit_price,
                            qty: item.qty,
                            price: `<div class="price_total_amount" id="price_total_amount">${item.qty * item.unit_price}</div>`,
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

        } else {
            console.log('No invoice_id found in URL');
        }
        $('#addRow').on('click', function() {
            inventory_items();
            $('#add_product_invoices').modal('show');
        })

    });



    function downloadInvoiceOrder() {
        $('#invoice .border').removeClass('border');
        const cleanFileName = $('#invoice_id').text().replace(/^#\s*/, '').trim();

        const element = document.getElementById('invoice');
        html2pdf().from(element).set({
            margin: [0, 0, 0, 0],
            filename: `${cleanFileName}.pdf`,
            html2canvas: {
                scale: 2
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            },
            pagebreak: {
                mode: ['avoid-all', 'css', 'legacy']
            }
        }).save();
    }

    function edit_invoice() {
        window.location.href = '/purchase_order/edit_po_order/' + purchaseOrderId;
    }


    function printInvoice() {
        $('#invoice .border').removeClass('border');
        const element = document.getElementById('invoice');

        html2pdf().from(element).set({
            margin: 0,
            html2canvas: {
                scale: 1.5,
                useCORS: true
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        }).outputPdf('blob').then(function(pdfBlob) {
            const pdfUrl = URL.createObjectURL(pdfBlob);
            window.open(pdfUrl);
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
            }
        ],
        columnDefs: [{
            targets: [1, 2, 3, 4],
            className: 'text-center'
        }, {
            targets: [0],
            className: 'text-start'
        }]
    });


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

        $('#subtotal_order_form_amount').text('$' + grandTotal);

        $('#total_order_form_amount').text(`$ ${(shipping_amount + grandTotal) - discount_amount}`);


    }


    function remove_item_local(btn) {
        let table = $('#invoice_table').DataTable();
        let row = $(btn).closest('tr');

        table.row(row).remove().draw(false);
    }


    async function generateInvoicePDF(action = 'download') {
        $('#invoice_table_full').removeClass('border');

        const element = document.getElementById('invoice');
        const invoiceNumber = $('#invoice_id').text().replace(/^#\s*/, '').trim();
        const cleanFileName = `PurchaseOrder-${invoiceNumber}.pdf`;


        const opt = {
            margin: [45, 5, 15, 5],
            // [top, left, bottom, right]
            filename: cleanFileName,
            image: {
                type: 'jpeg',
                quality: 0.98
            },
            html2canvas: {
                scale: 2,
                useCORS: true
            },
            jsPDF: {
                unit: 'mm',
                format: 'a4',
                orientation: 'portrait'
            }
        };

        const headerTemplate = document.getElementById('header_invoice_page');
        const headerCanvas = await html2canvas(headerTemplate, {
            scale: 2,
            useCORS: true
        });
        const headerImageData = headerCanvas.toDataURL('image/png');

        html2pdf().from(element).set(opt).toPdf().get('pdf').then(function(pdf) {

            const totalPages = pdf.internal.getNumberOfPages();
            const pageWidth = pdf.internal.pageSize.getWidth();
            const pageHeight = pdf.internal.pageSize.getHeight();
            const headerImgWidth = pageWidth - opt.margin[1] - opt.margin[3];


            for (let i = 1; i <= totalPages; i++) {
                pdf.setPage(i);

                if (i > 1) {
                    pdf.addImage(headerImageData, 'PNG', opt.margin[1], 0, headerImgWidth, 0);
                } else {
        
                    pdf.setFontSize(30);
                    pdf.setFont('helvetica', 'bold');
                    pdf.text('INVOICE', opt.margin[1], 25);
                }


               // footer this font dont change
                pdf.setFontSize(8);
                pdf.setFont('helvetica', 'normal');

               
                pdf.line(opt.margin[1], pageHeight - opt.margin[2] + 2, pageWidth - opt.margin[3], pageHeight - opt.margin[2] + 2);
                const footerText = `${companyDetails.name} | ${companyDetails.address} | ${companyDetails.phone}`;
                pdf.text(footerText, opt.margin[1], pageHeight - 10);

                // pg number
                const pageNumText = `Page ${i} of ${totalPages}`;
                const pageNumWidth = pdf.getStringUnitWidth(pageNumText) * pdf.internal.getFontSize() / pdf.internal.scaleFactor;
                pdf.text(pageNumText, pageWidth - opt.margin[3] - pageNumWidth, pageHeight - 10);
            }

        }).then(function() {
            
            if (action === 'download') {
                this.save();
            } else if (action === 'print') {
                this.output('blob').then(function(pdfBlob) {
                    const pdfUrl = URL.createObjectURL(pdfBlob);
                    window.open(pdfUrl);
                });
            }
        });
    }
</script>

<?= $this->endSection() ?>