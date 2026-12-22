<?php
$conn = new PDO("sqlite:" . __DIR__ . "/data/student_db.sqlite");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$conn->exec("CREATE TABLE IF NOT EXISTS students (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    studentcode TEXT NOT NULL UNIQUE,
    fullname TEXT NOT NULL,
    phone TEXT,
    gender TEXT NOT NULL,
    created_at TEXT NOT NULL DEFAULT CURRENT_TIMESTAMP
)");

$conn->exec("INSERT OR IGNORE INTO students (studentcode, fullname, phone, gender) VALUES
 ('SV001', 'Nguyễn Văn An', '0901234561', 'Nam'),
 ('SV002', 'Trần Thị Bình', '0901234562', 'Nữ'),
 ('SV003', 'Lê Văn Minh', '0901234563', 'Nam'),
 ('SV004', 'Phạm Thị Lan', '0901234564', 'Nữ'),
 ('SV005', 'Hoàng Văn Nam', '0901234565', 'Nam')");
echo "Đã tạo bảng và dữ liệu mẫu!";