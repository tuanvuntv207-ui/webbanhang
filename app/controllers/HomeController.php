<?php
class HomeController {
    
    // Action mặc định: http://project1.test/ hoặc http://project1.test/home
    public function index() {
        echo "<h1>Trang chủ</h1>";
        echo "<p>Chào mừng bạn đến với ứng dụng PHP!</p>";
    }
    
    // Action: http://project1.test/home/about
    public function about() {
        echo "<h1>Giới thiệu</h1>";
        echo "<p>Đây là trang giới thiệu về chúng tôi.</p>";
    }
    
    // Action có tham số: http://project1.test/home/user/123
    public function user($id) {
        echo "<h1>Thông tin người dùng</h1>";
        echo "<p>ID người dùng: " . htmlspecialchars($id) . "</p>";
    }
    
    // Action nhiều tham số: http://project1.test/home/product/5/laptop
    public function product($id, $name) {
        echo "<h1>Chi tiết sản phẩm</h1>";
        echo "<p>ID: " . htmlspecialchars($id) . "</p>";
        echo "<p>Tên: " . htmlspecialchars($name) . "</p>";
    }
}