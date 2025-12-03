<?= $this->extend('layout') ?>

<?= $this->section('content') ?>
<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Installer Interface</title>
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
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/dayjs.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1/plugin/relativeTime.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/utc.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/timezone.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/dayjs@1.11.18/plugin/customParseFormat.js"></script>
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Installer Interface</h6>

                <div class="d-flex gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <select id="inst_team_select" class="form-select" placeholder="Select a customer" style="width: 100%;"></select>
                    </div>
                </div>

                <div class="d-flex gap-3">
                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="current_date()">
                            <iconify-icon icon="hugeicons:calendar-01" width="24" height="24"></iconify-icon> Today View
                        </button>
                    </div>


                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('previous')">
                            <iconify-icon icon="hugeicons:arrow-left-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <input id="packing_list_date" name="packing_list_date" class="form-control radius-8" type="date">
                    </div>

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <button type="button" class="btn btn-sm rounded-pill btn-outline-primary-600 radius-8 px-20 d-flex align-items-center gap-2" onclick="previous_day('next')">
                            <iconify-icon icon="hugeicons:arrow-right-01" width="24" height="24"></iconify-icon>
                        </button>
                    </div>
                </div>
            </div>
            <div id="installerAccordion"></div>
        </div>
    </div>


    <!-- Modal for Task Entry -->
    <div class="modal fade" id="taskModal" tabindex="-1" aria-labelledby="taskModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="taskModalLabel">Create / Edit Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="taskForm">
                        <input type="hidden" id="task_id">
                        <div class="mb-3">
                            <label for="team_id" class="form-label">Team:</label>
                            <select id="team_id" class="form-select" required>

                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="invoice_date" class="form-label">Invoice Info:</label>
                            <input type="text" id="invoice_date" class="form-control" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_time" class="form-label">Start Time:</label>
                                <input type="time" id="start_time" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="end_time" class="form-label">End Time:</label>
                                <input type="time" id="end_time" class="form-control" required>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" form="taskForm" class="btn btn-primary">Save Task</button>
                </div>
            </div>
        </div>
    </div>


    <!-- Modal Create Booking -->
    <div class="modal fade" id="create_calendar_booking_modal" tabindex="-1" aria-labelledby="calendarModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
            <div class="modal-content radius-16 bg-base">
                <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                    <h1 class="modal-title fs-5" id="exampleModalLabel">Create Booking</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-24">
                    <form id="create_booking_modal" autocomplete="off" method="post" action="invoice/create_invoice">

                        <div class="row">

                            <div class="col-4 mb-20">
                                <label class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice No</label>
                                <input id="create_booking_date" name="booking_slot_date" type="date" class="form-control radius-8" placeholder="Choose the Booking Date">
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Select Customer</label>
                                <div class="position-relative">
                                    <input id="customer_select_name" name="customer_select_name" class="form-control" hidden required />
                                    <input id="customer_select_id" name="customer_select_id" class="form-control" hidden required />
                                    <select id="customer_select" class="ts-height-adjust radius-8" placeholder="Select a customer" style="width: 100%;"></select>
                                </div>
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Ph Number</label>
                                <div class="position-relative">
                                    <input id="customer_ph_number" name="customer_ph_number" class="form-control" placeholder="Enter Customer Ph num" />
                                </div>
                            </div>


                            <div class="col-md-4 mb-20">
                                <label for="customer_email" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Email</label>
                                <div class="position-relative">
                                    <input id="customer_email" name="customer_email" class="form-control" placeholder="Enter Customer Email" />
                                </div>
                            </div>


                            <div class="col-md-8 mb-20">
                                <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Address</label>
                                <div class="position-relative">
                                    <input id="customer_address" class="form-control" name="customer_address" placeholder="Enter Customer Address" />
                                </div>
                            </div>

                            <div class="col-md-4 mb-20">
                                <label for="customer_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Expected Delivery Date</label>
                                <div class="position-relative">
                                    <input id="expected_delivery_date" class="form-control" name="expected_delivery_date" placeholder="Select Date" type="date" />
                                </div>
                            </div>

                            <div class="col-md-6 mb-20">
                                <label for="invoice_company" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Company</label>
                                <div class="position-relative">
                                    <select id="invoice_company" class="ts-height-adjust radius-8" placeholder="Select a Company" style="width: 100%;"></select>
                                </div>
                            </div>

                            <div class="col-md-6 mb-20">
                                <label for="company_address" class="form-label fw-semibold text-primary-light text-sm mb-8">Company Address</label>
                                <div class="position-relative">
                                    <input id="company_code" name="company_code" class="form-control" hidden required />
                                    <input id="company_logo" name="company_logo" class="form-control" hidden required />
                                    <input id="company_id" name="company_id" class="form-control" hidden required />
                                    <input id="company_name" name="company_name" class="form-control" hidden required />
                                    <input id="company_ph_number" name="company_ph_number" class="form-control" hidden required />

                                    <input id="company_address" name="company_address" class="form-control" placeholder="Enter Company Address" />
                                </div>
                            </div>

                            <div class="col-6 mb-20">
                                <label for="customer_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Customer Remark</label>
                                <textarea id="customer_remark" name="customer_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Customer Remark"></textarea>
                            </div>


                            <div class="col-6 mb-20">
                                <label for="invoice_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Invoice Remark</label>
                                <textarea id="invoice_remark" name="invoice_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Invoice Remark"></textarea>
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

    <script src="<?= base_url('assets/js/full-calendar.js') ?>"></script>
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
        loadInstallerTeams();
        current_date();
        // getInvoiceDetails();
    });

    const user_id = <?= session()->get('user_id') ?>;
    const role_id = <?= session()->get('role_id') ?>;



    function loadInstallerTeams() {
        $.ajax({
            url: 'team_creation/get_all_team',
            type: 'GET',
            dataType: 'json',
            success: function(response) {

                let $select = $('#inst_team_select');
                $select.empty();

                $select.append('<option value="">Select a team</option>');


                const allowedRoles = [0, 1, 2];
                const isAdmin = allowedRoles.includes(Number(role_id));

                $.each(response.data, function(i, team) {
                    let members = String(team.team_member_id).split(',');
                    let isSelected = members.includes(String(user_id));
                    let shouldDisable = isSelected || isAdmin ? false : true;

                    $select.append(
                        $('<option>', {
                            value: team.id,
                            text: team.team_name,
                            team_member_id: team.team_member_id,
                            selected: isSelected,
                            disabled: shouldDisable
                        })
                    ).trigger('change');
                });
            },
            error: function() {
                alert('Failed to load team list.');
            }
        });
    }


    $('#inst_team_select').on('change', function() {
        const $selectedOption = $(this).find('option:selected');
        selectedTeamId = $(this).val();
        getInvoiceDetails();
    });



    function current_date() {
        const tomorrow = dayjs().add(0, 'day').format('YYYY-MM-DD');
        $('#packing_list_date').val(tomorrow).trigger('change');
        getInvoiceDetails();
    }

    function previous_day(type) {
        const currentDateStr = $('#packing_list_date').val();
        if (!currentDateStr) return;
        const date = dayjs(currentDateStr).add(type === 'next' ? 1 : -1, 'day').format('YYYY-MM-DD');
        $('#packing_list_date').val(date).trigger('change');
        getInvoiceDetails();
    }

    function getInvoiceDetails() {
        $.ajax({
            url: 'installer_interface/get_current_installation',
            type: 'POST',
            data: {
                'calendar_date': $('#packing_list_date').val(),
                'team_id': $('#inst_team_select').val()
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    console.log(response, "response");
                    renderInstallerInterface(response);
                } else {
                    Swal.fire({
                        title: 'Something went wrong!',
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
            },
            error: function() {

            }
        });

    }

    const colors = {
        "lunch-time": "#ffc107",
        "installation": "#28a745",
        "measurement": "#17a2b8",
        "reserve_block": "#6c757d",
        "touch-up": "#007bff",
        "reschedule": "#dc3545"
    };


    function renderInstallerInterface(response) {
        const container = $("#installerAccordion");
        container.empty();

        let html = `<div id="accordion">`;

        $.each(response.data, function(i, item) {
            let invoice = item.invoice || {};
            let customer = item.customer_details || {};
            let invoiceItems = item.invoice_item || [];

            let collapseId = `collapse-${i}`;
            let headerId = `header-${i}`;
            let phoneId = `custPhone-${i}`;
            let addressId = `cusAddress-${i}`;

            let reportTextId = `desc-${i}`;
            let reportFileId = `upload-file-multiple-${i}`;
            let reportImgContainerId = `uploaded-imgs-container-${i}`;
            let reportFormContainerId = `report-form-container-${i}`;

            let accordionExampleId = `accordionExample-${i}`;

            if (item.job_done == 1) {

                html += `<div class="accordion m-2">
   <div class="accordion-item">
   <h2 class="accordion-header" id="${headerId}">
         <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="true" aria-controls="${collapseId}">
         #${invoice.invoice_no} - ${customer.customer_name} | ${customer.customer_unit_number}, ${customer.customer_address} | ${item.start_time} - ${item.end_time} |(${item.duration} mins) | <span class="badge px-3 py-1 mx-1 text-white" 
              style="background-color: ${colors[item.calendar_type]}; font-size: 12px;">${item.calendar_type.toUpperCase()}
        </span>
         </button>
      </h2>
      <div id="${collapseId}" class="accordion-collapse collapse show" data-bs-parent="#${accordionExampleId}">
   <div class="accordion-body">
   <p class="text-center mt-3 mb-0 text-xl">Already Submitted</p>
   </div>
   </div>
   </div>
   </div>
   `
            } else {

                html += `<div class="accordion m-2">
   <div class="accordion-item">
      <h2 class="accordion-header" id="${headerId}">
         <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#${collapseId}" aria-expanded="true" aria-controls="${collapseId}">
         #${invoice.invoice_no} - ${customer.customer_name} | ${customer.customer_unit_number}, ${customer.customer_address} | ${item.start_time} - ${item.end_time} |(${item.duration} mins) | <span class="badge px-3 py-1 mx-1 text-white" 
              style="background-color: ${colors[item.calendar_type]}; font-size: 12px;">${item.calendar_type.toUpperCase()}
        </span>
         </button>
      </h2>
      <div id="${collapseId}" class="accordion-collapse collapse show" data-bs-parent="#${accordionExampleId}">
         <div class="accordion-body">
         <div class="d-flex">
            <div class="col-md-6">
               <hr>
               <h6 class="fw-semibold mb-3 mt-3">Customer Details</h6>
               <p><strong>Name:</strong> ${customer.customer_name}</p>
               <p><strong>Phone:</strong> 
                <span id="custPhone">${customer.customer_ph_number}</span>
                <button type="button" class="btn btn-sm btn-outline-secondary ml-2" onclick="copyPhone()">
                    Copy
                </button>
                </p>
               <p><strong>Address:</strong> <span id="cusAddress">#${customer.customer_unit_number},${customer.customer_address} </span>
               <button type="button" class="btn btn-sm btn-outline-secondary ml-2" onclick="copyAddress()">
                    Copy
                </button>
               </p>
            </div>

            <div class="col-md-6">
               <hr>
               <h6 class="fw-semibold mb-3 mt-3">Invoice Details</h6>
               <p><strong>Invoice No:</strong> ${invoice.invoice_no}</p>
               <p><strong>Team:</strong> ${item.team_name}</p>
                        <p><strong>Calendar Date:</strong> ${item.calendar_date}</p>
                        <p><strong>Scheduled:</strong> ${item.scheduled_date}</p>
                        <p><strong>Time:</strong> ${item.start_time} - ${item.end_time}</p>
                        <p><strong>Duration:</strong> ${item.duration} mins</p>
            </div>

            </div>
         </div>`;

                if (item.calendar_type === "installation") {
                    html += `<div>
         <h6 class="fw-semibold mb-3 mt-3">Invoice Items</h6>
                <table class="table bordered-table mb-0 dataTable" id="invoice_item_datatable">
                    <thead class="table-light">
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Status</th>
                            <th>Remarks</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                          </div>
                          </div>
                          </div>`;

                    if (invoiceItems.length > 0) {
                        $.each(invoiceItems, function(j, product) {
                            html += `
                            <tr>
                                <td>${product.product_name || "N/A"}</td>
                                <td>${product.qty || "0"}</td>
                                <td>${renderStatusBadge(product.item_status)}</td>
                                <td>${product.remarks || product.returned_remarks || ""}</td>
                                <td>${renderItemStatus(product)}</td>
                            </tr>
                            `;
                        });
                    } else {
                        html += `<tr><td colspan="5" class="text-center">No items for this job.</td></tr>`;
                    }

                    html += `
                        </tbody>
                    </table>
                    </div>`;



                } else if (item.calendar_type === "touch-up" || "measurement") {
                    html += `<div id="${reportFormContainerId}">
                            <div class="d-flex gap-2">
                            <div class="col-6 mb-20">
                                <label for="${reportTextId}" class="form-label fw-semibold text-primary-light text-sm mb-8">${item.calendar_type.toUpperCase()} Report :</label>
                                <textarea class="form-control" id="${reportTextId}" rows="4" cols="50" placeholder="Write ${item.calendar_type} report"></textarea>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="card-body p-24">
                                    <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                        <div class="uploaded-imgs-container d-flex gap-3 flex-wrap" id="${reportImgContainerId}"></div>
                                        <label class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="${reportFileId}">
                                        <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                        <span class="fw-semibold text-secondary-light text-center">Upload ${item.calendar_type} Img</span>
                                        <input id="${reportFileId}" type="file" hidden multiple accept="image/*,video/*"
                                           onchange="handleImageUpload(this, '${reportFormContainerId}', '${reportImgContainerId}')">
                                        </label>
                                        </div
                                    </div>
                                </div>
                            </div>
                            
                            </div>
<button onclick="installation_submit_report('${item.id}', '${reportTextId}', '${reportFormContainerId}', '${invoice.id}')" type="button" class="btn rounded-pill btn-primary-600 radius-8 px-20 py-11 mt-3">
                        Save Report
                    </button>                            <div id="report-status-${item.id}" class="mt-2"></div>
                            </div>
                            `;
                }

                html += `</div>
              </div>
           </div>
       </div>
        `;
            }
        });


        html += `</div>`;
        container.html(html);
        $("#accordion").accordion({
            collapsible: true,
            heightStyle: "content",
            header: "> .accordion-item > .accordion-header",
        });
    }




    function installation_submit_report(bookingId, textareaId, reportFormId, invoiceId) {
        const reportText = $(`#${textareaId}`).val();
        const statusDiv = $(`#report-status-${bookingId}`);
        const formContainer = $(`#${reportFormId}`);
        const imageUrls = formContainer.data('imageUrls') || [];

        statusDiv.html('<span class="text-info">Submitting...</span>');

        if (!reportText && imageUrls.length === 0) {
            statusDiv.html('<span class="text-danger">Please write a report or upload an image.</span>');
            return;
        }

        const formData = new FormData();
        formData.append('booking_id', bookingId);
        formData.append('report_text', reportText);
        formData.append('invoice_id', invoiceId);
        formData.append('image_urls', JSON.stringify(imageUrls));

        $.ajax({
            url: 'installer_interface/save_report',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                console.log('Success:', response);
                statusDiv.html('<span class="text-success">Report saved successfully!</span>');

                $(`#${textareaId}`).val('');

                formContainer.data('imageUrls', []);

                const previewContainerId = formContainer.find('.uploaded-imgs-container').attr('id');
                if (previewContainerId) {
                    $(`#${previewContainerId}`).empty();
                }
                getInvoiceDetails();
            },
            error: function(jqXHR, textStatus, errorThrown) {
                console.error('Error:', textStatus, errorThrown);
                statusDiv.html('<span class="text-danger">Failed to save report. Please try again.</span>');
            }
        });
    }


    // function installation_submit_report(bookingId, textareaId, fileInputId) {
    //     const reportText = $(`#${textareaId}`).val();
    //     const files = $(`#${fileInputId}`)[0].files;
    //     const statusDiv = $(`#report-status-${bookingId}`);

    //     statusDiv.html('<span class="text-info">Submitting...</span>');

    //     if (!reportText && files.length === 0) {
    //         statusDiv.html('<span class="text-danger">Please write a report or upload an image.</span>');
    //         return;
    //     }

    //     // Use FormData to send text and files
    //     const formData = new FormData();
    //     formData.append('booking_id', bookingId);
    //     formData.append('report_text', reportText);

    //     // Append all files
    //     for (let i = 0; i < files.length; i++) {
    //         formData.append('report_images[]', files[i]);
    //     }

    //     $.ajax({
    //         url: '/your/api/endpoint',
    //         type: 'POST',
    //         data: formData,
    //         processData: false, // Required for FormData
    //         contentType: false, // Required for FormData
    //         success: function(response) {
    //             // Handle success
    //             console.log('Success:', response);
    //             statusDiv.html('<span class="text-success">Report saved successfully!</span>');
    //             // Clear form
    //             $(`#${textareaId}`).val('');
    //             $(`#${fileInputId}`).val(''); // Clear file input
    //             $(`#${$(`#${fileInputId}`).attr('onchange').split("'")[1]}`).empty(); // Clear previews

    //         },
    //         error: function(jqXHR, textStatus, errorThrown) {
    //             // Handle error
    //             console.error('Error:', textStatus, errorThrown);
    //             statusDiv.html('<span class="text-danger">Failed to save report. Please try again.</span>');
    //         }
    //     });
    // }

    function renderStatusBadge(status) {
        const badges = {
            un_packed: `<span class="bg-danger-focus text-danger-main px-12 py-2 rounded-pill text-xs fw-medium">UNPACKED</span>`,
            packed: `<span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium">PACKED</span>`,
            collected: `<span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium">COLLECTED</span>`,
            returned: `<span class="bg-warning-focus text-warning-main px-12 py-2 rounded-pill text-xs fw-medium">RETURNED</span>`,
            installed: `<span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium">INSTALLED</span>`
        };
        return badges[status] || `<span class="px-12 py-2 rounded-pill text-xs fw-medium">UNKNOWN</span>`;
    }

    function renderItemStatus(product) {
        const id = product.id;
        const status = product.item_status;
        const invoiceId = product.invoice_id;

        const btnClaim = `
        <span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium cursor-pointer"
              onclick="claim_item('${id}', '${invoiceId}')">COLLECT</span>
    `;

        const btnReturn = `
        <span class="bg-danger-focus text-danger-main px-12 py-2 rounded-pill text-xs fw-medium cursor-pointer"
              onclick="return_item('${id}', '${invoiceId}')">RETURN</span>
    `;

        const btnInstalled = `
        <span class="bg-success-focus text-success-main px-12 py-2 rounded-pill text-xs fw-medium cursor-pointer" onclick="installed_item('${id}', '${invoiceId}')">INSTALLED</span>
    `;

        switch (status) {
            case 'packed':
                return btnClaim + btnReturn;

            case 'un_packed':
                return '-';

            case 'collected':
                return btnInstalled + btnReturn;

            default:
                return '-';
        }
    }

    function claim_item(id, invoiceId) {
        console.log(id, "🚀");

        $.ajax({
            url: 'installer_interface/claim_item',
            type: 'POST',
            data: {
                'invoice_item_id': id,
                'invoice_id': invoiceId
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    getInvoiceDetails();

                    console.log(response, "response");

                    Swal.fire({
                        title: 'Item Claimed Successful',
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
                        title: 'Something went wrong',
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
            },
            error: function() {

            }
        });
    }


    function installed_item(id, invoiceId) {
        console.log(id, "🚀");

        $.ajax({
            url: 'installer_interface/installed_item',
            type: 'POST',
            data: {
                'invoice_item_id': id,
                'invoice_id': invoiceId
            },
            dataType: 'json',
            success: function(response) {

                if (response.status === 'success') {
                    console.log(response, "response");

                    getInvoiceDetails();

                    Swal.fire({
                        title: 'Item Installed Successful',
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
                        title: 'Something went wrong',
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
            },
            error: function() {

            }
        });
    }

    function return_item(id, invoiceId) {
        console.log(id, "🚀");


        Swal.fire({
            title: "Do you Return this item ?",
            icon: "warning",
            title: "Are you sure the return",
            input: "textarea",
            inputPlaceholder: "Enter Your Remarks",
            showCancelButton: true,
            confirmButtonColor: "#3085d6",
            cancelButtonColor: "#d33",
            confirmButtonText: "Return",
            customClass: {
                title: 'swal2-custom-title',
                confirmButton: 'swal2-custom-confirm',
                cancelButton: 'swal2-custom-cancel-confirm',
                popup: 'swal2-custom-popup'
            },

        }).then((result) => {

            if (result.isConfirmed) {

                $.ajax({
                    url: 'installer_interface/return_item',
                    type: 'POST',
                    data: {
                        'invoice_item_id': id,
                        'invoice_id': invoiceId,
                        'remark': result.value
                    },
                    dataType: 'json',
                    success: function(response) {

                        if (response.status == 'success') {

                            getInvoiceDetails();


                            Swal.fire({
                                title: "Item Returned",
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
                                title: "Failed to return contact support",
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
                            title: "Failed to return contact support",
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


    function handleImageUpload(input, reportFormId, previewContainerId) {
        const files = input.files;
        const formData = new FormData();
        const uploadedImgsContainer = $(`#${previewContainerId}`);
        const formContainer = $(`#${reportFormId}`);

        if (files.length === 0) return;

        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        uploadedImgsContainer.append('<span class="text-info" id="upload-loading">Uploading...</span>');

        $.ajax({
            url: 'upload/inventory_images_upload',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#upload-loading').remove();

                const uploadedPaths = response.paths || [];
                let currentUrls = formContainer.data('imageUrls') || [];

                uploadedPaths.forEach(imageUrl => {
                    currentUrls.push(imageUrl);

                    const imgContainer = $('<div></div>').addClass(
                        'position-relative h-120-px w-120-px border ' +
                        'input-form-light radius-8 overflow-hidden ' +
                        'border-dashed bg-neutral-50'
                    );

                    const removeButton = $('<button></button>').attr('type', 'button').addClass(
                        'uploaded-img__remove position-absolute top-0 ' +
                        'end-0 z-1 text-2xxl line-height-1 me-8 ' +
                        'mt-8 d-flex'
                    ).html('<iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>');

                    // const imagePreview = $('<img>').addClass('w-100 h-100 object-fit-cover').attr('src', imageUrl);
                    // imgContainer.append(removeButton);
                    // imgContainer.append(imagePreview);
                    // uploadedImgsContainer.append(imgContainer);

                    const isVideo = /\.(mp4|webm|mov|ogg)$/i.test(imageUrl);
                    let previewElement;

                    if (isVideo) {
                        previewElement = $('<video></video>').addClass('w-100 h-100 object-fit-cover')
                            .attr({
                                'src': imageUrl,
                                'controls': false,
                                'muted': true,
                                'playsinline': true,
                                'autoplay': true,
                                'loop': true
                            });
                    } else {
                        previewElement = $('<img>').addClass('w-100 h-100 object-fit-cover').attr('src', imageUrl);
                    }

                    imgContainer.append(removeButton);
                    imgContainer.append(previewElement);
                    uploadedImgsContainer.append(imgContainer);

                    removeButton.on('click', () => {
                        imgContainer.remove();
                        let urls = formContainer.data('imageUrls') || [];
                        urls = urls.filter(url => url !== imageUrl);
                        formContainer.data('imageUrls', urls);
                    });
                });

                formContainer.data('imageUrls', currentUrls);
            },
            error: function() {
                $('#upload-loading').remove();
                $(`#${previewContainerId}`).append('<span class="text-danger">Image upload failed!</span>');
            }
        });

        $(input).val('');
    }

    function copyPhone() {
        const phone = document.getElementById('custPhone').textContent.trim();
        navigator.clipboard.writeText(phone);
    }

    function copyAddress() {
        const address = document.getElementById('cusAddress').textContent.trim();
        navigator.clipboard.writeText(address);
    }
</script>


<?= $this->endSection() ?>