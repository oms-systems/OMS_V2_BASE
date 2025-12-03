<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Team Creation</title>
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
                <h6 class="fw-semibold mb-0">Team Creation list</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex align-items-center gap-3">
                        <a id="create_user_btn" class="d-flex btn btn-sm btn-primary-600 rounded"><iconify-icon icon="hugeicons:user-add-01" width="20" height="20"></iconify-icon> Create Team</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="page_permission_list_table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Team Name</th>
                                    <th scope="col">Team Members</th>
                                    <th scope="col">Team Type</th>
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Create Team</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="create_team_creation_form" autocomplete="off">

                            <div class="row">

                                <div class="col-md-6 mb-20">
                                    <label for="select_role" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Team Name</label>
                                    <div class="position-relative">
                                        <input id="team_name" name="team_name" class="form-control" placeholder="Enter Team Name" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="select_role" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Type</label>
                                    <div class="position-relative">
                                        <select name="team_type" id="team_type" class="form-select" required>
                                            <option value="installer">Installer</option>
                                            <option value="measurement">Measurement</option>
                                            <option value="touch-up">Touch-Up</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="select_team_members" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Members</label>
                                    <input id="select_team_members_ids" name="select_team_members_ids" hidden>
                                    <input id="select_team_members_names" name="select_team_members_names" hidden>
                                    <div class="position-relative">
                                        <select id="select_team_members" class="ts-height-adjust radius-8"
                                            style="width: 100%" autocomplete="off" required multiple>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-6 mb-20">
                                    <label for="team_remarks" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Team Remarks</label>
                                    <div class="position-relative">
                                        <textarea id="team_remarks" rows="5" name="team_remarks" class="form-control" placeholder="Enter Team Remarks" span> </textarea>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Create Team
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
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Team</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_team_creation_form" autocomplete="off">

                            <div class="row">

                                <div class="col-md-6 mb-20">
                                    <label for="select_role" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Team Name</label>
                                    <div class="position-relative">
                                        <input id="edit_team_name" name="edit_team_name" class="form-control" placeholder="Enter Team Name" />
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="select_role" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Type</label>
                                    <div class="position-relative">
                                        <select name="edit_team_type" id="edit_team_type" class="form-select" required>
                                            <option value="installer">Installer</option>
                                            <option value="measurement">Measurement</option>
                                            <option value="touch-up">Touch-Up</option>
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6 mb-20">
                                    <label for="edit_select_team_members" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Members</label>
                                    <input id="edit_select_team_members_ids" name="edit_select_team_members_ids" hidden>
                                    <input id="edit_select_team_members_names" name="edit_select_team_members_names" hidden>
                                    <input id="edit_team_id" name="edit_team_id" hidden>
                                    <div class="position-relative">
                                        <select id="edit_select_team_members" class="ts-height-adjust radius-8"
                                            style="width: 100%" autocomplete="off" required multiple>
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-6 mb-20">
                                    <label for="team_remarks" class="form-label fw-semibold text-primary-light text-sm mb-8">Enter Team Remarks</label>
                                    <div class="position-relative">
                                        <textarea id="edit_team_remarks" rows="5" name="edit_team_remarks" class="form-control" placeholder="Enter Team Remarks" span> </textarea>
                                    </div>
                                </div>

                                <div class="d-flex align-items-center justify-content-center gap-3 mt-24">
                                    <button data-bs-dismiss="modal" type="reset" class="border border-danger-600 bg-hover-danger-200 text-danger-600 text-md px-40 py-11 radius-8">
                                        Cancel
                                    </button>
                                    <button type="submit" class="btn btn-primary border border-primary-600 text-md px-24 py-12 radius-8">
                                        Edit Team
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
        getEmployee();
        getTeamTable();
    });

    var selectEmployee;

    function getEmployee() {

        SingletonTeamMemberTomSelect(
            '#select_team_members',
            '#select_team_members_ids',
            '#select_team_members_names'
        );
    }



    $('#create_user_btn').on('click', function() {
        $('#create_user_modal').modal('show');
    });

    $('#create_team_creation_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#create_team_creation_form').serialize();

        $.ajax({
            url: 'team_creation/team_create',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#create_user_modal').modal('hide');
                    $('#create_team_creation_form')[0].reset();
                    $('#page_permission_list_table').DataTable().ajax.reload();

                    Swal.fire({
                        title: 'Successfully Team Created',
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

    function getTeamTable() {
        page_permission_list_table = $('#page_permission_list_table').DataTable({
            "ajax": "team_creation/get_all_team",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                // "sorting": false,
                "render": function(data, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['team_name']}</div>`;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['team_member_names']}</div>`;
                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['team_type']}</div>`;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="changePermission('${full['id']}', '${full['team_name']}', '${full['team_type']}', '${full['team_member_id']}', '${full['remarks']}', '${full['team_member_names']}')" class="w-40-px h-40-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center rounded-circle">
                       <iconify-icon icon="hugeicons:user-edit-01" class="icon text-xl"></iconify-icon>
                     </a>
                   </td>
                        `;
                }
            }]
        });
    }

    var editSelectPages;
    var tomSelectInstance;

    function getEditPageList() {
        editSelectPages = new TomSelect("#edit_select_page_urls", {
            valueField: 'id',
            labelField: 'slug',
            searchField: 'slug',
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
            onChange: function(values) {
                $('#edit_selected_page_ids').val(values.join(','));
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'page_permissions/get_all_pages',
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


    function getEditEmployee(team_member_id) {
        console.log(team_member_id, '🚀');
        SingletonTeamMemberTomSelect(
            '#edit_select_team_members',
            '#edit_select_team_members_ids',
            '#edit_select_team_members_names',
            team_member_id
        );
    }

    function changePermission($id, $team_name, $team_type, $team_member_id, $remarks, $team_member_names) {

        var $arr = $team_member_id.split(',').map(Number);

        getEditEmployee($arr);
        $('#edit_create_user_modal').modal('show');

        console.log($team_name, "$team_name");


        $('#edit_team_id').val($id);

        $('#edit_team_name').val($team_name);
        $('#edit_team_type').val($team_type).change();
        $('#edit_select_team_members_ids').val($team_member_id);
        $('#edit_select_team_members_names').val($team_member_names);
        $('#edit_select_team_members').val($team_member_id);
        $('#edit_team_remarks').text($remarks);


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

    $('#edit_team_creation_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_team_creation_form').serialize();

        console.log(formData, "formData")

        $.ajax({
            url: 'team_creation/update_team',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    $('#edit_create_user_modal').modal('hide');
                    $('#edit_team_creation_form')[0].reset();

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

                    $('#page_permission_list_table').DataTable().ajax.reload();

                    // window.location.reload();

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

    function SingletonTeamMemberTomSelect(selector, idsTarget, namesTarget, preSelectedIds = []) {
        console.log('Pre-selected IDs to load:', preSelectedIds);


        if (tomSelectInstance) {
            tomSelectInstance.destroy();
        }

        tomSelectInstance = new TomSelect(selector, {
            valueField: 'id',
            labelField: 'user_name',
            searchField: 'user_name',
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
            onChange: function(values) {

                $(idsTarget).val(values.join(','));

                const selectedNames = values.map(id => {
                    return this.options[id] ? this.options[id].user_name : '';
                }).filter(name => name !== '');
                $(namesTarget).val(selectedNames.join(','));
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'team_creation/get_employees',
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

        tomSelectInstance.on('load', function() {
            console.log('TomSelect data is loaded. Options are now available:', this.options);

            if (preSelectedIds.length > 0) {
                console.log('Adding pre-selected items...');
                this.addItems(preSelectedIds, true);
                this.trigger('change');
            }
        });

        return tomSelectInstance;
    }
</script>
<?= $this->endSection() ?>