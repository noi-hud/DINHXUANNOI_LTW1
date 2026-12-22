<?php
$server = "localhost\\SQLEXPRESS";   // hoặc "localhost,1433"
$database = "student_db";
$username = "sa";
$password = "mat_khau_cua_ban";

$conn = null;
try {
    if (!in_array("sqlsrv", PDO::getAvailableDrivers())) {
        throw new PDOException("Chưa cài/kích hoạt driver pdo_sqlsrv");
    }
    $dsn = "sqlsrv:Server=$server;Database=$database;TrustServerCertificate=1";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối SQL Server thành công";
} catch (PDOException $e) {
    echo "Kết nối thất bại: " . $e->getMessage();
} finally {
    $conn = null;
}