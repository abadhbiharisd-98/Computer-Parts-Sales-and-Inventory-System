<?php
  require_once('session.php');
  confirm_logged_in();
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <style type="text/css">
#overlay {
  position: fixed;
  display: none;
  width: 100%;
  height: 100%;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background-color: rgba(0,0,0,0.5);
  z-index: 2;
  cursor: pointer;
}
#text{
  position: absolute;
  top: 50%;
  left: 50%;
  font-size: 50px;
  color: white;
  transform: translate(-50%,-50%);
  -ms-transform: translate(-50%,-50%);
}
</style>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Computer Parts Sales & Inventory System">
  <meta name="author" content="">

  <title>Sales and Inventory System</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/900/900782.png">

  <!-- Custom fonts for this template-->
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../css/sb-admin-2.min.css" rel="stylesheet">
  <!-- Custom Modern Tech Theme -->
  <link href="../css/custom-theme.css" rel="stylesheet">

  <!-- Custom styles for this page -->
  <link href="../vendor/datatables/dataTables.bootstrap4.min.css" rel="stylesheet">
</head>

<body id="page-top">
          
  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Sidebar -->
    <ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

      <!-- Sidebar - Brand -->
      <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
        <div class="sidebar-brand-icon">
          <i class="fas fa-microchip text-info fa-2x"></i>
        </div>
        <div class="sidebar-brand-text mx-2">
          <span>TECH PARTS</span>
          <small class="d-block text-gray-400 font-weight-normal" style="font-size: 0.65rem; letter-spacing: 1px;">SALES &amp; INVENTORY</small>
        </div>
      </a>

      <!-- Divider -->
      <hr class="sidebar-divider my-2" style="border-top: 1px solid rgba(255,255,255,0.08);">

      <!-- Heading -->
      <div class="sidebar-heading">
        Core Operations
      </div>

      <!-- Nav Item - Dashboard -->
      <li class="nav-item nav-section-home">
        <a class="nav-link" href="index.php">
          <i class="fas fa-fw fa-tachometer-alt"></i>
          <span>Dashboard</span>
        </a>
      </li>

      <!-- Nav Item - POS -->
      <li class="nav-item nav-section-pos">
        <a class="nav-link" href="pos.php">
          <i class="fas fa-fw fa-cash-register"></i>
          <span>Point of Sale (POS)</span>
        </a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider my-2" style="border-top: 1px solid rgba(255,255,255,0.08);">

      <!-- Heading -->
      <div class="sidebar-heading">
        Inventory &amp; Store
      </div>

      <!-- Nav Item - Products -->
      <li class="nav-item nav-section-product">
        <a class="nav-link" href="product.php">
          <i class="fas fa-fw fa-microchip"></i>
          <span>Parts &amp; Products</span>
        </a>
      </li>
      
      <!-- Nav Item - Inventory -->
      <li class="nav-item nav-section-inventory">
        <a class="nav-link" href="inventory.php">
          <i class="fas fa-fw fa-boxes"></i>
          <span>Stock Inventory</span>
        </a>
      </li>
      
      <!-- Nav Item - Transactions -->
      <li class="nav-item nav-section-transaction">
        <a class="nav-link" href="transaction.php">
          <i class="fas fa-fw fa-file-invoice-dollar"></i>
          <span>Sales Transactions</span>
        </a>
      </li>
      
      <!-- Nav Item - Suppliers -->
      <li class="nav-item nav-section-supplier">
        <a class="nav-link" href="supplier.php">
          <i class="fas fa-fw fa-truck-loading"></i>
          <span>Suppliers &amp; Vendors</span>
        </a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider my-2" style="border-top: 1px solid rgba(255,255,255,0.08);">

      <!-- Heading -->
      <div class="sidebar-heading">
        People &amp; Security
      </div>

      <!-- Nav Item - Customers -->
      <li class="nav-item nav-section-customer">
        <a class="nav-link" href="customer.php">
          <i class="fas fa-fw fa-user-friends"></i>
          <span>Customers</span>
        </a>
      </li>

      <!-- Nav Item - Employees -->
      <li class="nav-item nav-section-employee">
        <a class="nav-link" href="employee.php">
          <i class="fas fa-fw fa-id-badge"></i>
          <span>Employees / Staff</span>
        </a>
      </li>
      
      <!-- Nav Item - Accounts -->
      <li class="nav-item nav-section-accounts">
        <a class="nav-link" href="user.php">
          <i class="fas fa-fw fa-user-shield"></i>
          <span>Admin Accounts</span>
        </a>
      </li>

      <!-- Divider -->
      <hr class="sidebar-divider d-none d-md-block my-3" style="border-top: 1px solid rgba(255,255,255,0.08);">

      <!-- Sidebar Toggler (Sidebar) -->
      <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
      </div>

    </ul>
    <!-- End of Sidebar -->
    <?php include_once __DIR__ . '/topbar.php'; ?>
