<?php
// Start session safely if not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Function to check if member session is set
function logged_in(): bool {
    return isset($_SESSION['MEMBER_ID']) && !empty($_SESSION['MEMBER_ID']);
}

// Redirect to login page if session is not set
function confirm_logged_in(): void {
    if (!logged_in()) {
        if (!headers_sent()) {
            header("Location: login.php");
        }
?>
        <script type="text/javascript">
            window.location.href = "login.php";
        </script>
        <noscript>
            <meta http-equiv="refresh" content="0;url=login.php">
            <p>Please <a href="login.php">login here</a>.</p>
        </noscript>
<?php
        exit;
    }
}
?>