<?php
require_once('app/config/database.php');
require_once('app/models/ProductModel.php');
require_once('app/models/CategoryModel.php');

class ProductController {
    private $productModel;
    private $categoryModel;
    private $db;

    public function __construct() {
        $database = new Database();
        $this->db = $database->getConnection();
        $this->productModel = new ProductModel($this->db);
        $this->categoryModel = new CategoryModel($this->db);
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    // ==================== DANH SÁCH SẢN PHẨM ====================
    public function index() {
        $products = $this->productModel->getProducts();
        include 'app/views/product/list.php';
    }
    public function list() {
        $this->index();
    }

    // ==================== THÊM SẢN PHẨM ====================
    public function add() {
        $categories = $this->categoryModel->getCategories();
        include 'app/views/product/add.php';
    }

    public function save() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'] ?? '';
            $description = $_POST['description'] ?? '';
            $price = (float)($_POST['price'] ?? 0);
            $category_id = $_POST['category_id'] ?? null;
            $image = '';

            // Upload ảnh
            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/";
                if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
                $image = $target_dir . time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $image);
            }

            $errors = [];
            if (empty($name)) $errors[] = 'Tên không được trống';
            elseif (strlen($name) < 10 || strlen($name) > 100) $errors[] = 'Tên phải 10-100 ký tự';
            if ($price <= 0) $errors[] = 'Giá phải lớn hơn 0';
            if (!$image) $errors[] = 'Vui lòng chọn ảnh';

            if (empty($errors)) {
                $this->productModel->addProduct($name, $description, $price, $category_id, $image);
                header('Location: /project1/Product/list');
                exit();
            }
            // Nếu lỗi, gửi lại form
            $categories = $this->categoryModel->getCategories();
            include 'app/views/product/add.php';
        }
    }

    // ==================== SỬA SẢN PHẨM ====================
    public function edit($id) {
        $product = $this->productModel->getProductById($id);
        $categories = $this->categoryModel->getCategories();
        if ($product) {
            include 'app/views/product/edit.php';
        } else {
            echo "Không tìm thấy sản phẩm";
        }
    }

    public function update() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $id = $_POST['id'];
            $name = $_POST['name'];
            $description = $_POST['description'];
            $price = (float)$_POST['price'];
            $category_id = $_POST['category_id'];
            $image = $_POST['old_image'] ?? '';

            if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
                $target_dir = "uploads/";
                $image = $target_dir . time() . '_' . basename($_FILES['image']['name']);
                move_uploaded_file($_FILES['image']['tmp_name'], $image);
            }

            $this->productModel->updateProduct($id, $name, $description, $price, $category_id, $image);
            header('Location: /project1/Product/list');
            exit();
        }
    }

    // ==================== XÓA SẢN PHẨM ====================
    public function delete($id) {
        $this->productModel->deleteProduct($id);
        header('Location: /project1/Product/list');
        exit();
    }

    // ==================== GIỎ HÀNG ====================
    public function addToCart($id) {
        $product = $this->productModel->getProductById($id);
        if ($product) {
            if (!isset($_SESSION['cart'])) $_SESSION['cart'] = [];
            if (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity']++;
            } else {
                $_SESSION['cart'][$id] = [
                    'name' => $product->name,
                    'price' => $product->price,
                    'quantity' => 1,
                    'image' => $product->image
                ];
            }
        }
        header('Location: /project1/Product/cart');
        exit();
    }

    public function cart() {
        $cart = isset($_SESSION['cart']) ? $_SESSION['cart'] : [];
        include 'app/views/product/cart.php';
    }

    // ==================== THANH TOÁN ====================
    public function checkout() {
        include 'app/views/product/checkout.php';
    }

    public function processCheckout() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $name = $_POST['name'];
            $phone = $_POST['phone'];
            $address = $_POST['address'];

            if (empty($_SESSION['cart'])) {
                echo "Giỏ hàng trống!";
                return;
            }

            $this->db->beginTransaction();
            try {
                // Lưu đơn hàng
                $stmt = $this->db->prepare("INSERT INTO orders (name, phone, address) VALUES (?, ?, ?)");
                $stmt->execute([$name, $phone, $address]);
                $order_id = $this->db->lastInsertId();

                // Lưu chi tiết đơn hàng
                foreach ($_SESSION['cart'] as $product_id => $item) {
                    $stmt = $this->db->prepare("INSERT INTO order_details (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
                    $stmt->execute([$order_id, $product_id, $item['quantity'], $item['price']]);
                }

                unset($_SESSION['cart']);
                $this->db->commit();
                header('Location: /project1/Product/orderConfirmation');
                exit();
            } catch (Exception $e) {
                $this->db->rollBack();
                echo "Lỗi: " . $e->getMessage();
            }
        }
    }

    public function orderConfirmation() {
        include 'app/views/product/orderConfirmation.php';
    }
}
?>