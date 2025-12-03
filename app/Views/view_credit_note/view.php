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

</head>

<body>
    <style>
        .invoice-preview {
            width: 210mm;
            min-height: 297mm;
            margin: auto;
            background: white;
            margin: 0px;
        }
    </style>
    <div>
        <?= view('header') ?>


        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Credit Note View</h6>
            </div>

            <div class="card">
                <div class="card-header">
                    <div class="d-flex flex-wrap align-items-center justify-content-end gap-2">

                        <button onclick="downloadInvoiceOrder()" class="btn btn-sm btn-warning radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="solar:download-linear" class="text-xl"></iconify-icon>
                            Download
                        </button>

                        <button id="edit_cn_btn" class="btn btn-sm btn-success radius-8 d-inline-flex align-items-center gap-1">
                            <iconify-icon icon="uil:edit" class="text-xl"></iconify-icon>
                            Edit
                        </button>

                        <button type="button" class="btn btn-sm btn-danger radius-8 d-inline-flex align-items-center gap-1" onclick="printInvoice()">
                            <iconify-icon icon="basil:printer-outline" class="text-xl"></iconify-icon>
                            Print
                        </button>

                    </div>
                </div>
                <div class="card-body py-40">
                    <div class="row justify-content-center">
                        <div class="invoice-preview">
                            <div class="col-lg-12" id="invoice">
                                <div class="shadow-4 border radius-8">
                                    <h3 class="w-full d-flex justify-content-center mt-2">CREDIT NOTE</h3>
                                    <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom">
                                        <div>
                                            <h3 class="text-xl" id="invoice_id">No Invoice Id</h3>
                                            <p class="mb-1 text-sm" id="invoice_issued">No Issued Date</p>
                                            <p class="mb-0 text-sm" id="cn_gen_date">No Due Date</p>
                                        </div>
                                        <div>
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
                                                <h6 class="text-md">Issus For:</h6>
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
                                        </div>

                                        <div class="mt-24">
                                            <div class="table-responsive scroll-sm">
                                                <table class="table bordered-table text-center text-sm" id="credit_note_invoice_table">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="text-sm text-center">Product Name</th>
                                                            <th scope="col" class="text-sm text-center">SKU</th>
                                                            <th scope="col" class="text-sm text-center">Unit Price</th>
                                                            <th scope="col" class="text-sm text-center">Qty</th>
                                                            <th scope="col" class="text-sm text-center">GST ($)</th>
                                                            <th scope="col" class="text-sm text-center">GST Total ($)</th>
                                                            <th scope="col" class="text-sm text-center">Price ($)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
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

</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;
        getInvoiceCreditNoteById(invoiceId)
    })




    $('#edit_cn_btn').on('click', function() {
        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;
        window.open(`/credit_note/${invoiceId}`, '_blank');
    });


    function getInvoiceCreditNoteById(invoiceId) {
        $.ajax({
            url: "<?= site_url('credit_note/get_credit_note_all') ?>/" + invoiceId,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response) {

                    $('#invoice_id').text(response.data.credit_note_no);
                    $('#invoice_issued').text(response.data.invoice_date);
                    $('#cn_gen_date').text(response.data.cn_created_date);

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
                            product_name: `<div id="product_name text-center">${item.product_name}</br><span class="text-secondary text-lowercase" style="font-size: 14px" id="product_category">${item.item_category}</span></div>`,
                            sku: item.item_sku,
                            unit_price: `<div class="text-center">${item.unit_price}</div>`,
                            qty: `<div class="text-center">${item.qty}</div>`,
                            gst: `<div class="total_tax text-center" id="total_tax">${item.unit_gst}</div>`,
                            price: `<div class="price_total_amount text-center" id="price_total_amount">${item.qty * item.unit_price}</div>`,
                            gst_total: `<div class="gst_total_amount text-center" id="gst_total_amount">${item.unit_gst}</div>`,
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

    function printInvoice() {
        $('#invoice .border').removeClass('border');
        const element = document.getElementById('invoice');

        html2pdf().from(element).set({
            margin: 0,
            html2canvas: {
                scale: 2,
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

    function downloadInvoiceOrder() {
        $('#invoice .border').removeClass('border');
        const cleanFileName = $('#invoice_id').text().replace(/^#\s*/, '').trim();

        const element = document.getElementById('invoice');
        html2pdf().from(element).set({
            margin: [10, 0, 10, 0],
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



    const invoiceTable = $('#credit_note_invoice_table').DataTable({
        searching: false,
        paging: false,
        info: false,
        columns: [{
                data: 'product_name',
                sorting: false,
            }, // Product Name
            {
                data: 'sku',
                sorting: false
            }, // SKU
            {
                data: 'unit_price',
                sorting: false,
                width: "80px"
            }, // Unit Price ($)
            {
                data: 'qty',
                sorting: false,
                width: "80px"
            }, // Qty
            {
                data: 'gst',
                sorting: false,
                width: "80px"
            }, // GST ($) // Price ($)
            {
                data: 'gst_total',
                sorting: false,
                width: "100px"
            }, // GST Total ($)
            {
                data: 'price',
                sorting: false,
                width: "80px"
            }
        ],
        // optional polish
        pageLength: 10,
        ordering: true,
        sorting: false
    });




    // Strip HTML tags & trim
    function stripHtml(str) {
        return String(str).replace(/<[^>]*>/g, '').replace(/\s+/g, ' ').trim();
    }

    // Convert numeric-looking strings to Number, else return original string
    function toNumberIfNumeric(val) {
        const s = String(val).replace(/[$,]/g, '').trim();
        return s !== '' && !isNaN(s) ? Number(s) : val;
    }
</script>
<?= $this->endSection() ?>