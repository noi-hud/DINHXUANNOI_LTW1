<?php
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn An",  "Nam", 2005, 8.5, 9.0, 7.5, "CNTT1"),
    new Student("SV002", "Trần Thị Bình",  "Nữ",  2004, 9.0, 8.0, 9.5, "CNTT2"),
    new Student("SV003", "Lê Văn Cường",   "Nam", 2005, 7.5, 8.0, 8.5, "CNTT1"),
    new Student("SV004", "Phạm Thị Dung",  "Nữ",  2006, 6.5, 7.5, 8.0, "CNTT3"),
    new Student("SV005", "Hoàng Văn Em",   "Nam", 2005, 8.0, 8.5, 9.0, "CNTT2"),
    new Student("SV006", "Vũ Thị Phương",  "Nữ",  2003, 4.5, 5.0, 5.5, "CNTT3"),
    new Student("SV007", "Đặng Văn Giang", "Nam", 2004, 9.5, 9.0, 9.5, "CNTT1"),
    new Student("SV008", "Bùi Thị Hoa",    "Nữ",  2006, 7.0, 6.5, 7.5, "CNTT4"),
    new Student("SV009", "Ngô Văn Inh",    "Nam", 2005, 5.5, 6.0, 5.0, "CNTT4"),
    new Student("SV010", "Đỗ Thị Kim",     "Nữ",  2004, 8.5, 8.0, 7.0, "CNTT2"),
];

$classes = ["CNTT1", "CNTT2", "CNTT3", "CNTT4"];
$errors = [];
$searched = false;
$results = [];

$fullname = trim($_GET['fullname'] ?? '');
$gender = $_GET['gender'] ?? '';
$mclass = $_GET['mclass'] ?? '';

if (isset($_GET['search'])) {
    $searched = true;

    if (mb_strlen($fullname) > 50) {
        $errors[] = "Họ tên tìm kiếm tối đa 50 ký tự.";
    }
    if (!in_array($gender, ["", "Nam", "Nữ"], true)) {
        $errors[] = "Giới tính không hợp lệ.";
    }
    if ($mclass !== '' && !in_array($mclass, $classes, true)) {
        $errors[] = "Lớp không hợp lệ.";
    }

    if (count($errors) === 0) {
        foreach ($students as $s) {
            $okName = ($fullname === '') || (mb_stripos($s->fullName, $fullname) !== false);
            $okGender = ($gender === '') || ($s->gender === $gender);
            $okClass = ($mclass === '') || ($s->className === $mclass);

            if ($okName && $okGender && $okClass) {
                $results[] = $s;
            }
        }
    }
}

require __DIR__ . "/includes/header.php";
?>

<main class="container">
    <section class="form-box">
        <h2>Tìm kiếm sinh viên</h2>
        <form action="student-search.php" method="get">
            <div class="form-group">
                <label for="fullname">Họ tên</label>
                <input type="text" id="fullname" name="fullname" value="<?= htmlspecialchars($fullname) ?>">
            </div>
            <div class="form-group">
                <label for="gender">Giới tính</label>
                <select id="gender" name="gender">
                    <option value="">-- Tất cả --</option>
                    <option value="Nam" <?= $gender === "Nam" ? "selected" : "" ?>>Nam</option>
                    <option value="Nữ" <?= $gender === "Nữ" ? "selected" : "" ?>>Nữ</option>
                </select>
            </div>
            <div class="form-group">
                <label for="mclass">Lớp</label>
                <select id="mclass" name="mclass">
                    <option value="">-- Tất cả --</option>
                    <?php foreach ($classes as $c) { ?>
                        <option value="<?= $c ?>" <?= $mclass === $c ? "selected" : "" ?>><?= $c ?></option>
                    <?php } ?>
                </select>
            </div>
            <div class="form-actions">
                <button type="submit" name="search" value="1" class="btn">Tìm kiếm</button>
                <a href="student-search.php" class="btn btn-gray">Xóa lọc</a>
            </div>
        </form>
    </section>

    <?php if ($searched): ?>
        <?php if (count($errors) > 0): ?>
            <div class="alert alert-danger">
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php elseif (count($results) === 0): ?>
            <div class="alert alert-info">Không tìm thấy sinh viên phù hợp.</div>
        <?php else: ?>
            <p class="text-center"><strong>Tìm thấy <?= count($results) ?> sinh viên.</strong></p>
            <section class="block">
                <table class="product-table">
                    <thead>
                        <tr>
                            <th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Năm sinh</th>
                            <th>HTML</th><th>CSS</th><th>PHP</th><th>Tổng điểm</th>
                            <th>Tuổi</th><th>Xếp loại</th><th>Học bổng</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($results as $s) { $s->showInfo(); } ?>
                    </tbody>
                </table>
            </section>
        <?php endif; ?>
    <?php endif; ?>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>