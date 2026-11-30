<?php require('session.php');?>
<?php if(logged_in()){ ?>
          <script type="text/javascript">
            window.location = "index.php";
          </script>
    <?php
    } ?>
<!DOCTYPE html>
<html lang="en">

<head>

  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="description" content="Computer Parts Sales &amp; Inventory System">
  <meta name="author" content="">

  <title>Login - Computer Parts Sales &amp; Inventory</title>
  <link rel="icon" href="https://cdn-icons-png.flaticon.com/512/900/900782.png">

  <!-- Custom fonts for this template-->
  <link href="../vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">

  <!-- Custom styles for this template-->
  <link href="../css/sb-admin-2.min.css" rel="stylesheet">
  <!-- Custom Modern Tech Theme -->
  <link href="../css/custom-theme.css" rel="stylesheet">

  <style>
    body.login-body {
      background: linear-gradient(135deg, #090d16 0%, #0f172a 50%, #1e1b4b 100%) !important;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px 0;
    }
  </style>

</head>

<body class="login-body">

  <div class="container">

    <!-- Outer Row -->
    <div class="row justify-content-center">

      <div class="col-xl-10 col-lg-12 col-md-11">

        <div class="card o-hidden border-0 shadow-lg login-card-hardware">
          <div class="card-body p-0">
            <!-- Nested Row within Card Body -->
            <div class="row no-gutters">
              <!-- Left Column: Hardware Showcase Image -->
              <div class="col-lg-6 d-none d-lg-block hardware-login-banner position-relative">
                <div class="d-flex flex-column justify-content-between h-100 p-4 text-white" style="position: relative; z-index: 2; min-height: 480px;">
                  <div>
                    <span class="badge badge-info px-3 py-1 font-weight-bold" style="border-radius: 50px; letter-spacing: 0.8px;">
                      <i class="fas fa-microchip mr-1"></i> HARDWARE SYSTEM
                    </span>
                  </div>
                  <div class="p-3" style="background: rgba(15, 23, 42, 0.7); backdrop-filter: blur(8px); border-radius: 12px; border: 1px solid rgba(255,255,255,0.1);">
                    <h4 class="font-weight-bold text-white mb-2">High-Performance Parts Portal</h4>
                    <p class="small text-white-50 mb-0">Track PC hardware, motherboards, processors, graphics cards, RAM, and generate instant POS sales invoices.</p>
                  </div>
                </div>
              </div>

              <!-- Right Column: Login Form -->
              <div class="col-lg-6 bg-white">
                <div class="p-5">
                  <div class="text-center mb-4">
                    <div class="mb-2">
                      <span class="d-inline-flex align-items-center justify-content-center" style="width: 56px; height: 56px; background: rgba(14, 165, 233, 0.12); border-radius: 16px;">
                        <i class="fas fa-microchip text-primary fa-2x"></i>
                      </span>
                    </div>
                    <h1 class="h4 font-weight-bold text-gray-900 mb-1">TECH PARTS STORE</h1>
                    <p class="text-muted small mb-0">Sign in to access your sales &amp; inventory workspace</p>
                  </div>

                  <form class="user" role="form" action="processlogin.php" method="post">
                    <div class="form-group mb-3">
                      <label class="small font-weight-bold text-gray-700 ml-1">Username</label>
                      <input class="form-control form-control-user" placeholder="Enter username (e.g. admin)" name="user" type="text" autofocus required>
                    </div>
                    <div class="form-group mb-3">
                      <label class="small font-weight-bold text-gray-700 ml-1">Password</label>
                      <input class="form-control form-control-user" placeholder="Enter password" name="password" type="password" required>
                    </div>
                    <div class="form-group mb-4">
                      <div class="custom-control custom-checkbox small">
                        <input type="checkbox" class="custom-control-input" id="customCheck" checked>
                        <label class="custom-control-label font-weight-bold text-gray-600" for="customCheck">Remember this session</label>
                      </div>
                    </div>
                    <button class="btn btn-primary btn-user btn-block font-weight-bold shadow" style="font-size: 0.95rem; letter-spacing: 0.5px; padding: 12px;" type="submit" name="btnlogin">
                      <i class="fas fa-sign-in-alt mr-1"></i> Sign In to Portal
                    </button>
                    <hr class="my-4">
                    
                    <!-- Quick Setup & Credential Info -->
                    <div class="p-2 text-center" style="background: #f8fafc; border-radius: 8px; border: 1px dashed #cbd5e1;">
                      <small class="text-muted d-block font-weight-bold mb-1">
                        <i class="fas fa-key text-warning mr-1"></i> Default Access:
                      </small>
                      <span class="badge badge-light border text-dark mr-1">Admin: <strong>admin</strong> / <strong>admin</strong></span>
                      <span class="badge badge-light border text-dark">Staff: <strong>test</strong> / <strong>test</strong></span>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>

    </div>

  </div>

  <!-- Bootstrap core JavaScript-->
  <script src="../vendor/jquery/jquery.min.js"></script>
  <script src="../vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <!-- Core plugin JavaScript-->
  <script src="../vendor/jquery-easing/jquery.easing.min.js"></script>

  <!-- Custom scripts for all pages-->
  <script src="../js/sb-admin-2.min.js"></script>

</body>

</html>
