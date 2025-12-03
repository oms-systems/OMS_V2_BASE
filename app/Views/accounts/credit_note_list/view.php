<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Credit Note List</title>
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
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Credit Note List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_purchase_order_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i><i class="ri-file-add-line"></i> Create Purchase Order</a>
                    </div>
                </div>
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


        <!-- CREATE PURCHASE ORDER MODAL -->
        <div class="modal fade" id="create_purchase_order_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Purchase Order</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="create_purchase_order_form" autocomplete="off" method="post" action="controller/purchase_order/create_purchase_order.php">

                            <div class="row">

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor</label>
                                    <select id="vendor_company" class="ts-height-adjust radius-8" placeholder="Select a Vendor Company" style="width: 100%;"></select>
                                </div>

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Bill to</label>
                                    <select id="bill_to_company" class="ts-height-adjust radius-8 fs-1" placeholder="Select a Bill to Company" style="width: 100%;"></select>
                                </div>

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Ship to</label>
                                    <select id="ship_to_company" class="ts-height-adjust radius-8" placeholder="Select a Ship to Company" style="width: 100%;"></select>
                                </div>

                                <div class="col-12 mb-0">
                                    <label class="form-label fw-semibold text-primary-light text-lg mb-8">VENDOR</label>
                                    <hr>
                                </div>


                                <div class="col-md-4 mb-20 mt-10">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor Name</label>
                                    <div class="position-relative">
                                        <input id="vendor_company_id" name="vendor_company_id" class="form-control" placeholder="vendor company name" required hidden />
                                        <input id="vendor_email" name="vendor_email" class="form-control" placeholder="vendor company name" required hidden />
                                        <input id="vendor_company_name" name="vendor_company_name" class="form-control" placeholder="vendor company name" required />
                                    </div>
                                </div>



                                <div class="col-md-8 mb-20 mt-10">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor Address</label>
                                    <div class="position-relative">
                                        <input id="vendor_company_address" name="vendor_company_address" class="form-control" placeholder="vendor address" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor Contact Name</label>
                                    <div class="position-relative">
                                        <input id="vendor_contact_name" name="vendor_contact_name" class="form-control" placeholder="vendor contact name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor Contact Ph Num</label>
                                    <div class="position-relative">
                                        <input id="vendor_contact_ph_num" name="vendor_contact_ph_num" class="form-control" placeholder="vendor phone number" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Vendor GST Number</label>
                                    <div class="position-relative">
                                        <input id="vendor_gst_number" name="vendor_gst_number" class="form-control" placeholder="vendor gst number" required />
                                    </div>
                                </div>

                                <div class="col-12 mb-0">
                                    <label class="form-label fw-semibold text-primary-light text-lg mb-8">BILL TO</label>
                                    <hr>
                                </div>


                                <div class="col-md-4 mb-20 mt-10">
                                    <label for="bill_to_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Bill to Name</label>
                                    <div class="position-relative">
                                        <input id="bill_to_id" name="bill_to_id" class="form-control" placeholder="bill to" required hidden />
                                        <input id="bill_to_company_name" name="bill_to_company_name" class="form-control" placeholder="bill to company name" />
                                    </div>
                                </div>

                                <div class="col-md-8 mb-20 mt-10">
                                    <label for="bill_to_company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Bill to Address</label>
                                    <div class="position-relative">
                                        <input id="bill_to_company_address" name="bill_to_company_address" class="form-control" placeholder="bill to address" style="--placeholder-color: red;" />
                                    </div>
                                </div>

                                <div class="col-12 mb-0">
                                    <label class="form-label fw-semibold text-primary-light text-lg mb-8">SHIP TO</label>
                                    <hr>
                                </div>


                                <div class="col-md-4 mb-20 mt-10">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Ship to Name</label>
                                    <div class="position-relative">
                                        <input id="ship_to_id" name="ship_to_id" class="form-control" placeholder="ship to" required hidden />
                                        <input id="ship_to_company_name" name="ship_to_company_name" class="form-control" placeholder="ship to company name" />
                                    </div>
                                </div>


                                <div class="col-md-8 mb-20 mt-10">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Ship to Address</label>
                                    <div class="position-relative">
                                        <input id="ship_to_company_address" name="ship_to_company_address" class="form-control" placeholder="ship to address" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20 mt-10">
                                    <label for="ship_company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Expected Delivery date</label>
                                    <div class="position-relative">
                                        <input type="text" id="ship_to_ph_number" name="ship_to_ph_number" class="form-control" hidden />
                                        <input type="text" id="ship_to_email" name="ship_to_email" class="form-control" hidden />
                                        <input type="text" id="bill_to_email" name="bill_to_email" class="form-control" hidden />
                                        <input type="text" id="bill_to_ph_number" name="bill_to_ph_number" class="form-control" hidden />
                                        <input type="date" id="delivery_date" name="delivery_date" class="form-control" placeholder="Enter delivery date" required />
                                    </div>
                                </div>

                                <div class="col-4 mb-20 mt-10">
                                    <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Receiver Name</label>
                                    <input type="text" id="receiver_name" name="receiver_name" class="form-control" required />
                                </div>


                                <div class="col-12 mb-20">
                                    <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Purchase Order Remark</label>
                                    <textarea id="purchase_order_remark" name="purchase_order_remark" class="form-control text-secondary" id="desc" rows="4" cols="50" placeholder="enter purchase order remark" style="--placeholder-color: red;"></textarea>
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

        <!-- PAYMENT NOTE MODAL -->
        <div class="modal fade" id="payment_note_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0 justify-content-between">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Payment Note List</h1>

                        <div class="d-flex gap-3">
                            <button id="new_payment_modal_btn" type="button" class="btn btn-primary-600 radius-8 px-10 py-11 d-flex align-items-center gap-2">
                                <iconify-icon icon="dashicons:plus-alt" class="text-xl"></iconify-icon> Add Payment Note
                            </button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                    </div>
                    <div class="modal-body p-0">
                        <div class="table-responsive">
                            <table class="table bordered-table mb-0 w-100 px-3" id="payment_notes_table">
                                <thead>
                                    <tr>
                                        <th scope="col text-center">ID</th>
                                        <th scope="col">Invoice No</th>
                                        <th scope="col">Total ($)</th>
                                        <th scope="col">Payed ($)</th>
                                        <th scope="col">Balance ($)</th>
                                        <th scope="col">Payed Date</th>
                                        <th scope="col">Method</th>
                                        <th scope="col">Received By</th>
                                        <th scope="col">Remark</th>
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

        <!-- NEW PAYMENT NOTE MODAL -->
        <div class="modal fade" id="new_credit_note_add_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create New Payment Note</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="credit_note_create_form" autocomplete="off">

                            <div class="row">

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice No</label>
                                    <input id="pn_invoice_id" name="pn_invoice_id" type="text" class="form-control radius-8" hidden required>
                                    <input id="pn_invoice_number" name="pn_invoice_number" type="text" class="form-control radius-8" readonly required>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="pn_invoice_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Date</label>
                                    <div class="position-relative">
                                        <input id="pn_invoice_date" name="pn_invoice_date" class="form-control" readonly />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="pn_customer_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Name</label>
                                    <div class="position-relative">
                                        <input id="pn_customer_id" name="pn_customer_id" type="text" class="form-control radius-8" hidden>
                                        <input id="pn_customer_name" name="pn_customer_name" class="form-control" readonly />
                                    </div>
                                </div>


                                <div class="col-md-3 mb-20">
                                    <label for="pn_payment_mode_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Mode</label>
                                    <div class="position-relative">
                                        <select name="pn_payment_mode_select" id="pn_payment_mode_select" class="form-select" required>
                                            <option value="cash">Cash</option>
                                            <option value="bank_transfer">Bank Transfer</option>
                                            <option value="atome">Atome</option>
                                            <option value="credit_card">Credit Card</option>
                                            <option value="touch_and_go">Touch and Go</option>
                                            <option value="duitnow">Duitnow</option>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-3 mb-20">
                                    <label for="pn_invoice_total_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Total Amount</label>
                                    <div class="position-relative">
                                        <input id="pn_invoice_total_amount" class="form-control" name="pn_invoice_total_amount" readonly />
                                    </div>
                                </div>

                                <div class="col-md-3 mb-20">
                                    <label class="form-label">Amount Paying</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-base">
                                            <iconify-icon icon="streamline:dollar-coin-remix"></iconify-icon>
                                        </span>
                                        <input id="pn_amount_payed" name="pn_amount_payed" type="number" class="form-control flex-grow-1" placeholder="Enter $" required>
                                    </div>
                                </div>


                                <div class="col-md-3 mb-20">
                                    <label for="pn_invoice_balance" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Balance</label>
                                    <div class="position-relative">
                                        <input id="pn_invoice_balance" class="form-control" name="pn_invoice_balance" readonly />
                                    </div>
                                </div>




                                <div class="col-md-12 mb-20">
                                    <label for="pn_payment_image" class="form-label fw-semibold text-primary-light text-sm mb-8">Payment Image</label>
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="uploaded-imgs-container d-flex gap-3 flex-wrap"></div>

                                        <label class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file-multiple">
                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                            <span class="fw-semibold text-secondary-light">Upload</span>
                                            <input id="upload-file-multiple" type="file" hidden multiple>
                                        </label>
                                    </div>
                                </div>

                                <div class="col-12 mb-20">
                                    <label for="pn_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Remark</label>
                                    <input id="pn_invoice_sales_id" name="pn_invoice_sales_id" type="text" class="form-control radius-8" hidden>
                                    <input id="pn_invoice_sales_name" name="pn_invoice_sales_name" type="text" class="form-control radius-8" hidden>
                                    <input id="pn_invoice_company_name" name="pn_invoice_company_name" type="text" class="form-control radius-8" hidden>
                                    <input id="pn_invoice_company_id" name="pn_invoice_company_id" type="text" class="form-control radius-8" hidden>

                                    <textarea id="pn_remark" name="pn_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Remark"></textarea>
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


        <!-- CREDIT NOTE MODAL -->
        <div class="modal fade" id="credit_note_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0 justify-content-between">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Credit Note List</h1>

                        <div class="d-flex gap-3">
                            <button id="new_credit_note_btn" type="button" class="btn btn-primary-600 radius-8 px-10 py-11 d-flex align-items-center gap-2">
                                <iconify-icon icon="dashicons:plus-alt" class="text-xl"></iconify-icon> Add Credit Note
                            </button>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                    </div>
                    <div class="modal-body p-0">
                        <div class="table-responsive">
                            <table class="table bordered-table mb-0 w-100 px-3" id="payment_notes_table">
                                <thead>
                                    <tr>
                                        <th scope="col text-center">ID</th>
                                        <th scope="col">CreditNote No</th>
                                        <th scope="col">Total ($)</th>
                                        <th scope="col">Payed ($)</th>
                                        <th scope="col">Balance ($)</th>
                                        <th scope="col">Payed Date</th>
                                        <th scope="col">Method</th>
                                        <th scope="col">Received By</th>
                                        <th scope="col">Remark</th>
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

<?= $this->endSection() ?>