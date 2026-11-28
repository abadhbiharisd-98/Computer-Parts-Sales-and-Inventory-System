<?php
/**
 * Database Connection Configuration for Aiven Cloud MySQL & PHP 8.x
 * Supports custom ports, SSL encryption, and environment variables.
 */

// Disable fatal exceptions in PHP 8.1+ so failed queries return false as expected by legacy code
mysqli_report(MYSQLI_REPORT_OFF);

class AivenDatabaseManager {
    public string $server;
    public int $port;
    public string $username;
    public string $password;
    public string $database;
    public bool $use_ssl;
    public string $base_url;
    public ?mysqli $connection = null;
    public ?string $error = null;

    public function __construct() {
        // PHP 8.x safe initialization inside constructor
        $database_url = getenv('DATABASE_URL') ?: (getenv('MYSQL_URL') ?: '');

        if (!empty($database_url)) {
            $parsed = parse_url($database_url);
            $this->server = $parsed['host'] ?? 'localhost';
            $this->port = isset($parsed['port']) ? (int)$parsed['port'] : 3306;
            $this->username = $parsed['user'] ?? 'root';
            $this->password = $parsed['pass'] ?? '';
            $this->database = isset($parsed['path']) ? ltrim($parsed['path'], '/') : 'prince';
            $this->use_ssl = true;
        } else {
            $this->server = getenv('DB_SERVER') ?: (getenv('DB_HOST') ?: 'localhost');
            $this->port = (int)(getenv('DB_PORT') ?: 3306);
            $this->username = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'root');
            $this->password = getenv('DB_PASSWORD') !== false ? (string)getenv('DB_PASSWORD') : (getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '');
            $this->database = getenv('DB_NAME') ?: (getenv('DB_DATABASE') ?: 'prince');
            
            $ssl_env = getenv('DB_SSL') ?: (getenv('MYSQL_SSL') ?: '');
            if ($ssl_env !== '') {
                $this->use_ssl = filter_var($ssl_env, FILTER_VALIDATE_BOOLEAN);
            } else {
                // Auto-detect Aiven Cloud or custom 5-digit port (typically requires SSL)
                $this->use_ssl = ($this->port !== 3306 || strpos($this->server, 'aivencloud.com') !== false);
            }
        }

        $this->base_url = getenv('BASE_URL') ?: '';
        $this->connect();
    }

    public function connect(): ?mysqli {
        $db = mysqli_init();
        if (!$db) {
            $this->error = "mysqli_init failed";
            return null;
        }

        // Configure connection timeouts
        mysqli_options($db, MYSQLI_OPT_CONNECT_TIMEOUT, 10);

        $client_flags = 0;
        if ($this->use_ssl) {
            // Aiven Cloud enforces SSL encryption (require_secure_transport=ON)
            if (defined('MYSQLI_OPT_SSL_VERIFY_SERVER_CERT')) {
                mysqli_options($db, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, false);
            }
            mysqli_ssl_set($db, null, null, null, null, null);
            $client_flags |= MYSQLI_CLIENT_SSL;
        }

        $connected = @mysqli_real_connect(
            $db,
            $this->server,
            $this->username,
            $this->password,
            $this->database,
            $this->port,
            null,
            $client_flags
        );

        if (!$connected) {
            $this->error = mysqli_connect_error();
            
            // If SSL connection failed, attempt fallback without SSL if not on Aiven
            if ($this->use_ssl && strpos($this->server, 'aivencloud.com') === false) {
                $connected = @mysqli_real_connect(
                    $db,
                    $this->server,
                    $this->username,
                    $this->password,
                    $this->database,
                    $this->port
                );
                if ($connected) {
                    $this->error = null;
                }
            }
        }

        if ($connected) {
            mysqli_set_charset($db, 'utf8mb4');
            $this->connection = $db;
            return $db;
        } else {
            $this->connection = null;
            return null;
        }
    }

    public function safeQuery(string $query) {
        if (!$this->connection || !($this->connection instanceof mysqli)) {
            return false;
        }
        $result = @mysqli_query($this->connection, $query);
        if ($result && $result instanceof mysqli_result) {
            return $result;
        }
        return false;
    }
}

// Global instance and connection
global $db, $dbManager;
$dbManager = new AivenDatabaseManager();
$db = $dbManager->connection;

// If connection failed, provide graceful error and link to 1-Click Database Setup
if (!$db) {
    $err_msg = htmlspecialchars($dbManager->error ?? 'Unknown connection error');
    // If running in browser, display clean diagnostic card
    if (php_sapi_name() !== 'cli') {
        echo "<!DOCTYPE html><html><head><title>Database Connection Required</title>";
        echo "<link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css'>";
        echo "</head><body class='bg-light'><div class='container mt-5'><div class='card shadow-sm border-danger'>";
        echo "<div class='card-header bg-danger text-white'><h4 class='mb-0'>Database Connection Notice</h4></div>";
        echo "<div class='card-body'>";
        echo "<p class='lead'>Unable to connect to MySQL database.</p>";
        echo "<div class='alert alert-warning'><strong>Error:</strong> {$err_msg}</div>";
        echo "<p>Please ensure your Aiven Cloud or MySQL environment variables are configured correctly:</p>";
        echo "<ul><li><code>DB_SERVER</code>: " . htmlspecialchars($dbManager->server) . "</li>";
        echo "<li><code>DB_PORT</code>: " . htmlspecialchars((string)$dbManager->port) . "</li>";
        echo "<li><code>DB_NAME</code>: " . htmlspecialchars($dbManager->database) . "</li>";
        echo "<li><code>DB_USERNAME</code>: " . htmlspecialchars($dbManager->username) . "</li>";
        echo "<li><code>DB_SSL</code>: " . ($dbManager->use_ssl ? 'Enabled' : 'Disabled') . "</li></ul>";
        echo "<a href='/db_setup.php' class='btn btn-primary'>Open 1-Click Database Setup</a>";
        echo "</div></div></div></body></html>";
        exit;
    }
}

/**
 * Helper function for safe queries with null checks
 */
if (!function_exists('safe_query')) {
    function safe_query($db, $query) {
        if (!$db || !($db instanceof mysqli)) {
            return false;
        }
        $res = @mysqli_query($db, $query);
        if ($res && $res instanceof mysqli_result) {
            return $res;
        }
        return false;
    }
}
?>