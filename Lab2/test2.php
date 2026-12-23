<?php
// ===== Mảng menu =====
$menus = ["Trang chủ", "Sản phẩm", "Thương hiệu", "Báo giá", "Liên hệ"];

// ===== Mảng nhiều chiều: sản phẩm (ít nhất 8) =====
$products = [
    ["name" => "Gạo ST25 túi 5kg",          "price" => 185000],
    ["name" => "Dầu ăn Simply chai 2 lít",  "price" => 89000],
    ["name" => "Sữa tươi Vinamilk 1 lít",   "price" => 34500],
    ["name" => "Mì Hảo Hảo thùng 30 gói",   "price" => 112000],
    ["name" => "Nước mắm Nam Ngư 750ml",    "price" => 42000],
    ["name" => "Cà phê G7 hộp 18 gói",      "price" => 58000],
    ["name" => "Nước giặt OMO 3,6kg",       "price" => 215000],
    ["name" => "Trứng gà vỉ 10 quả",        "price" => 36000],
];

// ===== Mảng thương hiệu (ít nhất 6) =====
$brands = ["Vinamilk", "Masan", "Unilever", "P&G", "Nestlé", "Acecook"];

// ===== Dữ liệu cho Form báo giá =====
$categories = ["Thực phẩm khô", "Đồ uống", "Gia dụng", "Sữa và bánh kẹo", "Hàng tươi sống"];
$methods    = ["Email", "Điện thoại", "Zalo"];
?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>eMarket - Siêu thị tiện lợi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        /* ===== CSS thuần ===== */
        body {
            background: #f5f9f5;
        }

        .banner {
            background: linear-gradient(90deg, #198754, #20c997);
            color: #fff;
            padding: 50px 0;
        }

        .banner img {
            max-width: 100%;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0, 0, 0, .25);
        }

        .product-card {
            transition: .3s;
        }

        .product-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, .18);
        }

        .price {
            color: #dc3545;
            font-weight: bold;
            font-size: 1.15rem;
        }

        .brand-box {
            background: #fff;
            padding: 25px 10px;
            border-radius: 10px;
            text-align: center;
            font-weight: bold;
            color: #198754;
            border: 2px solid #d1e7dd;
            transition: .3s;
        }

        .brand-box:hover {
            background: #198754;
            color: #fff;
            transform: scale(1.05);
        }

        footer {
            background: #212529;
            color: #adb5bd;
        }

        footer h5 {
            color: #fff;
        }
    </style>
</head>

<body>

    <!-- ===== 1. Navbar ===== -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-success">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="#">
                <img src="images/logo.png" alt="Logo" width="36" height="36" class="me-2">
                eMarket
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav ms-auto">
                    <?php foreach ($menus as $i => $menu) { ?>
                        <li class="nav-item">
                            <a class="nav-link <?= $i === 0 ? "active" : "" ?>" href="#"><?= $menu ?></a>
                        </li>
                    <?php } ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ===== 2. Banner ===== -->
    <section class="banner">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-md-6">
                    <h1 class="fw-bold">Siêu thị eMarket</h1>
                    <p class="lead">Hàng hóa tươi ngon, giá tốt mỗi ngày. Mua sắm nhanh chóng, giao hàng tận nhà.</p>
                    <a href="#products" class="btn btn-light btn-lg">Mua sắm ngay</a>
                </div>
                <div class="col-md-6 text-center">
                    <img src="images/banner.jpg" alt="Banner eMarket">
                </div>
            </div>
        </div>
    </section>

    <!-- ===== 3. Danh sách sản phẩm ===== -->
    <section class="container my-5" id="products">
        <h2 class="text-center text-success mb-2">Sản phẩm nổi bật</h2>
        <p class="text-center text-muted mb-4">Hiện có <strong><?= count($products) ?></strong> sản phẩm</p>

        <!-- Điện thoại: 1 cột | Tablet (md): 2 cột | Máy tính (lg): 4 cột -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-4 g-4">
            <?php foreach ($products as $product) { ?>
                <div class="col">
                    <div class="card h-100 product-card">
                        <img src="images/default-product.jpg" class="card-img-top" alt="<?= $product["name"] ?>">
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title"><?= $product["name"] ?></h6>
                            <p class="price mt-auto"><?= number_format($product["price"], 0, ",", ".") ?> đ</p>
                            <div class="d-flex gap-2">
                                <a href="#" class="btn btn-outline-success btn-sm flex-fill">Xem chi tiết</a>
                                <a href="#" class="btn btn-success btn-sm flex-fill">Mua ngay</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- ===== 4. Thương hiệu nổi bật ===== -->
    <section class="container my-5">
        <h2 class="text-center text-success mb-4">Thương hiệu nổi bật</h2>
        <div class="row g-3">
            <?php foreach ($brands as $brand) { ?>
                <div class="col-6 col-md-4 col-lg-2">
                    <div class="brand-box"><?= $brand ?></div>
                </div>
            <?php } ?>
        </div>
    </section>

    <!-- ===== 5. Form đăng ký nhận báo giá ===== -->
    <section class="container my-5" style="max-width: 650px;">
        <div class="card shadow">
            <div class="card-header bg-success text-white">
                <h4 class="mb-0">Đăng ký nhận báo giá</h4>
            </div>
            <div class="card-body">
                <form action="#" method="post">
                    <div class="mb-3">
                        <label class="form-label" for="fullname">Họ và tên</label>
                        <input type="text" class="form-control" id="fullname" name="fullname">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="email">Email</label>
                        <input type="email" class="form-control" id="email" name="email">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="phone">Số điện thoại</label>
                        <input type="text" class="form-control" id="phone" name="phone">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="category">Danh mục sản phẩm quan tâm</label>
                        <select class="form-select" id="category" name="category">
                            <?php foreach ($categories as $category) { ?>
                                <option><?= $category ?></option>
                            <?php } ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label d-block">Hình thức nhận báo giá</label>
                        <?php foreach ($methods as $i => $method) { ?>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="method"
                                       id="method<?= $i ?>" value="<?= $method ?>" <?= $i === 0 ? "checked" : "" ?>>
                                <label class="form-check-label" for="method<?= $i ?>"><?= $method ?></label>
                            </div>
                        <?php } ?>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" for="message">Nội dung yêu cầu</label>
                        <textarea class="form-control" id="message" name="message" rows="4"></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Gửi yêu cầu</button>
                    <button type="reset" class="btn btn-secondary">Làm mới</button>
                </form>
            </div>
        </div>
    </section>

    <!-- ===== 6. Footer ===== -->
    <footer class="py-4 mt-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <h5>eMarket - Siêu thị tiện lợi</h5>
                    <p class="mb-0">Cam kết hàng chính hãng, giá tốt, giao nhanh trong ngày.</p>
                </div>
                <div class="col-md-6">
                    <h5>Liên hệ</h5>
                    <p class="mb-1">Địa chỉ: 123 Đường ố, TP. Buôn Ma Thuột, Đắk Lắk</p>
                    <p class="mb-1">Điện thoại: 0941291665</p>
                    <p class="mb-0">Email: lienhe@emarket.vn</p>
                </div>
            </div>
            <hr>
            <p class="text-center mb-0">&copy; 2026 eMarket. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
