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
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="credit_note_list">
                            <thead>
                                <tr>
                                    <th scope="col text-start">ID</th>
                                    <th scope="col text-start">Credit Note No</th>
                                    <th scope="col">Created at</th>
                                    <th scope="col">Created by</th>
                                    <th scope="col">CN Status</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Remarks</th>
                                    <th scope="col">Approved Status</th>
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
                                    <input id="customer_name" name="customer_name" type="text" class="form-control radius-8" placeholder="Enter Name" required>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 1st Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="customer_1_ph_number" name="customer_1_ph_number" class="form-control no-spinner" placeholder="Enter 1st Ph num" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 2nd Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="customer_2_ph_number" name="customer_2_ph_number" class="form-control no-spinner" placeholder="Enter 2nd Ph num" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                    <div class="position-relative">
                                        <input id="customer_email" name="customer_email" class="form-control" placeholder="Enter Customer Email" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_unit_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Unit Number</label>
                                    <div class="position-relative">
                                        <input id="customer_unit_number" name="customer_unit_number" class="form-control" placeholder="Enter Unit Number" required />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_postal_code" class="form-label fw-semibold text-primary-light text-sm mb-8">Postal Code</label>
                                    <div class="position-relative">
                                        <input type="number" id="customer_postal_code" name="customer_postal_code" class="form-control no-spinner" placeholder="Enter Postal Code" required />
                                    </div>
                                </div>


                                <div class="col-md-6 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                    <div class="position-relative">
                                        <textarea id="customer_address" class="form-control" name="customer_address" rows="4" cols="50" placeholder="Enter Customer Address" /></textarea>
                                    </div>
                                </div>




                                <div class="col-6 mb-20">
                                    <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                    <textarea id="customer_remark" name="customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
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



        <!-- EDIT CUSTOMERS -->

        <div class="modal fade" id="edit_customer_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Customer</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="update_customer_form" autocomplete="off">

                            <div class="row">

                                <div class="col-4 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Name</label>
                                    <input id="customer_id" name="customer_id" type="text" class="form-control radius-8" required hidden>
                                    <input id="update_customer_name" name="update_customer_name" type="text" class="form-control radius-8" placeholder="Enter Name" required>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 1st Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="update_customer_1_ph_number" name="update_customer_1_ph_number" class="form-control" placeholder="Enter 1st Ph num" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer 2nd Ph Number</label>
                                    <div class="position-relative">
                                        <input type="number" id="update_customer_2_ph_number" name="update_customer_2_ph_number" class="form-control" placeholder="Enter 2nd Ph num" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                    <div class="position-relative">
                                        <input id="update_customer_email" name="update_customer_email" class="form-control" placeholder="Enter Customer Email" required />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="customer_unit_number" class="form-label fw-semibold text-primary-light text-sm mb-8">Unit Number</label>
                                    <div class="position-relative">
                                        <input id="update_customer_unit_number" name="update_customer_unit_number" class="form-control" placeholder="Enter Unit Number" required />
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="customer_postal_code" class="form-label fw-semibold text-primary-light text-sm mb-8">Postal Code</label>
                                    <div class="position-relative">
                                        <input type="number" id="update_customer_postal_code" name="update_customer_postal_code" class="form-control" placeholder="Enter Postal Code" required />
                                    </div>
                                </div>


                                <div class="col-md-6 mb-20">
                                    <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                    <div class="position-relative">
                                        <textarea id="update_customer_address" class="form-control" name="update_customer_address" rows="4" cols="50" placeholder="Enter Customer Address" /></textarea>
                                    </div>
                                </div>




                                <div class="col-6 mb-20">
                                    <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                    <textarea id="update_customer_remark" name="update_customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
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
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <!-- main js -->
    <script src="assets/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        get_credit_note_table();

    });

    function get_credit_note_table() {

        credit_note_list = $('#credit_note_list').DataTable({
            "ajax": "get_all_credit_items_list",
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
                        <div class="fs-6 text-center">${full['credit_note_no']}</div>
                        `;
                    }
                }, {
                    "targets": 2,
                    "sorting": false,
                    "render": function(url, type, full, meta) {
                        return `
                        <div class="fs-6 text-center">${full['cn_created_date']}</div>
                        `;
                    }
                }, {
                    "targets": 3,
                    "sorting": false,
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
                        if (full['approved'] == 0) {
                            return `<span class="badge rounded-pill text-bg-danger">UNVERIFIED</span>`;
                        } else {
                            return `<span class="badge rounded-pill text-bg-success">VERIFIED</span>`;
                        }
                    }
                }, {
                    "targets": 8,
                    "sorting": false,
                    "render": function(url, type, full, meta) {

                        return `
                        <div class="fs-6 text-center">${full['approved_by_name'] ? full['approved_by_name'] : '-'}</div>
                        `;

                    }
                },
                {
                    "targets": 9,
                    "render": function(url, type, full, meta) {

                        if (full['approved'] == 1) {

                            return `
                                    <td>
                                    <a href="/credit_note/${full['id']}" target="_blank" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                                    <iconify-icon icon="hugeicons:link-square-02"></iconify-icon>
                                    </a>
                                    </td>
                                    `;

                        } else {

                            return `
                        <td>

                        <a href="/credit_note/${full['id']}" target="_blank" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                        <iconify-icon icon="hugeicons:link-square-02"></iconify-icon>
                        </a>

                        <a onclick="approve_cn_list(${full['id']})" class="w-32-px h-32-px bg-primary-light text-primary-600 rounded-circle d-inline-flex align-items-center justify-content-center">
                        <iconify-icon icon="hugeicons:checkmark-circle-01"></iconify-icon>
                        </a>

                        </td>
                        `;
                        }


                    }
                }
            ]
        });

        $('#invoice_search_field').on('keyup', function() {
            invoice_data_table.search(this.value).draw();
        });



    }

    function approve_cn_list(id) {
        Swal.fire({
            title: `Do you verify the Credit Note Item`,
            text: "Please double check",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, approve!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: `approve_cn/${id}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#credit_note_list').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Successfully Verified Credit Note",
                                text: "Item has been marked as Verified.",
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
                                title: "Failed to Verify",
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
                        console.log(`Error in the delivery_success function`)
                    }
                });


            }
        });
    }
</script>
<?= $this->endSection() ?>