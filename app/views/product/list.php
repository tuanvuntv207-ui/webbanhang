<style>
/* --- TỔNG HỢP GIAO DIỆN TỐI & VÀNG GOLD LUXURY --- */
@import url('https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;700&display=swap');

body, .container-fluid, .container, html {
    background-color: #151515 !important;
    color: #ffffff !important;
    font-family: 'Montserrat', sans-serif !important;
}

div[class*="p-4"], .card.mb-4, div[class*="header"] {
    background: linear-gradient(135deg, #0a0a0a 0%, #222222 100%) !important;
    border: 1px solid #d4af37 !important;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.6) !important;
}

h1, h2, h3, h4, h5, .h2, .h3, strong {
    color: #d4af37 !important;
    text-transform: uppercase !important;
    letter-spacing: 1px !important;
}

div[class*="col-"] > div, .card.shadow-sm {
    background-color: #1f1f1f !important;
    border: 1px solid #333333 !important;
    border-left: 5px solid #d4af37 !important;
}

.card, div[class*="card"] {
    background: #1c1c1c !important;
    border: 1px solid #2d2d2d !important;
    border-radius: 6px !important;
    transition: all 0.3s ease-in-out !important;
}

.card:hover, div[class*="card"]:hover {
    transform: translateY(-4px) !important;
    border-color: #d4af37 !important;
    box-shadow: 0 10px 25px rgba(212, 175, 55, 0.2) !important;
}

/* ==================== CHỈNH SỬA TÊN SẢN PHẨM THÀNH MÀU TRẮNG SÁNG ==================== */
.card-title, 
.card-title a,
div[class*="card"] h4, 
div[class*="card"] h5, 
div[class*="card"] h4 a,
div[class*="card"] h5 a,
div[class*="card"] .h5, 
div[class*="card"] strong, 
div[class*="card"] a {
    color: #ffffff !important; /* Ép hoàn toàn chữ tên sản phẩm sang màu TRẮNG SÁNG */
    font-weight: 700 !important;
    text-decoration: none !important; /* Xóa gạch chân đáng ghét */
    text-shadow: 0 2px 4px rgba(0,0,0,0.9) !important; /* Đổ bóng phía sau giúp chữ nổi bật bần bật */
}

/* Hiệu ứng khi rê chuột vào tên sản phẩm sẽ hơi đổi sang màu vàng nhạt tạo điểm nhấn */
.card-title a:hover, div[class*="card"] h5 a:hover {
    color: #f3cf7a !important;
}
/* ===================================================================================== */

/* Ép mô tả sang màu trắng mờ */
.card-text, 
div[class*="card"] p, 
div[class*="card"] span, 
div[class*="card"] .text-muted {
    color: #b0b0b0 !important;
}

.text-danger, .text-warning, [class*="price"], span[style*="color"] {
    color: #c5a059 !important;
    font-weight: 700 !important;
}

.btn-primary, button[class*="primary"], a[href*="add"] {
    background: linear-gradient(90deg, #b89130 0%, #d4af37 100%) !important;
    color: #000000 !important;
    border: none !important;
    font-weight: bold !important;
}

.btn-warning, a[href*="cart"], .btn-orange {
    background: #252525 !important;
    color: #d4af37 !important;
    border: 1px solid #d4af37 !important;
    font-weight: bold !important;
}

.btn-outline-primary, a[href*="edit"] {
    border: 1px solid #c5a059 !important;
    color: #c5a059 !important;
    background: transparent !important;
}

.btn-danger, a[href*="delete"] {
    background: #3a1515 !important;
    color: #ff6b6b !important;
    border: 1px solid #5c1e1e !important;
}
</style>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tuan Vu LUXURY - Hệ thống quản lý thời trang cao cấp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; background: #f4f6f9; padding: 30px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px; margin-bottom: 35px; background: white; padding: 20px 30px; border-radius: 24px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .logo h1 { font-size: 26px; font-weight: 800; background: linear-gradient(135deg, #1e3c72, #2a5298); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .logo p { font-size: 13px; color: #6c757d; margin-top: 4px; }
        .btn-group { display: flex; gap: 15px; }
        .btn-cart, .btn-add { padding: 12px 28px; border-radius: 40px; text-decoration: none; font-weight: 600; display: inline-flex; align-items: center; gap: 10px; transition: 0.25s; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
        .btn-cart { background: #e67e22; color: white; }
        .btn-add { background: linear-gradient(98deg, #1e3c72, #2a5298); color: white; }
        .btn-cart:hover, .btn-add:hover { transform: translateY(-2px); }
        .stats { display: flex; gap: 20px; margin-bottom: 35px; flex-wrap: wrap; }
        .stat-card { background: white; border-radius: 20px; padding: 15px 25px; display: flex; align-items: center; gap: 15px; flex: 1; min-width: 180px; }
        .stat-icon { width: 55px; height: 55px; background: #eef2fa; border-radius: 18px; display: flex; align-items: center; justify-content: center; font-size: 28px; color: #1e3c72; }
        .stat-info h3 { font-size: 28px; font-weight: 700; color: #1a2c3e; }
        .product-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 25px; }
        .product-card { background: white; border-radius: 24px; overflow: hidden; transition: 0.3s; box-shadow: 0 5px 15px rgba(0,0,0,0.05); }
        .product-card:hover { transform: translateY(-8px); }
        .card-img { height: 240px; background: #f8fafc; display: flex; align-items: center; justify-content: center; }
        .card-img img { width: 100%; height: 100%; object-fit: cover; }
        .no-img { text-align: center; color: #b0c4de; display: flex; flex-direction: column; align-items: center; gap: 8px; }
        .card-info { padding: 18px; }
        .product-title { font-size: 18px; font-weight: 700; color: #1e2f3e; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .product-price { font-size: 22px; font-weight: 800; color: #e67e22; margin: 10px 0; }
        .product-desc { font-size: 13px; color: #6c7a89; margin-bottom: 15px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .card-actions { display: flex; gap: 12px; flex-wrap: wrap; }
        .btn-edit, .btn-delete, .btn-cart-product { flex: 1; text-align: center; padding: 8px 0; border-radius: 40px; font-weight: 600; font-size: 14px; text-decoration: none; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .btn-edit { background: #eef2fa; color: #2a5298; }
        .btn-delete { background: #fee9e6; color: #c2412c; }
        .btn-cart-product { background: #e8f5e9; color: #2e7d32; }
        .empty-state { text-align: center; padding: 60px; background: white; border-radius: 32px; }
        @media (max-width: 700px) { body { padding: 15px; } .header { flex-direction: column; } }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <div class="logo">
            <h1><i class="fas fa-tshirt"></i> Tuan Vu LUXURY</h1>
            <p>Quản lý sản phẩm thời trang</p>
        </div>
        <div class="btn-group">
            <a href="/project1/Product/cart" class="btn-cart"><i class="fas fa-shopping-cart"></i> Giỏ hàng</a>
            <a href="/project1/Product/add" class="btn-add"><i class="fas fa-plus-circle"></i> Thêm sản phẩm</a>
        </div>
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-box-open"></i></div>
            <div class="stat-info">
                <h3><?php echo count($products ?? []); ?></h3>
                <span>Sản phẩm</span>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon"><i class="fas fa-tags"></i></div>
            <div class="stat-info">
                <h3>👕 Thời trang</h3>
                <span>Danh mục</span>
            </div>
        </div>
    </div>

    <?php if (empty($products)): ?>
        <div class="empty-state">
            <i class="fas fa-store-slash" style="font-size: 60px; color: #cbd5e1;"></i>
            <h3 style="margin-top: 20px;">Chưa có sản phẩm</h3>
            <p>Hãy thêm sản phẩm đầu tiên để bắt đầu bán hàng</p>
        </div>
    <?php else: ?>
        <div class="product-grid">
            <?php foreach ($products as $p): ?>
                <div class="product-card">
                    <div class="card-img">
                        <?php if (!empty($p->image) && file_exists($p->image)): ?>
                            <img src="/project1/<?php echo $p->image; ?>" alt="<?php echo htmlspecialchars($p->name); ?>">
                        <?php else: ?>
                            <div class="no-img">
                                <i class="fas fa-image" style="font-size: 48px; opacity: 0.4;"></i>
                                <span>Chưa có ảnh</span>
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="card-info">
                        <div class="product-title"><?php echo htmlspecialchars($p->name); ?></div>
                        <div class="product-price"><?php echo number_format($p->price, 0, ',', '.'); ?> VNĐ</div>
                        <div class="product-desc"><?php echo htmlspecialchars($p->description ?: 'Không có mô tả'); ?></div>
                        <div class="card-actions">
                            <a href="/project1/Product/edit/<?php echo $p->id; ?>" class="btn-edit"><i class="fas fa-edit"></i> Sửa</a>
                            <a href="/project1/Product/delete/<?php echo $p->id; ?>" class="btn-delete" onclick="return confirm('Xóa sản phẩm này?')"><i class="fas fa-trash-alt"></i> Xóa</a>
                            <a href="/project1/Product/addToCart/<?php echo $p->id; ?>" class="btn-cart-product"><i class="fas fa-cart-plus"></i> Thêm giỏ</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>
</body>
</html>