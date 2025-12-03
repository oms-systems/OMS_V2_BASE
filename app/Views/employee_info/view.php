<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee List</title>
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
    <div>
        <?= view('header') ?>
        <div class="dashboard-main-body">

            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Employee List</h6>
            </div>

            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a onclick="create_new_employee()" class="btn btn-sm btn-success-600 rounded"><i class="ri-add-line"></i><i class="ri-user-line"></i> Create Employee</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="employee_details_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">👇</th>
                                    <th scope="col text-center">Full Name</th>
                                    <th scope="col text-center">DOB</th>
                                    <th scope="col text-center">Email</th>
                                    <th scope="col text-center">Whatsapp Num</th>
                                    <th scope="col text-center">Department</th>
                                    <th scope="col text-center">Designation</th>
                                    <th scope="col text-center">Join Date</th>
                                    <th scope="col text-center">Active</th>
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


        <!-- Create Employee Modal -->
        <div class="modal fade" id="create_employee_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="create_employee_modal_title">Create Employee 🙍</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">

                        <form id="create_employee" autocomplete="off">
                            <input type="hidden" name="id" id="emp_id" value="">
                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="employee_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Name</label>
                                    <div class="position-relative">
                                        <input id="employee_name" name="employee_name" class="form-control" placeholder="Enter Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="employee_full_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Full Name</label>
                                    <div class="position-relative">
                                        <input id="employee_full_name" name="employee_full_name" class="form-control" placeholder="Enter Full Name" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="employee_dob" class="form-label fw-semibold text-primary-light text-sm mb-8">DOB</label>
                                    <div class="position-relative">
                                        <input id="employee_dob" name="employee_dob" class="form-control" placeholder="Enter DOB" type="date" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="employee_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Email</label>
                                    <div class="position-relative">
                                        <input id="employee_email" name="employee_email" class="form-control" placeholder="Enter Email" type="email" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="employee_whatsapp_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Whatsapp Number</label>
                                    <div class="position-relative">
                                        <input id="employee_whatsapp_number" name="employee_whatsapp_number" class="form-control" placeholder="Enter Whatsapp Number" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="employee_ph_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Ph Number</label>
                                    <div class="position-relative">
                                        <input id="employee_ph_number" name="employee_ph_number" class="form-control" placeholder="Enter Ph Number" />
                                    </div>
                                </div>

                                <div class="col-md-8 mb-20">
                                    <label for="major_in" class="form-label fw-semibold text-primary-light text-sm mb-8">Major In</label>
                                    <div class="position-relative">
                                        <input id="employee_major_in" name="major_in" class="form-control" placeholder="Enter Major" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="employee_emergency_contact_no" class="form-label fw-semibold text-primary-light text-sm mb-8">Emergency Ph Num</label>
                                    <div class="position-relative">
                                        <input id="employee_emergency_contact_no" name="employee_emergency_contact_no" class="form-control" placeholder="Enter Emergency Ph num" />
                                    </div>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="employee_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Address</label>
                                    <textarea id="employee_address" name="employee_address" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter address"></textarea>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="employee_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Employee Remark</label>
                                    <textarea id="employee_remark" name="employee_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Employee Remark"></textarea>
                                </div>


                                <div class="col-lg-4 text-start">
                                    <label class="form-label">Choose Department</label>
                                    <input id="select_employee_department_input" name="select_employee_department_input" class="form-control" hidden />
                                    <select id="select_employee_department" placeholder="Select a Department..." autocomplete="off" class="form-select text-start" required>
                                        <option value="">Select One ...</option>
                                        <option value="manager">Manager</option>
                                        <option value="sales">Sales</option>
                                        <option value="worker">Worker</option>
                                        <option value="accounts">Accounts</option>
                                        <option value="hr">HR</option>
                                        <option value="marketing">Marketing</option>
                                    </select>
                                </div>


                                <div class="col-md-8 mb-20">
                                    <label for="employee_designation" class="form-label fw-semibold text-primary-light text-sm mb-8">Designation</label>
                                    <div class="position-relative">
                                        <input id="employee_designation" name="employee_designation" class="form-control" placeholder="Enter Designation" />
                                    </div>
                                </div>


                                <div class="col-md-8">
                                    <label for="employee_image_url" class="form-label fw-semibold text-primary-light text-sm mb-8">Employee Image</label>
                                    <div class="card-body py-10">
                                        <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                            <div class="uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                            <input id="employee_image_url" type="text" hidden name="employee_image_url">

                                            <label id="upload_label" class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file-multiple">
                                                <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                <span class="fw-semibold text-secondary-light">Upload</span>
                                                <input id="upload-file-multiple" type="file" hidden name="upload-file-multiple">
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="employee_join_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Join Date</label>
                                    <div class="position-relative">
                                        <input id="employee_join_date" name="employee_join_date" class="form-control" type="date" />
                                    </div>
                                </div>



                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24" id="create_form_btns">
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

        <!-- View Employee Modal -->
        <div class="modal fade" id="view_employee_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="view_employee_modal_title">View Employee 🙍</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">

                        <form id="view_employee" autocomplete="off">
                            <input type="hidden" name="view_id" id="view_emp_id" value="">
                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Name</label>
                                    <div class="position-relative">
                                        <input id="view_employee_name" name="view_employee_name" class="form-control" placeholder="Enter Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_full_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Full Name</label>
                                    <div class="position-relative">
                                        <input id="view_employee_full_name" name="view_employee_full_name" class="form-control" placeholder="Enter Full Name" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_dob" class="form-label fw-semibold text-primary-light text-sm mb-8">DOB</label>
                                    <div class="position-relative">
                                        <input id="view_employee_dob" name="view_employee_dob" class="form-control" placeholder="Enter DOB" type="date" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Email</label>
                                    <div class="position-relative">
                                        <input id="view_employee_email" name="view_employee_email" class="form-control" placeholder="Enter Email" type="email" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_whatsapp_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Whatsapp Number</label>
                                    <div class="position-relative">
                                        <input id="view_employee_whatsapp_number" name="view_employee_whatsapp_number" class="form-control" placeholder="Enter Whatsapp Number" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_ph_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Ph Number</label>
                                    <div class="position-relative">
                                        <input id="view_employee_ph_number" name="view_employee_ph_number" class="form-control" placeholder="Enter Ph Number" />
                                    </div>
                                </div>

                                <div class="col-md-8 mb-20">
                                    <label for="view_major_in" class="form-label fw-semibold text-primary-light text-sm mb-8">Major In</label>
                                    <div class="position-relative">
                                        <input id="view_employee_major_in" name="view_major_in" class="form-control" placeholder="Enter Major" />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_emergency_contact_no" class="form-label fw-semibold text-primary-light text-sm mb-8">Emergency Ph Num</label>
                                    <div class="position-relative">
                                        <input id="view_employee_emergency_contact_no" name="view_employee_emergency_contact_no" class="form-control" placeholder="Enter Emergency Ph num" />
                                    </div>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="view_employee_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Address</label>
                                    <textarea id="view_employee_address" name="view_employee_address" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter address"></textarea>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="view_employee_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Employee Remark</label>
                                    <textarea id="view_employee_remark" name="view_employee_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Employee Remark"></textarea>
                                </div>


                                <div class="col-lg-4 text-start">
                                    <label class="form-label">Choose Department</label>
                                    <input id="view_select_employee_department_input" name="view_select_employee_department_input" class="form-control" hidden />
                                    <select id="view_select_employee_department" placeholder="Select a Department..." autocomplete="off" class="form-select text-start" required>
                                        <option value="">Select One ...</option>
                                        <option value="manager">Manager</option>
                                        <option value="sales">Sales</option>
                                        <option value="worker">Worker</option>
                                        <option value="accounts">Accounts</option>
                                        <option value="hr">HR</option>
                                        <option value="marketing">Marketing</option>
                                    </select>
                                </div>


                                <div class="col-md-8 mb-20">
                                    <label for="view_employee_designation" class="form-label fw-semibold text-primary-light text-sm mb-8">Designation</label>
                                    <div class="position-relative">
                                        <input id="view_employee_designation" name="view_employee_designation" class="form-control" placeholder="Enter Designation" />
                                    </div>
                                </div>


                                <div class="col-md-8">
                                    <label for="view_employee_image_url" class="form-label fw-semibold text-primary-light text-sm mb-8">Employee Image</label>
                                    <div class="card-body py-10">
                                        <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                            <div class="view_uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                            <input id="view_employee_image_url" type="text" hidden name="view_employee_image_url">

                                            <label id="view_upload_label" class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file-multiple">
                                                <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                <span class="fw-semibold text-secondary-light">Upload</span>
                                                <input id="view_upload-file-multiple" type="file" hidden name="view_upload-file-multiple">
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="view_employee_join_date" class="form-label fw-semibold text-primary-light text-sm mb-8">Join Date</label>
                                    <div class="position-relative">
                                        <input id="view_employee_join_date" name="view_employee_join_date" class="form-control" type="date" />
                                    </div>
                                </div>



                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24" id="view_form_btns">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Close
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
        get_employee_all()
    });

    function get_employee_all() {

        employee_details_table = $('#employee_details_table').DataTable({
            "ajax": `employee_info/get_all_employee`,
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
                        <div class="d-flex align-items-center">
                              <img src=${full['photo']} alt="${full['full_name']}" class="w-40-px h-40-px rounded-circle flex-shrink-0 me-12 overflow-hidden">
                              <div class="flex-grow-1">
                                <span class="text-md mb-0 fw-normal text-secondary-light">${full['full_name']}</span>
                              </div>
                            </div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['dob']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['email']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['whatsapp_number']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['department']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['designation']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['join_date']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['is_active'] == 1) {
                        return `
                        <div class="badge rounded-pill text-bg-success">ACTIVE</div>
                        `;
                    } else {
                        return `
                        <div class="badge rounded-pill text-bg-danger">INACTIVE</div>
                        `;
                    }
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['is_active'] == 1) {

                        return `
                       <td class="text-center" id="action_bar"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                <button onclick="view_employee(${full['id']})" type="button" class="bg-info-focus bg-hover-info-200 text-info-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:view" class="icon text-xl" height="22" width="22"></iconify-icon>
                                </button>
                                <button onclick="edit_employee(${full['id']})" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:edit-user-02" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>
                                <button onclick="deactivate_account(${full['id']})" type="button" class="remove-item-btn bg-danger-focus bg-hover-danger-200 text-danger-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                  <iconify-icon icon="hugeicons:user-block-02" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>
                            </div>
                          </td>
                        `;

                    } else {

                        return `
                       <td class="text-center" id="action_bar"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                <button onclick="view_employee(${full['id']})" type="button" class="bg-info-focus bg-hover-info-200 text-info-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:view" class="icon text-xl" height="22" width="22"></iconify-icon>
                                </button>
                                <button onclick="edit_employee(${full['id']})" type="button" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:edit-user-02" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>
                                <button onclick="re_activate_account(${full['id']})" type="button" class="remove-item-btn bg-success-focus bg-hover-success-200 text-success-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:user-check-01" class="menu-icon" height="22" width="22"></iconify-icon>
                                </button>
                            </div>
                          </td>
                        `;
                    }
                }
            }]
        });


        $('#new_payment_modal_btn').on('click', function() {
            new_payment_modal(id)
        })
    }

    function create_new_employee() {

        $('#create_employee_modal').modal('show');
    }

    $('#select_employee_department').on('change', function() {
        $('#select_employee_department_input').val($(this).val());
    })

    const ENDPOINTS = {
        create: 'employee_info/create',
        update: (id) => `/employee_info/update/${id}`
    };

    $('#create_employee').on('submit', function(e) {
        e.preventDefault();

        var form = $('#create_employee')[0];
        $(form).addClass('was-validated');

        var formData = $('#create_employee').serialize();

        // console.log(formData, "formData");


        const id = $('#emp_id').val().trim();
        const isUpdate = id !== '';

        const url = isUpdate ? ENDPOINTS.update(id) : ENDPOINTS.create;


        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {



                    form.reset();
                    $(form).removeClass('was-validated');
                    $(".uploaded-imgs-container").empty();

                    Swal.fire({
                        title: 'Successfully Created Employee',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });

                    $('#create_employee_modal').modal('hide');
                    $('#employee_details_table').DataTable().ajax.reload();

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
                console.log('Error in the create_employee submit')
            }
        });
    })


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
                    let current = $('#employee_image_url').val();
                    if (current) {
                        $('#employee_image_url').val(current + ', ' + imageUrl);
                    } else {
                        $('#employee_image_url').val(imageUrl);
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

    function view_employee($id) {

        $('#view_employee_modal').modal('show');


        $('#view_upload_label').addClass('d-none');
        $(".view_uploaded-imgs-container").empty();


        $.ajax({
            url: `employee_info/${$id}`,
            type: 'GET',
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log(response, '👈');
                $('#view_employee_name').val(response.data.name).prop('disabled', true);
                $('#view_employee_full_name').val(response.data.full_name).prop('disabled', true);
                $('#view_employee_dob').val(response.data.dob).prop('disabled', true);
                $('#view_employee_email').val(response.data.email).prop('disabled', true);
                $('#view_employee_whatsapp_number').val(response.data.whatsapp_number).prop('disabled', true);
                $('#view_employee_ph_number').val(response.data.phone_number).prop('disabled', true);
                $('#view_employee_major_in').val(response.data.major_in).prop('disabled', true);
                $('#view_employee_emergency_contact_no').val(response.data.emergency_contact_no).prop('disabled', true);
                $('#view_employee_address').val(response.data.address).prop('disabled', true);
                $('#view_employee_remark').val(response.data.remarks).prop('disabled', true);
                $('#view_select_employee_department').val(response.data.department).prop('disabled', true);
                $('#view_employee_designation').val(response.data.designation).prop('disabled', true);
                $('#view_employee_join_date').val(response.data.join_date).prop('disabled', true);
                const uploadedImgsContainer = document.querySelector(".view_uploaded-imgs-container");
                const imgContainer = document.createElement('div');
                imgContainer.classList.add(
                    'position-relative', 'h-120-px', 'w-120-px', 'border',
                    'input-form-light', 'radius-8', 'overflow-hidden',
                    'border-dashed', 'bg-neutral-50'
                );
                const imagePreview = document.createElement('img');
                imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                imagePreview.src = response.data.photo;
                imgContainer.appendChild(imagePreview);
                uploadedImgsContainer.appendChild(imgContainer);
            },
            error: function() {
                alert('Something went wrong contact support');
            }
        });
    }

    function edit_employee($id) {

        const uploadedImgsContainer = document.querySelector(".uploaded-imgs-container");
        const imgContainer = document.createElement('div');
        // $('#create_form_btns').addClass('d-none');
        $('#create_employee_modal_title').text('Edit Employee')
        $('#upload_label').addClass('d-none');
        $('#create_employee_modal').modal('show');
        $(".uploaded-imgs-container").empty();


        $.ajax({
            url: `employee_info/${$id}`,
            type: 'GET',
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log(response, '👈');
                $('#emp_id').val(response.data.id).prop('disabled', false);
                $('#employee_name').val(response.data.name).prop('disabled', false);
                $('#employee_full_name').val(response.data.full_name).prop('disabled', false);
                $('#employee_dob').val(response.data.dob).prop('disabled', false);
                $('#employee_email').val(response.data.email).prop('disabled', false);
                $('#employee_whatsapp_number').val(response.data.whatsapp_number).prop('disabled', false);
                $('#employee_ph_number').val(response.data.phone_number).prop('disabled', false);
                $('#employee_major_in').val(response.data.major_in).prop('disabled', false);
                $('#employee_emergency_contact_no').val(response.data.emergency_contact_no).prop('disabled', false);
                $('#employee_address').val(response.data.address).prop('disabled', false);
                $('#employee_remark').val(response.data.remarks).prop('disabled', false);
                $('#select_employee_department').val(response.data.department).prop('disabled', false);
                $('#select_employee_department_input').val(response.data.department).prop('disabled', false);
                $('#employee_designation').val(response.data.designation).prop('disabled', false);
                $('#employee_join_date').val(response.data.join_date).prop('disabled', false);
                $('#employee_image_url').val(response.data.photo).prop('disabled', false);


                imgContainer.classList.add(
                    'position-relative', 'h-120-px', 'w-120-px', 'border',
                    'input-form-light', 'radius-8', 'overflow-hidden',
                    'border-dashed', 'bg-neutral-50'
                );
                const imagePreview = document.createElement('img');
                imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                imagePreview.src = response.data.photo;
                imgContainer.appendChild(imagePreview);
                uploadedImgsContainer.appendChild(imgContainer);
            },
            error: function() {
                alert('Something went wrong contact support');
            }
        });
    }

    function deactivate_account($id) {
        $.ajax({
            url: `employee_info/deactivate/${$id}`,
            type: 'POST',
            data: {
                "active": false
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Deactivated Employee',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });

                    $('#employee_details_table').DataTable().ajax.reload();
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
                alert('Something went wrong contact support');
            }
        });
    }


    function re_activate_account($id) {
        $.ajax({
            url: `employee_info/deactivate/${$id}`,
            type: 'POST',
            data: {
                "active": 1
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Deactivated Employee',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });

                    $('#employee_details_table').DataTable().ajax.reload();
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
                alert('Something went wrong contact support');
            }
        });
    }
</script>
<?= $this->endSection() ?>