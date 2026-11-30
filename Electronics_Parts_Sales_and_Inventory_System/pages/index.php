<?php
include'../includes/connection.php';
include'../includes/sidebar.php';
?>
<?php 
// Check if tables exist
$check_tables = @mysqli_query($db, "SHOW TABLES LIKE 'users'");
if (!$check_tables || mysqli_num_rows($check_tables) === 0) {
    echo "<div class='container-fluid mt-4'><div class='alert alert-warning shadow'>";
    echo "<h4 class='alert-heading'><i class='fas fa-exclamation-triangle'></i> Database Setup Required</h4>";
    echo "<p>Database tables have not been imported yet. Please run the 1-Click Database Setup installer to load default tables and admin credentials.</p>";
    echo "<hr><a href='../db_setup.php' class='btn btn-primary font-weight-bold'><i class='fas fa-database'></i> Run 1-Click Database Setup</a>";
    echo "</div></div>";
    include '../includes/footer.php';
    exit;
}

$user_id = isset($_SESSION['MEMBER_ID']) ? (int)$_SESSION['MEMBER_ID'] : 0;
$query = 'SELECT u.ID, t.TYPE
          FROM users u
          LEFT JOIN type t ON t.TYPE_ID=u.TYPE_ID WHERE u.ID = ' . $user_id;
$result = @mysqli_query($db, $query);

if ($result && $result instanceof mysqli_result) {
    while ($row = mysqli_fetch_assoc($result)) {
        $Aa = $row['TYPE'] ?? '';
        if ($Aa === 'User') {
?>
            <script type="text/javascript">
                alert("Restricted Page! You will be redirected to POS");
                window.location.href = "pos.php";
            </script>
<?php
            exit;
        }
    }
}
?>
          <!-- Dashboard Header Banner -->
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <div>
              <h1 class="h3 mb-0 text-gray-800 font-weight-bold">
                <i class="fas fa-microchip text-primary mr-2"></i> Computer Parts &amp; Hardware Inventory
              </h1>
              <p class="text-muted small mb-0 mt-1">
                Real-time stock monitoring, vendor logs, sales overview, and terminal operations.
              </p>
            </div>
            <div class="mt-2 mt-sm-0">
              <a href="pos.php" class="pos-pill d-inline-block shadow-sm">
                <i class="fas fa-cash-register mr-1"></i> Open POS Terminal
              </a>
            </div>
          </div>

          <div class="row show-grid">
            <!-- Customer & Supplier ROW -->
            <div class="col-md-3">
              <!-- Customer record -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box card-stat-customers h-100 py-3 px-3">
                  <div class="card-body p-0">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1" style="letter-spacing: 0.5px;">Active Customers</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                          <?php 
                          $query = "SELECT COUNT(*) FROM customer";
                          $result = @mysqli_query($db, $query);
                          $count = 0;
                          if ($result && $result instanceof mysqli_result) {
                              if ($row = mysqli_fetch_array($result)) {
                                  $count = $row[0];
                              }
                          }
                          echo $count;
                          ?>
                        </div>
                        <small class="text-muted font-weight-bold">Registered Buyer(s)</small>
                      </div>
                      <div class="col-auto">
                        <div class="stat-icon">
                          <i class="fas fa-user-friends fa-lg"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Supplier record -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box card-stat-supplier h-100 py-3 px-3">
                  <div class="card-body p-0">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1" style="letter-spacing: 0.5px;">Hardware Vendors</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                          <?php 
                          $query = "SELECT COUNT(*) FROM supplier";
                          $result = @mysqli_query($db, $query);
                          $count = 0;
                          if ($result && $result instanceof mysqli_result) {
                              if ($row = mysqli_fetch_array($result)) {
                                  $count = $row[0];
                              }
                          }
                          echo $count;
                          ?>
                        </div>
                        <small class="text-muted font-weight-bold">Active Supplier(s)</small>
                      </div>
                      <div class="col-auto">
                        <div class="stat-icon">
                          <i class="fas fa-truck-loading fa-lg"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Employee & Accounts ROW -->
            <div class="col-md-3">
              <!-- Employee record -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box card-stat-employees h-100 py-3 px-3">
                  <div class="card-body p-0">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-purple text-uppercase mb-1" style="color: #a855f7; letter-spacing: 0.5px;">Store Staff</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                          <?php 
                          $query = "SELECT COUNT(*) FROM employee";
                          $result = @mysqli_query($db, $query);
                          $count = 0;
                          if ($result && $result instanceof mysqli_result) {
                              if ($row = mysqli_fetch_array($result)) {
                                  $count = $row[0];
                              }
                          }
                          echo $count;
                          ?>
                        </div>
                        <small class="text-muted font-weight-bold">Assigned Employee(s)</small>
                      </div>
                      <div class="col-auto">
                        <div class="stat-icon">
                          <i class="fas fa-id-badge fa-lg"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- User record -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box card-stat-users h-100 py-3 px-3">
                  <div class="card-body p-0">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1" style="letter-spacing: 0.5px;">System Logins</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                          <?php 
                          $query = "SELECT COUNT(*) FROM users";
                          $result = @mysqli_query($db, $query);
                          $count = 0;
                          if ($result && $result instanceof mysqli_result) {
                              if ($row = mysqli_fetch_array($result)) {
                                  $count = $row[0];
                              }
                          }
                          echo $count;
                          ?>
                        </div>
                        <small class="text-muted font-weight-bold">User Account(s)</small>
                      </div>
                      <div class="col-auto">
                        <div class="stat-icon">
                          <i class="fas fa-user-shield fa-lg"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- PRODUCTS ROW -->
            <div class="col-md-3">
              <!-- Product record -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box card-stat-product h-100 py-3 px-3">
                  <div class="card-body p-0">
                    <div class="row no-gutters align-items-center">
                      <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1" style="letter-spacing: 0.5px;">Parts Inventory</div>
                        <div class="h4 mb-0 font-weight-bold text-gray-800">
                          <?php 
                          $query = "SELECT COUNT(*) FROM product";
                          $result = @mysqli_query($db, $query);
                          $count = 0;
                          if ($result && $result instanceof mysqli_result) {
                              if ($row = mysqli_fetch_array($result)) {
                                  $count = $row[0];
                              }
                          }
                          echo $count;
                          ?>
                        </div>
                        <small class="text-muted font-weight-bold">Total Hardware Item(s)</small>
                      </div>
                      <div class="col-auto">
                        <div class="stat-icon">
                          <i class="fas fa-microchip fa-lg"></i>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <!-- Quick POS Shortcut Box -->
              <div class="col-md-12 mb-4">
                <div class="card card-stat-box h-100 py-3 px-3" style="background: linear-gradient(135deg, #1e1b4b 0%, #0f172a 100%); color: white; border-left: 5px solid #38bdf8;">
                  <div class="card-body p-0">
                    <div class="d-flex align-items-center justify-content-between">
                      <div>
                        <div class="text-xs font-weight-bold text-uppercase text-info mb-1">Quick Terminal</div>
                        <div class="font-weight-bold text-white mb-2" style="font-size: 0.95rem;">New Sale Billing</div>
                        <a href="pos.php" class="btn btn-sm btn-info font-weight-bold px-3 py-1" style="border-radius: 50px;">
                          <i class="fas fa-barcode mr-1"></i> Start POS
                        </a>
                      </div>
                      <i class="fas fa-cash-register fa-2x text-info" style="opacity: 0.8;"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            
            <!-- RECENT PRODUCTS CATALOG -->
            <div class="col-lg-3 mb-4">
              <div class="card card-stat-box card-recent-panel h-100">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center justify-content-between">
                  <h6 class="m-0 font-weight-bold text-dark">
                    <i class="fas fa-boxes text-primary mr-1"></i> Recent Parts
                  </h6>
                  <span class="badge badge-primary px-2 py-1" style="border-radius: 50px; font-size: 0.7rem;">LATEST</span>
                </div>
                <div class="card-body pt-0">
                  <div class="list-group list-group-flush mb-3">
                    <?php 
                      $query = "SELECT NAME, PRODUCT_CODE FROM product ORDER BY PRODUCT_ID DESC LIMIT 6";
                      $result = @mysqli_query($db, $query);
                      $has_items = false;
                      if ($result && $result instanceof mysqli_result) {
                          while ($row = mysqli_fetch_array($result)) {
                              $has_items = true;
                              echo "<div class='recent-product-item p-2 d-flex align-items-center justify-content-between'>";
                              echo "  <div class='text-truncate' style='max-width: 170px;' title='" . htmlspecialchars($row[0]) . "'>";
                              echo "    <i class='fas fa-microchip text-primary mr-1 small'></i> <span class='small font-weight-bold text-gray-800'>" . htmlspecialchars($row[0]) . "</span>";
                              echo "  </div>";
                              echo "  <span class='badge badge-light text-muted border small font-weight-normal'>" . htmlspecialchars($row[1] ?? 'CODE') . "</span>";
                              echo "</div>";
                          }
                      }
                      if (!$has_items) {
                          echo "<p class='text-muted small text-center my-3'>No products added yet.</p>";
                      }
                    ?>
                  </div>
                  <a href="product.php" class="btn btn-primary btn-block font-weight-bold shadow-sm" style="border-radius: 8px;">
                    <i class="fas fa-list mr-1"></i> View Full Catalog
                  </a>
                </div>
              </div>
            </div>
          </div>

<?php
include'../includes/footer.php';
?>
