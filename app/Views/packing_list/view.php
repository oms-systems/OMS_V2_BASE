<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Packing List</title>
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
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/utc.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/timezone.js"></script>
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Packing List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="show_undated_list()">
                            <iconify-icon icon="hugeicons:package-process" width="24" height="24"></iconify-icon> UnDated Packing List
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <input id="packing_list_date" name="packing_list_date" class="form-control radius-8" type="date">
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-danger-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="current_date()">
                            <iconify-icon icon="hugeicons:undo-02" width="24" height="24"></iconify-icon>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('previous')">
                            <iconify-icon icon="hugeicons:arrow-left-01" width="24" height="24"></iconify-icon> Previous Day
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('next')">
                            Next Day <iconify-icon icon="hugeicons:arrow-right-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>


                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="inventory_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">Invoice No</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">SKU</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Sub Category</th>
                                    <th scope="col">Exp. Delivery Date</th>
                                    <th scope="col">Packing Status</th>
                                    <th scope="col">Sales Name</th>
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
        // dayjs.extend(dayjs_plugin_localizedFormat);
        dayjs.extend(window.dayjs_plugin_utc);
        dayjs.extend(window.dayjs_plugin_timezone);
        current_date();
        getPackingListItem();
    });

    function current_date() {
        const today = new Date();
        today.setDate(today.getDate() + 1);
        const tomorrow = today.toISOString().split('T')[0];
        $('#packing_list_date').val(tomorrow);
    }



    function previous_day(type) {

        if (type == 'previous') {
            const currentDate = $('#packing_list_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = -1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#packing_list_date').val(formattedDate).trigger('change');

        } else {

            const currentDate = $('#packing_list_date').val();
            if (!currentDate) return;

            const date = new Date(currentDate);
            daysToAdd = +1
            date.setDate(date.getDate() + daysToAdd);

            const formattedDate = date.toISOString().split('T')[0];
            $('#packing_list_date').val(formattedDate).trigger('change');
        }

    }

    $('#packing_list_date').on('change', function() {
        if ($.fn.DataTable.isDataTable('#inventory_data_table')) {
            $('#inventory_data_table').DataTable().clear().destroy();
        }
        getPackingListItem();

    })

    function show_undated_list() {
        $('#packing_list_date').val('').trigger('change');
    }



    function getPackingListItem() {

        // Your input time (assuming it's in UTC)
        const dateString = "2025-10-15 06:00:00";

        // Convert to Singapore time
        const sgTime = dayjs.utc(dateString).tz("Asia/Singapore").format("dddd, MMMM D, YYYY h:mm A");

        console.log(sgTime, 'sgTime');

        inventory_data_table = $('#inventory_data_table').DataTable({
            ajax: {
                url: 'packing_list/get_all_list',
                type: 'POST',
                data: function(d) {
                    d.date = $('#packing_list_date').val();
                }
            },
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '150px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['invoice_no']}</div>`;
                }
            }, {
                "targets": 1,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['product_name']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['qty']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['product_sku']}</div>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['category']}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['sub_category']}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['expected_delivery_date']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    switch (full['item_status']) {
                        case 'un_packed':
                            return `<span class="badge rounded-pill text-bg-danger">UNPACKED</span>`;
                            break;

                        case 'packed':
                            return `<span class="badge rounded-pill text-bg-success">PACKED</span>`;
                            break;

                        case 'cancelled':
                            return `<span class="badge rounded-pill text-bg-danger">CANCELLED</span>`;
                            break;

                        case 'returned':
                            return `<span class="badge rounded-pill text-bg-warning">RETURNED</span>`;
                            break;

                        case 'installed':
                            return `<span class="badge rounded-pill text-bg-success">INSTALLED</span>`;
                            break;
                        default:
                            break;
                    }
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['sales_name']}</div>
                        `;
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['item_status'] === 'un_packed') {
                        return `<td>
                     <a onclick="packed_success(${full['id']},'${full['qty']}','${full['product_name']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-delivered" width="24" height="24"></iconify-icon>
                     </a>

                     <a onclick="packed_unsuccess(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-remove" width="24" height="24"></iconify-icon>
                     </a>
                   </td> `;

                    } else if (full['item_status'] === 'packed') {
                        return `<span class="text-center text-success">Packed at ${dayjs.utc(full['packed_date']).tz("Asia/Singapore").format("ddd, MMM D, YY h:mm A")}</span>`

                    } else {
                        return `<div class="fs-6 text-center text-danger">Cancelled at ${dayjs.utc(full['deleted_at']).tz("Asia/Singapore").format("ddd, MMM D, YY h:mm A")}</div>`;
                    }

                }
            }]
        });
    }

    function packed_success($id, $qty, $product_name) {

        Swal.fire({
            title: `Do you Packed the ${$qty} Quantity of ${$product_name}`,
            text: "Please double check the Product Packed",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, packed!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'packing_list/packed_success',
                    type: 'POST',
                    data: {
                        'id': $id
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {
                            $('#inventory_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Packed Successfully",
                                text: "Item has been marked as Packed.",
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
                                title: "Failed to Packed",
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
                        console.log(`Error in the packed_success function`)
                    }
                });


            }
        });
    }

    function packed_unsuccess($id) {

        Swal.fire({
            title: `Please State Reason for Not Packing`,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Submit",
            html: `

            <div class="col-lg-12 text-start mt-20">
            <label class="form-label">Choose Reason</label>
            <select id="select-reason" placeholder="Select a Reason..." autocomplete="off" class="form-select text-start" required>
			<option value="no_stock">No Stock</option>
			<option value="damaged">Damaged</option>
			<option value="other">Other</option>
            <option value="discontinued">Product Discontinued</option>
            </select>
            </div>
            
            <div class="col-lg-12 text-start mt-20">
            <label class="form-label">Remarks</label>
            <textarea name="remark_unpacked" id="remark_unpacked" class="form-control" rows="4" cols="50" placeholder="Enter a reason..."></textarea>
            </div>
  
            `,

            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: 'packing_list/un_packed_success',
                    type: 'POST',
                    data: {
                        'id': $id,
                        'reason': $('#select-reason').val(),
                        'remark': $('#remark_unpacked').val(),
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#inventory_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Packed Successfully",
                                text: "Item has been marked as Packed.",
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
                                title: "Failed to Packed",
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
                        console.log(`Error in the packed_success function`)
                    }
                });


            }
        })
    }
    // End
</script>
<?= $this->endSection() ?>