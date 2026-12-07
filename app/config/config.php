
<?php
define('APP_NAME', 'Quản lý kho hàng');

define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/QUAN_LY_KHO_NUOC_DONG_CHAI/public/index.php')), '/'));

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'qlkho_domdom_v2');
define('DB_USER', 'root');
define('DB_PASS', '');

define('UPLOAD_DIR', dirname(__DIR__, 2) . '/public/uploads/');
define('UPLOAD_URL', BASE_URL . '/uploads/');

date_default_timezone_set('Asia/Ho_Chi_Minh');
