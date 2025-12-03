<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Supplier List</title>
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
                <h6 class="fw-semibold mb-0">Supplier List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_company_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i> Create Supplier</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="company_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">ID</th>
                                    <th scope="col">Supplier Name</th>
                                    <th scope="col">Supplier Ph Num</th>
                                    <th scope="col">Supplier Email</th>
                                    <th scope="col">Supplier Address</th>
                                    <th scope="col">Supplier Name</th>
                                    <th scope="col">Supplier Remarks</th>
                                    <th scope="col">Status</th>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Supplier</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="create_company_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-6 mb-20">
                                    <label for="supplier_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Name</label>
                                    <div class="position-relative">
                                        <input id="supplier_name" name="supplier_name" class="form-control" required placeholder="Enter Supplier Name" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="supplier_contact_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Email</label>
                                    <div class="position-relative">
                                        <input id="supplier_contact_email" name="supplier_contact_email" class="form-control" placeholder="Supplier Email" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="supplier_contact_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Contact Name</label>
                                    <div class="position-relative">
                                        <input id="supplier_contact_name" name="supplier_contact_name" class="form-control" required placeholder="Supplier Contact Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="supplier_ph_num_01" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier PH Num 01</label>
                                    <div class="position-relative">
                                        <input id="supplier_ph_num_01" name="supplier_ph_num_01" class="form-control" required placeholder="Supplier PH Num 01" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="supplier_ph_num_02" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier PH Num 02</label>
                                    <div class="position-relative">
                                        <input id="supplier_ph_num_02" name="supplier_ph_num_02" class="form-control" required placeholder="Supplier PH Num 02" />
                                    </div>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="supplier_add" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Address</label>
                                    <textarea id="supplier_add" name="supplier_add" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Supplier Address"></textarea>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="supplier_remarks" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Remarks</label>
                                    <textarea id="supplier_remarks" name="supplier_remarks" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Remarks"></textarea>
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

        <!-- edit_company_modal -->
        <!-- EDIT INVOICE -->
        <div class="modal fade" id="edit_company_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Company</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_company_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-6 mb-20">
                                    <label for="edit_supplier_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Name</label>
                                    <div class="position-relative">
                                        <input id="edit_supplier_id" name="edit_supplier_id" class="form-control" required hidden />
                                        <input id="edit_supplier_name" name="edit_supplier_name" class="form-control" required placeholder="Enter Supplier Name" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="edit_supplier_contact_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Email</label>
                                    <div class="position-relative">
                                        <input id="edit_supplier_contact_email" name="edit_supplier_contact_email" class="form-control" placeholder="Supplier Email" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="edit_supplier_contact_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Contact Name</label>
                                    <div class="position-relative">
                                        <input id="edit_supplier_contact_name" name="edit_supplier_contact_name" class="form-control" required placeholder="Supplier Contact Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="edit_supplier_ph_num_01" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier PH Num 01</label>
                                    <div class="position-relative">
                                        <input id="edit_supplier_ph_num_01" name="edit_supplier_ph_num_01" class="form-control" required placeholder="Supplier PH Num 01" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="edit_supplier_ph_num_02" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier PH Num 02</label>
                                    <div class="position-relative">
                                        <input id="edit_supplier_ph_num_02" name="edit_supplier_ph_num_02" class="form-control" required placeholder="Supplier PH Num 02" />
                                    </div>
                                </div>

                                <div class="col-6 mb-20">
                                    <label for="edit_supplier_add" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Address</label>
                                    <textarea id="edit_supplier_add" name="edit_supplier_add" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Supplier Address"></textarea>
                                </div>


                                <div class="col-6 mb-20">
                                    <label for="edit_supplier_remarks" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier Remarks</label>
                                    <textarea id="edit_supplier_remarks" name="edit_supplier_remarks" class="form-control" id="desc" rows="2" cols="50" placeholder="Enter Remarks"></textarea>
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
    });

    function getCompanyDetails() {

        company_data_table = $('#company_data_table').DataTable({
            "ajax": "supplier/get_all_items",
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
                    return `<div class="fs-6 text-start">${full['supplier_name']}</div>`;
                }
            }, {
                "targets": 2,
                "render": function(url, type, full, meta) {
                    return `
                    <div class="fs-6 text-center">${full['supplier_contact_number_01']}</div>
                        <div class="fs-6 text-secondary text-center">${full['supplier_contact_number_02']}</div>
                    `;

                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['supplier_contact_email']}</div>`;

                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['supplier_address']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['supplier_contact_name']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['supplier_remarks']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    if (full['is_removed'] == 0) {
                        return `<div class="badge rounded-pill text-bg-success">ACTIVE</div>`;
                    } else {
                        return `<div class="badge rounded-pill text-bg-danger">INACTIVE</div>`;
                    }
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    // FUTURE_PLAN: Need to add approve logic
                    return `<td>
                     <a onclick="editCompanyItem(${full['id']})" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="lucide:edit"></iconify-icon>
                     </a>
                     <a onclick="softDeleteSupplier(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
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
            url: 'supplier/create_supplier_company',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#company_data_table').DataTable().ajax.reload();
                    $('#create_company_form')[0].reset();

                    $('.logo-uploaded-imgs-container').empty();
                    $('.qr-uploaded-imgs-container').empty();


                    Swal.fire({
                        title: "Successfully Created Vendor Company",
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

    function editCompanyItem(id) {
        console.log(id, '👈👈')


        $.ajax({
            url: `supplier/edit_supplier/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status == 'success') {

                    console.log(response.data, '👈');

                    $('#edit_supplier_name').val(response.data[0].supplier_name);
                    $('#edit_supplier_contact_email').val(response.data[0].supplier_contact_email);
                    $('#edit_supplier_contact_name').val(response.data[0].supplier_contact_name);
                    $('#edit_supplier_ph_num_01').val(response.data[0].supplier_contact_number_01);
                    $('#edit_supplier_ph_num_02').val(response.data[0].supplier_contact_number_02);
                    $('#edit_supplier_add').val(response.data[0].supplier_address);
                    $('#edit_supplier_remarks').val(response.data[0].supplier_remarks);
                    $('#edit_supplier_id').val(response.data[0].id);


                    
                    $('#edit_company_modal').modal('show');

                } else {
                    Swal.fire({
                        title: "Contact Support",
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


    $('#edit_company_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_company_form').serialize();

        $.ajax({
            url: 'supplier/update_supplier_company',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#company_data_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: "Successfully Updated",
                        text: "Item has been Updated.",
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

    function softDeleteSupplier($id) {
        Swal.fire({
            title: "Do you want to remove this supplier ?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, remove it!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: 'supplier/soft_delete',
                    type: 'POST',
                    data: {
                        'delete_db_id': $id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {

                            $('#company_data_table').DataTable().ajax.reload();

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