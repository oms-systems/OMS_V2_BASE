<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Company Portal</title>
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
                <h6 class="fw-semibold mb-0">Company List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_company_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i> Create Company</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="company_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">ID</th>
                                    <th scope="col">Company Name</th>
                                    <th scope="col">Company Desc</th>
                                    <th scope="col">Company Address</th>
                                    <th scope="col">Company Code</th>
                                    <th scope="col">Invoice Prefix</th>
                                    <th scope="col">Company Ph Num</th>
                                    <th scope="col">Company Email</th>
                                    <th scope="col">Company Gst ($)</th>
                                    <th scope="col">Company Qr Img</th>
                                    <th scope="col">Company Billing Address</th>
                                    <th scope="col">Company Bank Account Name</th>
                                    <th scope="col">Company Bank Account Number</th>
                                    <th scope="col">Company Paynow Account</th>
                                    <th scope="col">Company Status</th>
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


        <!-- CREATE ITEM -->
        <div class="modal fade" id="create_company_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Company</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="create_company_form" autocomplete="off" method="post">

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Name</label>
                                    <div class="position-relative">
                                        <input id="company_name" name="company_name" class="form-control" required placeholder="Enter Company Name"/>
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-8 mb-20">
                                    <label for="company_desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Description</label>
                                    <div class="position-relative">
                                        <input id="company_desc" name="company_desc" class="form-control" required placeholder="Enter Description"/>
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Address</label>
                                    <textarea id="company_address" name="company_address" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Company Address"></textarea>
                                </div>

                                <!-- Company code -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_code" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Code</label>
                                    <div class="position-relative">
                                        <input id="company_code" name="company_code" class="form-control" required placeholder="Enter Code"/>
                                    </div>
                                </div>

                                <!-- Invoice prefix -->
                                <div class="col-md-4 mb-20">
                                    <label for="invoice_prefix" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Prefix</label>
                                    <div class="position-relative">
                                        <input id="invoice_prefix" name="invoice_prefix" class="form-control" required placeholder="HRC"/>
                                    </div>
                                </div>

                                <!-- Company PH Num -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_ph_num_01" class="form-label fw-semibold text-primary-light text-sm mb-8">Company PH Num</label>
                                    <div class="position-relative">
                                        <input id="company_ph_num_01" name="company_ph_num_01" class="form-control" required placeholder="Company Ph Num 01"/>
                                    </div>
                                </div>

                                <!-- Company PH Num 02 -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_ph_num_02" class="form-label fw-semibold text-primary-light text-sm mb-8">Company PH Num 02</label>
                                    <div class="position-relative">
                                        <input id="company_ph_num_02" name="company_ph_num_02" class="form-control" placeholder="Company Ph Num 02"/>
                                    </div>
                                </div>

                                <!-- Company Email -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Email</label>
                                    <div class="position-relative">
                                        <input id="company_email" name="company_email" class="form-control" placeholder="Enter Email"/>
                                    </div>
                                </div>

                                <!-- company_gst_percentage -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_gst_percentage" class="form-label fw-semibold text-primary-light text-sm mb-8">Company GST ($)</label>
                                    <div class="position-relative">
                                        <input id="company_gst_percentage" name="company_gst_percentage" class="form-control" placeholder="Enter GST $"/>
                                    </div>
                                </div>


                                <!-- company_qr_code_image -->
                                <div class="col-md-12 mb-20">
                                    <label for="company_billing_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Billing Address</label>
                                    <div class="position-relative">
                                        <textarea id="company_billing_address" name="company_billing_address" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Billing Address"></textarea>
                                    </div>
                                </div>


                                <!-- company_bank_account_name -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_bank_account_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Bank Acc</label>
                                    <div class="position-relative">
                                        <input id="company_bank_account_name" name="company_bank_account_name" class="form-control" placeholder="Enter Bank Acc"/>
                                    </div>
                                </div>

                                <!-- company_bank_account_number -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_bank_account_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Bank Acc No</label>
                                    <div class="position-relative">
                                        <input id="company_bank_account_number" name="company_bank_account_number" class="form-control" placeholder="Enter Bank Acc No"/>
                                    </div>
                                </div>

                                <!-- company_paynow_account -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_paynow_account" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Paynow No</label>
                                    <div class="position-relative">
                                        <input id="company_paynow_account" name="company_paynow_account" class="form-control" placeholder="Enter Paynow No" />
                                    </div>
                                </div>

                                <!-- company_logo -->
                                <div class="col-md-6 mb-20">
                                    <label for="logo-upload-file-multiple" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Logo</label>
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="logo-uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                        <input id="company_logo" name="company_logo" class="form-control" required hidden />
                                        <label class="logo-upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="logo-upload-file-multiple">
                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                            <span class="fw-semibold text-secondary-light">Upload</span>
                                            <input id="logo-upload-file-multiple" type="file" hidden multiple>
                                        </label>
                                    </div>
                                </div>


                                <!-- company_qr_code_image -->
                                <div class="col-md-6 mb-20">
                                    <label for="pn_payment_image" class="form-label fw-semibold text-primary-light text-sm mb-8">Company QR Code Img</label>
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="qr-uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                        <input id="company_qr_code_image" name="company_qr_code_image" class="form-control" hidden />
                                        <label class="qr-upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="qr-upload-file-multiple">
                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                            <span class="fw-semibold text-secondary-light">Upload</span>
                                            <input id="qr-upload-file-multiple" type="file" hidden>
                                        </label>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Create
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <!-- EDIT INVOICE -->
        <div class="modal fade" id="edit_company_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Company</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_company_form" autocomplete="off" method="post">

                            <div class="row">

                                <!-- Name -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Name</label>
                                    <div class="position-relative">
                                        <input id="edit_db_id" name="edit_db_id" class="form-control" required hidden />
                                        <input id="edit_company_name" name="company_name" class="form-control" required placeholder="Enter Company Name" />
                                    </div>
                                </div>

                                <!-- Description -->
                                <div class="col-md-8 mb-20">
                                    <label for="company_desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Description</label>
                                    <div class="position-relative">
                                        <input id="edit_company_desc" name="company_desc" class="form-control" required placeholder="Enter Description" />
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Address</label>
                                    <textarea id="edit_company_address" name="company_address" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Company Address"></textarea>
                                </div>

                                <!-- Company code -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_code" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Code</label>
                                    <div class="position-relative">
                                        <input id="edit_company_code" name="company_code" class="form-control" required placeholder="Enter Code" />
                                    </div>
                                </div>

                                <!-- Invoice prefix -->
                                <div class="col-md-4 mb-20">
                                    <label for="invoice_prefix" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Prefix</label>
                                    <div class="position-relative">
                                        <input id="edit_invoice_prefix" name="invoice_prefix" class="form-control" required placeholder="HRC" />
                                    </div>
                                </div>

                                <!-- Company PH Num -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_ph_num_01" class="form-label fw-semibold text-primary-light text-sm mb-8">Company PH Num</label>
                                    <div class="position-relative">
                                        <input id="edit_company_ph_num_01" name="company_ph_num_01" class="form-control" required placeholder="Company Ph Num 01" />
                                    </div>
                                </div>

                                <!-- Company PH Num 02 -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_ph_num_02" class="form-label fw-semibold text-primary-light text-sm mb-8">Company PH Num 02</label>
                                    <div class="position-relative">
                                        <input id="edit_company_ph_num_02" name="company_ph_num_02" class="form-control" placeholder="Company Ph Num 02" />
                                    </div>
                                </div>

                                <!-- Company Email -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Email</label>
                                    <div class="position-relative">
                                        <input id="edit_company_email" name="company_email" class="form-control" placeholder="Enter Email" />
                                    </div>
                                </div>

                                <!-- company_gst_percentage -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_gst_percentage" class="form-label fw-semibold text-primary-light text-sm mb-8">Company GST ($)</label>
                                    <div class="position-relative">
                                        <input id="edit_company_gst_percentage" name="company_gst_percentage" class="form-control" placeholder="Enter GST $" />
                                    </div>
                                </div>


                                <!-- company_qr_code_image -->
                                <div class="col-md-12 mb-20">
                                    <label for="company_billing_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Billing Address</label>
                                    <div class="position-relative">
                                        <textarea id="edit_company_billing_address" name="company_billing_address" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Billing Address"></textarea>
                                    </div>
                                </div>


                                <!-- company_bank_account_name -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_bank_account_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Bank Acc</label>
                                    <div class="position-relative">
                                        <input id="edit_company_bank_account_name" name="company_bank_account_name" class="form-control" placeholder="Enter Bank Acc" />
                                    </div>
                                </div>

                                <!-- company_bank_account_number -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_bank_account_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Bank Acc No</label>
                                    <div class="position-relative">
                                        <input id="edit_company_bank_account_number" name="company_bank_account_number" class="form-control" placeholder="Enter Bank Acc No" />
                                    </div>
                                </div>

                                <!-- company_paynow_account -->
                                <div class="col-md-4 mb-20">
                                    <label for="company_paynow_account" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Paynow No</label>
                                    <div class="position-relative">
                                        <input id="edit_company_paynow_account" name="company_paynow_account" class="form-control" placeholder="Enter Paynow No" />
                                    </div>
                                </div>



                                <!-- company_logo -->
                                <div class="col-md-6 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Company Logo</label>
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="edit-logo-uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                        <input id="edit_company_logo" name="company_logo" class="form-control" required hidden />
                                        <!-- match for + id -->
                                        <label class="logo-upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="edit_logo_upload">
                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                            <span class="fw-semibold text-secondary-light">Upload</span>
                                        </label>
                                        <input id="edit_logo_upload" type="file" hidden accept="image/*">
                                    </div>
                                </div>

                                <!-- company_qr_code_image -->
                                <div class="col-md-6 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Company QR Code Img</label>
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="edit-qr-uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                        <input id="edit_company_qr_code_image" name="company_qr_code_image" class="form-control" hidden />
                                        <!-- match for + id -->
                                        <label class="qr-upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="edit_qr_upload">
                                            <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                            <span class="fw-semibold text-secondary-light">Upload</span>
                                        </label>
                                        <input id="edit_qr_upload" type="file" hidden accept="image/*">
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Update
                                    </button>
                                </div>

                            </div>
                        </form>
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
        getCompanyDetails();
        console.log('👈');

    });



    function getCompanyDetails() {
        company_data_table = $('#company_data_table').DataTable({
            "ajax": "company/get_all_items",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['id']}</div>
                        `;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['company_name']}</div>
                          <div class="fs-6 text-secondary">${full['company_desc']}</div>

                    `;
                }
            }, {
                "targets": 2,
                "render": function(url, type, full, meta) {
                    return `<img src=${full['company_logo_image']} alt="${full['company_name']}" class="w-60-px h-60-px flex-shrink-0 me-12 overflow-hidden">`;

                }
            }, {
                "targets": 3,
                "sorting": false,
                "className": "product-name-col",
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['company_address']}</div>`;

                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_code']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['invoice_prefix']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_ph_num_01']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_email']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_gst_percentage']}</div>
                        `;
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <img src=${full['company_qr_code_image']} alt="${full['company_name']}" class="w-50-px h-50-px rounded-none flex-shrink-0 me-12 overflow-hidden">
                        `;
                }
            }, {
                "targets": 10,
                "sorting": false,
                "className": "product-name-col",
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_billing_address']}</div>
                        `;
                }
            }, {
                "targets": 11,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_bank_account_name']}</div>
                        `;
                }
            }, {
                "targets": 12,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_bank_account_number']}</div>
                        `;
                }
            }, {
                "targets": 13,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['company_paynow_account']}</div>
                        `;
                }
            }, {
                "targets": 14,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    if (full['is_removed'] == 0) {
                        return `<div class="badge rounded-pill text-bg-success">ACTIVE</div>`;
                    } else {
                        return `<div class="badge rounded-pill text-bg-danger">INACTIVE</div>`;
                    }
                }
            }, {
                "targets": 15,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    // FUTURE_PLAN: Need to add approve logic
                    return `<td>
                     <a onclick="editCompanyItem(${full['id']})" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="lucide:edit"></iconify-icon>
                     </a>
                     <a onclick="softDeleteCompany(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                     </a>
                   </td>
                        `;
                }
            }]
        });
    }


    $('#create_company_btn').on('click', function() {
        $('#create_company_modal').modal('show');
    });

    $('#create_company_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#create_company_form').serialize();

        console.log(formData, 'formData');

        $.ajax({
            url: 'company/create_company',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    $('#company_data_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: "Successfully Created Company Item!",
                        text: "Item has been created company.",
                        icon: "success",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#create_company_modal').modal('hide');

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


    $('#logo-upload-file-multiple').on('change', function() {
        console.log('🥲');

        const files = this.files;
        const formData = new FormData();
        const uploadedImgsContainer = document.querySelector(".logo-uploaded-imgs-container");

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
                    let current = $('#company_logo').val();
                    if (current) {
                        $('#company_logo').val(current + ', ' + imageUrl);
                    } else {
                        $('#company_logo').val(imageUrl);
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

                    // Remove button handler
                    removeButton.addEventListener('click', () => {
                        imgContainer.remove();
                        // Optional: Call an API to delete image on server if needed
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    $('#qr-upload-file-multiple').on('change', function() {
        console.log('🥲');

        const files = this.files;
        const formData = new FormData();
        const uploadedImgsContainer = document.querySelector(".qr-uploaded-imgs-container");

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
                    let current = $('#company_qr_code_image').val();
                    if (current) {
                        $('#company_qr_code_image').val(current + ', ' + imageUrl);
                    } else {
                        $('#company_qr_code_image').val(imageUrl);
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

                    // Remove button handler
                    removeButton.addEventListener('click', () => {
                        imgContainer.remove();
                        // Optional: Call an API to delete image on server if needed
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    const uploadedImgsContainer = document.querySelector(".edit-logo-uploaded-imgs-container");
    const uploadedImgsContainerQR = document.querySelector(".edit-qr-uploaded-imgs-container");

    function editCompanyItem(id) {
        console.log(id, '👈👈')


        $.ajax({
            url: `company/edit_company/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status == 'success') {

                    console.log(response.data, '👈');
                    console.log(response.data[0].company_name, '👈 x');

                    $('#edit_company_name').val(response.data[0].company_name);
                    $('#edit_company_desc').val(response.data[0].company_desc);
                    $('#edit_company_address').val(response.data[0].company_address);
                    $('#edit_company_code').val(response.data[0].company_code);
                    $('#edit_invoice_prefix').val(response.data[0].invoice_prefix);
                    $('#edit_company_ph_num_01').val(response.data[0].company_ph_num_01);
                    $('#edit_company_ph_num_02').val(response.data[0].company_ph_num_02);
                    $('#edit_company_email').val(response.data[0].company_email);
                    $('#edit_company_gst_percentage').val(response.data[0].company_gst_percentage);
                    $('#edit_company_billing_address').val(response.data[0].company_billing_address);
                    $('#edit_company_bank_account_name').val(response.data[0].company_bank_account_name);
                    $('#edit_company_bank_account_number').val(response.data[0].company_bank_account_number);
                    $('#edit_company_paynow_account').val(response.data[0].company_paynow_account);
                    $('#edit_company_logo').val(response.data[0].company_logo_image);
                    $('#edit_company_qr_code_image').val(response.data[0].company_qr_code_image);
                    $('#edit_db_id').val(response.data[0].id);




                    if (response.data[0].company_logo_image) {
                        renderSinglePreview({
                            containerSel: '.edit-logo-uploaded-imgs-container',
                            hiddenInputSel: '#edit_company_logo',
                            imageUrl: response.data[0].company_logo_image
                        });
                    }

                    if (response.data[0].company_qr_code_image) {
                        renderSinglePreview({
                            containerSel: '.edit-qr-uploaded-imgs-container',
                            hiddenInputSel: '#edit_company_qr_code_image',
                            imageUrl: response.data[0].company_qr_code_image
                        });
                    }


                    $('#edit_logo_upload').on('change', function() {
                        const file = this.files && this.files[0];
                        if (!file) return;

                    });

                    $('#edit_company_modal').modal('show');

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
                console.log("Error");
            }
        });
    }


    $('#edit_logo_upload').on('change', function() {
        console.log('🥲');

        const files = this.files;
        const formData = new FormData();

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
                    let current = $('#edit_company_logo').val();
                    if (current) {
                        $('#edit_company_logo').val(current + ', ' + imageUrl);
                    } else {
                        $('#edit_company_logo').val(imageUrl);
                    }

                    renderSinglePreview({
                        containerSel: '.edit-logo-uploaded-imgs-container',
                        hiddenInputSel: '#edit_company_logo',
                        imageUrl: imageUrl
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    $('#edit_qr_upload').on('change', function() {
        console.log('🥲');

        const files = this.files;
        const formData = new FormData();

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
                    let current = $('#edit_company_qr_code_image').val();
                    if (current) {
                        $('#edit_company_qr_code_image').val(current + ', ' + imageUrl);
                    } else {
                        $('#edit_company_qr_code_image').val(imageUrl);
                    }

                    renderSinglePreview({
                        containerSel: '.edit-qr-uploaded-imgs-container',
                        hiddenInputSel: '#edit_company_qr_code_image',
                        imageUrl: imageUrl
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    $('#edit_company_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_company_form').serialize();

        $.ajax({
            url: 'company/update_company',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    $('#company_data_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: "Successfully Created Company Item!",
                        text: "Item has been created company.",
                        icon: "success",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#edit_company_modal').modal('hide');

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
    })


    function softDeleteCompany(id) {
        Swal.fire({
            title: "You're Removing this Company ?",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'company/soft_delete',
                    type: 'POST',
                    data: {
                        delete_db_id: id,
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            Swal.fire({
                                title: "Removed Success!",
                                text: "Company has been removed.",
                                icon: "success",
                                customClass: {
                                    title: 'swal2-custom-title',
                                    confirmButton: 'swal2-custom-confirm',
                                    cancelButton: 'swal2-custom-cancel-confirm',
                                    popup: 'swal2-custom-popup'

                                }
                            });
                            $('#company_data_table').DataTable().ajax.reload();
                        } else {
                            Swal.fire({
                                title: "Removed Failed",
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

    // Common helper function for image previewing 
    function renderSinglePreview({
        containerSel,
        hiddenInputSel,
        imageUrl
    }) {
        const $container = $(containerSel);
        const $hidden = $(hiddenInputSel);

        // remove any existing preview (single image behavior)
        $container.empty();

        // build DOM
        const $wrap = $('<div/>', {
            class: 'position-relative h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50'
        });

        const $remove = $(`
    <button type="button" class="uploaded-img__remove position-absolute top-0 end-0 z-1 text-2xxl line-height-1 me-8 mt-8 d-flex" aria-label="Remove image">
      <iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>
    </button>
  `);

        const $img = $('<img/>', {
            class: 'w-100 h-100 object-fit-cover',
            alt: 'preview'
        });

        // set src (url or file object)
        if (typeof imageUrl === 'string') {
            $img.attr('src', imageUrl);
            $hidden.val(imageUrl); // store URL in hidden input
        } else if (imageUrl instanceof File) {
            const blobUrl = URL.createObjectURL(imageUrl);
            $img.attr('src', blobUrl);
            // if you need to upload later, keep the File elsewhere; hidden keeps display URL or leave empty
            $hidden.val('');
        }

        $wrap.append($remove, $img);
        $container.append($wrap);

        // remove handler
        $remove.on('click', () => {
            $wrap.remove();
            $hidden.val('');
        });
    }

    // end


    $('#edit_category_modal').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_category_form').serialize();

        console.log(formData, '👈 formData');

        $.ajax({
            url: `category/update`,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Updated Brand Item',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#category_data_table').DataTable().ajax.reload();
                    $('#edit_category_modal').modal('hide');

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

    function softDeleteItem($id) {
        Swal.fire({
            title: "Do you want to remove this category ?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, delete it!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'category/softDelete',
                    type: 'POST',
                    data: {
                        'category_id': $id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#category_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Successfully Removed!",
                                text: "Your file has been deleted.",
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
                                title: "Removed Failed",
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
                        Swal.fire({
                            title: "Removed Failed",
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
        });
    }
</script>
<?= $this->endSection() ?>