<?= $this->extend('layout') ?>

<?= $this->section('content') ?>

<!DOCTYPE html>
<html lang="en" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Portal</title>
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
<style>
        .product-name-col {
            min-width: 150px;
            max-width: 300px;
            width: 200px;
            word-wrap: break-word;
        }
    </style>
</head>

<body>
    <div>
        <?= view('header') ?>

        <div class="dashboard-main-body">
            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-24">
                <h6 class="fw-semibold mb-0">Inventory List</h6>
            </div>
            <div class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-end gap-3">

                    <div class="d-flex flex-wrap align-items-center gap-3">
                        <a id="create_inventory_btn" class="btn btn-sm btn-primary-600 rounded"><i class="ri-add-line"></i> Create Item</a>
                    </div>

                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table bordered-table mb-0" id="inventory_data_table">
                            <thead>
                                <tr>
                                    <th scope="col text-center">SKU</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Product Desc</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Sub Category</th>
                                    <th scope="col">Remark</th>
                                    <th scope="col">Brand</th>
                                    <th scope="col">Qty</th>
                                    <th scope="col">Price ($)</th>
                                    <th scope="col">Max Price ($)</th>
                                    <th scope="col">Min Price ($)</th>
                                    <th scope="col">GST (SGD)</th>
                                    <th scope="col">Supplier Name</th>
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
        <div class="modal fade" id="create_inventory_item_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Inventory Item Create</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="inventory_item_create_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="inventory_item_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Name</label>
                                    <div class="position-relative">
                                        <input id="inventory_item_name" name="inventory_item_name" class="form-control" required placeholder="Enter Product Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="inventory_item_desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Desc</label>
                                    <div class="position-relative">
                                        <input id="inventory_item_desc" name="inventory_item_desc" class="form-control" required placeholder="Enter Product Desc" />
                                    </div>
                                </div>

                                <!-- Category -->
                                <div class="col-md-4 mb-20">
                                    <label for="show_only" class="form-label fw-semibold text-primary-light text-sm mb-8">Show Only</label>
                                    <input id="show_only_select" type="text" hidden name="show_only_select">
                                    <div class="position-relative">
                                        <select id="show_only" name="show_only" class="ts-height-adjust radius-8"
                                            style="width: 100%;" autocomplete="off" multiple required>
                                            <option value="online">Online</option>
                                            <option value="pos">POS</option>
                                        </select>
                                    </div>
                                </div>


                                <!-- Category -->
                                <div class="col-md-4 mb-20">
                                    <label for="category_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Category</label>
                                    <input id="inventory_category_select" type="text" hidden name="inventory_category_select">
                                    <div class="position-relative">
                                        <select id="category_select" class="ts-height-adjust radius-8" placeholder="Select a Category" style="width: 100%;"></select>
                                    </div>
                                </div>


                                <!-- Sub Category -->
                                <div class="col-md-4 mb-20">
                                    <label for="sub_category_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Sub Category</label>
                                    <input id="inventory_sub_category_select" type="text" hidden name="inventory_sub_category_select">
                                    <div class="position-relative">
                                        <select id="sub_category_select" class="ts-height-adjust radius-8" placeholder="Select a Sub Category" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Brand -->
                                <div class="col-md-4 mb-20">
                                    <label for="inventory_brand" class="form-label fw-semibold text-primary-light text-sm mb-8">Brand</label>
                                    <input id="inventory_inventory_brand" type="text" hidden name="inventory_inventory_brand">
                                    <div class="position-relative">
                                        <select id="inventory_brand" class="ts-height-adjust radius-8" placeholder="Select a Brand" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Qty -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_qty" class="form-label fw-semibold text-primary-light text-sm mb-8">Qty</label>
                                    <div class="position-relative">
                                        <input id="inventory_qty" class="form-control" name="inventory_qty" placeholder="Enter Qty" type="number" />
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Price Each</label>
                                    <div class="position-relative">
                                        <input id="inventory_price" class="form-control" name="inventory_price" placeholder="Enter Price" type="number" />
                                    </div>
                                </div>


                                <!-- MAX Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_max_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Max Price</label>
                                    <div class="position-relative">
                                        <input id="inventory_max_price" class="form-control" name="inventory_max_price" placeholder="Enter Max Price" type="number" />
                                    </div>
                                </div>


                                <!-- Min Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_min_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Min Price</label>
                                    <div class="position-relative">
                                        <input id="inventory_min_price" class="form-control" name="inventory_min_price" placeholder="Enter Min Price" type="number" />
                                    </div>
                                </div>



                                <!-- SKU -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_sku_id" class="form-label fw-semibold text-primary-light text-sm mb-8">SKU ID</label>
                                    <div class="position-relative">
                                        <input id="inventory_sku_id" class="form-control" name="inventory_sku_id" placeholder="Enter SKU" />
                                    </div>
                                </div>


                                <!-- gst -->
                                <div class="col-md-3 mb-20">
                                    <label for="inventory_gst_price" class="form-label fw-semibold text-primary-light text-sm mb-8">GST per Unit</label>
                                    <div class="position-relative">
                                        <input id="inventory_gst_price" class="form-control" name="inventory_gst_price" placeholder="Enter GST $/unit" />
                                    </div>
                                </div>

                                <!-- Supplier -->
                                <div class="col-md-6 mb-20">
                                    <label for="supplier_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier</label>
                                    <input id="inventory_supplier_id" type="text" hidden name="inventory_supplier_id">
                                    <input id="inventory_supplier_name" type="text" hidden name="inventory_supplier_name">

                                    <div class="position-relative">
                                        <select id="supplier_select" class="ts-height-adjust radius-8" placeholder="Select a Supplier" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Upload Image -->
                                <div class="col-md-12">
                                    <label for="inventory_item_image" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Image</label>
                                    <div class="card-body p-24">
                                        <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                            <div class="uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                            <input id="inventory_image_url" type="text" hidden name="inventory_image_url">

                                            <label class="upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="upload-file-multiple">
                                                <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                <span class="fw-semibold text-secondary-light">Upload</span>
                                                <input id="upload-file-multiple" type="file" hidden multiple name="upload-file-multiple">
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="product_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Remark</label>
                                    <textarea id="product_remark" name="product_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Product Remark"></textarea>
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

        <!-- EDIT INVOICE -->
        <div class="modal fade" id="edit_inventory_item_modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog modal-dialog-centered">
                <div class="modal-content radius-16 bg-base">
                    <div class="modal-header py-16 px-24 border border-top-0 border-start-0 border-end-0">
                        <h1 class="modal-title fs-5" id="exampleModalLabel">Edit Inventory Item</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-24">
                        <form id="edit_inventory_item_create_form" autocomplete="off" method="post">

                            <div class="row">

                                <div class="col-md-4 mb-20">
                                    <label for="edit_inventory_item_name" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Name</label>
                                    <input id="edit_inventory_item_id" type="text" hidden name="edit_inventory_item_id">
                                    <div class="position-relative">
                                        <input id="edit_inventory_item_name" name="edit_inventory_item_name" class="form-control" required placeholder="Enter Product Name" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="edit_inventory_item_desc" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Desc</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_item_desc" name="edit_inventory_item_desc" class="form-control" required placeholder="Enter Product Desc" />
                                    </div>
                                </div>

                                <div class="col-md-4 mb-20">
                                    <label for="show_only" class="form-label fw-semibold text-primary-light text-sm mb-8">Show Only</label>
                                    <input id="edit_show_only_select" type="text" hidden name="edit_show_only_select">
                                    <div class="position-relative">
                                        <select id="edit_show_only" name="edit_show_only" class="ts-height-adjust radius-8"
                                            style="width: 100%;" autocomplete="off" multiple>
                                            <option value="online">Online</option>
                                            <option value="pos">POS</option>
                                        </select>
                                    </div>
                                </div>


                                <!-- Category -->
                                <div class="col-md-4 mb-20">
                                    <label for="category_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Category</label>
                                    <input id="edit_inventory_category_select" type="text" hidden name="edit_inventory_category_select">
                                    <div class="position-relative">
                                        <select id="edit_category_select" class="ts-height-adjust radius-8" placeholder="Select a Category" style="width: 100%;"></select>
                                    </div>
                                </div>


                                <!-- Sub Category -->
                                <div class="col-md-4 mb-20">
                                    <label for="sub_category_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Sub Category</label>
                                    <input id="edit_inventory_sub_category_select" type="text" hidden name="edit_inventory_sub_category_select">
                                    <div class="position-relative">
                                        <select id="edit_sub_category_select" class="ts-height-adjust radius-8" placeholder="Select a Sub Category" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Brand -->
                                <div class="col-md-4 mb-20">
                                    <label for="inventory_brand" class="form-label fw-semibold text-primary-light text-sm mb-8">Brand</label>
                                    <input id="edit_inventory_inventory_brand" type="text" hidden name="edit_inventory_inventory_brand">
                                    <div class="position-relative">
                                        <select id="edit_inventory_brand" class="ts-height-adjust radius-8" placeholder="Select a Brand" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Qty -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_qty" class="form-label fw-semibold text-primary-light text-sm mb-8">Qty</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_qty" class="form-control" name="edit_inventory_qty" placeholder="Enter Qty" type="number" />
                                    </div>
                                </div>

                                <!-- Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Price</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_price" class="form-control" name="edit_inventory_price" placeholder="Enter Price" type="number" />
                                    </div>
                                </div>


                                <!-- MAX Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_max_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Max Price</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_max_price" class="form-control" name="edit_inventory_max_price" placeholder="Enter Max Price" type="number" />
                                    </div>
                                </div>


                                <!-- Min Price -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_min_price" class="form-label fw-semibold text-primary-light text-sm mb-8">Min Price</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_min_price" class="form-control" name="edit_inventory_min_price" placeholder="Enter Min Price" type="number" />
                                    </div>
                                </div>



                                <!-- SKU -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_sku_id" class="form-label fw-semibold text-primary-light text-sm mb-8">SKU ID</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_sku_id" class="form-control" name="edit_inventory_sku_id" placeholder="Enter SKU" />
                                    </div>
                                </div>


                                <!-- gst -->
                                <div class="col-md-3 mb-20">
                                    <label for="edit_inventory_gst_price" class="form-label fw-semibold text-primary-light text-sm mb-8">GST per Unit</label>
                                    <div class="position-relative">
                                        <input id="edit_inventory_gst_price" class="form-control" name="edit_inventory_gst_price" placeholder="Enter GST $/unit" type="number" />
                                    </div>
                                </div>

                                <!-- Supplier -->
                                <div class="col-md-6 mb-20">
                                    <label for="edit_supplier_select" class="form-label fw-semibold text-primary-light text-sm mb-8">Supplier</label>
                                    <input id="edit_inventory_supplier_id" type="text" hidden name="edit_inventory_supplier_id">
                                    <input id="edit_inventory_supplier_name" type="text" hidden name="edit_inventory_supplier_name">

                                    <div class="position-relative">
                                        <select id="edit_supplier_select" class="ts-height-adjust radius-8" placeholder="Select a Supplier" style="width: 100%;"></select>
                                    </div>
                                </div>

                                <!-- Upload Image -->
                                <div class="col-md-12">
                                    <label for="edit_inventory_item_image" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Image</label>
                                    <div class="card-body p-24">
                                        <div class="upload-image-wrapper d-flex align-items-center gap-3 flex-wrap">
                                            <div class="edit-uploaded-imgs-container d-flex gap-3 flex-wrap"></div>
                                            <input id="edit_inventory_image_url" type="text" hidden name="edit_inventory_image_url">

                                            <label class="edit-upload-file-multiple h-120-px w-120-px border input-form-light radius-8 overflow-hidden border-dashed bg-neutral-50 bg-hover-neutral-200 d-flex align-items-center flex-column justify-content-center gap-1" for="edit-upload-file-multiple">
                                                <iconify-icon icon="solar:camera-outline" class="text-xl text-secondary-light"></iconify-icon>
                                                <span class="fw-semibold text-secondary-light">Upload</span>
                                                <input id="edit-upload-file-multiple" type="file" hidden multiple name="edit-upload-file-multiple">
                                            </label>
                                        </div>
                                    </div>
                                </div>

                                <!-- Remarks -->
                                <div class="col-12 mb-20">
                                    <label for="edit_product_remark" class="form-label fw-semibold text-primary-light text-sm mb-8">Product Remark</label>
                                    <textarea id="edit_product_remark" name="edit_product_remark" class="form-control" id="desc" rows="4" cols="50" placeholder="Enter Product Remark"></textarea>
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
        getInventoryItems();
        get_category();
        get_sub_category();
        get_brand();
        get_supplier();
        get_online();
    });

    $('#create_inventory_btn').on('click', function() {
        $('#create_inventory_item_modal').modal('show');
    });

    function get_online() {
        initOnlineSelect('#show_only');
        initOnlineSelect('#edit_show_only');
    }


    function get_category() {
        initCategorySelect('#category_select');
        initCategorySelect('#edit_category_select');
    }

    function get_sub_category() {
        initSubCategorySelect('#sub_category_select');
        initSubCategorySelect('#edit_sub_category_select');
    }

    function get_brand() {
        initBrandSelect('#inventory_brand');
        initBrandSelect('#edit_inventory_brand');
    }

    function get_supplier() {
        initSupplierSelect('#supplier_select');
        initSupplierSelect('#edit_supplier_select');
    }


    var getCategory;

    function initCategorySelect(selector) {
        getCategory = new TomSelect(selector, {
            valueField: 'category_title',
            labelField: 'category_title',
            searchField: 'category_title',
            preload: true,
            closeAfterSelect: true,
            onItemAdd: function(value, item) {
                this.close();
                this.blur();
            },
            plugins: ['dropdown_input'],
            theme: 'bootstrap5',
            onInitialize: function() {
                this.wrapper.classList.remove('form-control');
            },
            onChange(value) {
                const opt = this.options[value];
                const id = this.input.id;
                const isEdit = id.startsWith('edit_');

                if (!opt) return;

                if (isEdit) {
                    $('#edit_inventory_category_select').val(opt.category_title);
                } else {
                    $('#inventory_category_select').val(opt.category_title);
                }
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'inventory/get_category',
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


    function initOnlineSelect(selector) {
        new TomSelect(selector, {
            persist: false,
            createOnBlur: true,
            create: true,
            maxItems: 2,
            closeAfterSelect: true,
            onItemAdd: function(value, item) {
                this.close();
                this.blur();
            },
            onChange: function(values) {
                // console.log(values, '👈 🎉 🎤');
                const id = this.input.id;
                const isEdit = id.startsWith('edit_');
                // console.log(isEdit, '👈 🎉');

                if (isEdit) {
                    $('#edit_show_only_select').val(values);
                } else {
                    $('#show_only_select').val(values);
                }

            }
        });
    }

    var getSubCategory;

    function initSubCategorySelect(selector) {
        getSubCategory = new TomSelect(selector, {
            valueField: 'sub_category_title',
            labelField: 'sub_category_title',
            searchField: 'sub_category_title',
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
                const isEdit = id.startsWith('edit_');

                if (!opt) return;

                if (isEdit) {
                    $('#edit_inventory_sub_category_select').val(opt.sub_category_title);
                } else {
                    $('#inventory_sub_category_select').val(opt.sub_category_title);
                }
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'inventory/get_sub_category',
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

    var getBrand;

    function initBrandSelect(selector) {
        getBrand = new TomSelect(selector, {
            valueField: 'brand_title',
            labelField: 'brand_title',
            searchField: 'brand_title',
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
                const isEdit = id.startsWith('edit_');

                if (!opt) return;

                if (isEdit) {
                    $('#edit_inventory_inventory_brand').val(opt.brand_title);
                } else {
                    $('#inventory_inventory_brand').val(opt.brand_title);
                }
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'inventory/get_brand',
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


    var getSupplier;

    function initSupplierSelect(selector) {
        getSupplier = new TomSelect(selector, {
            valueField: 'supplier_name',
            labelField: 'supplier_name',
            searchField: 'supplier_name',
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
                const isEdit = id.startsWith('edit_');

                if (!opt) return;

                if (isEdit) {
                    $('#edit_inventory_supplier_name').val(opt.supplier_name);
                    $('#edit_inventory_supplier_id').val(opt.id);
                } else {
                    $('#inventory_supplier_name').val(opt.supplier_name);
                    $('#inventory_supplier_id').val(opt.id);
                }
            },
            load: function(query, callback) {
                $.ajax({
                    url: 'inventory/get_supplier',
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


    $('#inventory_item_create_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#inventory_item_create_form').serialize();

        $.ajax({
            url: 'inventory/create_inventory_item',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                const box = $('#messageBox');

                if (response.status === 'success') {

                    // console.log('🚀 Successfully Created');



                    Swal.fire({
                        title: 'Successfully Inventory Item Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'

                        }
                    });

                    const edit_show_only_select_instance = $('#edit_show_only_select')[0].tomselect;
                    const category_select_instance = $('#category_select')[0].tomselect;
                    const sub_category_select_instance = $('#sub_category_select')[0].tomselect;
                    const inventory_brand_instance = $('#inventory_brand')[0].tomselect;
                    const supplier_select_instance = $('#supplier_select')[0].tomselect;
                    const show_only_instance = $('#show_only')[0].tomselect;

                    if (edit_show_only_select_instance) edit_show_only_select_instance.clear();
                    if (category_select_instance) category_select_instance.clear();
                    if (sub_category_select_instance) sub_category_select_instance.clear();
                    if (inventory_brand_instance) inventory_brand_instance.clear();
                    if (supplier_select_instance) supplier_select_instance.clear();
                    if (show_only_instance) show_only_instance.clear();

                    const uploadedImgsContainer = document.querySelector(".uploaded-imgs-container");
                    uploadedImgsContainer.innerHTML = '';

                    $('#inventory_item_create_form')[0].reset();
                    $('#create_inventory_item_modal').modal('hide');


                    $('.logo-uploaded-imgs-container').empty();
                    $('.upload-file-multiple').empty();

                    $('#inventory_data_table').DataTable().ajax.reload();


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

    });


    $('#upload-file-multiple').on('change', function() {
        const files = this.files;
        const formData = new FormData();
        const uploadedImgsContainer = document.querySelector(".uploaded-imgs-container");

        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        $.ajax({
            url: 'upload/inventory_images_upload',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log(response, '👈');
                const uploadedPaths = response.paths;



                uploadedPaths.forEach(imageUrl => {
                    // $('#pn_invoice_image_url').val(imageUrl);
                    let current = $('#pn_invoice_image_url').val();
                    if (current) {
                        $('#inventory_image_url').val(current + ', ' + imageUrl);
                    } else {
                        $('#inventory_image_url').val(imageUrl);
                    }

                    // console.log(imageUrl, 'imageUrl');
                    // console.log($('#inventory_image_url').val(), 'imageUrl Input');
                    const imgContainer = document.createElement('div');
                    imgContainer.classList.add(
                        'position-relative', 'h-120-px', 'w-120-px', 'border',
                        'input-form-light', 'radius-8', 'overflow-hidden',
                        'border-dashed', 'bg-neutral-50'
                    );

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.classList.add(
                        'uploaded-img__remove', 'position-absolute', 'top-0',
                        'end-0', 'z-1', 'text-2xxl', 'line-height-1', 'me-8',
                        'mt-8', 'd-flex'
                    );
                    removeButton.innerHTML = '<iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>';

                    const imagePreview = document.createElement('img');
                    imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                    imagePreview.src = imageUrl;

                    imgContainer.appendChild(removeButton);
                    imgContainer.appendChild(imagePreview);
                    uploadedImgsContainer.appendChild(imgContainer);

                    // Remove button handler
                    removeButton.addEventListener('click', () => {
                        imgContainer.remove();
                        // Optional: Call an API to delete image on server if needed
                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    function getInventoryItems() {
        inventory_data_table = $('#inventory_data_table').DataTable({
            "ajax": "inventory/get_all_items",
            "responsive": true,
            "pageLength": 20,
            "lengthChange": false,
            "columnDefs": [{
                "targets": 0,
                "width": '150px',
                "render": function(url, type, full, meta) {
                    return `<div>${full['sku_id']}</div>`;
                }
            }, {
                "targets": 1,
                "className": "product-name-col",
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['product_name']}</div>
                        `;
                }
            }, {
                "targets": 2,
                "sorting": false,
                "className": "product-name-col",
                "render": function(url, type, full, meta) {
                    return `<div class="fs-6 text-center">${full['product_desc']}</div>
                        `;
                }
            }, {
                "targets": 3,
                "render": function(url, type, full, meta) {
                    return `
                    <img src=${full['product_image'] ? full['product_image'].split(',')[0]: '/assets/images/logo-icon.png'} alt="${full['product_name']}" width="100" height="200"/>
                        `;
                }
            }, {
                "targets": 4,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['category'] ?? '-'}</div>
                        `;
                }
            }, {
                "targets": 5,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['sub_category'] ?? '-'}</div>
                        `;
                }
            }, {
                "targets": 6,
                "sorting": false,
                "className": "product-name-col",
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['product_remark'] ?? '-'}</div>
                        `;
                }
            }, {
                "targets": 7,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['brand']}</div>
                        `;
                }
            }, {
                "targets": 8,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['qty']}</div>
                        `;
                }
            }, {
                "targets": 9,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['price']}</div>
                        `;
                }
            }, {
                "targets": 10,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['max_price']}</div>
                        `;
                }
            }, {
                "targets": 11,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['min_price']}</div>
                        `;
                }
            }, {
                "targets": 12,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['gst_price'] ?? 0}</div>
                        `;
                }
            }, {
                "targets": 13,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `
                        <div class="fs-6 text-center">${full['supplier_name']}</div>
                        `;
                }
            }, {
                "targets": 14,
                "sorting": false,
                "render": function(url, type, full, meta) {
                    return `<td>
                     <a onclick="editInventoryItem(${full['id']})" class="w-32-px h-32-px bg-warning-focus text-warning-main rounded-circle d-inline-flex align-items-center justify-content-center">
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


    function editInventoryItem(id) {

        $.ajax({
            url: `inventory/get_item/${id}`,
            type: 'GET',
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log(response, '👈');
                const data = response.data[0];

                $('#edit_inventory_item_id').val(data.id);
                $('#edit_inventory_item_name').val(data.product_name);
                $('#edit_inventory_item_desc').val(data.product_desc);
                $('#edit_inventory_qty').val(data.qty);
                $('#edit_inventory_price').val(data.price);
                $('#edit_inventory_max_price').val(data.max_price);
                $('#edit_inventory_min_price').val(data.min_price);
                $('#edit_inventory_sku_id').val(data.sku_id);
                $('#edit_inventory_gst_price').val(data.gst_price);
                $('#edit_product_remark').val(data.product_remark);

                $('#edit_inventory_category_select').val(data.category);
                $('#edit_inventory_sub_category_select').val(data.sub_category);
                $('#edit_inventory_inventory_brand').val(data.brand);
                $('#edit_inventory_supplier_id').val(data.supplier_id);
                $('#edit_inventory_supplier_name').val(data.supplier_name);

                const categoryInstance = $('#edit_category_select')[0].tomselect;
                if (categoryInstance) {
                    categoryInstance.setValue(data.category);
                }

                const subCategoryInstance = $('#edit_sub_category_select')[0].tomselect;
                if (subCategoryInstance) {
                    subCategoryInstance.setValue(data.sub_category);
                }

                const brandInstance = $('#edit_inventory_brand')[0].tomselect;
                if (brandInstance) {
                    brandInstance.setValue(data.brand);
                }


                const supplierInstance = $('#edit_supplier_select')[0].tomselect;
                if (supplierInstance) {
                    supplierInstance.setValue(data.supplier_name);
                }


                const selectedValues = [];
                selectedValues.push([]);

                // console.log(data.is_online, '👈 ❌ 😀');
                // console.log(data.is_pos, '👈 ❌ 😀');

                if (data.is_online == 1) selectedValues.push('online');
                if (data.is_pos == 1) selectedValues.push('pos');

                // console.log(selectedValues, '👈 ❌');


                const onlineInstance = $('#edit_show_only')[0].tomselect;
                // console.log(onlineInstance, 'onlineInstance');

                if (onlineInstance) {
                    onlineInstance.setValue(selectedValues);
                }


                const Images = data.product_image.split(',');
                $('#edit_inventory_image_url').val(Images);

                const uploadedImgsContainer = document.querySelector(".edit-uploaded-imgs-container");
                uploadedImgsContainer.innerHTML = '';

                Images.forEach(imageUrl => {

                    const imgContainer = document.createElement('div');
                    imgContainer.classList.add(
                        'position-relative', 'h-120-px', 'w-120-px', 'border',
                        'input-form-light', 'radius-8', 'overflow-hidden',
                        'border-dashed', 'bg-neutral-50'
                    );

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.classList.add(
                        'uploaded-img__remove', 'position-absolute', 'top-0',
                        'end-0', 'z-1', 'text-2xxl', 'line-height-1', 'me-8',
                        'mt-8', 'd-flex'
                    );
                    removeButton.innerHTML = '<iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>';

                    const imagePreview = document.createElement('img');
                    imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                    imagePreview.src = imageUrl;

                    imgContainer.appendChild(removeButton);
                    imgContainer.appendChild(imagePreview);
                    uploadedImgsContainer.appendChild(imgContainer);

                    removeButton.addEventListener('click', () => {
                        const parent = uploadedImgsContainer;
                        const index = Array.from(parent.children).indexOf(imgContainer);

                        // console.log('Removing image at index:', index, 'URL:', imageUrl);

                        const current = ($('#edit_inventory_image_url').val() || '')
                            .split(',')
                            .map(s => s.trim())
                            .filter(Boolean);

                        if (index > -1 && index < current.length) {
                            current.splice(index, 1);
                            $('#edit_inventory_image_url').val(current.join(', '));
                        }

                        imgContainer.remove();
                    });
                });

                $('#edit_inventory_item_modal').modal('show');


            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    }

    $('#edit-upload-file-multiple').on('change', function() {
        const files = this.files;
        const formData = new FormData();
        const uploadedImgsContainer = document.querySelector(".edit-uploaded-imgs-container");

        for (let i = 0; i < files.length; i++) {
            formData.append('files[]', files[i]);
        }

        $.ajax({
            url: 'upload/inventory_images_upload',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                // console.log(response, '👈');
                const uploadedPaths = response.paths;

                uploadedPaths.forEach(imageUrl => {

                    let current = $('#edit_inventory_image_url').val();

                    // console.log(current, '👈 current');

                    if (current) {
                        $('#edit_inventory_image_url').val(current + ', ' + imageUrl);
                    } else {
                        $('#edit_inventory_image_url').val(imageUrl);
                    }

                    const imgContainer = document.createElement('div');
                    imgContainer.classList.add(
                        'position-relative', 'h-120-px', 'w-120-px', 'border',
                        'input-form-light', 'radius-8', 'overflow-hidden',
                        'border-dashed', 'bg-neutral-50'
                    );

                    const removeButton = document.createElement('button');
                    removeButton.type = 'button';
                    removeButton.classList.add(
                        'uploaded-img__remove', 'position-absolute', 'top-0',
                        'end-0', 'z-1', 'text-2xxl', 'line-height-1', 'me-8',
                        'mt-8', 'd-flex'
                    );
                    removeButton.innerHTML = '<iconify-icon icon="radix-icons:cross-2" class="text-xl text-danger-600"></iconify-icon>';

                    const imagePreview = document.createElement('img');
                    imagePreview.classList.add('w-100', 'h-100', 'object-fit-cover');
                    imagePreview.src = imageUrl;

                    imgContainer.appendChild(removeButton);
                    imgContainer.appendChild(imagePreview);
                    uploadedImgsContainer.appendChild(imgContainer);


                    removeButton.addEventListener('click', () => {
                        imgContainer.remove();

                    });
                });
            },
            error: function() {
                alert('Image upload failed!');
            }
        });
    });

    // Edit Inventory Details
    $('#edit_inventory_item_create_form').on('submit', function(e) {
        e.preventDefault();

        var formData = $('#edit_inventory_item_create_form').serialize();

        $.ajax({
            url: 'inventory/update_inventory_item',
            type: 'POST',
            data: formData,
            dataType: 'json',
            success: function(response) {
                const box = $('#messageBox');

                if (response.status === 'success') {

                    Swal.fire({
                        title: 'Successfully Inventory Item Created',
                        icon: 'success',
                        timer: 1500,
                        customClass: {
                            title: 'swal2-custom-title',
                            confirmButton: 'swal2-custom-confirm',
                            cancelButton: 'swal2-custom-cancel-confirm',
                            popup: 'swal2-custom-popup'
                        }
                    });

                    $('#inventory_data_table').DataTable().ajax.reload();
                    $('#edit_inventory_item_modal').modal('hide');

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
            title: "Do you want to delete this file ?",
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
                    url: 'inventory/delete_inventory_item',
                    type: 'POST',
                    data: {
                        'edit_inventory_item_id': $id
                    },
                    dataType: 'json',
                    success: function(response) {
                        if (response.status == 'success') {
                            $('#inventory_data_table').DataTable().ajax.reload();

                            Swal.fire({
                                title: "Deleted!",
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
                        $('#messageBox').removeClass('d-none alert-success').addClass(
                            'alert-danger').text('Unexpected error occurred.');
                        callback();
                    }
                });


            }
        });
    }

    // End
</script>
<?= $this->endSection() ?>