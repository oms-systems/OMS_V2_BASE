<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoice Page</title>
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
                <h6 class="fw-semibold mb-0">Invoice View</h6>
                <ul class="d-flex align-items-center gap-2">
                    <li class="fw-medium">
                        <a href="index.html" class="d-flex align-items-center gap-1 hover-text-primary">
                            <iconify-icon icon="solar:home-smile-angle-outline" class="icon text-lg"></iconify-icon>
                            Dashboard
                        </a>
                    </li>
                    <li>-</li>
                    <li class="fw-medium">Invoice View</li>
                </ul>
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
                    <div class="row justify-content-center">
                        <div class="invoice-preview">
                            <div class="col-lg-12" id="invoice">
                                <div class="shadow-4 border radius-8" id="invoice_table_full">
                                    <div class="p-20 d-flex flex-wrap justify-content-between gap-3 border-bottom" id="header_invoice_page">
                                        <div style="width: 280px;">
                                            <h3 class="text-xl" id="invoice_id">No Invoice Id</h3>
                                            <p class="mb-1 text-sm" id="invoice_issued">No Issued Date</p>
                                            <p class="mb-1 text-sm" id="exp_delivery_date">No Issued Date</p>
                                        </div>
                                        <div>
                                            <img src="" alt="image" class="mb-8" style="max-width: 100px;" id="company_logo_img">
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
                                                            <td class="ps-8" id="customer_name">No Name</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Address :</td>
                                                            <td class="ps-8" id="customer_address">No Address</td>
                                                        </tr>
                                                        <tr>
                                                            <td>Phone number :</td>
                                                            <td class="ps-8" id="customer_ph_number">No number</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="mt-24">
                                            <div class="table-responsive scroll-sm">
                                                <table class="table bordered-table text-sm" id="invoice_product_list">
                                                    <thead>
                                                        <tr>
                                                            <th scope="col" class="text-sm text-center" style="width: 130px;">Product Name</th>
                                                            <th scope="col" class="text-sm text-center" style="width: 110px;">SKU</th>
                                                            <th scope="col" class="text-sm text-center" style="width: 100px;">Unit Price ($)</th>
                                                            <th scope="col" class="text-sm">Qty</th>
                                                            <th scope="col" class="text-sm">GST ($)</th>
                                                            <th scope="col" class="text-end text-sm">Price ($)</th>
                                                            <th scope="col" class="text-center text-sm" style="width: 100px;">GST Total ($)</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>

                                        <div class="d-flex flex-wrap justify-content-between gap-3 mt-25">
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
                                                                <span class="text-primary-light fw-semibold" id="subtotal_invoice_amount">RM 0</span>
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
                                                                <span class="text-primary-light fw-semibold" id="shipping_invoice_amount">RM 0.00</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 border-bottom">Discount:</td>
                                                            <td class="pe-16 border-bottom">
                                                                <span class="text-primary-light fw-semibold" id="discount_invoice_amount">RM 0.00</span>
                                                            </td>
                                                        </tr>

                                                        <tr>
                                                            <td class="pe-64 pt-4">
                                                                <span class="text-primary-light fw-semibold">Total:</span>
                                                            </td>
                                                            <td class="pe-16 pt-4">
                                                                <span class="text-primary-light fw-semibold" id="total_invoice_amount">RM 0</span>
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>


                                        <div class="text-sm">
                                            <h6 style="margin-top: 0;">Bank Details</h6>
                                            <p class="text-primary-light m-0 p-0">Bank: OCBC Bank (Malaysia) Berhad</p>
                                            <p class="text-primary-light m-0 p-0">Account Name: XENO LIVING SDN. BHD.</p>
                                            <p class="text-primary-light m-0 p-0">Account Number: 7101381694</p>
                                            <p class="text-primary-light m-0 p-0">Branch Code: 710</p>
                                            <p class="text-primary-light m-0 p-0">Branch Address: 1 Jalan Ibrahim, 80000 Johor Bahru, Johor Darul Takzim</p>
                                            <p class="text-primary-light m-0 p-0">SWIFT Code: OCBCMYKL</p>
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
    <!-- For the PDF exports -->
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
    let companyDetails = {};
    $(document).ready(function() {
        const invoiceId = <?= json_encode($invoice_id ?? null) ?>;

        if (invoiceId) {
            $.ajax({
                url: `/view_invoice/get_invoice_data/${invoiceId}`,
                type: 'GET',
                data: {
                    id: invoiceId
                },
                success: function(response) {

                    console.log(response.data, '👈');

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

                    companyDetails = {
                        name: response.data[0].company_name,
                        address: response.data[0].company_address,
                        phone: response.data[0].company_ph_number,
                        logo: response.data[0].company_logo
                    };

                    $('#company_logo_img').attr('src', response.data[0].company_logo);
                    $('#company_name').text(response.data[0].company_name);
                    $('#company_address').text(response.data[0].company_address);
                    $('#company_ph_number').text(response.data[0].company_ph_number);



                    $('#discount_invoice_amount').text(`-$` + response.data[0].discount);
                    $('#shipping_invoice_amount').text(`$` + response.data[0].shipping);
                    $('#subtotal_invoice_amount').text(`$` + response.data[0].subtotal);

                    let html = '';
                    response.data[0].items.forEach(function(item, index) {
                        html += `<tr>
                          <td>${index + 1} | ${item.product_name}</td>
                          <td class="text-center">${item.product_sku}</td>
                          <td class="text-center">${item.amount}</td>
                          <td class="text-center">${item.qty}</td>
                          <td class="text-center">${item.unit_gst}</td>
                          <td class="text-center">${item.qty * item.amount}</td>
                          <td class="text-center gst_total_amount">${item.total_gst}</td>
                        </tr>
                       `;
                    });

                    $('#invoice_product_list tbody').html(html);
                    getTotal();
                }
            });
        } else {
            console.log('No invoice_id found in URL');
        }
    });

    const invoiceId = <?= json_encode($invoice_id ?? null) ?>;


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

            console.log(pdfUrl, 'pdfUrl');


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

    async function generateInvoicePDF(action = 'download') {
        $('#invoice_table_full').removeClass('border');

        console.log('🚀 Button Clicked');

        const element = document.getElementById('invoice');
        const invoiceNumber = $('#invoice_id').text().replace(/^#\s*/, '').trim();
        const cleanFileName = `Invoice-${invoiceNumber}.pdf`;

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

    function extractNumber(val) {
        return parseFloat(val.replace(/[^\d.-]/g, '')) || 0;
    }


    function getTotal() {

        let totalGST = 0;
        $('.gst_total_amount').each(function() {
            const value = parseFloat($(this).text()) || 0;
            totalGST += value;
        });

        $('#subtotal_tax_amount').text('$' + totalGST);

        let subtotal = extractNumber($('#subtotal_invoice_amount').text());
        let shipping = extractNumber($('#shipping_invoice_amount').text());
        let tax = extractNumber($('#subtotal_tax_amount').text());
        let discount = $('#discount_invoice_amount').text().replace(/[^0-9.]/g, '');

        // console.log(discount, 'discount');


        $('#total_invoice_amount').text(`$ ` + ((subtotal + shipping + tax) - discount));

    }

    function edit_invoice() {
        window.location.href = '/edit_invoice?invoice_id=' + invoiceId;
    }
</script>
<?= $this->endSection() ?>