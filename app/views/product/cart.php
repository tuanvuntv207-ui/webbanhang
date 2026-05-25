<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Giỏ hàng - Fashion Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 900px; margin: auto; background: white; border-radius: 24px; padding: 30px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #eee; text-align: left; }
        .btn { padding: 10px 20px; border-radius: 30px; text-decoration: none; display: inline-block; margin-top: 20px; margin-right: 10px; }
        .btn-primary { background: #e67e22; color: white; }
        .btn-secondary { background: #2c3e50; color: white; }
        .total { font-size: 18px; font-weight: bold; text-align: right; margin-top: 20px; }
    </style>
</head>
<body>
<div class="container">
    <h1>🛒 Giỏ hàng của bạn</h1>
    <?php if (empty($cart)): ?>
        <p>Giỏ hàng trống.</p>
    <?php else: ?>
        <table>
            <tr><th>Ảnh</th><th>Tên</th><th>Giá</th><th>Số lượng</th><th>Thành tiền</th></tr>
            <?php $total = 0; ?>
            <?php foreach ($cart as $id => $item): ?>
                <?php $sub = $item['price'] * $item['quantity']; $total += $sub; ?>
                <tr>
                    <td><?php if (!empty($item['image'])) echo '<img src="/project1/'.$item['image'].'" width="50">'; else echo '📷'; ?></td>
                    <td><?php echo htmlspecialchars($item['name']); ?></td>
                    <td><?php echo number_format($item['price'],0,',','.'); ?>đ</td>
                    <td><?php echo $item['quantity']; ?></td>
                    <td><?php echo number_format($sub,0,',','.'); ?>đ</td>
                </tr>
            <?php endforeach; ?>
            <tr><td colspan="4"><strong>Tổng cộng</strong></td><td><strong><?php echo number_format($total,0,',','.'); ?>đ</strong></td></tr>
        </table>
        <a href="/project1/Product/checkout" class="btn btn-primary">Thanh toán</a>
    <?php endif; ?>
    <a href="/project1/Product/list" class="btn btn-secondary">Tiếp tục mua sắm</a>
</div>
</body>
</html>