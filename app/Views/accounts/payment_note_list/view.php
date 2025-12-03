<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Note List</title>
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
                <h6 class="fw-semibold mb-0">Payment Note List</h6>
            </div>

            <div class="card">
                <!-- <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_purchase_order_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i><i class="ri-file-add-line"></i> Create Payment Note</a>
                    </div>
                </div> -->
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="payment_note_list_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">ID</th>
                                    <th scope="col">Invoice No</th>
                                    <th scope="col">Invoice Date</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Invoice Total Amount</th>
                                    <th scope="col">Amount Payed</th>
                                    <th scope="col">Invoice Balance</th>
                                    <th scope="col">Payment Method</th>
                                    <th scope="col">Payed Date</th>
                                    <th scope="col">Bill to</th>
                                    <th scope="col">Payment Received by</th>
                                    <th scope="col">Invoice Sales Name</th>
                                    <th scope="col">Remark</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Verified By Name</th>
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


        <!-- Show the payment images -->
        <div class="modal fade" id="image_show" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lgg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Payment Image</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-0">
                        <div id="payment_image_grid">
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <div class="modal fade" id="imagePreviewModal" tabindex="-1" role="dialog" aria-labelledby="imagePreviewLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width:480px;">
                <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close" onclick="$('#imagePreviewModal').modal('hide')">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body text-center">
                        <img id="modalImage" src="" alt="Payment Image" style="width:100%;max-height:380px;object-fit:contain;">
                    </div>
                </div>
            </div>
        </div>


    </div>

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

    <!-- main js -->
    <script src="assets/js/app.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="assets/js/homeThreeChart.js"></script>

</body>

</html>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    $(document).ready(function() {
        // current_date();
        getPaymentNoteList();
    });


    // function current_date() {
    //     const today = new Date();
    //     today.setDate(today.getDate() + 1);
    //     const tomorrow = today.toISOString().split('T')[0];
    //     $('#delivery_list_date').val(tomorrow);
    // }

    // function previous_day(type) {

    //     if (type == 'previous') {
    //         const currentDate = $('#delivery_list_date').val();
    //         if (!currentDate) return;

    //         const date = new Date(currentDate);
    //         daysToAdd = -1
    //         date.setDate(date.getDate() + daysToAdd);

    //         const formattedDate = date.toISOString().split('T')[0];
    //         $('#delivery_list_date').val(formattedDate).trigger('change');

    //     } else {

    //         const currentDate = $('#delivery_list_date').val();
    //         if (!currentDate) return;

    //         const date = new Date(currentDate);
    //         daysToAdd = +1
    //         date.setDate(date.getDate() + daysToAdd);

    //         const formattedDate = date.toISOString().split('T')[0];
    //         $('#delivery_list_date').val(formattedDate).trigger('change');
    //     }

    // }

    // $('#delivery_list_date').on('change', function() {
    //     if ($.fn.DataTable.isDataTable('#delivery_data_table')) {
    //         $('#delivery_data_table').DataTable().clear().destroy();
    //     }
    //     getDeliveryListItem();

    // })


    function getPaymentNoteList() {
        payment_note_list = $('#payment_note_list_data_table').DataTable({
            "ajax": {
                url: '/payment_note/get_payment_note_all',
                type: 'GET',
            },
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "render": function(url, type, full, meta) {
                    return `<div>${full['id']}</div>`;
                }
            }, {
                "targets": 1,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['invoice_number']}</div>`;

                }
            }, {
                "targets": 2,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['invoice_date']}</div>`;

                }
            }, {
                "targets": 3,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-start">${full['customer_name']}</div>`;
                }
            }, {
                "targets": 4,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['invoice_total_amount']}</div>`;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['amount_payed']}</div>`;
                }
            }, {
                "targets": 6,
                // "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['invoice_balance' ]}</div>`;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['payment_method']}</div>`;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['payed_date']}</div>`;

                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['invoice_company_name']}</div>`;

                }
            }, {
                "targets": 10,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['payment_received_by']}</div>`;

                }
            }, {
                "targets": 11,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['invoice_sales_name']}</div>`;

                }
            }, {
                "targets": 12,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['pn_remark']}</div>`;

                }
            }, {
                "targets": 13,
                "sorting": false,
                "render": function(url, type, full, meta) {

                    if (full['verified'] == 1) {
                        return `<span class="badge rounded-pill text-bg-success">VERIFIED</span>`;
                    } else {
                        return `<span class="badge rounded-pill text-bg-danger">UNVERIFIED</span>`;
                    }
                }
            }, {
                "targets": 14,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['verified_by_name'] ? full['verified_by_name'] : '-' }</div>`;
                }
            }, {
                "targets": 15,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    if (full['verified'] == 1) {
                        return `
                        <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                <button type="button" onclick="show_payment_img('${full['payment_image']}')" class="bg-info-focus bg-hover-info-200 text-info-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:image-01" class="icon text-xl"></iconify-icon>
                                </button>
                            </div>
                        </td>
                    `;
                    } else {
                        return `
                    <td class="text-center"> 
                            <div class="d-flex align-items-center gap-10 justify-content-center">
                                <button type="button" onclick="show_payment_img('${full['payment_image']}')" class="bg-info-focus bg-hover-info-200 text-info-600 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:image-01" class="icon text-xl"></iconify-icon>
                                </button>
                                <button type="button" onclick="verify_payment(${full['id']})" class="bg-success-focus text-success-600 bg-hover-success-200 fw-medium w-40-px h-40-px d-flex justify-content-center align-items-center rounded-circle"> 
                                    <iconify-icon icon="hugeicons:checkmark-circle-01" class="icon text-xl"></iconify-icon>
                                </button>
                            </div>
                    </td>
                    `;
                    }


                }
            }]
        });
    }


    function show_payment_img(img_urls) {
        $('#payment_image_grid').empty();
        $('#image_show').modal('show');
        
        if (img_urls) {
            let urlArray = img_urls.split(',').map(u => u.trim());
            let html = '';
            urlArray.forEach((url, i) => {
                html += `
            <img src="${url}" alt="Payment Image ${i+1}" 
                 style="width:120px;height:120px;object-fit:cover;margin:5px;cursor:pointer;border-radius:8px;box-shadow:0 2px 8px #0002;" 
                 class="payment-img-thumb" data-img-url="${url}">
        `;
            });
            $('#payment_image_grid').html(html);

            // Click event for modal view
            $('.payment-img-thumb').on('click', function() {
                
                let imgUrl = $(this).data('img-url');
                $('#modalImage').attr('src', imgUrl);
                $('#imagePreviewModal').modal('show');
            });
        } else {
            $('#payment_image_grid').html(`<p class="text-center mt-3">No Image Found</p>`);
        }

    }

    function verify_payment(id) {
        Swal.fire({
            title: `Do you verify the Payment Received to the Account`,
            text: "Please double check",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#3a903eff",
            cancelButtonColor: "#d33",
            confirmButtonText: "Yes, received!",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            }

        }).then((result) => {
            if (result.isConfirmed) {


                $.ajax({
                    url: `payment_note/verify_payment/${id}`,
                    type: 'GET',
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            $('#payment_note_list_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Successfully Verified Payment Note",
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