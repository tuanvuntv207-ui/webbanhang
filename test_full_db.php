<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>Kiểm tra Database</h2>";

// 1. Kết nối
require_once 'app/config/database.php';
$db = (new Database())->getConnection();

if (!$db) {
    die("❌ Không kết nối được database");
}
echo "✅ Kết nối thành công.<br>";

// 2. Kiểm tra bảng products
try {
    $stmt = $db->query("SHOW TABLES LIKE 'products'");
    if ($stmt->rowCount() == 0) {
        echo "❌ Bảng 'products' chưa tồn tại.<br>";
        // Tạo bảng nếu chưa có
        $db->exec("CREATE TABLE IF NOT EXISTS products (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            description TEXT,
            price DECIMAL(10,2) NOT NULL,
            category_id INT,
            image VARCHAR(255),
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )");
        echo "✅ Đã tạo bảng 'products'.<br>";
    } else {
        echo "✅ Bảng 'products' tồn tại.<br>";
    }
} catch (PDOException $e) {
    echo "Lỗi khi kiểm tra bảng: " . $e->getMessage() . "<br>";
}

// 3. Thử thêm một sản phẩm mẫu (nếu bảng rỗng)
$check = $db->query("SELECT COUNT(*) FROM products")->fetchColumn();
if ($check == 0) {
    $sql = "INSERT INTO products (name, description, price, image) 
            VALUES ('Áo thun test', 'Chất liệu cao cấp', 299000, 'uploads/1778508052_6a01e1141d650.jpeg')";
    $db->exec($sql);
    echo "✅ Đã thêm 1 sản phẩm mẫu.<br>";
} else {
    echo "📦 Bảng products đã có $check sản phẩm.<br>";
}

// 4. Lấy danh sách sản phẩm hiện có
$products = $db->query("SELECT * FROM products")->fetchAll(PDO::FETCH_ASSOC);
echo "<h3>Danh sách sản phẩm trong database:</h3>";
echo "<pre>";
print_r($products);
echo "</pre>";

// 5. Kiểm tra category
$catCheck = $db->query("SHOW TABLES LIKE 'categories'")->rowCount();
if ($catCheck == 0) {
    echo "❌ Bảng 'categories' chưa có. Bạn có thể tạo sau.<br>";
} else {
    $cats = $db->query("SELECT * FROM categories")->fetchAll();
    echo "<h3>Danh mục:</h3><pre>"; print_r($cats); echo "</pre>";
}
?>