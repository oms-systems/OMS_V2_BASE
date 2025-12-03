<div class="navbar-header">
    <div class="row align-items-center justify-content-between">
        <div class="col-auto">
            <div class="d-flex flex-wrap align-items-center gap-4">
                <button type="button" class="sidebar-toggle">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon text-2xl non-active"></iconify-icon>
                    <iconify-icon icon="iconoir:arrow-right" class="icon text-2xl active"></iconify-icon>
                </button>
                <button type="button" class="sidebar-mobile-toggle">
                    <iconify-icon icon="heroicons:bars-3-solid" class="icon"></iconify-icon>
                </button>
                <form class="navbar-search d-none">
                    <input type="text" name="search" placeholder="Search">
                    <iconify-icon icon="ion:search-outline" class="icon"></iconify-icon>
                </form>
            </div>
        </div>

        <div class="col-auto">
            <div class="d-flex flex-wrap align-items-center gap-3">
                <button type="button" data-theme-toggle class="w-40-px h-40-px bg-neutral-200 rounded-circle d-flex justify-content-center align-items-center"></button>

                <div class="dropdown">
                    <button class="d-flex justify-content-center align-items-center rounded-circle" type="button" data-bs-toggle="dropdown">
                        <img src="<?= base_url("assets/images/user.png")?>" alt="image" id="user_image_show" class="w-40-px h-40-px object-fit-cover rounded-circle">
                    </button>
                    <div class="dropdown-menu to-top dropdown-menu-sm">
                        <div class="py-12 px-16 radius-8 bg-primary-50 mb-16 d-flex align-items-center justify-content-between gap-2">
                            <div>
                                <h6 class="text-lg text-primary-light fw-semibold mb-2" id="user_name">-</h6>
                                <span class="text-secondary-light fw-medium text-sm" id="user_designation">-</span>
                            </div>
                            <button type="button" class="hover-text-danger">
                                <iconify-icon icon="radix-icons:cross-1" class="icon text-xl"></iconify-icon>
                            </button>
                        </div>
                        <ul class="to-top-list">
                            <li>
                                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3 cursor-pointer" href="/get_user_info">
                                    <iconify-icon icon="solar:user-linear" class="icon text-xl"></iconify-icon> My Profile</a>
                            </li>
                            <li>
                                <a class="dropdown-item text-black px-0 py-8 hover-bg-transparent hover-text-primary d-flex align-items-center gap-3 cursor-pointer" onclick="daily_check_in()">
                                    <iconify-icon icon="hugeicons:login-02" class="icon text-xl"></iconify-icon>Check In/Out</a>
                            </li>
                            <li>
                                <a class="dropdown-item text-danger px-0 py-8 hover-bg-transparent hover-text-danger d-flex align-items-center gap-3 cursor-pointer" onclick="logout_account()">
                                    <iconify-icon icon="hugeicons:logout-circle-01" class="icon text-xl"></iconify-icon>LogOut</a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!-- Modal -->
<div class="modal fade " id="check_in_modal" tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Welcome <?= esc(session('user_name') ?? '') ?> 👋</h6>
                <button type="button" class="btn-close text-primary-light" data-bs-dismiss="modal" aria-label="Close">x</button>
            </div>

            <div class="modal-body p-24">
                <form id="check_in_attendance" autocomplete="off" method="post">

                    <p id="currentDateTime">🕖 Current Time: <?php
                                                                date_default_timezone_set('Asia/Singapore');
                                                                echo date("l, d F Y g:i A");
                                                                ?></p>

                    <div class="d-flex gap-5 col-md-12 mb-20">
                        <select name="check_in_type" id="check_in_type" class="form-select" required>
                            <option value="office">Office</option>
                            <option value="work_from_home">WFH</option>
                            <option value="in_site">In Site</option>
                        </select>

                        <a id="checkInBtn" class="btn btn-primary-600 px-32 flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-8">
                            <iconify-icon icon="hugeicons:login-02" width="24" height="24"></iconify-icon> Check In
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>



<div class="modal fade " id="check_out_modal" tabindex="-1"
    data-bs-backdrop="static"
    data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h6 class="modal-title">Bye 🫡 <?= esc(session('user_name') ?? '') ?></h6>
                <button type="button" class="btn-close text-primary-light" data-bs-dismiss="modal" aria-label="Close">x</button>
            </div>

            <div class="modal-body p-24">
                <form id="check_out_attendance" autocomplete="off" method="post">

                    <p id="check_in_time_tag" class="text-center justify-item-center w-full"></p>

                    <div class="d-flex gap-5 col-md-12 mb-20 justify-content-center">
                        <a id="checkOutBtn" class="btn btn-danger-600 px-32 flex-shrink-0 d-inline-flex align-items-center justify-content-center gap-8">
                            <iconify-icon icon="hugeicons:login-02" width="24" height="24"></iconify-icon> Check Out
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        getUserData();

    });

    function getDeviceType() {
        const ua = navigator.userAgent.toLowerCase();

        if (/mobile/i.test(ua)) {
            if (/ipad|tablet/i.test(ua)) {
                return "Tablet";
            }
            return "Mobile";
        }
        return "Desktop";
    }

    function check_out() {
        $.ajax({
            url: '/daily_check_and_out',
            type: 'POST',
            data: {
                'device_type': getDeviceType(),
                'type': "CHECK_OUT"
            },
            // dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Check Out',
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

                }
            },
            error: function() {

            }
        });

    }

    function getUserData() {
        $.ajax({
            url: '/get_user_info/get_user_details/<?= session()->get('user_id') ?>',
            type: 'GET',
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    console.log(response.data, 'data');

                    $('#user_image_show').attr('src', response.data[0].photo);
                    $('#user_name').text(response.data[0].full_name);
                    $('#user_designation').text(response.data[0].designation);



                } else {
                    console.log("Something went wrong in the getUserData")
                }
            },
            error: function() {

            }
        });
    }

    function daily_check_in() {
        checkAttendance()
    }

    function logout_account() {
        $.ajax({
            url: '/logout',
            type: 'GET',
            success: function(response) {
                window.location.href = "/login";
            },
            error: function() {
                console.log("Error");
            }
        });
    }


    document.getElementById('check_in_attendance').addEventListener('click', function() {
        console.log('🚀');

        $.ajax({
            url: '/daily_check_and_out',
            type: 'POST',
            data: {
                'operation': $('#check_in_type').val(),
                'device_type': getDeviceType(),
                'type': "CHECK_IN"
            },

            success: function(response) {
                if (response.status === 'success') {
                    window.location.reload();
                } else {
                    let myModal = new bootstrap.Modal(document.getElementById('persistentModal'), {
                        backdrop: 'static',
                        keyboard: false
                    });
                    myModal.show();
                }
            },
            error: function() {
                console.log("Error");
            }
        });
    });


    document.getElementById('check_out_attendance').addEventListener('click', function() {
        console.log('🚀---🚀');
        $.ajax({
            url: '/daily_check_and_out',
            type: 'POST',
            data: {
                'device_type': getDeviceType(),
                'type': "CHECK_OUT"
            },
            success: function(response) {

                if (response.status === 'success') {
                    window.location.reload();
                } else {
                    let myModal = new bootstrap.Modal(document.getElementById('persistentModal'), {
                        backdrop: 'static',
                        keyboard: false
                    });
                    myModal.show();
                }
            },
            error: function() {
                console.log("Error");
            }
        });
    });

    function checkAttendance() {

        $.ajax({
            url: '/check_login',
            type: 'GET',
            dataType: 'json',
            success: function(response) {
                console.log(response, 'kiki');
                if (response.status === 'success' && response.next_action === 'CHECK_IN') {
                    $('#check_in_modal').modal('show');
                } else {
                    // console.log(response.last_punch.check_in_date_time, '👈');

                    const givenTime = new Date(response.last_punch.check_in_date_time).getTime();
                    const currentTime = new Date().getTime();

                    const differenceInMs = Math.abs(currentTime - givenTime);
                    const totalMinutes = Math.floor(differenceInMs / (1000 * 60));
                    const hours = Math.floor(totalMinutes / 60);
                    const minutes = totalMinutes % 60;


                    console.log(`Total ${hours} hours and ${minutes} minutes`);


                    $('#check_in_time_tag').text(`🕖 Check IN: ` + response.last_punch.check_in_date_time.split(' ')[1] + ` Total ${hours} hrs and ${minutes} min`);
                    $('#check_out_modal').modal('show');
                }
            },
            error: function() {
                console.log("Error in the checkAttendance")
            }
        });
    }
</script>