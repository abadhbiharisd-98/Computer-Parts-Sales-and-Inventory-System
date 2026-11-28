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
          <div class="row show-grid">
            <!-- Customer ROW -->
            <div class="col-md-3">
            <!-- Customer record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Customers</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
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
                        ?> Record(s)
                      </div>
                    </div>
                      <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                      </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Supplier record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Supplier</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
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
                        ?> Record(s)
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
            <!-- Employee ROW -->
          <div class="col-md-3">
            <!-- Employee record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Employees</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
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
                        ?> Record(s)
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <!-- User record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">
                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Registered Account</div>
                      <div class="h6 mb-0 font-weight-bold text-gray-800">
                        <?php 
                        $query = "SELECT COUNT(*) FROM users WHERE TYPE_ID=2";
                        $result = @mysqli_query($db, $query);
                        $count = 0;
                        if ($result && $result instanceof mysqli_result) {
                            if ($row = mysqli_fetch_array($result)) {
                                $count = $row[0];
                            }
                        }
                        echo $count;
                        ?> Record(s)
                      </div>
                    </div>
                    <div class="col-auto">
                      <i class="fas fa-user fa-2x text-gray-300"></i>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div>
          <!-- PRODUCTS ROW -->
          <div class="col-md-3">
            <!-- Product record -->
            <div class="col-md-12 mb-3">
              <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body">
                  <div class="row no-gutters align-items-center">

                    <div class="col mr-0">
                      <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Product</div>
                      <div class="row no-gutters align-items-center">
                        <div class="col-auto">
                          <div class="h6 mb-0 mr-3 font-weight-bold text-gray-800">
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
                          ?> Record(s)
                          </div>
                        </div>
                      </div>
                    </div>

                    <div class="col-auto">
                      <i class="fas fa-clipboard-list fa-2x text-gray-300"></i>
                    </div>

                  </div>
                </div>
              </div>
            </div>

            </div>
            
          <!-- RECENT PRODUCTS -->
                <div class="col-lg-3">
                    <div class="card shadow h-100">
                      <div class="card-body">
                        <div class="row no-gutters align-items-center">

                          <div class="col-auto">
                            <i class="fa fa-th-list fa-fw"></i> 
                          </div>

                        <div class="panel-heading"> Recent Products
                        </div>
                        <div class="row no-gutters align-items-center mt-1">
                        <div class="col-auto">
                          <div class="h6 mb-0 mr-0 text-gray-800">
                        <!-- /.panel-heading -->
                        
                        <div class="panel-body">
                            <div class="list-group">
                              <?php 
                                $query = "SELECT NAME, PRODUCT_CODE FROM product ORDER BY PRODUCT_ID DESC LIMIT 10";
                                $result = @mysqli_query($db, $query);
                                if ($result && $result instanceof mysqli_result) {
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo "<a href='#' class='list-group-item text-gray-800'>
                                              <i class='fa fa-tasks fa-fw'></i> " . htmlspecialchars($row[0]) . "
                                              </a>";
                                    }
                                }
                              ?>
                            </div>
                            <!-- /.list-group -->
                            <a href="product.php" class="btn btn-default btn-block">View All Products</a>
                        </div>
                        <!-- /.panel-body -->
                    </div></div></div></div></div></div>
          </div>

<?php
include'../includes/footer.php';
?>
