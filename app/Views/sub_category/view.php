<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sub Category Portal</title>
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
                <h6 class="fw-semibold mb-0">Sub Category List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_category_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i> Create Item</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="category_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">ID</th>
                                    <th scope="col">Category Title</th>
                                    <th scope="col">Category Desc</th>
                                    <th scope="col">Removed</th>
                                    <th scope="col">Remarks</th>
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
        <div class="modal fade" id="create_category_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Category Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="create_category_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="category_title" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Name</label>
                                    <div class="position-relative">
                                        <input id="sub_category_title" name="category_title" class="form-control" required placeholder="Enter Category Name" />
                                    </div>
                                </div>

                                <div class="col-md-8 mb-20">
                                    <label for="category_desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Desc</label>
                                    <div class="position-relative">
                                        <input id="sub_category_desc" name="category_desc" class="form-control" required placeholder="Enter Category Desc" />
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="category_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Remark</label>
                                    <textarea id="sub_category_remark" name="category_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Category Remark"></textarea>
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

        <!-- EDIT INVOICE -->
        <div class="modal fade" id="edit_category_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Category Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_category_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="category_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Name</label>
                                    <input id="sub_category_id" type="text" hidden name="sub_category_id">
                                    <div class="position-relative">
                                        <input id="sub_category_name" name="sub_category_name" class="form-control" required placeholder="Enter Category Name" />
                                    </div>
                                </div>

                                <div class="col-md-8 mb-20">
                                    <label for="category_description" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Desc</label>
                                    <div class="position-relative">
                                        <input id="sub_category_description" name="sub_category_description" class="form-control" required placeholder="Enter Category Desc" />
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="category_remarks" class="form-label fw-semibold text-primary-light text-sm mb-8">Category Remark</label>
                                    <textarea id="sub_category_remarks" name="sub_category_remarks" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Category Remark"></textarea>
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
    <!-- main js -->
    <script src="<?= base_url('assets/js/app.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>

</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>

<script>
    $(document).ready(function() {
        getCategoryDetails();
    });

    $('#create_category_btn').on('click', function() {
        $('#create_category_modal').modal('show');
    });


    $('#create_category_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#create_category_form').serialize();

        console.log(formData, 'formData');

        $.ajax({
            url: 'sub_category/create',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    $('#category_data_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: "Successfully Created SubCategory Item!",
                        text: "Item has been created category.",
                        icon: "success",
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });

                    $('#create_category_modal').modal('hide');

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

    function getCategoryDetails() {
        category_data_table = $('#category_data_table').DataTable({
            "ajax": "sub_category/get_all_items",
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
                    return `<div class="fs-6 text-center">${full['sub_category_title']}</div>`;
                }
            }, {
                "targets": 2,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['sub_category_desc']}</div>`;

                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['is_removed'] == 0) {
                        return `<div class="badge rounded-pill text-bg-success">ACTIVE</div>`;
                    } else {
                        return `<div class="badge rounded-pill text-bg-danger">INACTIVE</div>`;
                    }

                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['remarks']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="editBrandItem(${full['id']})" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="lucide:edit"></iconify-icon>
                     </a>
                     <a onclick="softDeleteItem(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="mingcute:delete-2-line"></iconify-icon>
                     </a>
                   </td>
                        `;
                }
            }]
        });
    }


    function editBrandItem(id) {
        console.log(id, '👈👈')


        $.ajax({
            url: `sub_category/edit/${id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status == 'success') {

                    $('#sub_category_name').val(response.data[0].sub_category_title);
                    $('#sub_category_description').val(response.data[0].sub_category_desc);
                    $('#sub_category_remarks').val(response.data[0].remarks);
                    $('#sub_category_id').val(response.data[0].id);

                    $('#edit_category_modal').modal('show');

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

    $('#edit_category_modal').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_category_form').serialize();

        console.log(formData, '👈 formData');

        $.ajax({
            url: `sub_category/update`,
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Updated SubCategory Item',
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
            title: "Do you want to remove this subcategory ?",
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
                    url: 'sub_category/softDelete',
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