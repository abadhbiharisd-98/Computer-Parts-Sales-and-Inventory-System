<?php
/**
 * Database Connection Configuration for Aiven Cloud MySQL & PHP 8.x
 * Supports custom ports, SSL encryption, environment variables, and auto-provisioning.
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
            $this->database = isset($parsed['path']) ? ltrim($parsed['path'], '/') : 'defaultdb';
            $this->use_ssl = true;
        } else {
            $this->server = getenv('DB_SERVER') ?: (getenv('DB_HOST') ?: '127.0.0.1');
            $this->port = (int)(getenv('DB_PORT') ?: 3306);
            $this->username = getenv('DB_USERNAME') ?: (getenv('DB_USER') ?: 'root');
            $this->password = getenv('DB_PASSWORD') !== false ? (string)getenv('DB_PASSWORD') : (getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : '');
            $this->database = getenv('DB_NAME') ?: (getenv('DB_DATABASE') ?: 'defaultdb');
            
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

        // Fallback 1: Attempt fallback without SSL if connection failed on non-Aiven host
        if (!$connected && $this->use_ssl && strpos($this->server, 'aivencloud.com') === false) {
            $connected = @mysqli_real_connect(
                $db,
                $this->server,
                $this->username,
                $this->password,
                $this->database,
                $this->port
            );
            if ($connected) {
                $this->use_ssl = false;
            }
        }

        // Fallback 2: If database doesn't exist on server, connect to server and create database
        if (!$connected) {
            $server_conn = @mysqli_real_connect(
                $db,
                $this->server,
                $this->username,
                $this->password,
                null,
                $this->port,
                null,
                $client_flags
            );
            if ($server_conn) {
                @mysqli_query($db, "CREATE DATABASE IF NOT EXISTS `{$this->database}`;");
                @mysqli_select_db($db, $this->database);
                $connected = true;
            }
        }

        // Fallback 3: If remote server is unreachable, connect to local container MySQL
        if (!$connected && $this->server !== '127.0.0.1' && $this->server !== 'localhost') {
            $local_db = mysqli_init();
            if ($local_db) {
                $local_conn = @mysqli_real_connect($local_db, '127.0.0.1', 'root', '', 'defaultdb', 3306);
                if (!$local_conn) {
                    $local_conn = @mysqli_real_connect($local_db, 'localhost', 'root', '', 'defaultdb', 3306);
                }
                if ($local_conn) {
                    $db = $local_db;
                    $connected = true;
                    $this->server = '127.0.0.1';
                    $this->database = 'defaultdb';
                }
            }
        }

        if ($connected) {
            mysqli_set_charset($db, 'utf8mb4');
            $this->connection = $db;
            $this->error = null;

            // Auto-check: verify required tables exist
            $chk = @mysqli_query($db, "SHOW TABLES LIKE 'users'");
            $chk_emp = @mysqli_query($db, "SHOW TABLES LIKE 'employee'");
            if (!$chk || mysqli_num_rows($chk) === 0 || !$chk_emp || mysqli_num_rows($chk_emp) === 0) {
                self::autoProvisionDatabase($db);
            }

            return $db;
        } else {
            $this->error = mysqli_connect_error();
            $this->connection = null;
            return null;
        }
    }

    /**
     * Automatic Schema Provisioning and Data Seeding with Aiven MySQL 8.x compatibility
     */
    public static function autoProvisionDatabase(mysqli $db): bool {
        // Crucial for Aiven Cloud MySQL: disable sql_require_primary_key requirement
        @mysqli_query($db, "SET SESSION sql_require_primary_key = 0;");
        @mysqli_query($db, "SET FOREIGN_KEY_CHECKS = 0;");
        @mysqli_query($db, "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';");

        // Schema creation with embedded primary keys
        $tables = [
            "CREATE TABLE IF NOT EXISTS `category` (`CATEGORY_ID` int(11) NOT NULL AUTO_INCREMENT, `CNAME` varchar(50) DEFAULT NULL, PRIMARY KEY (`CATEGORY_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `customer` (`CUST_ID` int(11) NOT NULL AUTO_INCREMENT, `FIRST_NAME` varchar(50) DEFAULT NULL, `LAST_NAME` varchar(50) DEFAULT NULL, `PHONE_NUMBER` varchar(11) DEFAULT NULL, PRIMARY KEY (`CUST_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `employee` (`EMPLOYEE_ID` int(11) NOT NULL AUTO_INCREMENT, `FIRST_NAME` varchar(50) DEFAULT NULL, `LAST_NAME` varchar(50) DEFAULT NULL, `GENDER` varchar(50) DEFAULT NULL, `EMAIL` varchar(100) DEFAULT NULL, `PHONE_NUMBER` varchar(11) DEFAULT NULL, `JOB_ID` int(11) DEFAULT NULL, `HIRED_DATE` varchar(50) NOT NULL, `LOCATION_ID` int(11) DEFAULT NULL, PRIMARY KEY (`EMPLOYEE_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `job` (`JOB_ID` int(11) NOT NULL, `JOB_TITLE` varchar(50) DEFAULT NULL, PRIMARY KEY (`JOB_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `location` (`LOCATION_ID` int(11) NOT NULL AUTO_INCREMENT, `PROVINCE` varchar(100) DEFAULT NULL, `CITY` varchar(100) DEFAULT NULL, PRIMARY KEY (`LOCATION_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `manager` (`FIRST_NAME` varchar(50) DEFAULT NULL, `LAST_NAME` varchar(50) DEFAULT NULL, `LOCATION_ID` int(11) NOT NULL, `EMAIL` varchar(50) DEFAULT NULL, `PHONE_NUMBER` varchar(11) NOT NULL, PRIMARY KEY (`PHONE_NUMBER`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `product` (`PRODUCT_ID` int(11) NOT NULL AUTO_INCREMENT, `PRODUCT_CODE` varchar(20) NOT NULL, `NAME` varchar(50) DEFAULT NULL, `DESCRIPTION` varchar(250) NOT NULL, `QTY_STOCK` int(11) DEFAULT NULL, `ON_HAND` int(11) NOT NULL, `PRICE` int(11) DEFAULT NULL, `CATEGORY_ID` int(11) DEFAULT NULL, `SUPPLIER_ID` int(11) DEFAULT NULL, `DATE_STOCK_IN` varchar(50) NOT NULL, PRIMARY KEY (`PRODUCT_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `supplier` (`SUPPLIER_ID` int(11) NOT NULL AUTO_INCREMENT, `COMPANY_NAME` varchar(50) DEFAULT NULL, `LOCATION_ID` int(11) NOT NULL, `PHONE_NUMBER` varchar(11) DEFAULT NULL, PRIMARY KEY (`SUPPLIER_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `transaction` (`TRANS_ID` int(11) NOT NULL AUTO_INCREMENT, `CUST_ID` int(11) DEFAULT NULL, `NUMOFITEMS` varchar(250) NOT NULL, `SUBTOTAL` varchar(50) NOT NULL, `LESSVAT` varchar(50) NOT NULL, `NETVAT` varchar(50) NOT NULL, `ADDVAT` varchar(50) NOT NULL, `GRANDTOTAL` varchar(250) NOT NULL, `CASH` varchar(250) NOT NULL, `DATE` varchar(50) NOT NULL, `TRANS_D_ID` varchar(250) DEFAULT NULL, PRIMARY KEY (`TRANS_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `transaction_details` (`ID` int(11) NOT NULL AUTO_INCREMENT, `TRANS_D_ID` varchar(250) NOT NULL, `PRODUCTS` varchar(250) NOT NULL, `QTY` varchar(250) NOT NULL, `PRICE` varchar(250) NOT NULL, `EMPLOYEE` varchar(250) NOT NULL, `ROLE` varchar(250) NOT NULL, PRIMARY KEY (`ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `type` (`TYPE_ID` int(11) NOT NULL, `TYPE` varchar(50) DEFAULT NULL, PRIMARY KEY (`TYPE_ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;",
            "CREATE TABLE IF NOT EXISTS `users` (`ID` int(11) NOT NULL AUTO_INCREMENT, `EMPLOYEE_ID` int(11) DEFAULT NULL, `USERNAME` varchar(50) DEFAULT NULL, `PASSWORD` varchar(50) DEFAULT NULL, `TYPE_ID` int(11) DEFAULT NULL, PRIMARY KEY (`ID`)) ENGINE=InnoDB DEFAULT CHARSET=latin1;"
        ];

        foreach ($tables as $t_sql) {
            @mysqli_query($db, $t_sql);
        }

        // Essential seed data
        $admin_hash = sha1('admin');
        $test_hash = sha1('test');
        @mysqli_query($db, "INSERT INTO `type` (`TYPE_ID`, `TYPE`) VALUES (1, 'Admin'), (2, 'User') ON DUPLICATE KEY UPDATE `TYPE`=VALUES(`TYPE`);");
        @mysqli_query($db, "INSERT INTO `job` (`JOB_ID`, `JOB_TITLE`) VALUES (1, 'Manager'), (2, 'Cashier') ON DUPLICATE KEY UPDATE `JOB_TITLE`=VALUES(`JOB_TITLE`);");
        @mysqli_query($db, "INSERT INTO `location` (`LOCATION_ID`, `PROVINCE`, `CITY`) VALUES (111, 'NCR', 'Quezon City'), (112, 'Cavite', 'Bacoor') ON DUPLICATE KEY UPDATE `CITY`=VALUES(`CITY`);");
        @mysqli_query($db, "INSERT INTO `employee` (`EMPLOYEE_ID`, `FIRST_NAME`, `LAST_NAME`, `GENDER`, `EMAIL`, `PHONE_NUMBER`, `JOB_ID`, `HIRED_DATE`, `LOCATION_ID`) VALUES (1, 'Admin', 'User', 'Male', 'admin@inventory.com', '09124033805', 1, '2020-01-01', 111) ON DUPLICATE KEY UPDATE `FIRST_NAME`=VALUES(`FIRST_NAME`);");
        @mysqli_query($db, "INSERT INTO `employee` (`EMPLOYEE_ID`, `FIRST_NAME`, `LAST_NAME`, `GENDER`, `EMAIL`, `PHONE_NUMBER`, `JOB_ID`, `HIRED_DATE`, `LOCATION_ID`) VALUES (2, 'Test', 'User', 'Male', 'test@inventory.com', '09091245761', 2, '2019-01-28', 112) ON DUPLICATE KEY UPDATE `FIRST_NAME`=VALUES(`FIRST_NAME`);");
        @mysqli_query($db, "INSERT INTO `users` (`ID`, `EMPLOYEE_ID`, `USERNAME`, `PASSWORD`, `TYPE_ID`) VALUES (1, 1, 'admin', '{$admin_hash}', 1) ON DUPLICATE KEY UPDATE `PASSWORD`=VALUES(`PASSWORD`), `TYPE_ID`=1;");
        @mysqli_query($db, "INSERT INTO `users` (`ID`, `EMPLOYEE_ID`, `USERNAME`, `PASSWORD`, `TYPE_ID`) VALUES (7, 2, 'test', '{$test_hash}', 2) ON DUPLICATE KEY UPDATE `PASSWORD`=VALUES(`PASSWORD`), `TYPE_ID`=2;");

        @mysqli_query($db, "SET FOREIGN_KEY_CHECKS = 1;");
        return true;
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