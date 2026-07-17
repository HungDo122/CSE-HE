<?php
require_once 'data.php';
require_once 'helpers.php';
$categoryMap = [];
foreach ($categories as $cat) {
    $categoryMap[$cat['id']] = $cat['name'];
}
$currentCategoryId = isset($_GET['category_id']) ? (int)$_GET['category_id'] : null;
$displayProducts = filterByCategory($products, $currentCategoryId);
$totalInventoryValue = inventoryValue($products);
$inventoryRank = rankInventory($totalInventoryValue);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>MiniShop — Báo cáo (Buổi 2)</title>
    <style>
        table { border-collapse: collapse; width: 100%; margin-bottom: 20px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
        th { background: #f0f0f0; }
        .nav-links { margin-bottom: 15px; font-weight: bold; }
        .nav-links a { text-decoration: none; padding: 5px 10px; background: #e0e0e0; color: black; border-radius: 4px; }
        .nav-links a:hover { background: #ccc; }
    </style>
</head>
<body>
    <h1>MiniShop — Báo cáo kho</h1>

    <div class="nav-links">
        <a href="index.php">Tất cả</a>
        <a href="index.php?category_id=1">Bàn phím</a>
        <a href="index.php?category_id=2">Chuột</a>
        <a href="index.php?category_id=3">Màn hình</a>
    </div>
    <table>
        <thead>
            <tr>
                <th>SKU</th>
                <th>Tên sản phẩm</th>
                <th>Danh mục</th>
                <th>Giá</th>
                <th>Số lượng</th>
                <th>Mức tồn</th>
                <th>Thành tiền</th>
            </tr>
        </thead>
        <tbody>
            <?php 
                renderProductRows($displayProducts, $categoryMap); 
            ?>
        </tbody>
    </table>

    <p style="font-weight: bold; color: red;">
        Quy mo kho: <?= htmlspecialchars($inventoryRank) ?> 
        (Tổng: <?= number_format($totalInventoryValue, 0, ',', '.') ?>)
    </p>
<h2>Báo cáo theo danh mục</h2>
    <table>
        <thead>
            <tr>
                <th>Danh mục</th>
                <th>Số SP</th>
                <th>Tổng giá trị</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($categories as $cat): ?>
                <?php 
                    $catId = $cat['id'];
                    $spCount = countByCategory($products, $catId);
                    
                    
                    $spInCat = filterByCategory($products, $catId);
                    $catTotalValue = inventoryValue($spInCat);
                ?>
                <tr>
                    <td><?= htmlspecialchars($cat['name']) ?></td>
                    <td><?= $spCount ?></td>
                    <td><?= number_format($catTotalValue, 0, ',', '.') ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <div style="display: none;">
        <?php var_dump(findProductBySku($products, 'MN-02')); ?>
    </div>
</body>
</html>
<!-- MS_EXPECT inventory_value=41380000 rank=Lon -->