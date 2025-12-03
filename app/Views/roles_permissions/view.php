<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User roles</title>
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

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">User roles list</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <a id="create_user_btn" class="d-flex btn btn-sm btn-primary-600 rounded"><iconify-icon icon="hugeicons:user-add-01" width="20" height="20"></iconify-icon> Create User</a>
                        <a id="create_role_btn" class="d-flex btn btn-sm btn-success-600 rounded"><iconify-icon icon="hugeicons:user-group" width="20" height="20"></iconify-icon> Create Role</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="user_data_table">
                            <thead>
                                <tr>
                                    <th scope="col">Account created</th>
                                    <th scope="col">User Name</th>
                                    <th scope="col">User Role</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Last Know IP</th>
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

        <div class="modal fade" id="create_user_role_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Role</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="user_create_role_form" autocomplete="off">

                            <div class="row">

                                <div class="col-md-12 mb-20">
                                    <label for="select_employee" class="form-label fw-semibold text-primary-light text-sm mb-8">User Role Name</label>
                                    <div class="position-relative">
                                        <input id="user_role_name" name="user_role_name" class="form-control" placeholder="Enter User role" />
                                    </div>
                                </div>


                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Create Role
                                    </button>
                                </div>

                            </div>
                        </form>
                        <div id="user_role_list" class="w-full"></div>
                    </div>

                </div>
            </div>
        </div>

        <!-- CREATE ITEM -->
        <div class="modal fade" id="create_user_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create User</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="user_create_form" autocomplete="off">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="select_employee" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Employee</label>
                                    <div class="position-relative">
                                        <input id="employee_id" name="employee_id" class="form-control" hidden required />
                                        <select id="select_employee" class="ts-height-adjust radius-8" placeholder="Select a employee" style="width: 100%;"></select>
                                    </div>
                                </div>


                                <div class="col-md-4 mb-20">
                                    <label for="create_user_role" class="form-label fw-semibold text-primary-light text-sm mb-8">User Role</label>
                                    <input id="create_user_role_name_select" type="text" hidden name="create_user_role_name_select">
                                    <div class="position-relative">
                                        <select id="create_user_role" name="create_user_role" class="ts-height-adjust radius-8" placeholder="Select User Role" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="create_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Name</label>
                                    <div class="position-relative">
                                        <input id="create_name" name="create_name" class="form-control" required placeholder="Enter Name" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="create_user_name" class="form-label fw-semibold text-primary-light text-sm mb-8">User Name</label>
                                    <div class="position-relative">
                                        <input id="create_user_name" name="create_user_name" class="form-control" required placeholder="Enter UserName" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20 ">
                                    <label for="create_password" class="form-label fw-semibold text-primary-light text-sm mb-8">Password</label>
                                    <div class="position-relative d-flex gap-2">
                                        <input name="password" class="form-control radius-8" id="create_password" placeholder="Enter Password*">
                                        <button type="button" class="btn btn-primary btn-xs rounded-pill" id="generate_password_btn"><iconify-icon icon="hugeicons:magic-wand-05" width="24" height="24"></iconify-icon></button>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Create User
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
        // $('#create_user_modal').modal('show');
        getUserRoleList();
        getEmployees();
        getUserRolesFromDB();
        getAllUserRole();

        // document.querySelectorAll('.ts-height-adjust').forEach((el) => {
        //     let ts = el.tomselect;

        //     ts.on('dropdown_open', function() {
        //         // close all other dropdowns
        //         document.querySelectorAll('.ts-height-adjust').forEach((otherEl) => {
        //             if (otherEl !== el && otherEl.tomselect) {
        //                 otherEl.tomselect.close();
        //             }
        //         });
        //     });
        // });

    });



    function getAllUserRole() {

        $.ajax({
            url: 'roles_permissions/get_all_user_role',
            type: 'GET',
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    if (response.data && response.data.length > 0) {

                        // Create a Bootstrap-styled table
                        let table = $(`
                                        <table class="table bordered-table mb-0 dataTable mt-20">
                                            <thead class="thead-dark">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Role Name</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    `);

                        // Get the tbody to append rows
                        let tbody = table.find('tbody');

                        // Loop through the data and add rows
                        $.each(response.data, function(index, role) {
                            let row = $(`
                                        <tr>
                                            <td>${index + 1}</td>
                                            <td>${role.role_name}</td>
                                        </tr>
                                    `);
                            tbody.append(row);
                        });

                        // Clear and append the table to the div
                        $('#user_role_list').empty().append(table);
                        

                    } else {
                        // Display a message if no data is available
                        $('#user_role_list').html('<div class="alert alert-warning">No user roles to display.</div>');
                    }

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

    $('#create_role_btn').on('click', function() {
        $('#create_user_role_modal').modal('show');
    })

    $('#user_create_role_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#user_create_role_form').serialize();

        $.ajax({
            url: 'roles_permissions/create_user_role',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#create_user_role_modal').modal('hide');
                    $('#user_create_role_form')[0].reset();

                    Swal.fire({
                        title: 'Successfully User Role Created',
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


    var selectEmployee;

    function getEmployees() {

        selectEmployee = new TomSelect("#select_employee", {
            valueField: 'id',
            labelField: 'name',
            searchField: 'name',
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
            load: function(query, callback) {
                $.ajax({
                    url: 'roles_permissions/get_all_employee',
                    type: 'GET',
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

    function getUserRolesFromDB() {
        getCategory = new TomSelect('#create_user_role', {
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
            onChange(value) {
                const opt = this.options[value];
                const id = this.input.id;
                $('#create_user_role_name_select').val(opt.role_name);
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


    $('#create_user_role').on('change', function() {
        $('#create_user_role_select').val($(this).val());
    });


    $('#select_employee').on('change', function() {
        const selectedValue = selectEmployee.getValue();
        const selectedOption = selectEmployee.options[selectedValue];

        console.log(selectedOption, '👈');


        $('#create_name').val(selectedOption.name);
        $('#employee_id').val(selectedOption.id);
    })


    $('#create_user_btn').on('click', function() {
        $('#create_user_modal').modal('show');
    });




    function generateAlphanumericPassword(length = 8) {
        const chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
        let password = '';
        for (let i = 0; i < length; i++) {
            password += chars.charAt(Math.floor(Math.random() * chars.length));
        }
        return password;
    }

    $('#generate_password_btn').on('click', function() {
        const password = generateAlphanumericPassword();
        $('#create_password').val(password);
    })


    function getUserRoleList() {
        user_data_table = $('#user_data_table').DataTable({
            "ajax": "roles_permissions/get_all_users",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '150px',
                "render": function(data, type, full, meta) {
                    const rawDate = full['account_created'];
                    const dateObj = new Date(rawDate);

                    const options = {
                        day: '2-digit',
                        month: 'short',
                        year: 'numeric',
                        hour: 'numeric',
                        minute: '2-digit',
                        hour12: true,
                    };

                    return `<div>${dateObj.toLocaleString('en-US', options)}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['user_name']}</div>`;
                }
            }, {
                "targets": 2,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['user_role']}</div>`;
                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['name']}</div>`;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['last_known_ip']}</div>`;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    if (full['is_active'] == 0) {
                        return `<div class="badge rounded-pill text-bg-danger">INACTIVE</div>`;
                    } else {
                        return `<div class="badge rounded-pill text-bg-success">ACTIVE</div>`;
                    }
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="changePassword(${full['id']})" class="w-40-px h-40-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center rounded-circle">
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

    $('#user_create_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#user_create_form').serialize();

        $.ajax({
            url: 'roles_permissions/create_user',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#create_user_modal').modal('hide');
                    $('#user_create_form')[0].reset();
                    $('#user_data_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: 'Successfully User Created',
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

    function changePassword($id) {

        Swal.fire({
            title: "Do you want to Change the account password?",
            icon: "warning",
            title: "Enter your password",
            input: "password",
            inputLabel: "Password",
            inputPlaceholder: "Enter your password",
            inputAttributes: {
                maxlength: "10",
                autocapitalize: "off",
                autocorrect: "off",
                maxlength: "8"
            },
            inputValidator: (value) => {
                if (!value || value.length <= 6) {
                    return 'Please enter more than 6 characters';
                }
                return null; // no error
            },
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, change Password!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            },

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: 'roles_permissions/change_password',
                    type: 'POST',
                    data: {
                        'user_id': $id,
                        'password': result.value
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#user_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Password changed!",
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
                                title: "Failed to Change password",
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
                            title: "Failed to Change password",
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

    function deactivatedUser($id) {

        Swal.fire({
            title: "Do you want to Deactivate the account?",
            text: "You won't be able to revert this!",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, De-activated it!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'roles_permissions/deactivated_user',
                    type: 'POST',
                    data: {
                        'user_id': $id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {

                            $('#user_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Account Deactivate!",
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
                                title: "Failed to Deactivate",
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
                        $('#messageBox').removeClass('d-none alert-success').addClass(
                            'alert-danger').text('Unexpected error occurred.');
                        callback();
                    }
                });


            }
        });
    }
</script>
<?= $this->endSection() ?>