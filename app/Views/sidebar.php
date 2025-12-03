<aside class="sidebar">
  <button type="button" class="sidebar-close-btn">
    <iconify-icon icon="radix-icons:cross-2"></iconify-icon>
  </button>
  <div>
    <a href="/dashboard" class="sidebar-logo">
      <img src="<?= base_url("/assets/images/logo.png") ?>" alt="site logo" class="light-logo">
      <img src="<?= base_url("assets/images/logo-light.png") ?>" alt="site logo" class="dark-logo">
      <img src="<?= base_url("assets/images/logo-icon.png") ?>" alt="site logo" class="logo-icon">
    </a>
  </div>

  <div class="sidebar-menu-area">
    <ul class="sidebar-menu" id="sidebar-menu">

      <!-- Dashboard -->
      <li>
        <a href="/dashboard">
          <iconify-icon icon="hugeicons:home-01" class="menu-icon"></iconify-icon>
          <span>Dashboard</span>
        </a>
      </li>


      <?php if (hasGroupAccess('invoice')): ?>

        <li class="sidebar-menu-group-title">Invoices</li>

        <!-- Invoices -->

        <li>
          <a href="/invoice">
            <iconify-icon icon="hugeicons:google-doc" class="menu-icon"></iconify-icon>
            <span>Invoice List</span>
          </a>
        </li>

        <!-- Customers -->
        <li>
          <a href="/customers">
            <iconify-icon icon="flowbite:users-group-outline" class="menu-icon"></iconify-icon>
            <span>Customer List</span>
          </a>
        </li>

        <li>
          <a href="/installer_interface">
            <iconify-icon icon="hugeicons:book-edit" class="menu-icon"></iconify-icon>
            <span>Installer Interface</span>
          </a>
        </li>

        <li>
          <a href="/installer_report">
            <iconify-icon icon="hugeicons:school-report-card" class="menu-icon"></iconify-icon>
            <span>Inst. Report</span>
          </a>
        </li>

        <li>
          <a href="/calendar/installation">
            <iconify-icon icon="hugeicons:calendar-01" class="menu-icon"></iconify-icon>
            <span>Inst. Calendar</span>
          </a>
        </li>
      <?php endif; ?>



      <?php if (hasGroupAccess('delivery_list')): ?>

        <li class="sidebar-menu-group-title">Delivery</li>
        <li>
          <a href="/packing_list">
            <iconify-icon icon="hugeicons:package-delivered" class="menu-icon"></iconify-icon>
            <span>Packing List</span>
          </a>
        </li>
        <li>
          <a href="/delivery_list">
            <iconify-icon icon="hugeicons:package-sent" class="menu-icon"></iconify-icon>
            <span>Delivery List</span>
          </a>
        </li>
      <?php endif; ?>


      <?php if (hasGroupAccess('purchase_order')): ?>
        <li class="sidebar-menu-group-title">Purchase Order</li>
        <li>
          <a href="/purchase_order">
            <iconify-icon icon="hugeicons:task-done-01" class="menu-icon"></iconify-icon>
            <span>Purchase Order List</span>
          </a>
        </li>
      <?php endif; ?>


      <?php if (hasGroupAccess('manager')): ?>

        <!-- Admin -->
        <li class="sidebar-menu-group-title">Admin</li>
        <li>
          <a href="/po_waiting_list">
            <iconify-icon icon="hugeicons:transaction-history" class="menu-icon"></iconify-icon>
            <span>PO Waiting List</span>
          </a>
        </li>
      <?php endif; ?>



      <!-- Accounts -->
      <?php if (hasAccess('get_all_credit_list_items')): ?>
        <li class="sidebar-menu-group-title">Accounts</li>
        <li>
          <a href="/get_all_credit_list_items">
            <iconify-icon icon="hugeicons:note-01" class="menu-icon"></iconify-icon>
            <span>Credit Note List</span>
          </a>
        </li>
      <?php endif; ?>

      <?php if (hasAccess('payment_note')): ?>
        <li>
          <a href="/payment_note">
            <iconify-icon icon="hugeicons:invoice-02" class="menu-icon"></iconify-icon>
            <span>Payment Note List</span>
          </a>
        </li>
      <?php endif; ?>

      <?php if (hasGroupAccess('payment_note')): ?>
        <li class="sidebar-menu-group-title">Inventory</li>
        <li>
          <a href="/inventory">
            <iconify-icon icon="hugeicons:package-moving" class="menu-icon"></iconify-icon>
            <span>Inventory</span>
          </a>
        </li>

        <li>
          <a href="/brands">
            <iconify-icon icon="hugeicons:windows-new" class="menu-icon"></iconify-icon>
            <span>Brand Details</span>
          </a>
        </li>

        <li>
          <a href="/category">
            <iconify-icon icon="hugeicons:dashboard-circle-add" class="menu-icon"></iconify-icon>
            <span>Category Details</span>
          </a>
        </li>

        <li>
          <a href="/sub_category">
            <iconify-icon icon="hugeicons:dice" class="menu-icon"></iconify-icon>
            <span>Sub Category Details</span>
          </a>
        </li>

        <li>
          <a href="/company">
            <iconify-icon icon="hugeicons:building-05" class="menu-icon"></iconify-icon>
            <span>Company Details</span>
          </a>
        </li>

        <li>
          <a href="/vendor">
            <iconify-icon icon="hugeicons:building-04" class="menu-icon"></iconify-icon>
            <span>Vendor Details</span>
          </a>
        </li>

        <li>
          <a href="/supplier">
            <iconify-icon icon="hugeicons:building-02" class="menu-icon"></iconify-icon>
            <span>Supplier Details</span>
          </a>
        </li>

        <li>
          <a href="/team_creation">
            <iconify-icon icon="hugeicons:add-team" class="menu-icon"></iconify-icon>
            <span>Team Creation</span>
          </a>
        </li>
      <?php endif; ?>


      <?php if (hasGroupAccess('super_admin')): ?>
        <li class="sidebar-menu-group-title">Permissions</li>
        <li>
          <a href="/roles_permissions">
            <iconify-icon icon="hugeicons:user-unlock-01" class="menu-icon"></iconify-icon>
            <span>User Role & Permission</span>
          </a>
        </li>

        <li>
          <a href="/page_permissions">
            <iconify-icon icon="hugeicons:file-locked" class="menu-icon"></iconify-icon>
            <span>Page Permission</span>
          </a>
        </li>

        <li>
          <a href="/page_view_history">
            <iconify-icon icon="hugeicons:binoculars" class="menu-icon"></iconify-icon>
            <span>Page History</span>
          </a>
        </li>
      <?php endif; ?>


      <?php if (hasGroupAccess('employee_info')): ?>

        <li class="sidebar-menu-group-title">Employee Details</li>
        <li>
          <a href="/employee_info">
            <iconify-icon icon="hugeicons:passport" class="menu-icon"></iconify-icon>
            <span>Employee Info</span>
          </a>
        </li>
        <li>
          <a href="/leave_info">
            <iconify-icon icon="hugeicons:user-search-01" class="menu-icon"></iconify-icon>
            <span>Leave Info</span>
          </a>
        </li>
        <li>
          <a href="/attendance_info">
            <iconify-icon icon="hugeicons:calendar-01" class="menu-icon"></iconify-icon>
            <span>Attendance Info</span>
          </a>
        </li>

      <?php endif; ?>
    </ul>
  </div>
</aside>