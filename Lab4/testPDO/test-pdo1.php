<?php
$host = "localhost";
$port = 3306;
$database = "dinhxuannoi_mydb1";
$username = "root";
$password = "";

$stmt = null;
$conn = null;
try {
    $dsn = "mysql:host=$host;port=$port;dbname=$database;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Kết nối MySQL thành công!";

    $stmt = $conn->query("SELECT * FROM students");
    $students = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>";
    print_r($students);
    echo "</pre>";
} catch (PDOException $e) {
    echo "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}