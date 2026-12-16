<?php
require_once __DIR__ . "/dao/StudentDAO.php";

$studentDAO = new StudentDAO();
$message = "";
$studentCode = $fullName = $phone = "";
$gender = "Nam";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $studentCode = trim($_POST["studentCode"] ?? "");
    $fullName = trim($_POST["fullName"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $gender = $_POST["gender"] ?? "";

    if ($studentCode === "" || $fullName === "") {
        $message = "Mã sinh viên và họ tên không được để trống.";
    } elseif (!in_array($gender, ["Nam", "Nữ"], true)) {
        $message = "Giới tính không hợp lệ.";
    } elseif ($phone !== "" && !preg_match('/^[0-9]{9,11}$/', $phone)) {
        $message = "Số điện thoại phải gồm 9 đến 11 chữ số.";
    } elseif ($studentDAO->codeExists($studentCode)) {
        $message = "Mã sinh viên đã tồn tại.";
    } else {
        $student = new Student($studentCode, $fullName, $phone === "" ? null : $phone, $gender);
        if ($studentDAO->insert($student)) {
            header("Location: student_index.php");
            exit;
        } else {
            $message = "Thêm sinh viên thất bại!";
        }
    }
}

require_once __DIR__ . "/includes/header.php";
?>
<div class="container mt-4">
    <h2>Thêm sinh viên</h2>

    <?php if ($message !== "") { ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
    <?php } ?>

    <form method="post">
        <div class="mb-3">
            <label>Mã sinh viên</label>
            <input type="text" name="studentCode" class="form-control" value="<?= htmlspecialchars($studentCode) ?>" required>
        </div>
        <div class="mb-3">
            <label>Họ và tên</label>
            <input type="text" name="fullName" class="form-control" value="<?= htmlspecialchars($fullName) ?>" required>
        </div>
        <div class="mb-3">
            <label>Số điện thoại</label>
            <input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($phone) ?>">
        </div>
        <div class="mb-3">
            <label>Giới tính</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nam" <?= $gender == "Nam" ? "checked" : "" ?>>
                <label class="form-check-label">Nam</label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="gender" value="Nữ" <?= $gender == "Nữ" ? "checked" : "" ?>>
                <label class="form-check-label">Nữ</label>
            </div>
        </div>
        <button class="btn btn-primary">Lưu</button>
        <a href="student_index.php" class="btn btn-secondary">Quay lại</a>
    </form>
</div>
<?php require_once __DIR__ . "/includes/footer.php"; ?>