    <!-- Content Wrapper -->
    <div id="content-wrapper" class="d-flex flex-column">

      <!-- Main Content -->
      <div id="content">

        <!-- Topbar -->
        <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

          <!-- Sidebar Toggle (Topbar) -->
          <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
            <i class="fa fa-bars"></i>
          </button>

          <!-- Store Status Badge -->
          <div class="d-none d-sm-inline-block form-inline mr-auto ml-md-3 my-2 my-md-0 mw-100">
            <span class="badge badge-success px-3 py-2 font-weight-bold" style="font-size: 0.75rem; letter-spacing: 0.5px; border-radius: 50px;">
              <i class="fas fa-circle text-white mr-1" style="font-size: 0.55rem;"></i> STORE ONLINE &bull; READY
            </span>
          </div>

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto align-items-center">

            <!-- POS Action Button -->
            <li class="nav-item mr-3">
              <a class="pos-pill" href="pos.php">
                <i class="fas fa-cash-register mr-1"></i> POS TERMINAL
              </a>
            </li>

            <div class="topbar-divider d-none d-sm-block"></div>

            <?php
              $top_fname = htmlspecialchars($_SESSION['FIRST_NAME'] ?? 'Admin');
              $top_lname = htmlspecialchars($_SESSION['LAST_NAME'] ?? 'User');
              $top_gender = $_SESSION['GENDER'] ?? 'Male';
              $top_mid = (int)($_SESSION['MEMBER_ID'] ?? 1);
            ?>

            <!-- Nav Item - User Information -->
            <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <div class="text-right mr-2 d-none d-lg-block">
                  <span class="font-weight-bold text-gray-800 d-block" style="font-size: 0.85rem; line-height: 1.1;"><?php echo $top_fname . ' ' . $top_lname; ?></span>
                  <small class="badge badge-info px-1 py-0" style="font-size: 0.65rem;">ADMINISTRATOR</small>
                </div>
                <img class="img-profile rounded-circle"
                     src="https://cdn-icons-png.flaticon.com/512/3135/3135715.png"
                     alt="<?php echo $top_fname; ?>">
              </a>

              <?php 
                $a = $top_mid;
                if ($db) {
                    $query = "SELECT u.ID, e.FIRST_NAME, e.LAST_NAME, u.USERNAME
                              FROM users u
                              LEFT JOIN employee e ON e.EMPLOYEE_ID=u.EMPLOYEE_ID
                              WHERE u.ID = {$top_mid}";
                    $result = @mysqli_query($db, $query);
                    if ($result && $result instanceof mysqli_result && $row = mysqli_fetch_assoc($result)) {
                        $a = $row['ID'];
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
