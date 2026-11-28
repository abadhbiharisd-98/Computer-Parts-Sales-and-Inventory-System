<?php
// Root entry point: direct routing to prevent Apache directory slash redirect loops
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['MEMBER_ID']) && !empty($_SESSION['MEMBER_ID'])) {
    $target = "pages/index.php";
} else {
    $target = "pages/login.php";
}

if (!headers_sent()) {
    header("Location: " . $target);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="refresh" content="0;url=<?php echo htmlspecialchars($target); ?>">
    <title>Sales and Inventory System</title>
    <script type="text/javascript">
        window.location.href = "<?php echo $target; ?>";
    </script>
</head>
<body style="font-family: Arial, sans-serif; text-align: center; margin-top: 50px;">
    <p>Redirecting to Sales and Inventory System... <a href="<?php echo htmlspecialchars($target); ?>">Click here if not redirected</a>.</p>
</body>
</html>
