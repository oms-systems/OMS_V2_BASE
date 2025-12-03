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
                        <a id="create_inventory_btn" class="btn btn-sm btn-success-600 rounded-pill">Show Today Packing List</a>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_inventory_btn" class="btn btn-sm btn-danger-600 rounded-pill">Show Today Unpacked List</a>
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
        getPackingListItem();
    });

    function getPackingListItem() {
        inventory_data_table = $('#inventory_data_table').DataTable({
            "ajax": "packing_list/get_all_list",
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
                        <div class="fs-6 text-center">${full['item_status']}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['sales_name']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="packed_success(${full['id']},'${full['qty']}','${full['product_name']}')" class="w-32-px h-32-px bg-success-focus text-success-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-delivered" width="24" height="24"></iconify-icon>
                     </a>

                     <a onclick="packed_unsuccess(${full['id']})" class="w-32-px h-32-px bg-danger-focus text-danger-main rounded-circle d-inline-flex align-items-center justify-content-center">
                       <iconify-icon icon="hugeicons:package-remove" width="24" height="24"></iconify-icon>
                     </a>

                   </td>
                        `;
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


                // $.ajax({
                //     url: 'inventory/delete_inventory_item',
                //     type: 'POST',
                //     data: {
                //         'edit_inventory_item_id': $id
                //     },
                //     dataType: 'json',
                //     success: function(response) {
                //         if (response.status == 'success') {
                //             $('#inventory_data_table').DataTable().ajax.reload();

                //             Swal.fire({
                //                 title: "Deleted!",
                //                 text: "Your file has been deleted.",
                //                 icon: "success",
                //                 customClass: {
                //                     title: 'swal2-custom-title',
                //                     confirmButton: 'swal2-custom-confirm',
                //                     cancelButton: 'swal2-custom-cancel-confirm',

                //                     popup: 'swal2-custom-popup'

                //                 }
                //             });
                //         } else {
                //             Swal.fire({
                //                 title: "Deleted Failed",
                //                 text: "contact support.",
                //                 icon: "error",
                //                 customClass: {
                //                     title: 'swal2-custom-title',
                //                     confirmButton: 'swal2-custom-confirm',
                //                     cancelButton: 'swal2-custom-cancel-confirm',

                //                     popup: 'swal2-custom-popup'

                //                 }
                //             });
                //         }
                //     },
                //     error: function() {
                //         $('#messageBox').removeClass('d-none alert-success').addClass(
                //             'alert-danger').text('Unexpected error occurred.');
                //         callback();
                //     }
                // });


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
            <textarea name="#0" class="form-control" rows="4" cols="50" placeholder="Enter a reason..."></textarea>
            </div>
  
            `,
          
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {}
        })
    }
    // End
</script>
<?= $this->endSection() ?>