<?php
function formatPrice($price, $currency = "đ", $decimals = 0)
{
    return number_format($price, $decimals, ",", ".") . " $currency";
}

function getTotalQuantity($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'];
    }
    return $total;
}

function getTotalPrice($products)
{
    $total = 0;
    foreach ($products as $product) {
        $total += $product['quantity'] * $product['price'];
    }
    return $total;
}

function showProductTable($products, $tableTitle, $currency = "đ", $decimals = 0)
{
    echo "<h3 class='table-title'>$tableTitle</h3>";
    echo "<table class='product-table'>";
    echo "
        <thead>
            <tr>
                <th width='60'>STT</th>
                <th width='120'>Mã SP</th>
                <th>Tên sản phẩm</th>
                <th width='120'>Số lượng</th>
                <th width='200' class='text-end'>Giá nhập</th>
            </tr>
        </thead>
        <tbody>
    ";

    foreach ($products as $key => $product) {
        echo "<tr>";
        echo "<td>" . ($key + 1) . "</td>";
        echo "<td>{$product['id']}</td>";
        echo "<td>{$product['proname']}</td>";
        echo "<td class='text-center'>{$product['quantity']}</td>";
        echo "<td class='text-end'>" . formatPrice($product['price'], $currency, $decimals) . "</td>";
        echo "</tr>";
    }

    echo "
        </tbody>
        <tfoot>
            <tr>
                <td colspan='3' class='text-end'>Tổng cộng</td>
                <td class='text-center'>" . getTotalQuantity($products) . "</td>
                <td class='text-end'>" . formatPrice(getTotalPrice($products), $currency, $decimals) . "</td>
            </tr>
        </tfoot>
    </table>";
}