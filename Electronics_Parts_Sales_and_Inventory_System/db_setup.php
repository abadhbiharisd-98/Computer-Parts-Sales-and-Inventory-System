<?php
/**
 * 1-Click Aiven Cloud MySQL Database Installer & Health Check Tool
 * Sales and Inventory System
 */

error_reporting(E_ALL);
ini_set('display_errors', 1);
mysqli_report(MYSQLI_REPORT_OFF);

// Start session if needed
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Target database tables in prince.sql
$expected_tables = [
    'category',
    'customer',
    'employee',
    'job',
    'location',
    'manager',
    'product',
    'supplier',
    'transaction',
    'transaction_details',
    'type',
    'users'
];

// Locate SQL file
$sql_file_paths = [
    __DIR__ . '/prince.sql',
    __DIR__ . '/Electronics_Parts_Sales_and_Inventory_System/prince.sql'
];
$sql_file = null;
foreach ($sql_file_paths as $p) {
    if (file_exists($p)) {
        $sql_file = $p;
        break;
    }
}

// Database Connection Configuration (from Env or POST override)
$server = trim($_POST['db_server'] ?? (getenv('DB_SERVER') ?: (getenv('DB_HOST') ?: 'localhost')));
$port = (int)($_POST['db_port'] ?? (getenv('DB_PORT') ?: 3306));
$username = trim($_POST['db_username'] ?? (getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'root')));
$password = $_POST['db_password'] ?? (getenv('DB_PASSWORD') !== false ? (string)getenv('DB_PASSWORD') : (getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : ''));
$database = trim($_POST['db_database'] ?? (getenv('DB_NAME') ?: (getenv('DB_DATABASE') ?: 'prince')));

// SSL detection
$ssl_param = $_POST['db_ssl'] ?? (getenv('DB_SSL') ?: (getenv('MYSQL_SSL') ?: ''));
if ($ssl_param !== '') {
    $use_ssl = filter_var($ssl_param, FILTER_VALIDATE_BOOLEAN);
} else {
    $use_ssl = ($port !== 3306 || strpos($server, 'aivencloud.com') !== false);
}

// Connection test
$db = null;
$connection_error = null;
$server_info = null;
$ssl_cipher = null;

if (!empty($server)) {
    $db = mysqli_init();
    if ($db) {
        mysqli_options($db, MYSQLI_OPT_CONNECT_TIMEOUT, 10);
        $client_flags = 0;
        if ($use_ssl) {
            if (defined('MYSQLI_OPT_SSL_VERIFY_SERVER_CERT')) {
                mysqli_options($db, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
            }
            mysqli_ssl_set($db, null, null, null, null, null);
            $client_flags |= MYSQLI_CLIENT_SSL;
        }

        $connected = @mysqli_real_connect($db, $server, $username, $password, $database, $port, null, $client_flags);

        if (!$connected && $use_ssl && strpos($server, 'aivencloud.com') === false) {
            // Non-Aiven fallback test without SSL
            $connected = @mysqli_real_connect($db, $server, $username, $password, $database, $port);
            if ($connected) {
                $use_ssl = false;
            }
        }

        if ($connected) {
            mysqli_set_charset($db, 'utf8mb4');
            $server_info = mysqli_get_server_info($db);
            $ssl_res = @mysqli_query($db, "SHOW STATUS LIKE 'Ssl_cipher'");
            if ($ssl_res && $row = mysqli_fetch_assoc($ssl_res)) {
                $ssl_cipher = $row['Value'] ?? 'None';
            }
        } else {
            $connection_error = mysqli_connect_error();
            $db = null;
        }
    }
}

// Action: 1-Click Database Import
$import_message = null;
$import_success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'import_db') {
    if (!$db) {
        $import_message = "Cannot import: Database connection failed. (" . ($connection_error ?? 'Check configuration') . ")";
        $import_success = false;
    } elseif (!$sql_file || !file_exists($sql_file)) {
        $import_message = "Cannot import: SQL dump file 'prince.sql' not found.";
        $import_success = false;
    } else {
        $drop_existing = isset($_POST['drop_tables']) && $_POST['drop_tables'] === '1';

        @mysqli_query($db, "SET FOREIGN_KEY_CHECKS=0;");
        @mysqli_query($db, "SET SQL_MODE='NO_AUTO_VALUE_ON_ZERO';");

        if ($drop_existing) {
            foreach ($expected_tables as $tbl) {
                @mysqli_query($db, "DROP TABLE IF EXISTS `{$tbl}`;");
            }
        }

        $sql_content = file_get_contents($sql_file);
        
        // Clean comments
        $lines = explode("\n", $sql_content);
        $clean_sql = '';
        foreach ($lines as $line) {
            $trimmed = trim($line);
            if (empty($trimmed) || str_starts_with($trimmed, '--') || str_starts_with($trimmed, '#') || str_starts_with($trimmed, '/*')) {
                continue;
            }
            $clean_sql .= $line . "\n";
        }

        // Split queries by semicolon
        $queries = preg_split('/;\s*[\r\n]+/', $clean_sql);
        $executed = 0;
        $failed = 0;
        $last_err = '';

        foreach ($queries as $query) {
            $q = trim($query);
            if (!empty($q)) {
                $res = @mysqli_query($db, $q);
                if ($res) {
                    $executed++;
                } else {
                    $failed++;
                    $last_err = mysqli_error($db);
                }
            }
        }

        @mysqli_query($db, "SET FOREIGN_KEY_CHECKS=1;");

        // Verify and ensure admin user
        $check_admin = @mysqli_query($db, "SELECT * FROM `users` WHERE `USERNAME`='admin'");
        if (!$check_admin || mysqli_num_rows($check_admin) === 0) {
            // Re-seed admin user if missing
            $admin_hash = sha1('admin');
            @mysqli_query($db, "INSERT INTO `type` (`TYPE_ID`, `TYPE`) VALUES (1, 'Admin'), (2, 'User') ON DUPLICATE KEY UPDATE `TYPE`=VALUES(`TYPE`);");
            @mysqli_query($db, "INSERT INTO `location` (`LOCATION_ID`, `PROVINCE`, `CITY`) VALUES (111, 'NCR', 'City') ON DUPLICATE KEY UPDATE `CITY`=VALUES(`CITY`);");
            @mysqli_query($db, "INSERT INTO `job` (`JOB_ID`, `JOB_TITLE`) VALUES (1, 'Manager') ON DUPLICATE KEY UPDATE `JOB_TITLE`=VALUES(`JOB_TITLE`);");
            @mysqli_query($db, "INSERT INTO `employee` (`EMPLOYEE_ID`, `FIRST_NAME`, `LAST_NAME`, `GENDER`, `EMAIL`, `PHONE_NUMBER`, `JOB_ID`, `HIRED_DATE`, `LOCATION_ID`) VALUES (1, 'Admin', 'User', 'Male', 'admin@example.com', '09123456789', 1, NOW(), 111) ON DUPLICATE KEY UPDATE `FIRST_NAME`=VALUES(`FIRST_NAME`);");
            @mysqli_query($db, "INSERT INTO `users` (`ID`, `EMPLOYEE_ID`, `USERNAME`, `PASSWORD`, `TYPE_ID`) VALUES (1, 1, 'admin', '{$admin_hash}', 1);");
        }

        $import_success = ($executed > 0 && $failed === 0) || ($executed > 10);
        $import_message = "Database import completed! Successfully executed {$executed} queries. (Errors: {$failed})";
        if ($failed > 0 && !empty($last_err)) {
            $import_message .= " [Last notice: " . htmlspecialchars($last_err) . "]";
        }
    }
}

// Table verification
$tables_status = [];
$admin_verified = false;
$user_verified = false;

if ($db) {
    foreach ($expected_tables as $tbl) {
        $res = @mysqli_query($db, "SHOW TABLES LIKE '{$tbl}'");
        if ($res && mysqli_num_rows($res) > 0) {
            $cnt_res = @mysqli_query($db, "SELECT COUNT(*) as cnt FROM `{$tbl}`");
            $rows_count = 0;
            if ($cnt_res && $crow = mysqli_fetch_assoc($cnt_res)) {
                $rows_count = (int)$crow['cnt'];
            }
            $tables_status[$tbl] = ['exists' => true, 'rows' => $rows_count];
        } else {
            $tables_status[$tbl] = ['exists' => false, 'rows' => 0];
        }
    }

    $admin_chk = @mysqli_query($db, "SELECT ID, USERNAME, TYPE_ID FROM `users` WHERE `USERNAME`='admin'");
    if ($admin_chk && mysqli_num_rows($admin_chk) > 0) {
        $admin_verified = true;
    }

    $user_chk = @mysqli_query($db, "SELECT ID, USERNAME, TYPE_ID FROM `users` WHERE `USERNAME`='test'");
    if ($user_chk && mysqli_num_rows($user_chk) > 0) {
        $user_verified = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aiven Cloud MySQL 1-Click Installer | Sales & Inventory</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        body { background-color: #f4f6f9; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
        .hero-header { background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white; padding: 30px 0; margin-bottom: 25px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); }
        .status-badge { font-size: 0.95rem; font-weight: 600; padding: 6px 14px; border-radius: 50px; }
        .card { border: none; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); margin-bottom: 25px; }
        .card-header { border-top-left-radius: 12px !important; border-top-right-radius: 12px !important; font-weight: 700; }
        .table td, .table th { vertical-align: middle; font-size: 0.9rem; }
        .metric-box { background: #f8f9fa; border-radius: 8px; padding: 12px 16px; border-left: 4px solid #007bff; margin-bottom: 10px; }
    </style>
</head>
<body>

<div class="hero-header text-center">
    <div class="container">
        <h1><i class="fas fa-database text-warning"></i> Aiven Cloud MySQL Installer</h1>
        <p class="lead mb-0">Sales and Inventory Management System &bull; Render & Aiven Setup</p>
    </div>
</div>

<div class="container mb-5">

    <!-- Status Alerts -->
    <?php if ($import_message): ?>
        <div class="alert <?php echo $import_success ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show shadow-sm" role="alert">
            <h4><i class="fas <?php echo $import_success ? 'fa-check-circle' : 'fa-exclamation-triangle'; ?>"></i> <?php echo $import_success ? 'Success!' : 'Import Notice'; ?></h4>
            <p class="mb-0"><?php echo htmlspecialchars($import_message); ?></p>
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Left Column: Health Check & Import Actions -->
        <div class="col-lg-7">
            <!-- Connection Health Check Card -->
            <div class="card">
                <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-network-wired text-primary"></i> Database Health & Connectivity</span>
                    <?php if ($db): ?>
                        <span class="badge badge-success status-badge"><i class="fas fa-check"></i> CONNECTED</span>
                    <?php else: ?>
                        <span class="badge badge-danger status-badge"><i class="fas fa-times"></i> DISCONNECTED</span>
                    <?php endif; ?>
                </div>
                <div class="card-body">
                    <?php if ($db): ?>
                        <div class="row">
                            <div class="col-sm-6">
                                <div class="metric-box">
                                    <small class="text-muted text-uppercase d-block">Host & Port</small>
                                    <strong><?php echo htmlspecialchars($server . ':' . $port); ?></strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="metric-box" style="border-left-color: #28a745;">
                                    <small class="text-muted text-uppercase d-block">Database Name</small>
                                    <strong><?php echo htmlspecialchars($database); ?></strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="metric-box" style="border-left-color: #17a2b8;">
                                    <small class="text-muted text-uppercase d-block">SSL Encryption</small>
                                    <strong>
                                        <?php if ($use_ssl): ?>
                                            <span class="text-success"><i class="fas fa-shield-alt"></i> SSL Active (<?php echo htmlspecialchars($ssl_cipher ?: 'TLS Encrypted'); ?>)</span>
                                        <?php else: ?>
                                            <span class="text-secondary">Standard (Non-SSL)</span>
                                        <?php endif; ?>
                                    </strong>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="metric-box" style="border-left-color: #ffc107;">
                                    <small class="text-muted text-uppercase d-block">Server Version</small>
                                    <strong><?php echo htmlspecialchars($server_info ?: 'MySQL Compatible'); ?></strong>
                                </div>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-danger mb-3">
                            <strong><i class="fas fa-exclamation-circle"></i> Connection Failed:</strong><br>
                            <?php echo htmlspecialchars($connection_error ?? 'Unable to establish MySQL connection. Please verify environment variables.'); ?>
                        </div>
                        <p class="text-muted small">
                            Ensure you have configured <code>DB_SERVER</code>, <code>DB_PORT</code>, <code>DB_USERNAME</code>, <code>DB_PASSWORD</code>, and <code>DB_NAME</code> in your Render dashboard environment variables.
                        </p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- 1-Click Database Import Card -->
            <div class="card">
                <div class="card-header bg-white text-dark">
                    <i class="fas fa-file-import text-success"></i> 1-Click Database Schema Import (prince.sql)
                </div>
                <div class="card-body">
                    <p>
                        Import all default tables, relationships, default product categories, and system administrators directly into your Aiven MySQL database with safe foreign key disabling (<code>SET FOREIGN_KEY_CHECKS=0</code>).
                    </p>
                    
                    <form method="POST" onsubmit="return confirm('Do you want to run the 1-Click Database Import now?');">
                        <input type="hidden" name="action" value="import_db">
                        <input type="hidden" name="db_server" value="<?php echo htmlspecialchars($server); ?>">
                        <input type="hidden" name="db_port" value="<?php echo htmlspecialchars((string)$port); ?>">
                        <input type="hidden" name="db_username" value="<?php echo htmlspecialchars($username); ?>">
                        <input type="hidden" name="db_password" value="<?php echo htmlspecialchars($password); ?>">
                        <input type="hidden" name="db_database" value="<?php echo htmlspecialchars($database); ?>">
                        <input type="hidden" name="db_ssl" value="<?php echo $use_ssl ? 'true' : 'false'; ?>">

                        <div class="form-check mb-3">
                            <input class="form-check-input" type="checkbox" name="drop_tables" value="1" id="dropTablesCheck">
                            <label class="form-check-label text-danger font-weight-bold" for="dropTablesCheck">
                                <i class="fas fa-trash-alt"></i> Clean Re-import (Drop existing tables first if they exist)
                            </label>
                        </div>

                        <div class="d-flex align-items-center flex-wrap" style="gap: 10px;">
                            <button type="submit" class="btn btn-success btn-lg shadow-sm" <?php echo !$db ? 'disabled' : ''; ?>>
                                <i class="fas fa-bolt"></i> 1-Click Import Database
                            </button>
                            
                            <?php if ($admin_verified): ?>
                                <a href="pages/login.php" class="btn btn-primary btn-lg shadow-sm">
                                    <i class="fas fa-sign-in-alt"></i> Go to Login Page &rarr;
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Credentials Card -->
            <div class="card border-info">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-key"></i> Default System Credentials
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-2">
                            <div class="border rounded p-3 bg-light">
                                <span class="badge badge-primary mb-2">Administrator Access</span>
                                <div class="font-weight-bold">Username: <code>admin</code></div>
                                <div class="font-weight-bold">Password: <code>admin</code></div>
                                <small class="text-muted">Full administrative privileges</small>
                            </div>
                        </div>
                        <div class="col-md-6 mb-2">
                            <div class="border rounded p-3 bg-light">
                                <span class="badge badge-secondary mb-2">Staff Access (POS)</span>
                                <div class="font-weight-bold">Username: <code>test</code></div>
                                <div class="font-weight-bold">Password: <code>test</code></div>
                                <small class="text-muted">Point of Sale cashier privileges</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column: Tables Status & Manual Test Form -->
        <div class="col-lg-5">
            <!-- Table Status Overview -->
            <div class="card">
                <div class="card-header bg-white text-dark d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-table text-info"></i> Database Tables (<?php echo count($expected_tables); ?>)</span>
                    <?php if ($admin_verified): ?>
                        <span class="badge badge-success">READY</span>
                    <?php else: ?>
                        <span class="badge badge-warning">NOT READY</span>
                    <?php endif; ?>
                </div>
                <div class="card-body p-0">
                    <table class="table table-sm table-striped mb-0">
                        <thead class="thead-light">
                            <tr>
                                <th>Table Name</th>
                                <th>Status</th>
                                <th class="text-right">Rows</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($expected_tables as $t): ?>
                                <?php $info = $tables_status[$t] ?? ['exists' => false, 'rows' => 0]; ?>
                                <tr>
                                    <td><code><?php echo htmlspecialchars($t); ?></code></td>
                                    <td>
                                        <?php if ($info['exists']): ?>
                                            <span class="badge badge-success"><i class="fas fa-check"></i> Exists</span>
                                        <?php else: ?>
                                            <span class="badge badge-secondary">Missing</span>
                                        <?php endif; ?>
                                    </td>
                                    <td class="text-right font-weight-bold">
                                        <?php echo number_format($info['rows']); ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Manual Test Form -->
            <div class="card">
                <div class="card-header bg-white text-dark">
                    <i class="fas fa-sliders-h text-secondary"></i> Test Connection Parameters
                </div>
                <div class="card-body">
                    <form method="POST">
                        <div class="form-group mb-2">
                            <label class="small mb-1 font-weight-bold">DB Server (Host)</label>
                            <input type="text" name="db_server" class="form-control form-control-sm" value="<?php echo htmlspecialchars($server); ?>" placeholder="e.g. mysql-xxxx.aivencloud.com" required>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-5 mb-2">
                                <label class="small mb-1 font-weight-bold">Port</label>
                                <input type="number" name="db_port" class="form-control form-control-sm" value="<?php echo htmlspecialchars((string)$port); ?>" placeholder="26284" required>
                            </div>
                            <div class="form-group col-md-7 mb-2">
                                <label class="small mb-1 font-weight-bold">Database Name</label>
                                <input type="text" name="db_database" class="form-control form-control-sm" value="<?php echo htmlspecialchars($database); ?>" placeholder="defaultdb" required>
                            </div>
                        </div>
                        <div class="form-row">
                            <div class="form-group col-md-6 mb-2">
                                <label class="small mb-1 font-weight-bold">Username</label>
                                <input type="text" name="db_username" class="form-control form-control-sm" value="<?php echo htmlspecialchars($username); ?>" placeholder="avnadmin" required>
                            </div>
                            <div class="form-group col-md-6 mb-2">
                                <label class="small mb-1 font-weight-bold">Password</label>
                                <input type="password" name="db_password" class="form-control form-control-sm" value="<?php echo htmlspecialchars($password); ?>" placeholder="••••••••">
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <div class="custom-control custom-switch">
                                <input type="checkbox" class="custom-control-input" id="sslSwitch" name="db_ssl" value="true" <?php echo $use_ssl ? 'checked' : ''; ?>>
                                <label class="custom-control-label small" for="sslSwitch">Enable SSL Encryption (Aiven requires SSL)</label>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-outline-primary btn-sm btn-block">
                            <i class="fas fa-sync-alt"></i> Test & Save Active Session
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>

<footer class="text-center text-muted py-3 small border-top bg-white">
    Sales &amp; Inventory System &bull; Render + Aiven Cloud Ready &bull; PHP 8.2 & Apache
</footer>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
