<?php
$fullname = $age = $email = $gender = $mclass = "";
$genderText = "";
$classes = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];

if (isset($_GET['fullname'])) {
    $fullname = $_GET['fullname'] ?? '';
    $age = $_GET['age'] ?? '';
    $email = $_GET['email'] ?? '';
    $gender = $_GET['gender'] ?? '';
    $mclass = $_GET['mclass'] ?? '';

    $genderText = ($gender == "1") ? "Nam" : (($gender == "2") ? "Nữ" : "Khác");
}

require __DIR__ . "/includes/header.php";
?>

<main class="container">
    <section class="form-box">
        <h2>Thông tin sinh viên</h2>
        <form action="form-get.php" method="get">
            <div class="form-group">
                <label for="fullname">Họ và tên</label>
                <input type="text" id="fullname" name="fullname" required>
            </div>
            <div class="form-group">
                <label for="age">Tuổi</label>
                <input type="number" id="age" name="age" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label>Giới tính:</label>
                <label class="inline"><input type="radio" name="gender" value="1" checked> Nam</label>
                <label class="inline"><input type="radio" name="gender" value="2"> Nữ</label>
                <label class="inline"><input type="radio" name="gender" value="3"> Khác</label>
            </div>
            <div class="form-group">
                <label for="mclass">Lớp</label>
                <select id="mclass" name="mclass">
                    <?php foreach ($classes as $c) { ?>
                        <option value="<?= $c ?>"><?= $c ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" class="btn">Gửi</button>
                <button type="reset" class="btn btn-gray">Làm lại</button>
            </div>
        </form>
    </section>

    <?php if (isset($_GET['fullname'])): ?>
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
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>