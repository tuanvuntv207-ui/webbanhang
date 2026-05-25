<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thanh toán - Fashion Admin</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 500px; margin: auto; background: white; border-radius: 16px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        input, textarea { width: 100%; padding: 10px; margin: 8px 0; border-radius: 8px; border: 1px solid #ddd; }
        button { background: #2ecc71; color: white; padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; width: 100%; }
        button:hover { background: #27ae60; }
    </style>
</head>
<body>
<div class="container">
    <h2>🛒 Thông tin đặt hàng</h2>
    <form method="POST" action="/project1/Product/processCheckout">
        <label>Họ tên:</label>
        <input type="text" name="name" required>
        
        <label>Số điện thoại:</label>
        <input type="text" name="phone" required>
        
        <label>Địa chỉ giao hàng:</label>
        <textarea name="address" rows="3" required></textarea>
        
        <button type="submit">Đặt hàng</button>
    </form>
    <p style="text-align:center; margin-top:20px;"><a href="/project1/Product/cart">← Quay lại giỏ hàng</a></p>
</div>
</body>
</html>