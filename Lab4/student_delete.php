<?php
require_once __DIR__ . "/dao/StudentDAO.php";


if ($_SERVER["REQUEST_METHOD"] !== "POST" || !isset($_POST["id"])) {
    header("Location: student_index.php");
    exit;
}

$id = (int)$_POST["id"];
$studentDAO = new StudentDAO();

// Kiểm tra sinh viên có tồn tại không
if ($id <= 0 || $studentDAO->getById($id) == null) {
    header("Location: student_index.php?error=" . urlencode("Không tìm thấy sinh viên cần xóa!"));
    exit;
}

if ($studentDAO->delete($id)) {
    header("Location: student_index.php");
} else {
    header("Location: student_index.php?error=" . urlencode("Xóa sinh viên thất bại!"));
}
exit;