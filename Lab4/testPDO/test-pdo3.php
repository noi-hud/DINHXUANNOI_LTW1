<?php
require_once __DIR__ . "/../config/models/student.php";

$keyword = trim($_GET["keyword"] ?? "");
$students = [];
$error = "";
$conn = null;
$stmt = null;

try {
    $conn = new PDO("mysql:host=localhost;port=3306;dbname=dinhxuannoi_mydb1;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($keyword === "") {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id");
    } else {
        // Named parameter :kw  (Positional sẽ là LIKE ? rồi execute(["%$keyword%"]))
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :kw ORDER BY id");
        $stmt->execute([":kw" => "%" . $keyword . "%"]);
    }

    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $s->createdAt = $row["created_at"];
        $students[] = $s;
    }
} catch (PDOException $e) {
    $error = "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách sinh viên</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width: 800px">
    <h4>DANH SÁCH SINH VIÊN</h4>

    <form method="get" class="d-flex gap-2 my-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <?php if ($error): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <p class="small">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table">
        <thead>
            <tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Điện thoại</th><th>Giới tính</th></tr>
        </thead>
        <tbody>
        <?php foreach ($students as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($s->studentCode) ?></td>
                <td><?= htmlspecialchars($s->fullName) ?></td>
                <td><?= htmlspecialchars($s->phone ?? "") ?></td>
                <td><?= htmlspecialchars($s->gender) ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>