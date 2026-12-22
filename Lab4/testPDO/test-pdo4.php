<?php
require_once __DIR__ . "/../config/models/student.php";

$keyword = trim($_GET["keyword"] ?? "");
$action  = $_GET["action"] ?? "";      // add | edit
$msg = "";
$type = "success";
$students = [];
$edit = null;
$conn = null;
$stmt = null;

try {
    $conn = new PDO("mysql:host=localhost;port=3306;dbname=dinhxuannoi_mydb1;charset=utf8mb4", "root", "");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $do = $_POST["do"] ?? "";
        $phone = trim($_POST["phone"] ?? "") ?: null;

        if ($do === "add") {
            $stmt = $conn->prepare("INSERT INTO students (studentcode, fullname, phone, gender)
                                    VALUES (:code, :name, :phone, :gender)");
            $stmt->execute([
                ":code" => trim($_POST["studentcode"]), ":name" => trim($_POST["fullname"]),
                ":phone" => $phone, ":gender" => $_POST["gender"],
            ]);
            $msg = "Thêm sinh viên thành công!";
            $action = "";
        } elseif ($do === "update") {
            $stmt = $conn->prepare("UPDATE students SET studentcode = :code, fullname = :name,
                                    phone = :phone, gender = :gender WHERE id = :id");
            $stmt->execute([
                ":code" => trim($_POST["studentcode"]), ":name" => trim($_POST["fullname"]),
                ":phone" => $phone, ":gender" => $_POST["gender"], ":id" => (int)$_POST["id"],
            ]);
            $msg = "Cập nhật sinh viên thành công!";
            $action = "";
        } elseif ($do === "delete") {
            $stmt = $conn->prepare("DELETE FROM students WHERE id = :id");
            $stmt->execute([":id" => (int)$_POST["id"]]);
            $msg = "Xóa sinh viên thành công!";
        }
    }

    if ($action === "edit") {
        $stmt = $conn->prepare("SELECT * FROM students WHERE id = :id");
        $stmt->execute([":id" => (int)($_GET["id"] ?? 0)]);
        $edit = $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    if ($keyword === "") {
        $stmt = $conn->query("SELECT * FROM students ORDER BY id");
    } else {
        $stmt = $conn->prepare("SELECT * FROM students WHERE fullname LIKE :kw ORDER BY id");
        $stmt->execute([":kw" => "%" . $keyword . "%"]);
    }
    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        $s = new Student($row["studentcode"], $row["fullname"], $row["phone"], $row["gender"]);
        $s->id = (int)$row["id"];
        $students[] = $s;
    }
} catch (PDOException $e) {
    $type = "danger";
    $msg = ($e->getCode() == 23000) ? "Mã sinh viên đã tồn tại!" : "Lỗi: " . $e->getMessage();
} finally {
    $stmt = null;
    $conn = null;
}
$showForm = ($action === "add") || ($action === "edit" && $edit);
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Quản lý sinh viên (PDO)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-4" style="max-width: 800px">
    <div class="d-flex justify-content-between align-items-center">
        <h4>DANH SÁCH SINH VIÊN</h4>
        <a href="?action=add" class="btn btn-success">+ Thêm sinh viên</a>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-<?= $type ?> mt-3"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <?php if ($showForm): $isEdit = ($action === "edit"); ?>
    <form method="post" class="card card-body my-3">
        <h5><?= $isEdit ? "Sửa sinh viên" : "Thêm sinh viên" ?></h5>
        <input type="hidden" name="do" value="<?= $isEdit ? "update" : "add" ?>">
        <input type="hidden" name="id" value="<?= $isEdit ? (int)$edit["id"] : 0 ?>">
        <div class="mb-2"><label class="form-label">Mã SV</label>
            <input name="studentcode" class="form-control" required maxlength="20"
                   value="<?= htmlspecialchars($edit["studentcode"] ?? "") ?>"></div>
        <div class="mb-2"><label class="form-label">Họ tên</label>
            <input name="fullname" class="form-control" required maxlength="100"
                   value="<?= htmlspecialchars($edit["fullname"] ?? "") ?>"></div>
        <div class="mb-2"><label class="form-label">Điện thoại</label>
            <input name="phone" class="form-control" maxlength="20"
                   value="<?= htmlspecialchars($edit["phone"] ?? "") ?>"></div>
        <div class="mb-3"><label class="form-label">Giới tính</label>
            <select name="gender" class="form-select">
                <?php foreach (["Nam", "Nữ"] as $g): ?>
                    <option <?= (($edit["gender"] ?? "Nam") === $g) ? "selected" : "" ?>><?= $g ?></option>
                <?php endforeach; ?>
            </select></div>
        <div>
            <button class="btn btn-primary">Lưu</button>
            <a href="test-pdo4.php" class="btn btn-secondary">Hủy</a>
        </div>
    </form>
    <?php endif; ?>

    <form method="get" class="d-flex gap-2 my-3">
        <input type="text" name="keyword" class="form-control" placeholder="Nhập họ tên..."
               value="<?= htmlspecialchars($keyword) ?>">
        <button class="btn btn-primary text-nowrap">Tìm kiếm</button>
    </form>

    <p class="small">Tìm thấy <?= count($students) ?> sinh viên</p>

    <table class="table">
        <thead><tr><th>STT</th><th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Thao tác</th></tr></thead>
        <tbody>
        <?php foreach ($students as $i => $s): ?>
            <tr>
                <td><?= $i + 1 ?></td>
                <td><?= htmlspecialchars($s->studentCode) ?></td>
                <td><?= htmlspecialchars($s->fullName) ?></td>
                <td><?= htmlspecialchars($s->gender) ?></td>
                <td class="d-flex gap-1">
                    <a href="?action=edit&id=<?= $s->id ?>" class="btn btn-warning btn-sm">Sửa</a>
                    <form method="post" onsubmit="return confirm('Xóa sinh viên này?')">
                        <input type="hidden" name="do" value="delete">
                        <input type="hidden" name="id" value="<?= $s->id ?>">
                        <button class="btn btn-danger btn-sm">Xóa</button>
                    </form>
                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>
</body>
</html>