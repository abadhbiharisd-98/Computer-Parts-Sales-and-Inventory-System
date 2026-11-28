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

          <!-- Topbar Navbar -->
          <ul class="navbar-nav ml-auto">

            <li class="nav-item dropdown no-arrow">
              <a class="nav-link" href="pos.php" role="button">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small">POS</span>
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
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="mr-2 d-none d-lg-inline text-gray-600 small"><?php echo $top_fname . ' ' . $top_lname; ?></span>
                <img class="img-profile rounded-circle"
                <?php
                  if ($top_gender === 'Male') {
                    echo 'src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcTS0rikanm-OEchWDtCAWQ_s1hQq1nOlQUeJr242AdtgqcdEgm0Dg"';
                  } else {
                    echo 'src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSNngF0RFPjyGl4ybo78-XYxxeap88Nvsyj1_txm6L4eheH8ZBu"';
                  }
                ?>>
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
              <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                <button class="dropdown-item" onclick="on()">
                  <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                  Profile
                </button>
                <a class="dropdown-item" href="settings.php?action=edit&id=<?php echo $a; ?>">
                  <i class="fas fa-cogs fa-sm fa-fw mr-2 text-gray-400"></i>
                  Settings
                </a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                  <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                  Logout
                </a>
              </div>
            </li>

          </ul>

        </nav>
        <!-- End of Topbar -->
          
        <!-- Begin Page Content -->
        <div class="container-fluid">
