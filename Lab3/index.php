<?php
require_once __DIR__ . "/functions/common.php";

$products_C1 = [
    ["id" => "LT001", "proname" => "Dell Inspiron 15",    "quantity" => 10, "price" => 16500000],
    ["id" => "LT002", "proname" => "HP Pavilion 14",      "quantity" => 8,  "price" => 17200000],
    ["id" => "LT003", "proname" => "Asus Vivobook 14",    "quantity" => 12, "price" => 13490000],
    ["id" => "LT004", "proname" => "Lenovo IdeaPad 3",    "quantity" => 15, "price" => 12990000],
    ["id" => "LT005", "proname" => "Acer Aspire 5",       "quantity" => 9,  "price" => 14500000],
    ["id" => "LT006", "proname" => "MSI Modern 14",       "quantity" => 6,  "price" => 15900000],
    ["id" => "LT007", "proname" => "MacBook Air M1",      "quantity" => 5,  "price" => 21900000],
    ["id" => "LT008", "proname" => "Dell Vostro 3510",    "quantity" => 7,  "price" => 15200000],
    ["id" => "LT009", "proname" => "HP 15s",              "quantity" => 11, "price" => 12400000],
    ["id" => "LT010", "proname" => "Asus TUF Gaming F15", "quantity" => 4,  "price" => 22900000],
];

$products_C2 = [
    ["id" => "PK001", "proname" => "Chuột Logitech M331",    "quantity" => 30, "price" => 320000],
    ["id" => "PK002", "proname" => "Bàn phím DareU EK87",    "quantity" => 20, "price" => 690000],
    ["id" => "PK003", "proname" => "Tai nghe Sony WH-CH520", "quantity" => 15, "price" => 1490000],
    ["id" => "PK004", "proname" => "Màn hình LG 24 inch",    "quantity" => 10, "price" => 3290000],
    ["id" => "PK005", "proname" => "Webcam Logitech C270",   "quantity" => 18, "price" => 450000],
    ["id" => "PK006", "proname" => "USB Kingston 64GB",      "quantity" => 50, "price" => 150000],
    ["id" => "PK007", "proname" => "Balo laptop",            "quantity" => 25, "price" => 280000],
    ["id" => "PK008", "proname" => "Đế tản nhiệt",           "quantity" => 22, "price" => 210000],
    ["id" => "PK009", "proname" => "Loa Bluetooth JBL Go 3", "quantity" => 14, "price" => 790000],
    ["id" => "PK010", "proname" => "Ổ cứng SSD 512GB",       "quantity" => 16, "price" => 1190000],
];

require __DIR__ . "/includes/header.php";
?>

<main class="container">
    <section class="block">
        <?php showProductTable($products_C1, "Danh sách Laptop"); ?>
    </section>

    <section class="block">
        <?php showProductTable($products_C2, "Danh sách Phụ kiện", "VNĐ", 2); ?>
    </section>

    <section class="block">
        <h2>Giới thiệu</h2>
        <p>Đẳng cấp tạo nên thương hiệu</p>
    </section>
</main>

<?php require __DIR__ . "/includes/footer.php"; ?>