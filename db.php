<?php
$httpHost = isset($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : '';

if (strpos($httpHost, 'alwaysdata.net') !== false) {
    // Cấu hình trên Alwaysdata
    $charset = 'utf8mb4';
    $host = 'mysql-hieunghia.alwaysdata.net';
    $dbname = getenv('QL_DATABASE_NAME') ? getenv('QL_DATABASE_NAME') : 'hieunghia_db';
    $username = 'hieunghia';
    $password = getenv('QL_DATABASE_PASSWORD') ? getenv('QL_DATABASE_PASSWORD') : '';
} else {
    // Cấu hình mặc định trên WampServer (localhost / 127.0.0.1)
    $charset = 'utf8';
    $host = '127.0.0.1';
    $dbname = getenv('QL_DATABASE_NAME') ? getenv('QL_DATABASE_NAME') : 'ql_tuyensinh10';
    $username = 'root';
    $password = '';
}

if (file_exists(__DIR__ . '/db.local.php')) {
    require __DIR__ . '/db.local.php';
}

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=$charset", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->exec("SET NAMES $charset");
} catch (PDOException $e) {
    die("Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
}
?>
