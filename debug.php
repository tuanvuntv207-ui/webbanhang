<?php
session_start();
require_once 'app/models/ProductModel.php';

echo "<h2>🔍 KIỂM TRA DỮ LIỆU SẢN PHẨM</h2>";

// Kiểm tra session
if (isset($_SESSION['products']) && count($_SESSION['products']) > 0) {
    echo "<h3>Dữ liệu trong session:</h3>";
    foreach ($_SESSION['products'] as $p) {
        echo "ID: " . $p->getID() . "<br>";
        echo "Tên: " . $p->getName() . "<br>";
        echo "Ảnh lưu trong session: " . $p->getImage() . "<br>";
        echo "---<br>";
    }
} else {
    echo "<p style='color:red'>❌ Không có sản phẩm trong session!</p>";
}

// Kiểm tra file JSON nếu dùng
$jsonFile = __DIR__ . '/products.json';
if (file_exists($jsonFile)) {
    echo "<h3>Dữ liệu trong file JSON:</h3>";
    $content = file_get_contents($jsonFile);
    echo "<pre>" . htmlspecialchars($content) . "</pre>";
} else {
    echo "<p>Không tìm thấy file products.json</p>";
}

// Kiểm tra thư mục uploads
$uploadDir = __DIR__ . '/uploads/';
echo "<h3>Thư mục uploads ($uploadDir):</h3>";
if (is_dir($uploadDir)) {
    $files = scandir($uploadDir);
    echo "<ul>";
    foreach ($files as $file) {
        if ($file != '.' && $file != '..') {
            echo "<li>$file</li>";
        }
    }
    echo "</ul>";
} else {
    echo "<p style='color:red'>❌ Thư mục uploads không tồn tại!</p>";
}

echo "<br><a href='/project1/Product/list'>Quay lại danh sách</a>";
?>