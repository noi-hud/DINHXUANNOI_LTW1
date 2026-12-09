<?php
$errors = [];
$fullname = $age = $email = $gender = $mclass = "";
$genderText = "";
$classes = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname = trim($_POST['fullname'] ?? '');
    $age = $_POST['age'] ?? '';
    $email = trim($_POST['email'] ?? '');
    $gender = $_POST['gender'] ?? '';
    $mclass = $_POST['mclass'] ?? '';

    if (empty($fullname)) {
        $errors[] = "Họ và tên không được để trống.";
    } elseif (mb_strlen($fullname) < 5) {
        $errors[] = "Họ và tên phải có ít nhất 5 ký tự.";
    }

    $ageOk = filter_var($age, FILTER_VALIDATE_INT, ["options" => ["min_range" => 18, "max_range" => 60]]);
    if ($ageOk === false) {
        $errors[] = "Tuổi phải là số nguyên từ 18 đến 60.";
    }

    if (empty($email)) {
        $errors[] = "Email không được để trống.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Email không hợp lệ.";
    }

    if (!in_array($gender, ["1", "2", "3"], true)) {
        $errors[] = "Vui lòng chọn giới tính hợp lệ.";
    }

    if (!in_array($mclass, $classes, true)) {
        $errors[] = "Vui lòng chọn lớp hợp lệ.";
    }

    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}

require __DIR__ . "/includes/header.php";
?>

<main class="container">
    <section class="form-box">
        <h2>Thông tin sinh viên</h2>
        <form action="form-post.php" method="post">
            <div class="form-group">
                <label for="fullname">Họ và tên</label>
                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>" required>
            </div>
            <div class="form-group">
                <label for="age">Tuổi</label>
                <input type="number" id="age" name="age" value="<?= htmlspecialchars($age) ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?= htmlspecialchars($email) ?>" required>
            </div>
            <div class="form-group">
                <label>Giới tính:</label>
                <label class="inline"><input type="radio" name="gender" value="1" <?= ($gender == "1" || $gender == "") ? "checked" : "" ?>> Nam</label>
                <label class="inline"><input type="radio" name="gender" value="2" <?= $gender == "2" ? "checked" : "" ?>> Nữ</label>
                <label class="inline"><input type="radio" name="gender" value="3" <?= $gender == "3" ? "checked" : "" ?>> Khác</label>
            </div>
            <div class="form-group">
                <label for="mclass">Lớp</label>
                <select id="mclass" name="mclass">
                    <?php foreach ($classes as $c) { ?>
                        <option value="<?= $c ?>" <?= $mclass == $c ? "selected" : "" ?>><?= $c ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Gửi</button>
                <button type="reset" class="btn btn-gray">Làm lại</button>
            </div>
        </form>
    </section>

    <?php if ($_SERVER['REQUEST_METHOD'] === 'POST'): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php else: ?>
            <div class="card">
                <div class="card-header">Thông tin đã nhập</div>
                <div class="card-body">
                    <table class="info-table">
                        <tr><th>Họ và tên</th><td><?= htmlspecialchars($fullname) ?></td></tr>
                        <tr><th>Tuổi</th><td><?= htmlspecialchars($age) ?></td></tr>
                        <tr><th>Email</th><td><?= htmlspecialchars($email) ?></td></tr>
                        <tr><th>Giới tính</th><td><?= $genderText ?></td></tr>
                        <tr><th>Lớp</th><td><?= htmlspecialchars($mclass) ?></td></tr>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>