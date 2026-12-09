<?php
require_once __DIR__ . "/classes/Student.php";

$students = [
    new Student("SV001", "Nguyễn Văn A", "Nam", 2005, 8.5, 9.0, 7.5),
    new Student("SV002", "Trần Thị B",   "Nữ",  2004, 9.0, 8.0, 9.5),
    new Student("SV003", "Lê Văn C",     "Nam", 2005, 7.5, 8.0, 8.5),
    new Student("SV004", "Phạm Thị D",   "Nữ",  2006, 6.5, 7.5, 8.0),
    new Student("SV005", "Hoàng Văn E",  "Nam", 2005, 8.0, 8.5, 9.0),
    new Student("SV006", "Vũ Thị F",     "Nữ",  2003, 4.5, 5.0, 5.5),
    new Student("SV007", "Đặng Văn G",   "Nam", 2004, 9.5, 9.0, 9.5),
    new Student("SV008", "Bùi Thị H",    "Nữ",  2006, 7.0, 6.5, 7.5),
    new Student("SV009", "Ngô Văn I",    "Nam", 2005, 5.5, 6.0, 5.0),
    new Student("SV010", "Đỗ Thị K",     "Nữ",  2004, 8.5, 8.0, 7.0),
];

require __DIR__ . "/includes/header.php";
?>

<main class="container">
    <section class="block">
        <h3 class="table-title">Danh sách sinh viên</h3>
        <table class="product-table">
            <thead>
                <tr>
                    <th>Mã SV</th><th>Họ tên</th><th>Giới tính</th><th>Năm sinh</th>
                    <th>HTML</th><th>CSS</th><th>PHP</th><th>Tổng điểm</th>
                    <th>Tuổi</th><th>Xếp loại</th><th>Học bổng</th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($students as $student) {
                    $student->showInfo();
                }
                ?>
            </tbody>
        </table>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>