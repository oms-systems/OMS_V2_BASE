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
        /* CSS for the Slot Booking Calendar */
        .timeline-wrapper {
            position: relative;
            /* This is the anchor for all absolute positioning */
            padding-left: 120px;
            /* Space for team names */
            border-top: 2px solid #dee2e6;
            border-bottom: 2px solid #dee2e6;
            background-color: #f8f9fa;
        }

        .timeline-header {
            position: absolute;
            left: 0;
            top: 0;
            width: 120px;
            height: 100%;
            padding: 10px;
            font-weight: bold;
            text-align: right;
            border-right: 1px solid #ced4da;
            background: #e9ecef;
            z-index: 10;
        }

        .timeline-slots {
            position: relative;
            height: 60px;
            /* Height of one row */
            border-bottom: 1px solid #e9ecef;
        }

        .timeline-slot {
            position: absolute;
            top: 0;
            /* width will be calculated by JS */
            height: 100%;
            padding: 5px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            font-size: 0.8em;
            color: white;
            cursor: pointer;
            transition: opacity 0.2s;
        }

        .timeline-slot:hover {
            opacity: 0.9;
        }

        /* Different colors for different types if needed */
        .slot-installation {
            background-color: #0d6efd;
        }

        /* Bootstrap Primary */
        .slot-measurement {
            background-color: #198754;
        }

        /* Bootstrap Success */
        .slot-touchup {
            background-color: #fd7e14;
        }

        /* Bootstrap Warning */

        /* Style for the empty, available slot */
        .timeline-available-area {
            position: absolute;
            top: 0;
            height: 100%;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .timeline-available-area:hover {
            background-color: #e9f5ff;
            /* A light blue highlight */
        }

        /* Small divider for hour lines */
        .hour-divider {
            position: absolute;
            top: 0;
            width: 1px;
            height: 100%;
            background-color: #d1d5db;
            z-index: 1;
        }

        .day-card {
            cursor: pointer;
            transition: all 0.2s ease-in-out;
            border: 1px solid #dee2e6;
        }

        .day-card:hover {
            transform: scale(1.05);
            border-color: #007bff;
        }

        #dayTimelineContent td {
            height: 28px;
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
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a onclick="create_customer_modal()" class="btn btn-sm btn-success-600 rounded"><i class="ri-add-line"></i><i class="ri-user-line"></i> New Customer</a>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_invoice_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i><i class="ri-file-add-line"></i> Existing Customer</a>
                    </div>


                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="invoice_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">👇</th>
                                    <th scope="col text-center">Actions</th>
                                    <th scope="col">Invoice</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Issued Date</th>
                                    <th scope="col">Exp. Delivery Date</th>
                                    <th scope="col">Tax</th>
                                    <th scope="col">Shipping</th>
                                    <th scope="col">Discount</th>
                                    <th scope="col">Subtotal</th>
                                    <th scope="col">Customer Remark</th>
                                    <th scope="col">Invoice Remark</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Total (SGD)</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </div>



        <!-- Create customer model -->
        <div class="modal fade" id="create_customer_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Customer</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="customer_create_form" autocomplete="off">

                            <div class="row">

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Name</label>
                                    <input id="create_customer_name" name="customer_name" type="text" class="form-control radius-8" placeholder="Enter Name" required>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 1st Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="create_customer_1_ph_number" name="customer_1_ph_number" class="form-control no-spinner" placeholder="Enter 1st Ph num" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 2nd Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="create_customer_2_ph_number" name="customer_2_ph_number" class="form-control no-spinner" placeholder="Enter 2nd Ph num" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                    <div class="position-relative">
                                        <input id="create_customer_email" name="customer_email" class="form-control" placeholder="Enter Customer Email" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_unit_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Unit Number</label>
                                    <div class="position-relative">
                                        <input id="create_customer_unit_number" name="customer_unit_number" class="form-control" placeholder="Enter Unit Number" required />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_postal_code" class="form-label fw-semibold text-primary-light text-sm mb-8">Postal Code</label>
                                    <div class="position-relative">
                                        <input type="number" id="create_customer_postal_code" name="customer_postal_code" class="form-control no-spinner" placeholder="Enter Postal Code" required />
                                    </div>
                                </div>


                                <div class="col-md-6 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                    <div class="position-relative">
                                        <textarea id="create_customer_address" class="form-control" name="customer_address" rows="4" cols="50" placeholder="Enter Customer Address" /></textarea>
                                    </div>
                                </div>




                                <div class="col-6 mb-20">
                                    <label for="create_customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                    <textarea id="create_customer_remark" name="customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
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


        <!-- Create Invoice Modal -->
        <div class="modal fade" id="create_invoice_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true" data-bs-focus="false">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Invoice</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="invoice_create_form" autocomplete="off" method="post" action="invoice/create_invoice">

                            <div class="row">

                                <div class="col-4 mb-20" hidden>
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice No</label>
                                    <input id="invoice_number" name="invoice_number" type="text" class="form-control radius-8" placeholder="Enter Invoice No">
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Customer</label>
                                    <div class="position-relative">
                                        <input id="customer_select_name" name="customer_select_name" class="form-control" hidden required />
                                        <input id="customer_select_id" name="customer_select_id" class="form-control" hidden required />
                                        <select id="customer_select" class="ts-height-adjust radius-8" placeholder="Select a customer" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Ph Number</label>
                                    <div class="position-relative">
                                        <input id="customer_ph_number" name="customer_ph_number" class="form-control" placeholder="Enter Customer Ph num" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                    <div class="position-relative">
                                        <input id="customer_email" name="customer_email" class="form-control" placeholder="Enter Customer Email" />
                                    </div>
                                </div>


                                <div class="col-md-8 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                    <div class="position-relative">
                                        <input id="customer_address" class="form-control" name="customer_address" placeholder="Enter Customer Address" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Expected Delivery Date</label>
                                    <div class="position-relative">
                                        <input id="expected_delivery_date" class="form-control" name="expected_delivery_date" placeholder="Select Date" type="date" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="invoice_company" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Company</label>
                                    <div class="position-relative">
                                        <select id="invoice_company" class="ts-height-adjust radius-8" placeholder="Select a Company" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Address</label>
                                    <div class="position-relative">
                                        <input id="company_code" name="company_code" class="form-control" hidden required />
                                        <input id="company_logo" name="company_logo" class="form-control" hidden required />
                                        <input id="company_id" name="company_id" class="form-control" hidden required />
                                        <input id="company_name" name="company_name" class="form-control" hidden required />
                                        <input id="company_ph_number" name="company_ph_number" class="form-control" hidden required />

                                        <input id="company_address" name="company_address" class="form-control" placeholder="Enter Company Address" />
                                    </div>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                    <textarea id="customer_remark" name="customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Remark</label>
                                    <textarea id="invoice_remark" name="invoice_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Invoice Remark"></textarea>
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
                                        <th scope="col">Status</th>
                                        <th scope="col">Verified By Name</th>
                                        <th scope="col">Action</th>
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
                                    <input id="pn_invoice_image_url" name="pn_invoice_image_url" type="text" class="form-control radius-8" hidden>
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
                                    <label for="pn_invoice_total_amount" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Remain Amount</label>
                                    <input id="pn_invoice_all_total_amount" class="form-control" name="pn_invoice_all_total_amount" readonly hidden />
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
                            <table class="table bordered-table mb-0 w-100 px-3" id="credit_notes_table">
                                <thead>
                                    <tr>
                                        <th scope="col text-center">ID</th>
                                        <th scope="col">CN No</th>
                                        <th scope="col">Created at</th>
                                        <th scope="col">Created by</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Customer</th>
                                        <th scope="col">Remark</th>
                                        <th scope="col">Approved by</th>
                                        <th scope="col">Action</th>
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


        <!-- Image show in the payment note -->
        <div class="modal fade" id="image_show" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lgg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Payment Image</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

                    </div>
                    <div class="modal-body p-0">
                        <div id="payment_image_grid">

                        </div>
                    </div>
                </div>

            </div>
        </div>


        <!-- Modal for image preview -->
        <div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#imagePreviewModal').modal('hide')">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" alt="Payment Image" style="width:100%;max-height:380px;object-fit:contain;">
                    </div>
                </div>
            </div>
        </div>


        <!-- create new calendar modal -->
        <!-- WEEK VIEW MODAL -->
        <div class="modal fade" id="create_inst_calendar_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border-bottom">
                        <h1 class="modal-title fs-5">Installation Slot Planner</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-3">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <input type="hidden" id="invoiceId">

                            <button class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" id="prevWeek">
                                <iconify-icon icon="hugeicons:arrow-left-01" width="24" height="24"></iconify-icon>
                            </button>
                            <h6 id="weekRange" class="m-0 font-weight-bold"></h6>
                            <button class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" id="nextWeek">
                                <iconify-icon icon="hugeicons:arrow-right-01" width="24" height="24"></iconify-icon>
                            </button>
                        </div>

                        <div id="weekGrid" class="row no-gutters">

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAY DETAIL MODAL -->
        <div class="modal fade" id="dayTimelineModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog-centered">
                <div class="modal-content radius-16">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="dayTitle">Team Timelines</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div id="dayTimelineContent" class="table-responsive"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Booking Modal -->
        <div class="modal fade" id="teamBookingModal" tabindex="-1" aria-labelledby="teamBookingModal" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16">
                    <div class="modal-header">
                        <h5 class="modal-title fs-5" id="addSlotModalLabel">Add New Booking Slot</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <form id="addSlotForm">
                            <input type="hidden" id="slotTeamId" class="form-control">
                            <input type="hidden" id="slotDate" class="form-control">
                            <input type="hidden" id="teamMem" class="form-control">
                            <input type="hidden" id="teamMemId" class="form-control">
                            <input type="hidden" id="slotInvoice" class="form-control">
                            <input type="hidden" id="slotSalesName" class="form-control">

                            <div class="mb-3">
                                <label class="form-label">Team</label>
                                <input type="text" class="form-control" id="slotTeamName" readonly>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Date</label>
                                <input type="text" class="form-control" id="slotDateDisplay" readonly>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Booking Type</label>
                                    <select name="bookingType" id="bookingType" class="form-select" required onchange="updateColor(this)">
                                        <option value="installation">Installation</option>
                                        <option value="lunch-time">LunchTime</option>
                                        <option value="measurement">Measurement</option>
                                        <option value="reserve_block">Reserve Block</option>
                                        <option value="touch-up">TouchUp</option>
                                        <option value="reschedule">Reschedule</option>
                                    </select>
                                </div>

                                <div class="col-6 mb-3">
                                    <label class="form-label">Duration (min)</label>
                                    <input type="number" class="form-control" id="bookingDuration">
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-6 mb-3">
                                    <label class="form-label">Start Time</label>
                                    <input type="text" class="form-control" id="slotStartTime" readonly>
                                </div>
                                <div class="col-6 mb-3">
                                    <label for="slotEndTime" class="form-label">End Time</label>
                                    <select class="form-select" id="slotEndTime" required></select>
                                </div>
                            </div>


                        </form>
                    </div>
                    <div class="d-flex align-items-center justify-content-center gap-3 mt-10 mb-24">
                        <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                            Cancel
                        </button>
                        <button type="submit" id="saveSlotButton" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                            Book Slot
                        </button>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="get_booking_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-xl modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0 justify-content-between">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Bookings Info</h1>
                        <div class="d-flex gap-3">
                            <button id="other_booking_btn" type="button" class="btn btn-primary-600 radius-8 px-10 py-11 d-flex align-items-center gap-2">
                                <iconify-icon icon="dashicons:plus-alt" class="text-xl"></iconify-icon> Add Team Booking
                            </button>
                            <input type="hidden" id="BookingInvoiceId" class="form-control">
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>

                    </div>
                    <div class="modal-body p-0">
                        <div id="booking_info_list">

                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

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
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/localizedFormat.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/js/lightbox.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/dayjs/1.11.18/plugin/isSameOrBefore.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {



        // $('#teamBookingModal').modal('show');
        dayjs.extend(dayjs_plugin_localizedFormat);
        dayjs.extend(dayjs_plugin_isSameOrBefore);

        let today = new Date();
        let tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);
        let formattedTomorrow = tomorrow.toISOString().split('T')[0];
        $('#expected_delivery_date').attr('min', formattedTomorrow);

        const customer_id = <?= json_encode($customer_id ?? null) ?>;

        if (customer_id) {
            get_invoice_table_customer(customer_id);
        } else {
            get_invoice_table();
        }

        get_customer();
        get_company();
        // open_booking_calendar(2);
    });

    const colors = {
        "lunch-time": "#ffc107",
        "installation": "#28a745",
        "measurement": "#17a2b8",
        "reserve_block": "#6c757d",
        "touch-up": "#007bff",
        "reschedule": "#dc3545"
    };

    function updateColor(select) {

        select.style.backgroundColor = colors[select.value] || 'white';
    }

    // $('#create_invoice_modal').on('shown.bs.modal', function() {
    //     get_customer();
    //     get_company();
    // });


    function closeOthers(current) {
        for (const key in TomSelect.instances) {
            const inst = TomSelect.instances[key];
            if (inst !== current) inst.close();
        }
    }

    $(document).on('input', '#bookingDuration', function() {
        const durationMinutes = parseInt($(this).val(), 10);
        const startTimeStr = $('#slotStartTime').val();
        if (isNaN(durationMinutes) || durationMinutes <= 0 || !startTimeStr) {
            return;
        }

        const startHourDecimal = parseTime(startTimeStr);
        const durationHours = durationMinutes / 60;
        const targetEndHourDecimal = startHourDecimal + durationHours;
        const roundedEndHourDecimal = Math.ceil(targetEndHourDecimal * 4) / 4;
        const targetEndTimeStr = formatTime(roundedEndHourDecimal);
        const option = $(`#slotEndTime option[value="${targetEndTimeStr}"]`);

        if (option.length > 0) {
            $('#slotEndTime').val(targetEndTimeStr);
        } else {
            $('#slotEndTime option:last').prop('selected', true);
        }
    });


    $(document).on('change', '#slotEndTime', function() {
        const startTimeStr = $('#slotStartTime').val();
        const endTimeStr = $(this).val();

        if (!startTimeStr || !endTimeStr) {
            return;
        }

        const startDecimal = parseTime(startTimeStr);
        const endDecimal = parseTime(endTimeStr);

        if (endDecimal <= startDecimal) {
            $('#bookingDuration').val('');
            return;
        }

        const durationHours = endDecimal - startDecimal;
        const durationMinutes = Math.round(durationHours * 60);

        $('#bookingDuration').val(durationMinutes);
    });

    function formatChildRow(d) {
        const items = Array.isArray(d.items) ? d.items : [];
        if (!items.length) {
            return `<div class="p-2 text-muted">No items in this invoice.</div>`;
        }
        const rows = items.map(it => `
                                        <tr>
                                        <td>${it.product_sku || '-'}</td>
                                        <td>${it.product_name || '-'}</td>
                                        <td class="text-end">${it.qty ?? '-'}</td>
                                        <td class="text-end">${it.unit_price ?? '-'}</td>
                                        <td class="text-end">${it.unit_gst ?? '-'}</td>
                                        <td>
                                            ${it.item_status === 'un_packed'
                                            ? '<span class="bg-danger-focus text-danger-main px-12 py-2 rounded-pill text-xs fw-medium">UNPACKED</span>'
                                            : '<span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium">PACKED</span>'}
                                        </td>
                                        <td>${it.sales_name || '-'}</td>
                                        </tr>
                                        `).join('');


        return `
                                        <div class="p-3">
                                        <div class="fw-semibold mb-2">Items for ${d.invoice_no}</div>
                                        <div class="table-responsive">
                                            <table class="table table-sm table-bordered mb-0">
                                            <thead>
                                                <tr>
                                                <th>SKU</th>
                                                <th>Product</th>
                                                <th class="text-end">Qty</th>
                                                <th class="text-end">Unit Price ($)</th>
                                                <th class="text-end">GST Unit ($)</th>
                                                <th>Packed Status</th>
                                                <th>Sales</th>
                                                </tr>
                                            </thead>
                                            <tbody>${rows}</tbody>
                                            </table>
                                        </div>
                                        </div>
                                    `;
    }

    function get_invoice_table() {
        invoice_data_table = $('#invoice_data_table').DataTable({
            ajax: {
                url: 'invoice/get_all_invoices',
                dataSrc: 'data'
            },
            responsive: true,
            pageLength: 20,
            lengthChange: false,
            order: [
                [2, 'asc']
            ],
            columns: [
                // 0) toggle column
                {
                    data: null,
                    className: 'details-control',
                    orderable: false,
                    defaultContent: '➕'
                },
                {
                    data: 'id',
                    orderable: false,
                    sorting: false,
                    render: (id, t, full) => {

                        if (full['is_deleted'] == 1) {
                            return `<div class="text-center">Deleted on ${full['deleted_at'] ?? "-"}</div>`;
                        }

                        // console.log(full, '🚀');

                        const jsonFull = btoa(unescape(encodeURIComponent(JSON.stringify(full))));

                        return `
                                <td>
                                <a href="view_invoice/${id}" class="w-40-px h-40-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="iconamoon:eye-light" class="icon text-xl"></iconify-icon>
                                </a>
                                <a href="edit_invoice?invoice_id=${id}" class="w-40-px h-40-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="lucide:edit" class="icon text-xl"></iconify-icon>
                                </a>
                                <a onclick="soft_delete_invoice(${id})" class="w-40-px h-40-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="hugeicons:cancel-circle" class="icon text-xl"></iconify-icon>
                                </a>
                                <span> | </span>
                                <a onclick="open_payment_note(${id},'${full['amount_balance']}')" class="w-40-px h-40-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="majesticons:money-plus-line" class="icon text-xl"></iconify-icon>
                                </a>
                                <a onclick="open_credit_modal('${jsonFull}', '${full.id}')" class="w-40-px h-40-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="majesticons:money-minus-line" class="icon text-xl"></iconify-icon>
                                </a>
                                <span> | </span>
                                ${full['is_calendar_booked'] == 1 ? `<a onclick="open_booking_calendar(${full['id']})" class="w-40-px h-40-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="hugeicons:calendar-remove-02" class="icon text-xl"></iconify-icon>
                                </a>` : `<a onclick="create_installation_calendar(${full['id']})" class="w-40-px h-40-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="hugeicons:calendar-upload-02" class="icon text-xl"></iconify-icon>
                                </a>`
                                
                                }
                                </td>`;
                    }
                },

                // 1+) your existing columns (mirrored from your renderers)
                {
                    data: 'invoice_no',
                    render: (d, t, full) => `<div>${full['invoice_no']}</div>`,
                    width: '120px'
                },
                {
                    data: 'customer_name',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['customer_name']}</div>`
                },
                {
                    data: 'invoice_date',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['invoice_date']}</div>`
                },
                {
                    data: 'expected_delivery_date',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['expected_delivery_date'] ?? '-'}</div>`
                },
                {
                    data: 'tax',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['total_tax_amount'] ?? '-'}</div>`
                },
                {
                    data: 'shipping',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['shipping'] ?? '-'}</div>`
                },
                {
                    data: 'discount',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['discount'] ?? '-'}</div>`
                },
                {
                    data: 'subtotal',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['subtotal'] ?? '-'}</div>`
                },
                {
                    data: 'customer_remark',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['customer_remark'] ?? '-'}</div>`,
                    width: '200px'
                },
                {
                    data: 'invoice_remark',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['invoice_remark'] ?? '-'}</div>`,
                    width: '200px'
                },
                {
                    data: 'status',
                    sorting: false,
                    render: (d, t, full) => `
          <div class="fs-6 text-center">
            ${full['status'] === 'Paid'
              ? '<span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">Paid</span>'
              : full['status'] === 'Cancelled' ?`<span class="bg-danger-focus text-danger-main px-24 py-4 rounded-pill fw-medium text-sm">${full['status']}</span>`:`<span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">${full['status']}</span>` }
          </div>`
                },
                {
                    data: 'total_amount',
                    sorting: false,
                    render: (d, t, full) => `<div class="fs-6 text-center">${full['total_amount'] ?? '-'}</div>`
                }
            ]
        });



        // Global search
        $('#invoice_search_field').on('keyup', function() {
            invoice_data_table.search(this.value).draw();
        });

        $('#invoice_data_table tbody').on('click', 'td.details-control', function() {

            const tr = $(this).closest('tr');
            const row = invoice_data_table.row(tr);

            if (row.child.isShown()) {
                row.child.hide();
                tr.removeClass('shown');
                $(this).text('➕');
            } else {
                row.child(formatChildRow(row.data())).show();
                tr.addClass('shown');
                $(this).text('➖');
            }
        });
    }

    // function open_booking_calendar(id) {
    //     $('#booking_info_list').html(``);

    //     $.ajax({
    //         url: `/calendar/get_invoice_booking/${id}`,
    //         type: 'GET',
    //         dataType: 'json',
    //         success: function(response) {

    //             if (response.data.length > 0) {

    //                 console.log(response.data, '❤️');
    //                 const html = response.data.map(item => `
    //             <div class="card radius-12 overflow-hidden h-100 d-flex align-items-center flex-nowrap flex-row m-2 border b-2" style="background:${colors[item.calendar_type]}">
    //             <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
    //             <p class="mb-1 text-primary-light"><strong>Team:</strong> ${item.team_name}</p>
    //             <p class="mb-1 text-primary-light"><strong>Date:</strong> ${item.scheduled_date}</p>
    //             <p class="mb-1 text-primary-light"><strong>Time:</strong> ${item.start_time} - ${item.end_time}</p>
    //             <p class="mb-1 text-primary-light"><strong>Members:</strong> ${item.team_members}</p>
    //             <p class="mb-0 text-primary-light"><strong>Calendar Type:</strong> ${item.calendar_type}</p>
    //     </div>
    //             </div>
    //         `).join('');

    //                 $('#booking_info_list').html(html);

    //             } else {
    //                 $('#booking_info_list').html(`<div class="justify-content-center text-center mt-5 mb-5"><p>No Booking Data Found</p></div>`);
    //             }
    //         },
    //         error: function() {
    //             callback();
    //             Swal.fire({
    //                 title: "Failed to get Booking Contact Support",
    //                 text: "contact support.",
    //                 icon: "error",
    //                 customClass: {
    //                     title: 'swal2-custom-title',
    //                     confirmButton: 'swal2-custom-confirm',
    //                     cancelButton: 'swal2-custom-cancel-confirm',
    //                     popup: 'swal2-custom-popup'
    //                 }
    //             });
    //         }
    //     });

    //     $('#get_booking_modal').modal('show');



    //     $('#other_booking_btn').on('click', function() {
    //         $('#get_booking_modal').modal('hide');
    //         create_installation_calendar(id)
    //     });
    // }



    function open_booking_calendar(id) {
        const $list = $('#booking_info_list');
        const $modal = $('#get_booking_modal');

        // Clear list immediately
        $list.empty();

        $.ajax({
            url: `/calendar/get_invoice_booking/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(res) {

                const data = res?.data || [];

                if (data.length === 0) {
                    $list.html(`
                    <div class="text-center mt-5 mb-5">
                        <p>No Booking Data Found</p>
                    </div>
                `);
                    return;
                }

                const html = data.map(item => `
                <div class="card radius-12 overflow-hidden h-100 d-flex align-items-center flex-nowrap flex-row m-2 border b-2"
                     style="background:${colors[item.calendar_type]}">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                        <p class="mb-1 text-primary-light"><strong>Team:</strong> ${item.team_name}</p>
                        <p class="mb-1 text-primary-light"><strong>Date:</strong> ${item.scheduled_date}</p>
                        <p class="mb-1 text-primary-light"><strong>Time:</strong> ${item.start_time} - ${item.end_time}</p>
                        <p class="mb-1 text-primary-light"><strong>Members:</strong> ${item.team_members}</p>
                        <p class="mb-0 text-primary-light"><strong>Calendar Type:</strong> ${item.calendar_type}</p>
                    </div>
                </div>
            `).join('');

                $list.html(html);
            },
            error: function() {
                Swal.fire({
                    title: "Failed to get booking data",
                    text: "Contact support.",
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

        // Show modal immediately, no need to wait for AJAX
        $modal.modal('show');

        $('#other_booking_btn').on('click', function() {
            $('#get_booking_modal').modal('hide');
            create_installation_calendar(id);
        });
    }



    // function set_other_booking_btn(id) {
    //     $('#other_booking_btn').data('current-id', id);
    // }


    // CREDIT NOTE MODAL
    function open_credit_modal(encodedData, id) {

        if ($.fn.DataTable.isDataTable('#credit_notes_table')) {
            $('#credit_notes_table').DataTable().clear().destroy();
        }

        $('#credit_note_modal').modal('show');

        credit_notes_table = $('#credit_notes_table').DataTable({
            "ajax": `credit_note/get_all_credit_note_items/${id}`,
            "responsive": true,
            "pageLength": 6,
            "searching": false,
            "lengthChange": false,
            "paging": false,
            "ordering": false,
            "info": false,
            "columnDefs": [{
                "targets": 0,
                "render": function(url, type, full, meta) {
                    return `<div>${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "width": '120px',
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['credit_note_no']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    const cn_created_date = dayjs(full['cn_created_date']).format('LLL');
                    return `
                        <div class="fs-6 text-center">${cn_created_date}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['cn_created_by']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['cn_status']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['customer_name']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['cn_remarks'] ? full['cn_remarks'] : '-'}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['approved_by_name'] ? full['approved_by_name'] : '-'}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <td>
                        <a onclick="redirect_to_view('${full['id']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                        <iconify-icon icon="hugeicons:file-view" width="24" height="24"></iconify-icon>
                        </a>
                        </td>
                        `;
                }
            }]
        });

        $('#new_credit_note_btn').off('click').on('click', function() {
            // create a credit note item in the db credit_note
            create_credit_note(encodedData)
        })
    }


    function redirect_to_view(id) {
        window.open(`/credit_note/${id}`, '_blank');
    }

    function create_credit_note(encodedData) {

        const rowData = JSON.parse(decodeURIComponent(escape(atob(encodedData))));

        console.log(rowData, 'rowData 👈');

        $.ajax({
            url: `credit_note/create_credit_note`,
            type: 'POST',
            dataType: 'json',
            data: {
                invoice_name: rowData.invoice_no,
                invoice_id: rowData.id,
                invoice_date: rowData.invoice_date,
                invoice_sales_name: rowData.sales_name,
                invoice_sales_id: rowData.sales_id,
                invoice_amount: rowData.amount_balance == 0 ? rowData.total_amount : rowData.amount_balance,
                invoice_status: rowData.status,
                customer_id: rowData.customer_id,
                company_id: rowData.company_id,
                invoice_company_code: rowData.company_code,
                invoice_company_name: rowData.company_name,
                invoice_company_address: rowData.company_address,
                invoice_company_logo: rowData.company_logo,
                invoice_company_ph_number: rowData.company_ph_number,
                customer_name: rowData.customer_name,
                customer_address: rowData.customer_address,
                customer_ph_number: rowData.company_ph_number,
                customer_id: rowData.customer_id,
                invoice_sales_id: rowData.sales_id,
                invoice_sales_name: rowData.sales_name,
            },
            success: function(response) {

                window.location.href = `/credit_note/` + response.id;

            },
            error: function() {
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
        });

    }

    function open_payment_note(id, balance) {

        // if (balance === '0') {
        //     $('#new_payment_modal_btn').addClass('disabled');
        // } else {
        //     $('#new_payment_modal_btn').removeClass('disabled');
        // }

        if ($.fn.DataTable.isDataTable('#payment_notes_table')) {
            $('#payment_notes_table').DataTable().clear().destroy();
        }

        $('#payment_note_modal').modal('show');

        payment_notes_table = $('#payment_notes_table').DataTable({
            "ajax": `payment_note/get_payment_note_all/${id}`,
            "responsive": true,
            "pageLength": 6,
            "searching": false,
            "lengthChange": false,
            "paging": false,
            "ordering": false,
            "info": false,
            "columnDefs": [{
                "targets": 0,
                "width": '120px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_number']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['invoice_total_amount']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['amount_payed']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_balance']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['payed_date']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['payment_method']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['payment_received_by']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['pn_remark']}</div>
                        `;
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['verified'] == 1) {
                        return `<span class="badge rounded-pill text-bg-success">VERIFIED</span>`;
                    } else {
                        return `<span class="badge rounded-pill text-bg-danger">UNVERIFIED</span>`;
                    }
                }
            }, {
                "targets": 10,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['verified_by_name'] ? full['verified_by_name'] : '-' }</div>
                        `;
                }
            }, {
                "targets": 11,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <td>
                        <a onclick="show_payment_img('${full['payment_image']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                        <iconify-icon icon="mynaui:image" class="icon text-xl"></iconify-icon>
                        </a>
                        </td>
                        `;
                }
            }]
        });


        $('#new_payment_modal_btn').on('click', function() {
            new_payment_modal(id)
        })
    }

    $('#pn_amount_payed').on('change', function() {
        $('#pn_invoice_balance').val($('#pn_invoice_total_amount').val() - $(this).val());
    })

    function new_payment_modal(id) {
        // console.log(id, 'id');


        $.ajax({
            url: `/invoice/get_invoice_data/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.data.length > 0) {
                    console.log(response.data, '❤️');

                    $('#pn_invoice_id').val(response.data[0].id);
                    $('#pn_invoice_number').val(response.data[0].invoice_no);
                    $('#pn_invoice_date').val(response.data[0].invoice_date);
                    $('#pn_customer_id').val(response.data[0].customer_id);
                    $('#pn_customer_name').val(response.data[0].customer_name);
                    $('#pn_invoice_all_total_amount').val(response.data[0].total_amount);
                    $('#pn_invoice_total_amount').val(response.data[0].amount_balance == 0 ? response.data[0].total_amount : response.data[0].amount_balance);
                    $('#pn_invoice_sales_id').val(response.data[0].sales_id);
                    $('#pn_invoice_sales_name').val(response.data[0].sales_name);
                    $('#pn_invoice_company_id').val(response.data[0].company_id);
                    $('#pn_invoice_company_name').val(response.data[0].company_name);



                } else {
                    Swal.fire({
                        title: "Failed to get Invoice",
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
                callback();
            }
        });

        $('#new_credit_note_add_modal').modal('show');
    }

    $('#upload-file-multiple').on('change', function() {
        const files = this.files;
        const formData = new FormData();
        const uploadedImgsContainer = document.querySelector(".uploaded-imgs-container");

        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        $.ajax({
            url: 'upload/inventory_images_upload',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                const uploadedPaths = response.paths;

                uploadedPaths.forEach(imageUrl => {
                    // $('#pn_invoice_image_url').val(imageUrl);
                    let current = $('#pn_invoice_image_url').val();
                    if (current) {
                        $('#pn_invoice_image_url').val(current + ', ' + imageUrl);
                    } else {
                        $('#pn_invoice_image_url').val(imageUrl);
                    }

                    // console.log(imageUrl, 'imageUrl');
                    // console.log($('#pn_invoice_image_url').val(), 'imageUrl Input');
                    const imgContainer = document.createElement('div');
                    imgContainer.classList.add(
                        'position-relative', 'h-120-px', 'w-120-px', 'border',
                        'input-form-light', 'radius-8', 'overflow-hidden',
                        'border-dashed', 'bg-neutral-50'
                    );

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.classList.add(
                        'uploaded-img__remove', 'position-absolute', 'top-0',
                        'end-0', 'z-1', 'text-2xxl', 'line-height-1', 'me-8',
                        'mt-8', 'd-flex'
                    );
                    removeButton.innerHTML = '<iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>';

                    const imagePreview = document.createElement('img');
                    imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                    imagePreview.src = imageUrl;

                    imgContainer.appendChild(removeButton);
                    imgContainer.appendChild(imagePreview);
                    uploadedImgsContainer.appendChild(imgContainer);

                    removeButton.addEventListener('click', () => {
                        imgContainer.remove();
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });


    function show_payment_img(img_urls) {
        $('#payment_image_grid').empty();
        $('#image_show').modal('show');
        // console.log(img_urls, 'img_urls');
        if (img_urls) {
            let urlArray = img_urls.split(',').map(u => u.trim());
            let html = '';
            urlArray.forEach((url, i) => {
                html += `
            <img src="${url}" alt="Payment Image ${i+1}" 
                 style="width:120px;height:120px;object-fit:cover;margin:5px;cursor:pointer;border-radius:8px;box-shadow:0 2px 8px #0002;" 
                 class="payment-img-thumb" data-img-url="${url}">
        `;
            });
            $('#payment_image_grid').html(html);

            $('.payment-img-thumb').on('click', function() {
                let imgUrl = $(this).data('img-url');
                $('#modalImage').attr('src', imgUrl);
                $('#imagePreviewModal').modal('show');
            });
        } else {
            $('#payment_image_grid').html(`<p class="text-center mt-3">No Image Found</p>`);
        }

    }


    // NEW CREDIT NOTE FORM
    $('#new_credit_note_add_modal').on('submit', function(e) {
        e.preventDefault();



        var form = $('#credit_note_create_form')[0];
        // console.log(form, "form");

        // if (!this.checkValidity()) {
        //     e.preventDefault();
        //     e.stopPropagation();
        //     $(this).addClass('was-validated');
        //     return;
        // }

        $(form).addClass('was-validated');


        var formData = $('#credit_note_create_form').serialize();
        // console.log(formData, "formData");

        $.ajax({
            url: 'payment_note/create_payment_note_item',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                const box = $('#messageBox');
                // console.log(response, "response");
                if (response.status === 'success') {
                    form.reset();
                    $(form).removeClass('was-validated');

                    Swal.fire({
                        title: 'Successfully Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#new_credit_note_add_modal').modal('hide');
                    $('#payment_notes_table').DataTable().ajax.reload();
                    $(".uploaded-imgs-container").empty();
                    $('#invoice_data_table').DataTable().ajax.reload();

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
    })

    function get_invoice_table_customer(customer_id) {

        invoice_data_table = $('#invoice_data_table').DataTable({
            "ajax": {
                "url": `get_invoice_customer/${customer_id}`,
            },
            "initComplete": function(settings, json) {

                if (json.data.length >= 0) {
                    Swal.fire({
                        title: "No Invoice Found!",
                        text: "no invoice found for this customer",
                        icon: "warning",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });
                }
            },
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '80px',
                // "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div>${full['invoice_no']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": true,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_date']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['customer_name']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_date']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['tax']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['shipping']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['discount']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['amount_paid']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['subtotal']}</div>
                        `;
                }
            }, {
                "targets": 9,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['customer_remark']}</div>
                        `;
                }
            }, {
                "targets": 10,
                "width": '200px',
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_remark']}</div>
                        `;
                }
            }, {
                "targets": 11,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['status'] === 'Paid' ? '<span class="bg-success-focus text-success-main px-24 py-4 rounded-pill fw-medium text-sm">Paid</span>' : `<span class="bg-warning-focus text-warning-main px-24 py-4 rounded-pill fw-medium text-sm">${full['status']}</span>`}</div>
                        `;
                }
            }, {
                "targets": 12,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['total_amount']}</div>
                        `;
                }
            }, {
                "targets": 13,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <td>
                <a href="index.php?page=view_invoice&invoice_id=${full['id']}" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="iconamoon:eye-light" class="icon text-xl"></iconify-icon>
                </a>
                <a href=index.php?page=edit_invoice&invoice_id=${full['id']}" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="lucide:edit" class="icon text-xl"></iconify-icon>
                </a>
                <a onclick="soft_delete_invoice(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                  <iconify-icon icon="mingcute:delete-2-line" class="icon text-xl"></iconify-icon>
                </a>
              </td>
                        `;
                }
            }]
        });

        $('#invoice_search_field').on('keyup', function() {
            invoice_data_table.search(this.value).draw();
        });
    }

    $('#create_invoice_btn').on('click', function() {
        $('#create_invoice_modal').modal('show');
    })


    var customerSelect;

    function get_customer() {


        const selectElement = document.getElementById('customer_select');

        if (selectElement.tomselect) {
            selectElement.tomselect.destroy();
        }

        for (const k in TomSelect.instances) {
            if (TomSelect.instances[k].input === selectElement) {
                TomSelect.instances[k].destroy();
                break;
            }
        }

        customerSelect = new TomSelect("#customer_select", {
            valueField: 'id',
            labelField: 'customer_name',
            searchField: 'customer_name',
            preload: true,
            closeAfterSelect: true,
            onItemAdd: function(value, item) {
                this.close();
                this.blur();
            },
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            onFocus() {
                for (const k in TomSelect.instances) {
                    if (TomSelect.instances[k] !== this) TomSelect.instances[k].close();
                }
            },
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'invoice/get_all_customers',
                    type: 'GET',
                    data: {
                        q: query
                    },
                    dataType: 'json',
                    success: function(response) {
                        callback(response); // must be array of objects with id + customer_name
                    },
                    error: function() {
                        callback();
                    }
                });
            }
        });
    }


    // GET COMPANY FOR FORM
    var invoiceCompany;

    function get_company() {


        const selectElement = document.getElementById('invoice_company');

        if (selectElement.tomselect) {
            selectElement.tomselect.destroy();
        }

        for (const k in TomSelect.instances) {
            if (TomSelect.instances[k].input === selectElement) {
                TomSelect.instances[k].destroy();
                break;
            }
        }

        invoiceCompany = new TomSelect("#invoice_company", {
            valueField: 'id',
            items: [1],
            labelField: 'company_name',
            searchField: 'company_name',
            preload: true,
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            closeAfterSelect: true,
            onItemAdd: function(value, item) {
                this.close();
                this.blur();
            },
            onFocus() {
                for (const k in TomSelect.instances) {
                    if (TomSelect.instances[k] !== this) TomSelect.instances[k].close();
                }
            },
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onItemAdd: function(value, item) {
                const company = this.options[value];

                $('#company_code').val(company.company_code);
                $('#company_logo').val(company.company_logo_image);
                $('#company_id').val(company.id);
                $('#company_name').val(company.company_name);
                $('#company_ph_number').val(company.company_ph_num_01);

            },
            load: function(query, callback) {
                $.ajax({
                    url: 'invoice/get_all_company',
                    type: 'GET',
                    data: {
                        q: query
                    },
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

    $('#create_invoice_modal').on('shown.bs.modal', function() {
        invoiceCompany.setValue(1);
    });




    function create_customer_modal() {
        $('#create_customer_modal').modal('show');
    }


    $('#customer_create_form').on('submit', function(e) {
        e.preventDefault();

        var form = $('#customer_create_form')[0];
        console.log(form, "form");

        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('was-validated');
            return;
        }

        $(form).addClass('was-validated');


        var formData = $('#customer_create_form').serialize();
        console.log(formData, "formData");

        $.ajax({
            url: 'customers/create_customers',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                console.log(response, "response 👈");

                if (response.status === 'success') {
                    form.reset();
                    $(form).removeClass('was-validated');


                    $('#create_customer_modal').modal('hide');

                    Swal.fire({
                        title: 'Successfully Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            popup: 'swal2-custom-popup',
                            cancelButton: 'swal2-custom-cancel-confirm',
                        }
                    });

                    console.log(response.id, "ID");


                    get_customer();
                    get_company();

                    setTimeout(() => {
                        $('#create_invoice_modal').modal('show');

                        const customerSelectOption = document.querySelector('#customer_select').tomselect;
                        customerSelectOption.addItem(parseInt(response.id));
                    }, 1000)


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
        });
    });



    $('#customer_select').on('change', function() {
        const selectedValue = customerSelect.getValue();
        const selectedOption = customerSelect.options[selectedValue];

        $('#customer_select_id').val(selectedValue);
        $('#customer_select_name').val(selectedOption ? selectedOption.customer_name : '');
        $('#customer_ph_number').val(selectedOption ? selectedOption.customer_ph_number : '');
        $('#customer_address').val(selectedOption ? selectedOption.customer_address : '');
        $('#customer_email').val(selectedOption ? selectedOption.customer_email : '');

        //  console.log('selectedOption:', selectedOption);
        // console.log('Value:', selectedValue);
        // console.log('Text:', selectedOption ? selectedOption.customer_name : '');
    });


    $('#invoice_company').on('change', function() {
        const selectedValue = invoiceCompany.getValue();
        const selectedOption = invoiceCompany.options[selectedValue];

        $('#company_address').val(selectedOption ? selectedOption.company_address : '');
        // console.log(selectedValue, 'selectedValue');

    });


    // INVOICE SOFT DELETE
    function soft_delete_invoice(id) {

        Swal.fire({
            title: "You're Cancelling the Invoice ?",
            icon: "warning",
            html: `
            <p>you won't be able to revert this! double verify the decision</p>
            <textarea class="form-control" placeholder="Enter you reason for cancel" id="cancel_reason_text"></textarea>`,
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, cancel it!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'invoice/soft_delete_invoice',
                    type: 'POST',
                    data: {
                        id: id,
                        reason: $('#cancel_reason_text').val()
                    }, // send query string
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            Swal.fire({
                                title: "Deleted!",
                                text: "Your file has been deleted.",
                                icon: "success",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'

                                }
                            });
                            $('#invoice_data_table').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                title: "Deleted Failed",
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
                        callback();
                    }
                });


            }
        });
    }


    // CREATE INVOICE FUNCTION
    $('#invoice_create_form').on('submit', function(e) {
        // var create_invoice_modal = new bootstrap.Modal(document.getElementById('create_invoice_modal'));

        e.preventDefault();

        var form = $('#invoice_create_form')[0];
        // console.log(form, "form");

        if (!this.checkValidity()) {
            e.preventDefault();
            e.stopPropagation();
            $(this).addClass('was-validated');
            return;
        }

        $(form).addClass('was-validated');


        var formData = $('#invoice_create_form').serialize();
        // console.log(formData, "formData");

        $.ajax({
            url: 'invoice/create_invoice',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                const box = $('#messageBox');
                // console.log(response, "response");

                if (response.status === 'success') {
                    form.reset();
                    $(form).removeClass('was-validated');
                    $('#create_invoice_modal').modal('hide');

                    Swal.fire({
                        title: 'Successfully Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    // console.log(response.data, '👈 response.data');


                    window.location.href = '/edit_invoice?invoice_id=' + response.id;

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


    // create calendar
    function create_installation_calendar($id) {
        console.log('Model Clicked ->', $id);
        $('#create_inst_calendar_modal').modal('show');
        $('#invoiceId').val('');
        $('#invoiceId').val($id);
        console.log('🦕 📆', $id);

        loadWeek($id);


    }
    let currentWeekStart = dayjs().startOf('week').add(1, 'day');

    $("#prevWeek").click(() => {
        currentWeekStart = currentWeekStart.subtract(7, 'day');
        loadWeek();
    });
    $("#nextWeek").click(() => {
        currentWeekStart = currentWeekStart.add(7, 'day');
        loadWeek();
    });

    function loadWeek($id) {
        $("#weekGrid").html('');

        const today = dayjs().startOf('day');

        const days = [];
        for (let i = 0; i < 12; i++) {
            const date = currentWeekStart.add(i, 'day');
            days.push(date);

            const isDisabled = date.isSameOrBefore(today, 'day');


            const pointerEvents = isDisabled ? 'none' : 'auto';
            const bgStyle = isDisabled ? 'background-color: #efefefff; opacity: 0.6;' : '';
            const cursorStyle = isDisabled ? 'cursor: not-allowed;' : 'cursor: pointer;';

            $("#weekGrid").append(`
                <div class="col-md-1 flex-fill text-center p-1" style="pointer-events: ${pointerEvents}; ${cursorStyle}"
                 onclick="fetch_day_team_data('${date.format('YYYY-MM-DD')}', '${$id}')">
                    <div class="card day-card" data-date="${date.format('YYYY-MM-DD')}" style="${bgStyle}">
                    <div class="card-body p-2">
                        <div class="font-weight-bold small">${date.format('ddd')}</div>
                        <div class="small">${date.format('DD')}</div>
                        <div class="progress mt-1" style="height:6px;">
                        <div class="progress-bar bg-secondary" role="progressbar" style="width:0%"></div>
                        </div>
                    </div>
                    </div>
                </div>
                `);
        }

        console.log(days, '📆');

        $("#weekRange").text(`${days[0].format('DD MMM')} - ${days[11].format('DD MMM YYYY')}`);

        updateWeekBars(days);
    }


    // function fetch_day_team_data(date) {
    //     console.log(date, '🤮 -> date');
    //    // $('#dayTimelineModal').modal('show');

    // }

    async function updateWeekBars(days) {


        console.log(days, '🤮');

        try {

            const totalTeamsResp = await fetch('/team_creation/get_all_team');
            const totalTeamsData = await totalTeamsResp.json();
            const totalTeams = parseInt(totalTeamsData.data.length || 0);

            console.log(totalTeams, 'totalTeams 👏');


            if (!totalTeams || isNaN(totalTeams)) {
                console.error("❌ Invalid totalTeams from /total_teams");
                return;
            }

            const startdate = days[0].format('YYYY-MM-DD');
            const enddate = days[11].format('YYYY-MM-DD');

            console.log(startdate, 'startdate -> 👏');
            console.log(enddate, 'enddate -> 👏');

            const slotResp = await fetch('/calendar/check_date_slot', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    startdate,
                    enddate
                })
            });
            const slotJson = await slotResp.json();
            const slotData = slotJson.data || slotJson;

            console.log(slotData, 'JSON slotData 👏');

            const grouped = {};
            slotData.forEach(d => {
                const date = d.calendar_date;
                const team = d.team_id;
                const hrs = parseFloat(d.duration || 0);

                if (!grouped[date]) grouped[date] = {};
                grouped[date][team] = (grouped[date][team] || 0) + hrs;
            });

            console.log(grouped, 'grouped 👏');


            days.forEach(date => {

                const dayStr = date.format('YYYY-MM-DD');
                const teamData = grouped[dayStr] || {};

                console.log(teamData, 'teamData 👏');

                let fullTeams = 0;

                Object.values(teamData).forEach(totalHrs => {
                    if (totalHrs >= 14) fullTeams++;
                });

                console.log(fullTeams, 'fullTeams 👏');


                const percent = Math.round((fullTeams / totalTeams) * 100);
                const color =
                    percent === 100 ? 'bg-danger' :
                    percent >= 50 ? 'bg-warning' : 'bg-success';

                const bar = $(`.day-card[data-date="${dayStr}"] .progress-bar`);
                bar.removeClass('bg-success bg-warning bg-danger')
                    .addClass(color)
                    .css('width', percent + '%')
                    .attr('title', `${percent}% booked (${fullTeams}/${totalTeams} teams full)`);

                bar.animate({
                    width: percent + '%'
                }, 300);
            });

        } catch (err) {
            console.error('❌ Error updating week bars:', err);
        }
    }

    function parseTime(timeStr) {
        if (!timeStr) return 0;

        let cleanTime = timeStr.replace(" AM", "").replace(" PM", "").trim();
        const parts = cleanTime.split(':');

        if (parts.length < 2) {
            console.warn(`error time: ${timeStr}`);
            return 0;
        }

        const hour = parseInt(parts[0], 10);
        const minute = parseInt(parts[1], 10);

        if (isNaN(hour) || isNaN(minute)) {
            console.warn(`error parse time: ${timeStr}`);
            return 0;
        }

        return hour + (minute / 60);
    }

    async function fetch_day_team_data(date, id) {
        console.log(date, '🤮 -> date clicked');
        console.log(id, '🧢 -> Invoice ID');

        $('#dayTimelineModal').modal('show');

        const formattedDate = dayjs(date).format('dddd, DD MMMM YYYY');
        $('#dayTitle').text(`Team Timelines for ${formattedDate}`);

        const timelineEl = $("#dayTimelineContent");
        timelineEl.html(`
            <div class="d-flex justify-content-center align-items-center" style="min-height: 200px;">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
            </div>
        `);

        try {
            const teamsPromise = fetch('/team_creation/get_all_team');
            const bookingsPromise = fetch('/calendar/get_current_team_data', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    date: date
                })
            });

            const [teamsResponse, bookingsResponse] = await Promise.all([teamsPromise, bookingsPromise]);

            if (!teamsResponse.ok) {
                throw new Error(`HTTP error teams! status: ${teamsResponse.status}`);
            }
            if (!bookingsResponse.ok) {
                throw new Error(`HTTP error bookings! status: ${bookingsResponse.status}`);
            }

            const teamsData = await teamsResponse.json();
            const bookingsData = await bookingsResponse.json();

            const allTeams = teamsData.data || [];
            const bookings = Array.isArray(bookingsData) ? bookingsData : (bookingsData.data || []);

            if (allTeams.length === 0) {
                timelineEl.html(`<p class="text-center text-muted mt-3">No teams found in the system.</p>`);
                return;
            }

            renderDayTimeline(allTeams, bookings, date);

        } catch (error) {
            console.error('❌ Error fetching day timeline data:', error);
            timelineEl.html(`<p class="text-center text-danger mt-3">Could not load timeline data. ${error.message}</p>`);
        }
    }


    function formatTime(decimalHour) {
        const hour = Math.floor(decimalHour);
        const minutes = Math.round((decimalHour - hour) * 60);
        const formattedMinutes = minutes < 10 ? '0' + minutes : minutes;
        return `${hour}:${formattedMinutes}`;
    }

    function renderDayTimeline(allTeams, bookings, date) {

        const timelineEl = $("#dayTimelineContent");
        timelineEl.html(""); // Clear loading spinner

        const slots = [];
        for (let i = 8; i < 22; i += 0.25) {
            slots.push(i);
        }
        const hours = [];
        for (let i = 8; i <= 21; i++) {
            hours.push(i);
        }

        // 3. Build the HTML string
        let html = `
            <style>
                .timeline-table {
                    border-collapse: collapse;
                }
                .timeline-table th, .timeline-table td {
                    text-align: center;
                    vertical-align: middle;
                    font-size: 0.8rem;
                    white-space: nowrap;
                    overflow: hidden;
                    text-overflow: ellipsis;
                    border: 1px solid #dee2e6;
                }
                .timeline-table th {
                    padding: 8px 4px;
                }
                .timeline-table th:first-child,
                .timeline-table td:first-child {
                    width: 130px; /* Fixed width for team name */
                    white-space: normal;
                    text-align: left;
                    font-weight: bold;
                    padding-left: 8px;
                    position: sticky;
                    left: 0;
                    z-index: 2;
                }
                .slot-booked {
                    background-color: #0d6efd; /* Bootstrap primary */
                    color: white;
                    border: 1px solid #0a58ca;
                    padding: 8px 4px;
                    font-size: 0.75rem;
                    border-radius: 4px;
                    z-index: 1;
                }
                .slot-available {
                    padding: 2px;
                }
                .add-slot-btn {
                    font-size: 1rem;
                    line-height: 1;
                    padding: 2px 5px;
                    border-radius: 50%;
                    font-weight: bold;
                    color: #0d6efd;
                    background: transparent;
                    border: 1px solid transparent;
                }
                .add-slot-btn:hover {
                    color: #0750beff;
                }
            </style>
            <div class="table-responsive">
            <table class="table bordered-table timeline-table ">
                <thead>
                    <tr>
                        <th>Team</th>
        `;

        hours.forEach(hour => {
            html += `<th colspan="4">${hour}:00</th>`;
        });
        html += `</tr></thead><tbody>`;


        allTeams.forEach(team => {
            if (team.is_active !== "1" || !team.team_name || team.team_name.trim() === "") {
                return;
            }

            html += `<tr><td>${team.team_name}</td>`;


            const slotMap = {};
            slots.forEach(s => slotMap[s] = {
                status: 'empty'
            });

            const teamBookings = bookings.filter(b => b.team_id == team.id);

            teamBookings.forEach(booking => {
                const startSlot = Math.floor(parseTime(booking.start_time) * 4) / 4;
                const endSlot = Math.ceil(parseTime(booking.end_time) * 4) / 4;

                for (let s = startSlot; s < endSlot; s += 0.25) {
                    if (slotMap[s] !== undefined) {

                        if (s === startSlot) {
                            const span = Math.round((endSlot - startSlot) / 0.25);
                            slotMap[s] = {
                                status: 'booked',
                                isStart: true,
                                booking: booking,
                                span: span
                            };
                        } else {
                            slotMap[s] = {
                                status: 'booked',
                                isStart: false
                            };
                        }
                    }
                }
            });

            for (let i = 0; i < slots.length; i++) {
                const slotDecimal = slots[i];
                const slot = slotMap[slotDecimal];

                // console.log(team, "🧖 team");

                if (slot.status === 'empty') {
                    const timeString = formatTime(slotDecimal);
                    html += `
                        <td class="slot-available">
                            <button class="btn add-slot-btn" 
                                    data-team-id="${team.id}" 
                                    data-team-name="${team.team_name}"
                                    data-date="${date}"
                                    data-start-time="${timeString}"
                                    data-team-mem="${team.team_member_names}"
                                    data-team-mem-id="${team.team_member_id}"
                                    data-bookings='${JSON.stringify(teamBookings)}'
                                    title="Add slot for ${team.team_name} at ${timeString}:00">
                                +
                                ${timeString}
                            </button>
                        </td>
                    `;
                } else if (slot.status === 'booked' && slot.isStart) {
                    // This is the start of a booking, render it with colspan
                    const booking = slot.booking;
                    const title = `Invoice: ${booking.invoice_no}\nSales: ${booking.sales_name}\nTime: ${booking.start_time} - ${booking.end_time}\nType: ${booking.type}`;

                    console.log(slot, "slot ->");

                    html += `
                        <td class="slot-booked text-primary-light" colspan="${slot.span}" title="${title}" style="background:${colors[slot.booking.calendar_type]}">
                            ${booking.invoice_no}
                        </td>
                    `;
                    // Skip the loop for the hours covered by this colspan
                    i += (slot.span - 1);
                }
                // If slot.status is 'booked' but not isStart, we do nothing.
                // It was already covered by a previous cell's colspan.
            }

            html += `</tr>`;
        });

        html += `</tbody></table></div>`;
        timelineEl.html(html);

        $('#dayTimelineContent .add-slot-btn').click(function() {
            const teamId = $(this).data('team-id');
            const teamName = $(this).data('team-name');
            const date = $(this).data('date');
            const startTime = $(this).data('start-time');
            const teamBookingsData = $(this).data('bookings');

            const teamMem = $(this).data('team-mem');
            const teamMemId = $(this).data('team-mem-id');

            console.log(`Add slot clicked for:
                Team: ${teamName} (ID: ${teamId})
                Date: ${date}
                Start Time: ${startTime}
            `);

            openAddSlotModal(teamId, teamName, date, startTime, bookings, teamBookingsData, teamMem, teamMemId);
        });
    }


    function parseTime(timeString) {
        if (!timeString) return 0;
        const [hours, minutes] = timeString.split(':').map(Number);
        return hours + (minutes / 60);
    }

    function formatTime(decimalTime) {
        const hours = Math.floor(decimalTime);
        const minutes = Math.round((decimalTime - hours) * 60);
        const h = hours.toString().padStart(2, '0');
        const m = minutes.toString().padStart(2, '0');
        return `${h}:${m}`;
    }


    function openAddSlotModal(teamId, teamName, date, startTime, bookings, teamBookings, teamMem, teamMemId) {


        console.log(teamId, teamName, date, startTime, bookings, "🚀 -->");

        $('#addSlotForm')[0].reset();
        $('#slotTeamId').val(teamId);
        $('#slotDate').val(date);
        $('#slotTeamName').val(teamName);
        $('#slotDateDisplay').val(dayjs(date).format('dddd, DD MMMM YYYY'));
        $('#slotStartTime').val(startTime);
        $('#teamMem').val(teamMem);
        $('#teamMemId').val(teamMemId);


        const endTimeSelect = $('#slotEndTime');
        endTimeSelect.html('');
        // const startHour = parseInt(startTime.split(':')[0], 10);

        const startDecimal = parseTime(startTime);

        let nextBookingStartHour = 22;

        if (teamBookings && teamBookings.length > 0) {
            const futureBookings = teamBookings
                .map(b => parseTime(b.start_time))
                .filter(bTime => bTime > startDecimal)
                .sort((a, b) => a - b);
            if (futureBookings.length > 0) {
                nextBookingStartHour = futureBookings[0];
            }
        }

        console.log(`Start hour: ${startTime}, Next booking starts at: ${nextBookingStartHour}`);


        //         for (let h = startHour + 0.25; h <= nextBookingStartHour; h += 0.25) {
        for (let h = startDecimal + 0.25; h <= nextBookingStartHour + 0.0001; h += 0.25) {
            const timeString = formatTime(h);
            endTimeSelect.append(`<option value="${timeString}">${timeString}</option>`);
        }

        $('#teamBookingModal').modal('show');
    }

    $('#saveSlotButton').click(async function() {

        const teamId = $('#slotTeamId').val();
        const date = $('#slotDate').val();
        const startTime = $('#slotStartTime').val();
        const endTime = $('#slotEndTime').val();
        const invoiceNo = $('#invoiceId').val();
        const duration = $('#bookingDuration').val();
        const teamName = $('#slotTeamName').val();
        const bookingType = $('#bookingType').val();
        const teamMem = $('#teamMem').val();
        const teamMemId = $('#teamMemId').val();

        console.log('slotTeamId', teamId,
            'slotDate', date,
            'slotStartTime', startTime,
            'slotEndTime', endTime,
            'slotInvoice', invoiceNo,
            'bookingDuration', duration,
            'slotTeamName', teamName,
            'bookingType', bookingType,
            'teamMem', teamMem,
            'teamMemId', teamMemId, "🔥");


        if (!endTime) {
            alert("Please select an end time.");
            return;
        }
        if (!invoiceNo) {
            alert("Contact Support InvoiceId Error");
            return;
        }


        $.ajax({
            url: 'calendar/create_slot_booking',
            type: 'POST',
            data: {
                'slotTeamId': teamId,
                'slotDate': date,
                'slotStartTime': startTime,
                'slotEndTime': endTime,
                'slotInvoice': invoiceNo,
                'bookingDuration': duration,
                'slotTeamName': teamName,
                'bookingType': bookingType,
                'teamMem': teamMem,
                'teamMemId': teamMemId
            },
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        title: 'Slot Booking Successful',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#teamBookingModal').modal('hide');
                    $('#dayTimelineModal').modal('hide');
                    $('#invoice_data_table').DataTable().ajax.reload();


                } else {
                    Swal.fire({
                        title: 'Slot Booking Failed !',
                        icon: 'error',
                        timer: 1500,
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

            }
        });


    });
</script>
<?= $this->endSection() ?>