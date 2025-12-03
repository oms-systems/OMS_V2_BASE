<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page Permission roles</title>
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
    <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lightbox2/2.11.4/css/lightbox.min.css" rel="stylesheet">

</head>
<style>
    .ts-wrapper.multi .ts-control {
        min-height: 140px;
        padding: 2px 4px;
        flex-wrap: wrap !important;
        overflow-y: auto;
        max-height: 150px;
    }
</style>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Page Permission list</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <a id="create_user_btn" class="d-flex btn btn-sm btn-primary-600 rounded"><iconify-icon icon="hugeicons:user-add-01" width="20" height="20"></iconify-icon> Create Permission</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="page_permission_list_table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Role Name</th>
                                    <th scope="col">Page Access</th>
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
        <div class="modal fade" id="create_user_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Permission</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="page_permission_create_form" autocomplete="off">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="select_role" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Role</label>
                                    <input id="selected_role_name" name="selected_role_name" hidden>
                                    <div class="position-relative">
                                        <select id="select_role" name="select_role_id" class="ts-height-adjust radius-8" placeholder="Select Role" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- <div class="col-md-8 mb-20">
                                    <label for="select_page_urls" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Pages</label>
                                    <input id="selected_page_ids" name="selected_page_ids">
                                    <div class="position-relative">
                                        <select id="select_page_urls" class="ts-height-adjust radius-8"
                                            style="width: 100%" autocomplete="off" required multiple>
                                        </select>
                                    </div>
                                </div> -->


                                <div class="col-md-8 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Select Pages</label>
                                    <input id="selected_page_ids" name="selected_page_ids" hidden>

                                    <div class="border bg-base rounded p-3 bg-white" style="max-height: 250px; overflow-y: auto;">
                                        <div class="form-check mb-2 pb-2 border-bottom">
                                            <div class="d-flex align-items-center justify-content-start">
                                                <input class="form-check-input me-4" type="checkbox" id="select_all_pages">
                                                <label class="form-check-label fw-semibold" for="select_all_pages">
                                                    Select All Pages
                                                </label>
                                            </div>
                                        </div>
                                        <div id="pages_checkbox_list">

                                        </div>
                                    </div>

                                    <div class="mt-2">
                                        <small class="text-primary-light">
                                            <span id="selected_count">0</span> pages selected
                                        </small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Create Permission
                                    </button>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="edit_create_user_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Permission</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_page_permission_create_form" autocomplete="off">

                            <div class="row">


                                <!-- <div class="col-md-12 mb-20">
                                    <label for="select_page_urls" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Pages</label>
                                    <input id="select_role_id" name="select_role_id" hidden>
                                    <input id="edit_selected_role_name" name="selected_role_name" hidden>
                                    <input id="edit_selected_page_ids" name="selected_page_ids" hidden>
                                    <div class="position-relative">
                                        <select id="edit_select_page_urls" class="ts-height-adjust radius-8"
                                            style="width: 100%" autocomplete="off" required multiple>
                                        </select>
                                    </div>
                                </div> -->



                                <input id="select_role_id" name="select_role_id" hidden>
                                <input id="edit_selected_role_name" name="selected_role_name" hidden>
                                <input id="edit_selected_page_ids" name="selected_page_ids" hidden>


                                <div class="col-md-12 mb-20">
                                    <label class="form-label fw-semibold text-primary-light text-sm mb-8">Select Pages</label>


                                    <div class="border bg-base rounded p-3 bg-white pages-checkbox-container" style="max-height: 250px; overflow-y: auto;">
                                        <div class="form-check mb-2 pb-2 border-bottom d-flex align-items-center justify-content-start">
                                            <input class="form-check-input" type="checkbox" id="edit_select_all_pages">
                                            <label class="form-check-label fw-semibold mb-0 ms-2" for="edit_select_all_pages">
                                                Select All Pages
                                            </label>
                                        </div>
                                        <div id="edit_pages_checkbox_list">

                                        </div>
                                    </div>


                                    <div class="mt-2">
                                        <small class="text-primary-light">
                                            <span id="edit_selected_count">0</span> pages selected
                                        </small>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Edit Permission
                                    </button>
                                </div>

                            </div>
                        </form>

                        <!-- Show datatable -->
                        <div id="show_page_list" class="w-full"></div>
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
        getRoleList();
        getPageList();
        getRolePermission();
    });

    var selectEmployee;

    function getRoleList() {

        selectEmployee = new TomSelect("#select_role", {
            valueField: 'id',
            labelField: 'role_name',
            searchField: 'role_name',
            preload: true,
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            closeAfterSelect: true,
            onItemAdd: function(value, item) {
                this.close();
                this.blur();
            },
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onChange: function(value) {
                const opt = this.options[value];
                const name = opt.role_name;

                $('#selected_role_name').val(name);
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'page_permissions/get_all_user_roles',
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

    function getPageList() {

        // selectEmployee = new TomSelect("#select_page_urls", {
        //     valueField: 'id',
        //     labelField: 'slug',
        //     searchField: 'slug',
        //     preload: true,
        //     plugins: ['dropdown_input'],
        //     theme: 'bootstrap5',
        //     closeAfterSelect: true,
        //     onItemAdd: function(value, item) {
        //         this.close();
        //         this.blur();
        //     },
        //     onInitialize: function() {
        //         this.wrapper.classList.remove('form-control');
        //     },
        //     onChange: function(values) {
        //         $('#selected_page_ids').val(values.join(','));
        //     },
        //     load: function(query, callback) {
        //         $.ajax({
        //             url: 'page_permissions/get_all_pages',
        //             type: 'GET',
        //             dataType: 'json',
        //             success: function(response) {
        //                 callback(response);
        //             },
        //             error: function() {
        //                 callback();
        //             }
        //         });
        //     }
        // });

        $.ajax({
            url: 'page_permissions/get_all_pages',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                const container = $('#pages_checkbox_list');
                container.empty();

                if (response && response.length > 0) {
                    response.forEach(function(page) {
                        const checkboxHtml = `
                        <div class="form-check d-flex align-items-center justify-content-start">
    <input class="form-check-input page-checkbox me-2" type="checkbox" 
           value="${page.id}" id="page_${page.id}" data-slug="${page.slug}">
    <label class="form-check-label mb-0" for="page_${page.id}">
        ${page.slug}
    </label>
</div>
                    `;
                        container.append(checkboxHtml);
                    });
                } else {
                    container.html('<p class="text-muted">No pages available</p>');
                }
            },
            error: function() {
                $('#pages_checkbox_list').html('<p class="text-danger">Error loading pages</p>');
            }
        });
    }

    $('#create_user_btn').on('click', function() {
        $('#create_user_modal').modal('show');
    });



    $(document).on('change', '#select_all_pages', function() {
        const isChecked = $(this).is(':checked');
        $('.page-checkbox').prop('checked', isChecked);
        updateSelectedPages();
    });


    $(document).on('change', '.page-checkbox', function() {
        updateSelectedPages();

        const totalCheckboxes = $('.page-checkbox').length;
        const checkedCheckboxes = $('.page-checkbox:checked').length;

        if (checkedCheckboxes === 0) {
            $('#select_all_pages').prop('checked', false).prop('indeterminate', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#select_all_pages').prop('checked', true).prop('indeterminate', false);
        } else {
            $('#select_all_pages').prop('checked', false).prop('indeterminate', true);
        }
    });


    function updateSelectedPages() {
        const selectedIds = [];
        const selectedNames = [];

        $('.page-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
            selectedNames.push($(this).data('slug'));
        });

        // Update hidden input with comma-separated IDs
        $('#selected_page_ids').val(selectedIds.join(','));

        // Update count display
        $('#selected_count').text(selectedIds.length);

        console.log('Selected IDs:', selectedIds.join(','));
        console.log('Selected Names:', selectedNames.join(', '));
    }


    $('#page_permission_create_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#page_permission_create_form').serialize();

        $.ajax({
            url: 'page_permissions/create_page_permission',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#create_user_modal').modal('hide');
                    $('#page_permission_list_table').DataTable().ajax.reload();
                    $('#page_permission_create_form')[0].reset();

                    Swal.fire({
                        title: 'Successfully Pages Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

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

    function getRolePermission() {
        page_permission_list_table = $('#page_permission_list_table').DataTable({
            "ajax": "page_permissions/get_all_role_pages",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '150px',
                "render": function(data, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['role_name']}</div>`;
                }
            }, {
                "targets": 2,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['pages']}</div>`;
                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="changePermission(${full['role_id']}, '${full['role_name']}')" class="w-40-px h-40-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center rounded-circle">
                       <iconify-icon icon="hugeicons:user-edit-01" class="icon text-xl"></iconify-icon>
                     </a>
                     <a onclick="deactivatedUser(${full['id']})" class="w-40-px h-40-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:user-block-01" class="icon text-xl"></iconify-icon>
                     </a>
                   </td>
                        `;
                }
            }]
        });
    }

    var editSelectPages;

    function getEditPageList() {
        // editSelectPages = new TomSelect("#edit_select_page_urls", {
        //     valueField: 'id',
        //     labelField: 'slug',
        //     searchField: 'slug',
        //     preload: true,
        //     plugins: ['dropdown_input'],
        //     theme: 'bootstrap5',
        //     closeAfterSelect: true,
        //     onItemAdd: function(value, item) {
        //         this.close();
        //         this.blur();
        //     },
        //     onInitialize: function() {
        //         this.wrapper.classList.remove('form-control');
        //     },
        //     onChange: function(values) {
        //         $('#edit_selected_page_ids').val(values.join(','));
        //     },
        //     load: function(query, callback) {
        //         $.ajax({
        //             url: 'page_permissions/get_all_pages',
        //             type: 'GET',
        //             dataType: 'json',
        //             success: function(response) {
        //                 callback(response);
        //             },
        //             error: function() {
        //                 callback();
        //             }
        //         });
        //     }
        // });


        $.ajax({
            url: 'page_permissions/get_all_pages',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                const container = $('#edit_pages_checkbox_list');
                container.empty();

                if (response && response.length > 0) {
                    response.forEach(function(page) {
                        const checkboxHtml = `
                        <div class="form-check d-flex align-items-center justify-content-start py-1">
                            <input class="form-check-input edit-page-checkbox me-2" type="checkbox" 
                                   value="${page.id}" id="edit_page_${page.id}" data-slug="${page.slug}">
                            <label class="form-check-label mb-0" for="edit_page_${page.id}">
                                ${page.slug}
                            </label>
                        </div>
                    `;
                        container.append(checkboxHtml);
                    });
                } else {
                    container.html('<p class="text-muted text-center">No pages available</p>');
                }
            },
            error: function() {
                $('#edit_pages_checkbox_list').html('<p class="text-danger text-center">Error loading pages</p>');
            }
        });
    }


        $(document).on('change', '#edit_select_all_pages', function() {
        const isChecked = $(this).is(':checked');
        $('.edit-page-checkbox').prop('checked', isChecked);
        updateEditSelectedPages();
    });

    function changePermission($id, $role_name) {


        $('#select_role_id').val($id);
        $('#edit_selected_role_name').val($role_name);



        $('#show_page_list').empty();
        $('#edit_create_user_modal').modal('show');

        if (editSelectPages) {
            editSelectPages.destroy();
        }

        getEditPageList();

        $.ajax({
            url: `page_permissions/get_page_permission/${$id}`,
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {


                    if (response.data && response.data.length > 0) {


                        setTimeout(function() {
                            const pageSlugs = response.data.map(perm => perm.page_slug);
                            pageSlugs.forEach(function(pageSlug) {
                                $(`.edit-page-checkbox[data-slug="${pageSlug}"]`).prop('checked', true);
                            });
                            updateEditSelectedPages();
                            updateEditSelectAllState();
                        }, 500);


                        // Create a Bootstrap-styled table
                        let table = $(`<table class="table bordered-table mb-0 dataTable mt-20" id="permission_small_table">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Page Name</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    `);

                        let tbody = table.find('tbody');

                        // Loop through the data and add rows
                        $.each(response.data, function(index, role) {
                            let row = $(`
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${role.page_slug}</td>
                                            <td><button onclick="removeItem(${role.id})">❌</button></td>
                                        </tr>
                                    `);

                            tbody.append(row);
                        });

                        // Clear and append the table to the div
                        $('#show_page_list').empty().append(table);



                    } else {
                        // Display a message if no data is available
                        $('#show_page_list').html('<div class="alert alert-warning">No user roles to display.</div>');
                    }

                } else {
                    console.log(response, 'error');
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
                });
            }
        });
    }

        $(document).on('change', '.edit-page-checkbox', function() {
        updateEditSelectedPages();

        const totalCheckboxes = $('.edit-page-checkbox').length;
        const checkedCheckboxes = $('.edit-page-checkbox:checked').length;

        if (checkedCheckboxes === 0) {
            $('#edit_select_all_pages').prop('checked', false).prop('indeterminate', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#edit_select_all_pages').prop('checked', true).prop('indeterminate', false);
        } else {
            $('#edit_select_all_pages').prop('checked', false).prop('indeterminate', true);
        }
    })

    function updateEditSelectAllState() {
        const totalCheckboxes = $('.edit-page-checkbox').length;
        const checkedCheckboxes = $('.edit-page-checkbox:checked').length;

        if (checkedCheckboxes === 0) {
            $('#edit_select_all_pages').prop('checked', false).prop('indeterminate', false);
        } else if (checkedCheckboxes === totalCheckboxes) {
            $('#edit_select_all_pages').prop('checked', true).prop('indeterminate', false);
        } else {
            $('#edit_select_all_pages').prop('checked', false).prop('indeterminate', true);
        }
    }


    function updateEditSelectedPages() {
        const selectedIds = [];
        const selectedNames = [];

        $('.edit-page-checkbox:checked').each(function() {
            selectedIds.push($(this).val());
            selectedNames.push($(this).data('slug'));
        });

        $('#edit_selected_page_ids').val(selectedIds.join(','));

        $('#edit_selected_count').text(selectedIds.length);
    }



    function removeItem($id) {

        $.ajax({
            url: 'page_permissions/remove_page_permission',
            type: 'POST',
            data: {
                'table_id': $id
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Removed',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    window.location.reload();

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


    }

    $('#edit_page_permission_create_form').on('submit', function(e) {
        const selectedPages = $('#edit_selected_page_ids').val();
        if (!selectedPages) {
            e.preventDefault();
            Swal.fire({
                title: 'Please select at least one page',
                icon: 'warning',
                timer: 1000,
                customClass: {
                    title: 'swal2-custom-title',
                    confirmButton: 'swal2-custom-confirm',
                    cancelButton: 'swal2-custom-cancel-confirm',
                    popup: 'swal2-custom-popup'
                }
            });
            return false;
        }

        var formData = $('#edit_page_permission_create_form').serialize();

        // console.log(formData, 'formData 👈');

        $.ajax({
            url: 'page_permissions/edit_page_permission',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                // console.log(response, 'response 👈');

                if (response.status === 'success') {

                    $('#edit_create_user_modal').modal('hide');
                    $('#edit_page_permission_create_form')[0].reset();

                    Swal.fire({
                        title: 'Successfully Pages Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    window.location.reload();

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

    // End
</script>
<?= $this->endSection() ?>