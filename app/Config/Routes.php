<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */


#Authentication 
$routes->get('login', 'LoginController::index');
$routes->post('check', 'LoginController::check');
$routes->get('logout', 'LoginController::logout');
$routes->get('check_login', 'LoginController::checkLogin');
$routes->post('daily_check_and_out', 'LoginController::dailyCheckInOut');
$routes->get('/no-access', 'LoginController::noAccess');
$routes->get('/', 'LoginController::logout');


$routes->group('api', ['filter' => 'apiAuth'], function ($routes) {
    $routes->get('health', 'InventoryApiController::healthCheck');
    // add inventory item via api
    $routes->post('add_inventory_item', 'InventoryApiController::addInventoryItem');
});

$routes->group('', ['filter' => 'auth'], function ($routes) {

    #Dashboard
    $routes->group('dashboard', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'Dashboard::index');
        $routes->get('get_recent_order', 'Dashboard::getRecentOrder');
        $routes->get('get_recent_customer', 'Dashboard::getRecentCustomers');
        $routes->get('get_recent_purchase_order', 'Dashboard::getRecentPurchaseOrderList');
        $routes->get('get_stock_update', 'Dashboard::getRecentStockReport');
    });

    #Invoice
    $routes->group('invoice', ['filter' => 'groupAccess'], function ($routes) {
        $routes->get('/', 'Invoice::index');
        $routes->get('get_all_invoices', 'Invoice::getAllInvoice');
        $routes->post('create_invoice', 'Invoice::createInvoice');
        $routes->get('get_all_customers', 'Invoice::getAllCustomers');
        $routes->get('get_all_company', 'Invoice::getAllCompany');
        $routes->get('(:num)', 'Invoice::getCustomerInvoice/$1');
        $routes->get('get_invoice_customer/(:num)', 'Invoice::getInvoiceByCustomer/$1');
        $routes->post('soft_delete_invoice', 'Invoice::softDeleteInvoice');
        $routes->get('get_invoice_data/(:num)', 'Invoice::getInvoiceData/$1');
    });


    #Packing List
    $routes->group('packing_list', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'PackingController::index');
        $routes->post('get_all_list', 'PackingController::getAllPacking');
        $routes->post('packed_success', 'PackingController::packedSuccess');
        $routes->post('un_packed_success', 'PackingController::unpackedSuccess');
    });


    #Delivery List
    $routes->group('delivery_list', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'PackingController::getDeliveryList');
        $routes->post('get_all_items', 'PackingController::getAllDeliveryListItems');
        $routes->post('delivery_success', 'PackingController::deliveredSuccess');
        $routes->post('delivery_failed', 'PackingController::deliveredFailed');
    });


    #Payment Note
    $routes->group('payment_note', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'PaymentNoteList::index');
        $routes->get('get_payment_note_all', 'PaymentNoteList::getAllPaymentNoteList');
        $routes->get('get_payment_note_all/(:num)', 'PaymentNoteList::getPnInvoiceId/$1');
        $routes->post('create_payment_note_item', 'PaymentNoteList::createPaymentNoteItem');
        $routes->get('verify_payment/(:num)', 'PaymentNoteList::verifyPayment/$1');
    });


    #Credit Note
    $routes->group('credit_note', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'CreditNoteList::index');
        $routes->get('get_credit_note_all/(:num)', 'CreditNoteList::getCnInvoiceId/$1');
        $routes->post('create_credit_note', 'CreditNoteList::createCreditNoteInvoice');
        $routes->get('(:num)', 'CreditNoteList::index/$1');
        $routes->get('get_all_credit_note_items/(:num)', 'CreditNoteList::getAllCreditNoteItems/$1');
        $routes->get('get_all_credit_note_item', 'CreditNoteList::getAllCreditNoteItem');
        $routes->get('get_credit_note_items/(:num)', 'CreditNoteList::getInvoiceItems/$1');
        $routes->post('update_credit_note_item', 'CreditNoteList::updateCreditNoteItems');
        $routes->get('view_credit_note/(:num)', 'CreditNoteList::viewCreditNote/$1');
        $routes->post('remove_credit_note_items', 'CreditNoteList::removeCreditNoteItem');

    });

    #Credit Note List
    $routes->get('get_all_credit_list_items', 'CreditNoteList::getAllCreditNoteList');
    $routes->get('get_all_credit_items_list', 'CreditNoteList::getAllCn');
    $routes->get('approve_cn/(:num)', 'CreditNoteList::approveCreditNote/$1');


    #Edit invoice
    $routes->group('edit_invoice', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'EditInvoice::index');
        $routes->get('get_invoice_data/(:num)', 'EditInvoice::getInvoiceData/$1');
        $routes->post('save_invoice_items', 'EditInvoice::saveInvoiceItems');
        $routes->post('remove_invoice_items', 'EditInvoice::removeInvoiceItem');
        $routes->post('update_invoice_remark', 'EditInvoice::updateInvoiceRemark');
    });


    #View Invoice
    $routes->group('view_invoice', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('(:num)', 'ViewInvoice::index/$1');
        $routes->get('get_invoice_data/(:num)', 'ViewInvoice::getInvoiceData/$1');
    });


    #Image Upload Invoice
    $routes->post('upload/inventory_images_upload', 'UploadImageModel::InventoryItemImages');


    #Inventory
    $routes->group('inventory', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'Inventory::index');
        $routes->get('get_all_items', 'Inventory::getAllInventoryItems');
        $routes->get('get_category', 'Inventory::getCategory');
        $routes->get('get_brand', 'Inventory::getAllBrand');
        $routes->get('get_sub_category', 'Inventory::getSubCategory');
        $routes->get('get_supplier', 'Inventory::getSupplier');

        $routes->post('create_inventory_item', 'Inventory::createInventoryItem');
        $routes->post('update_inventory_item', 'Inventory::updateInventoryItem');
        $routes->post('delete_inventory_item', 'Inventory::softDeleteInventoryItem');

        $routes->get('get_item/(:num)', 'Inventory::getItem/$1');
    });


    #Customers
    $routes->group('customers', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'Customers::index');
        $routes->get('get_all_customers', 'Customers::getAllCustomer');
        $routes->post('create_customers', 'Customers::createCustomer');
        $routes->get('get_customers/(:num)', 'Customers::getSingleCustomer/$1');
        $routes->post('update_customers', 'Customers::updateCustomer');
    });


    #Purchase Order
    $routes->group('purchase_order', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'PurchaseOrder::index');
        $routes->get('view_po_order/(:num)', 'PurchaseOrder::viewPoOrder/$1');
        $routes->post('create_po_order', 'PurchaseOrder::createPOorder');
        $routes->get('get_all_po_order', 'PurchaseOrder::getAllPOorder');
        $routes->get('edit_po_order/(:num)', 'PurchaseOrder::editPoOrder/$1');
        $routes->get('get_po_order_item/(:num)', 'PurchaseOrder::getPOOrderItem/$1');
        $routes->post('create_po_order_item', 'PurchaseOrder::createPOorderItems');
        $routes->get('soft_delete_order_item/(:num)', 'PurchaseOrder::softDeleteOrderItem/$1');
        $routes->post('update_details_order_item', 'PurchaseOrder::updateOrderDetails');
        $routes->post('approve_po_order', 'PurchaseOrder::approvePOOrder');
        $routes->post('cancel_po_order', 'PurchaseOrder::cancelPOOrder');
        $routes->post('self_cancel_po_order', 'PurchaseOrder::selfCancelPOOrder');
    });


    #Manager
    $routes->group('manager', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('po_waiting_list', 'Manager::index');
    });

    #Installer Interface
    $routes->group('installer_interface', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'InstallerInterfaceController::index');
        $routes->post('get_current_installation', 'InstallerInterfaceController::getInstallationData');
        $routes->post('claim_item', 'InstallerInterfaceController::claimItem');
        $routes->post('installed_item', 'InstallerInterfaceController::installedItem');
        $routes->post('return_item', 'InstallerInterfaceController::returnItem');
        $routes->post('save_report', 'InstallerInterfaceController::saveInstallationReport');
    });


    #Installer Report
    $routes->group('installer_report', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'InstallerReportController::index');
        $routes->post('get_report', 'InstallerReportController::getReport');
    });

    #Team Creation
    $routes->group('team_creation', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'TeamCreationController::index');
        $routes->get('get_employees', 'TeamCreationController::getEmployees');
        $routes->get('get_all_team', 'TeamCreationController::getAllTeam');
        $routes->post('team_create', 'TeamCreationController::createTeam');
        $routes->post('update_team', 'TeamCreationController::updateTeam');
    });

    #Installation Calendar
    $routes->group('calendar', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('installation', 'InstallationController::index');
        $routes->post('get_current_data', 'InstallationController::fetchDailyWork');
        $routes->post('check_date_slot', 'InstallationController::checkDateSlots');
        $routes->post('get_current_team_data', 'InstallationController::getCurrentDayTeam');
        $routes->post('create_slot_booking', 'InstallationController::createSlotBooking');
        $routes->get('get_invoice_booking/(:num)', 'InstallationController::getInvoiceBooking/$1');
    });


    #User Role
    $routes->group('roles_permissions', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'UserRoleController::index');
        $routes->get('get_all_users', 'UserRoleController::getAllUserList');
        $routes->get('get_all_employee', 'UserRoleController::getAllEmployeeList');
        $routes->post('create_user', 'UserRoleController::createUser');
        $routes->post('deactivated_user', 'UserRoleController::deactivateAccount');
        $routes->post('change_password', 'UserRoleController::changePassword');
        $routes->post('create_user_role', 'UserRoleController::createUserRole');
        $routes->get('get_all_user_role', 'UserRoleController::getAllUserRole');
    });


    #Page Permission
    $routes->group('page_permissions', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'PagePermissionController::index');
        $routes->get('get_all_user_roles', 'PagePermissionController::getAllUserRoles');
        $routes->get('get_all_pages', 'PagePermissionController::getAllPages');
        $routes->post('edit_page_permission', 'PagePermissionController::editPagePermission');
        $routes->post('create_page_permission', 'PagePermissionController::createPagePermission');
        $routes->get('get_all_role_pages', 'PagePermissionController::getAllPagesInRole');
        $routes->get('get_page_permission/(:num)', 'PagePermissionController::getPagePermission/$1');
        $routes->post('remove_page_permission', 'PagePermissionController::removePagePermission');
    });


    #PO Waiting List Permission
    $routes->group('po_waiting_list', ['namespace' => 'App\Controllers'], function ($routes) {
        $routes->get('/', 'POWaitingController::index');
        $routes->get('get_all_user_roles', 'POWaitingController::getAllUserRoles');
        $routes->get('get_all_pages', 'POWaitingController::getAllPages');
        $routes->post('create_page_permission', 'POWaitingController::createPagePermission');
        $routes->get('get_all_role_pages', 'POWaitingController::getAllPagesInRole');
    });

    #Employee Route
    $routes->group('employee_info', function ($routes) {
        $routes->get('/', 'EmployeeController::index');
        $routes->get('get_all_employee', 'EmployeeController::getAllEmployee');
        $routes->get('(:num)', 'EmployeeController::getSingleEmployee/$1');
        $routes->post('create', 'EmployeeController::createEmployee');
        $routes->post('update/(:num)', 'EmployeeController::updateEmployee/$1');
        $routes->post('deactivate/(:num)', 'EmployeeController::deactivateEmployee/$1');
    });


    #Attendance
    $routes->group('attendance_info', function ($routes) {
        $routes->get('/', 'AttendanceController::index');
        $routes->post('get_attendance', 'AttendanceController::getAllAttendance');
        $routes->get('(:num)', 'AttendanceController::getSingleEmployee/$1');
        $routes->post('create', 'AttendanceController::createEmployee');
        $routes->post('update/(:num)', 'AttendanceController::updateEmployee/$1');
        $routes->post('deactivate/(:num)', 'AttendanceController::deactivateEmployee/$1');
    });

    #Brand
    $routes->group('brands', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'BrandController::index');
        $routes->get('get_all_items',   'BrandController::getAllItems');
        $routes->post('create',          'BrandController::createBrandItem');
        $routes->get('edit/(:num)',     'BrandController::edit/$1');
        $routes->post('update',  'BrandController::update');
        $routes->post('softDelete',  'BrandController::softDeleteBrand');
    });


    #Category
    $routes->group('category', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'CategoryController::index');
        $routes->get('get_all_items',   'CategoryController::getAllItems');
        $routes->post('create',          'CategoryController::createItem');
        $routes->get('edit/(:num)',     'CategoryController::edit/$1');
        $routes->post('update',  'CategoryController::update');
        $routes->post('softDelete',  'CategoryController::softDeleteBrand');
    });


    #Sub-Category
    $routes->group('sub_category', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'SubCategoryController::index');
        $routes->get('get_all_items',   'SubCategoryController::getAllItems');
        $routes->post('create',          'SubCategoryController::createItem');
        $routes->get('edit/(:num)',     'SubCategoryController::edit/$1');
        $routes->post('update',  'SubCategoryController::update');
        $routes->post('softDelete',  'SubCategoryController::softDeleteBrand');
    });

    #Company
    $routes->group('company', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'CompanyController::index');
        $routes->post('create_company', 'CompanyController::createCompany');
        $routes->get('get_all_items',   'CompanyController::getAllItems');
        $routes->get('edit_company/(:num)',     'CompanyController::editCompany/$1');
        $routes->post('update_company',     'CompanyController::updateCompany');
        $routes->post('soft_delete',  'CompanyController::softDeleteCompany');
    });

    #Vendor details
    $routes->group('vendor', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'VendorCompanyController::index');
        $routes->post('create_vendor_company', 'VendorCompanyController::createVendorCompany');
        $routes->get('get_all_items',   'VendorCompanyController::getAllItems');
        $routes->get('edit_company/(:num)',     'VendorCompanyController::editCompany/$1');
        $routes->post('update_vendor_company',     'VendorCompanyController::updateVendorCompany');
        $routes->post('soft_delete',  'VendorCompanyController::softDeleteCompany');
    });


    #Supplier details
    $routes->group('supplier', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'SupplierController::index');
        $routes->post('create_supplier_company', 'SupplierController::createSupplier');
        $routes->get('get_all_items',   'SupplierController::getAllItems');
        $routes->get('edit_supplier/(:num)',     'SupplierController::editCompany/$1');
        $routes->post('update_supplier_company',     'SupplierController::updateSupplier');
        $routes->post('soft_delete',  'SupplierController::softDeleteSupplier');
    });

    #Supplier details
    $routes->group('page_view_history', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'PageViewController::index');
        $routes->get('get_all_history',   'PageViewController::getAllHistory');
    });


    #Leave details
    $routes->group('leave_info', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'EmployeeLeaveController::index');
        $routes->get('get_all_history',   'EmployeeLeaveController::getAllHistory');
        $routes->post('approve_leave',   'EmployeeLeaveController::approveLeave');
        $routes->post('disapprove_leave',   'EmployeeLeaveController::disapproveLeave');
    });

    #Leave details
    $routes->group('get_user_info', ['namespace' => 'App\Controllers'], static function ($routes) {
        $routes->get('/',               'UserInfoController::index');
        $routes->get('get_user_details/(:num)',   'UserInfoController::getUserInfo/$1');
        $routes->get('get_employee_attendance/(:num)',   'UserInfoController::getUserAttendance/$1');
        $routes->post('apply_leave',  'UserInfoController::applyLeave');
        $routes->get('get_all_leave/(:num)',  'UserInfoController::getAllLeave/$1');
    });
});
