<?php
// Set universal cookie params before starting session
if (session_status() === PHP_SESSION_NONE) {
    $is_https = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ||
                (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && $_SERVER['HTTP_X_FORWARDED_PROTO'] === 'https');
    
    $cookie_params = [
        'lifetime' => 86400 * 30, // 30 days
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax'
    ];
    if ($is_https) {
        $cookie_params['secure'] = true;
    }
    session_set_cookie_params($cookie_params);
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
            exit;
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
