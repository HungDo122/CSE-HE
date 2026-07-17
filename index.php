<?php
require_once 'data.php';

$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['name'];
}

$inventoryValue = 0;
$productCount = count($products);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MiniShop — Catalog (Buoi 1)</title>
    <style>
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f4f4f4; }
        .text-right { text-align: right; }
        .summary { font-weight: bold; font-size: 1.2em; color: #d9534f; }
    </style>
</head>
<body>

    <h1>MiniShop — Catalog (Buoi 1)</h1>

    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th class="text-right">Giá</th>
                <th class="text-right">Số lượng</th>
                <th class="text-right">Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($products as $p): ?>
                <?php 
                 
                    $lineTotal = $p['price'] * $p['qty'];
                  
                    $inventoryValue += $lineTotal;

                 
                    $catName = isset($categoryMap[$p['category_id']]) ? $categoryMap[$p['category_id']] : 'Không xác định';
                ?>
                <tr>
                    <td><?= htmlspecialchars($p['sku']) ?></td>
                    <td><?= htmlspecialchars($p['name']) ?></td>
                    <td><?= htmlspecialchars($catName) ?></td>
                    <td class="text-right"><?= number_format($p['price'], 0, ',', '.') ?> ₫</td>
                    <td class="text-right"><?= $p['qty'] ?></td>
                    <td class="text-right"><?= number_format($lineTotal, 0, ',', '.') ?> ₫</td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="summary">
        <p>So san pham = <?= $productCount ?></p>
        <p>Tong gia tri kho = <?= $inventoryValue ?></p>
    </div>
</body>
</html>
<!-- MS_EXPECT product_count=8 inventory_value=41380000 -->