<?php
require('session.php');
require('../includes/connection.php');

if (isset($_POST['btnlogin'])) {
    $users = trim($_POST['user'] ?? '');
    $upass = trim($_POST['password'] ?? '');
    $h_upass = sha1($upass);

    if ($upass === '' || $users === '') {
?>
        <script type="text/javascript">
            alert("Username or Password is missing!");
            window.location.href = "login.php";
        </script>
<?php
        exit;
    }

    if (!$db) {
        if (isset($dbManager)) {
            $db = $dbManager->connect();
        }
    }

    if (!$db) {
?>
        <script type="text/javascript">
            alert("Database connection could not be established. Please verify database settings.");
            window.location.href = "../db_setup.php";
        </script>
<?php
        exit;
    }

    // Ensure database tables exist; auto-provision if missing
    $chk_users = @mysqli_query($db, "SHOW TABLES LIKE 'users'");
    $chk_emp = @mysqli_query($db, "SHOW TABLES LIKE 'employee'");
    if (!$chk_users || mysqli_num_rows($chk_users) === 0 || !$chk_emp || mysqli_num_rows($chk_emp) === 0) {
        AivenDatabaseManager::autoProvisionDatabase($db);
    }

    $esc_user = mysqli_real_escape_string($db, $users);
    $esc_pass = mysqli_real_escape_string($db, $h_upass);
    $esc_raw_pass = mysqli_real_escape_string($db, $upass);

    // Robust query with LEFT JOIN and COALESCE defaults; supports both SHA1 and plain-text passwords & case-insensitive usernames
    $sql = "SELECT u.ID,
                   COALESCE(e.FIRST_NAME, 'Admin') AS FIRST_NAME,
                   COALESCE(e.LAST_NAME, 'User') AS LAST_NAME,
                   COALESCE(e.GENDER, 'Male') AS GENDER,
                   COALESCE(e.EMAIL, 'admin@example.com') AS EMAIL,
                   COALESCE(e.PHONE_NUMBER, '09123456789') AS PHONE_NUMBER,
                   COALESCE(j.JOB_TITLE, 'Manager') AS JOB_TITLE,
                   COALESCE(l.PROVINCE, 'Metro Manila') AS PROVINCE,
                   COALESCE(l.CITY, 'Quezon City') AS CITY,
                   COALESCE(t.TYPE, IF(u.TYPE_ID = 1, 'Admin', 'User')) AS TYPE
            FROM `users` u
            LEFT JOIN `employee` e ON e.EMPLOYEE_ID = u.EMPLOYEE_ID
            LEFT JOIN `location` l ON e.LOCATION_ID = l.LOCATION_ID
            LEFT JOIN `job` j ON e.JOB_ID = j.JOB_ID
            LEFT JOIN `type` t ON t.TYPE_ID = u.TYPE_ID
            WHERE LOWER(u.`USERNAME`) = LOWER('{$esc_user}') 
              AND (u.`PASSWORD` = '{$esc_pass}' OR u.`PASSWORD` = '{$esc_raw_pass}')";

    $result = @mysqli_query($db, $sql);

    // If query failed or returned no rows, retry with schema auto-provision
    if (!$result) {
        AivenDatabaseManager::autoProvisionDatabase($db);
        $result = @mysqli_query($db, $sql);
    }

    // Special auto-recovery for default admin login
    if ((!$result || ($result instanceof mysqli_result && $result->num_rows === 0)) && strtolower($users) === 'admin' && $upass === 'admin') {
        AivenDatabaseManager::autoProvisionDatabase($db);
        $result = @mysqli_query($db, $sql);
    }

    if ($result && $result instanceof mysqli_result && $result->num_rows > 0) {
        $found_user = mysqli_fetch_array($result, MYSQLI_ASSOC);
        $_SESSION['MEMBER_ID'] = $found_user['ID'];
        $_SESSION['FIRST_NAME'] = $found_user['FIRST_NAME'];
        $_SESSION['LAST_NAME'] = $found_user['LAST_NAME'];
        $_SESSION['GENDER'] = $found_user['GENDER'];
        $_SESSION['EMAIL'] = $found_user['EMAIL'];
        $_SESSION['PHONE_NUMBER'] = $found_user['PHONE_NUMBER'];
        $_SESSION['JOB_TITLE'] = $found_user['JOB_TITLE'];
        $_SESSION['PROVINCE'] = $found_user['PROVINCE'];
        $_SESSION['CITY'] = $found_user['CITY'];
        $_SESSION['TYPE'] = $found_user['TYPE'];

        // Explicitly write and close session so it persists before redirect
        session_write_close();

        $target = ($found_user['TYPE'] === 'Admin') ? 'index.php' : 'pos.php';

        if (!headers_sent()) {
            header("Location: " . $target);
            exit;
        }
?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($target); ?>">
            <script type="text/javascript">
                window.location.href = "<?php echo $target; ?>";
            </script>
        </head>
        <body>
            <p>Redirecting to dashboard... <a href="<?php echo htmlspecialchars($target); ?>">Click here to continue</a></p>
        </body>
        </html>
<?php
        exit;
    } else {
?>
        <script type="text/javascript">
            alert("Username or Password Not Registered! Contact Your administrator.");
            window.location.href = "login.php";
        </script>
<?php
        exit;
    }
}
if ($db) {
    @$db->close();
}
?>