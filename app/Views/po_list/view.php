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
        get_purchase_order_items();
        get_bill_to();
        get_vendor();
        get_ship_to();
    });


    // START
    $('#create_purchase_order_btn').on('click', function() {
        $('#create_purchase_order_modal').modal('show');
    })


    var invoiceCompany;

    function get_bill_to() {

        invoiceCompany = new TomSelect("#bill_to_company", {
            valueField: 'id',
            labelField: 'company_name',
            searchField: 'company_name',
            preload: true,
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onItemAdd: function(value, item) {
                const company = this.options[value];
                $('#bill_to_id').val(company.id);
                $('#bill_to_company_name').val(company.company_name);
                $('#bill_to_company_address').val(company.company_address);
                $('#bill_to_email').val(company.company_email);
                $('#bill_to_ph_number').val(company.company_ph_number);
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'company/get_all_items',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        callback(response);
                    },
                    error: function() {
                        callback();
                    }
                });
            }
        });
    }


    var getVendorCompany;

    function get_vendor() {

        getVendorCompany = new TomSelect("#vendor_company", {
            valueField: 'id',
            labelField: 'vendor_company_name',
            searchField: 'vendor_company_name',
            preload: true,
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onItemAdd: function(value, item) {
                const company = this.options[value];
                $('#vendor_company_id').val(company.id);
                $('#vendor_email').val(company.vendor_company_email);
                $('#vendor_company_name').val(company.vendor_company_name);
                $('#vendor_company_address').val(company.vendor_company_address);
                $('#vendor_company_id').val(company.id);
                $('#vendor_contact_ph_num').val(company.vendor_company_ph_num_01);
                $('#vendor_gst_number').val(company.vendor_gst_number);
                $('#vendor_contact_name').val(company.vendor_contact_name);
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'vendor/get_all_items',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        callback(response);
                    },
                    error: function() {
                        callback();
                    }
                });
            }
        });
    }

    var getShipTo;

    function get_ship_to() {

        getShipTo = new TomSelect("#ship_to_company", {
            valueField: 'id',
            labelField: 'company_name',
            searchField: 'company_name',
            preload: true,
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onItemAdd: function(value, item) {
                const company = this.options[value];
                $('#ship_to_id').val(company.id);
                $('#ship_to_company_name').val(company.company_name);
                $('#ship_to_company_address').val(company.company_address);
                $('#ship_to_email').val(company.company_email);
                $('#ship_to_ph_number').val(company.company_ph_number);
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'company/get_all_items',
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {
                        callback(response);
                    },
                    error: function() {
                        callback();
                    }
                });
            }
        });
    }

    // ON SUBMIT THE FORM 
    $('#create_purchase_order_form').on('submit', function(e) {
        e.preventDefault();


        var form = $('#create_purchase_order_form')[0];
        console.log(form, "form");

        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('was-validated');
            return;
        }

        $(form).addClass('was-validated');


        var formData = $('#create_purchase_order_form').serialize();
        console.log(formData, "create_purchase_order_form formData");


        $.ajax({
            url: 'purchase_order/create_po_order',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                const box = $('#messageBox');
                console.log(response, "response");
                if (response.status === 'success') {
                    form.reset();
                    $(form).removeClass('was-validated');

                    $('#purchase_order_data_table').DataTable().ajax.reload();

                    $('#create_purchase_order_modal').modal('hide');

                    Swal.fire({
                        title: 'Successfully Created PO Invoice',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    console.log(response.id, 'response.id');

                    window.open('<?= site_url("purchase_order/edit_po_order") ?>/' + response.id, '_blank');

                } else {

                    Swal.fire({
                        title: 'Something went wrong. Contact Support',
                        icon: 'error',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    })
                }
            },
            error: function() {
                $('#messageBox').removeClass('d-none alert-success').addClass(
                    'alert-danger').text('Unexpected error occurred.');
            }
        });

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
                        <div class="fs-6 text-center">${full['purchase_order_status'] === 'Approved' ? '<span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">Approved</span>' : full['purchase_order_status'] === 'Canceled' ? `<span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">${full['purchase_order_status']}</span>` : `<span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">${full['purchase_order_status']}</span>`}</div>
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
                    return `
                        <td>
                <a href="/purchase_order/view_po_order/${full['id']}" target="_blank" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="iconamoon:eye-light"></iconify-icon>
                </a>
                <a href="/purchase_order/edit_po_order/${full['id']}" target="_blank" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="lucide:edit"></iconify-icon>
                </a>
                <a onclick="cancel_po_order(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                </a> `;
                }
            }]
        });

        $('#invoice_search_field').on('keyup', function() {
            invoice_data_table.search(this.value).draw();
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
                    url: 'purchase_order/self_cancel_po_order',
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