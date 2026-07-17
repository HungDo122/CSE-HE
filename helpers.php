<?php
function lineTotal(array $product): int {
    return $product['price'] * $product['qty'];
}
function inventoryValue(array $products): int {
    $total = 0;
    foreach ($products as $p) {
        $total += lineTotal($p);
    }
    return $total;
}
function findProductBySku(array $products, string $sku): ?array {
    foreach ($products as $p) {
        if ($p['sku'] === $sku) {
            return $p;
        }
    }
    return null;
}
function countByCategory(array $products, int $categoryId): int {
    $count = 0;
    foreach ($products as $p) {
        if ($p['category_id'] === $categoryId) {
            $count++;
        }
    }
    return $count;
}
function stockLevel(array $product): string {
    if ($product['qty'] >= 5) {
        return "Du";
    } elseif ($product['qty'] >= 2) {
        return "Sap het";
    } else {
        return "Can nhap";
    }
}
// CÁC HÀM MỞ RỘNG (Nhiệm vụ về nhà)
function filterByCategory(array $products, ?int $categoryId): array {
    if ($categoryId === null) {
        return $products; // Trả về toàn bộ nếu không lọc
    }
    $filtered = [];
    foreach ($products as $p) {
        if ($p['category_id'] === $categoryId) {
            $filtered[] = $p;
        }
    }
    return $filtered;
}
function rankInventory(int $totalValue): string {
    if ($totalValue < 15000000) {
        return "Nho";
    } elseif ($totalValue < 35000000) {
        return "Trung binh";
    } else {
        return "Lon";
    }
}
function renderProductRows(array $products, array $categoryMap): void {
    foreach ($products as $p) {
        $catName = isset($categoryMap[$p['category_id']]) ? $categoryMap[$p['category_id']] : 'N/A';
        
        echo "<tr>";
        echo "<td>" . htmlspecialchars($p['sku']) . "</td>";
        echo "<td>" . htmlspecialchars($p['name']) . "</td>";
        echo "<td>" . htmlspecialchars($catName) . "</td>";
        echo "<td>" . number_format($p['price'], 0, ',', '.') . "</td>";
        echo "<td>" . $p['qty'] . "</td>";
        echo "<td>" . stockLevel($p) . "</td>"; 
        echo "<td>" . number_format(lineTotal($p), 0, ',', '.') . "</td>";
        echo "</tr>";
    }
}