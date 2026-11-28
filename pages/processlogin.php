<?php
require('../includes/connection.php');
require('session.php');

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
    } else {
        if (!$db) {
?>
            <script type="text/javascript">
                alert("Database connection not established. Please run the Database Setup installer.");
                window.location.href = "../db_setup.php";
            </script>
<?php
            exit;
        }

        $esc_user = mysqli_real_escape_string($db, $users);
        $esc_pass = mysqli_real_escape_string($db, $h_upass);

        $sql = "SELECT ID, e.FIRST_NAME, e.LAST_NAME, e.GENDER, e.EMAIL, e.PHONE_NUMBER, j.JOB_TITLE, l.PROVINCE, l.CITY, t.TYPE
                FROM `users` u
                JOIN `employee` e ON e.EMPLOYEE_ID = u.EMPLOYEE_ID
                JOIN `location` l ON e.LOCATION_ID = l.LOCATION_ID
                JOIN `job` j ON e.JOB_ID = j.JOB_ID
                JOIN `type` t ON t.TYPE_ID = u.TYPE_ID
                WHERE u.`USERNAME` = '{$esc_user}' AND u.`PASSWORD` = '{$esc_pass}'";

        $result = @mysqli_query($db, $sql);

        // Safe check: if query succeeded and is a valid mysqli_result
        if ($result && $result instanceof mysqli_result) {
            if ($result->num_rows > 0) {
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

                if ($_SESSION['TYPE'] === 'Admin') {
?>
                    <script type="text/javascript">
                        alert("<?php echo htmlspecialchars($_SESSION['FIRST_NAME']); ?> Welcome!");
                        window.location.href = "index.php";
                    </script>
<?php
                    exit;
                } elseif ($_SESSION['TYPE'] === 'User') {
?>
                    <script type="text/javascript">
                        alert("<?php echo htmlspecialchars($_SESSION['FIRST_NAME']); ?> Welcome!");
                        window.location.href = "pos.php";
                    </script>
<?php
                    exit;
                }
            } else {
?>
                <script type="text/javascript">
                    alert("Username or Password Not Registered! Contact Your administrator.");
                    window.location.href = "login.php";
                </script>
<?php
                exit;
            }
        } else {
            // Null check / check if tables exist in the database
            $check_table = @mysqli_query($db, "SHOW TABLES LIKE 'users'");
            if (!$check_table || mysqli_num_rows($check_table) === 0) {
?>
                <script type="text/javascript">
                    alert("Database tables not found! Please import the database schema.");
                    window.location.href = "../db_setup.php";
                </script>
<?php
                exit;
            } else {
                echo "<div style='font-family:sans-serif;padding:20px;color:red;'>";
                echo "<h3>Login Query Error</h3>";
                echo "<p>" . htmlspecialchars(mysqli_error($db)) . "</p>";
                echo "<p><a href='login.php'>Return to Login</a></p>";
                echo "</div>";
                exit;
            }
        }
    }
}
if ($db) {
    @$db->close();
}
?>