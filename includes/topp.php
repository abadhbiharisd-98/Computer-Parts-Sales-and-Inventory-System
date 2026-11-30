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
  <meta name="description" content="Computer Parts Sales &amp; Inventory System">
  <meta name="author" content="">

  <title>Sales and Inventory System - POS</title>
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

  <link rel="stylesheet" href="cart.css" />
</head>

<body id="page-top">
          
  <!-- Page Wrapper -->
  <div id="wrapper">

    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <a class="sidebar-brand d-flex align-items-center justify-content-center text-dark" style="text-decoration: none;" href="index.php">
            <div class="sidebar-brand-icon mr-2">
              <i class="fas fa-microchip text-primary fa-2x"></i>
            </div>
            <div class="sidebar-brand-text">
              <span class="font-weight-bold" style="font-size: 1.1rem; letter-spacing: 0.5px;">TECH PARTS POS</span>
              <small class="d-block text-muted font-weight-normal" style="font-size: 0.7rem;">TERMINAL CHECKOUT</small>
            </div>
          </a>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto align-items-center">

            <li class="nav-item mr-3">
              <a class="btn btn-sm btn-outline-primary font-weight-bold px-3 py-1" style="border-radius: 50px;" href="index.php">
                <i class="fas fa-tachometer-alt mr-1"></i> Dashboard
              </a>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="text-right mr-2 d-none d-lg-block">
                  <span class="font-weight-bold text-gray-800 d-block" style="font-size: 0.85rem; line-height: 1.1;"><?php echo htmlspecialchars(($_SESSION['FIRST_NAME'] ?? 'Admin') . ' ' . ($_SESSION['LAST_NAME'] ?? 'User')); ?></span>
                  <small class="badge badge-info px-1 py-0" style="font-size: 0.65rem;">CASHIER / ADMIN</small>
                </div>
                <img class="img-profile rounded-circle"
                     src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     alt="Avatar">
              </a>

              <?php 
                $a = (int)($_SESSION['MEMBER_ID'] ?? 1);
                $bbb = $_SESSION['TYPE'] ?? 'Admin';
                if ($db) {
                    $query = "SELECT u.ID, e.FIRST_NAME, e.LAST_NAME, u.USERNAME, t.TYPE
                              FROM users u
                              LEFT JOIN employee e ON e.EMPLOYEE_ID=u.EMPLOYEE_ID
                              LEFT JOIN type t ON t.TYPE_ID=u.TYPE_ID
                              WHERE u.ID = {$a}";
                    $result = @mysqli_query($db, $query);
                    if ($result && $result instanceof mysqli_result && $row = mysqli_fetch_assoc($result)) {
                        $a = $row['ID'];
                        $bbb = $row['TYPE'] ?? $bbb;
                    }
                }
              ?>

              <!-- Dropdown - User Information -->
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in border-0" aria-labelledby="userDropdown" style="border-radius: 12px; box-shadow: 0 10px 30px rgba(0,0,0,0.12) !important;">
                <div class="dropdown-header text-uppercase font-weight-bold text-muted small">Account Panel</div>
                <button class="dropdown-item py-2" onclick="on()">
                  <i class="fas fa-user-circle fa-sm fa-fw mr-2 text-primary"></i>
                  My Profile
                </button>
                <a class="dropdown-item py-2" href="settings.php?action=edit&id=<?php echo $a; ?>">
                  <i class="fas fa-sliders-h fa-sm fa-fw mr-2 text-warning"></i>
                  Store Settings
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item py-2 text-danger font-weight-bold" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-danger"></i>
                  Logout Session
                </a>
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->
          
        <!-- Begin Page Content -->
        <div class="container-fluid">
