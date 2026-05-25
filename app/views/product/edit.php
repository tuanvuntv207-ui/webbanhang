<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Sửa sản phẩm</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; background: linear-gradient(135deg, #f0f7fc 0%, #e9f0f5 100%); min-height: 100vh; display: flex; justify-content: center; align-items: center; padding: 2rem; }
        .container { max-width: 680px; width: 100%; background: white; border-radius: 40px; box-shadow: 0 25px 45px -12px rgba(0,0,0,0.2); overflow: hidden; }
        .header { background: linear-gradient(98deg, #0f2b3d 0%, #1b4f6e 100%); padding: 1.8rem 2rem; color: white; }
        .header h1 { font-size: 1.8rem; display: flex; align-items: center; gap: 12px; }
        .header h1 i { background: rgba(255,255,255,0.15); padding: 10px; border-radius: 50px; }
        form { padding: 2rem; }
        .form-group { margin-bottom: 1.5rem; display: flex; flex-direction: column; }
        .form-group label { font-weight: 700; color: #1e2f3e; margin-bottom: 8px; display: flex; align-items: center; gap: 8px; }
        .form-group label i { color: #2c7da0; }
        input, textarea, select { border: 1.5px solid #e2e8f0; border-radius: 24px; padding: 12px 18px; font-size: 0.95rem; outline: none; width: 100%; }
        input:focus, textarea:focus, select:focus { border-color: #2c7da0; box-shadow: 0 0 0 3px rgba(44,125,160,0.12); }
        textarea { min-height: 100px; }
        .current-img { margin: 10px 0; }
        .current-img img { max-width: 120px; border-radius: 12px; border: 1px solid #ddd; }
        .button-group { display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
        .btn { font-weight: 600; padding: 12px 28px; border-radius: 44px; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; border: none; font-size: 0.9rem; text-decoration: none; }
        .btn-primary { background: #0f2b3d; color: white; }
        .btn-primary:hover { background: #1b4f6e; transform: translateY(-2px); }
        .btn-secondary { background: #f1f5f9; color: #1e2f3e; border: 1px solid #e2e8f0; }
        small { font-size: 0.7rem; color: #6c8396; margin-top: 6px; display: block; }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-pen-fancy"></i> Sửa sản phẩm</h1>
        <p>ID: <?php echo $product->id ?? ''; ?></p>
    </div>
    <form method="POST" action="/project1/Product/update" enctype="multipart/form-data">
        <input type="hidden" name="id" value="<?php echo $product->id ?? ''; ?>">
        <input type="hidden" name="old_image" value="<?php echo $product->image ?? ''; ?>">
        
        <div class="form-group">
            <label><i class="fas fa-tag"></i> Tên sản phẩm</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product->name ?? ''); ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-align-left"></i> Mô tả</label>
            <textarea name="description"><?php echo htmlspecialchars($product->description ?? ''); ?></textarea>
        </div>
        <div class="form-group">
            <label><i class="fas fa-dollar-sign"></i> Giá bán</label>
            <input type="number" name="price" step="1000" value="<?php echo $product->price ?? 0; ?>" required>
        </div>
        <div class="form-group">
            <label><i class="fas fa-image"></i> Ảnh sản phẩm</label>
            <?php if (!empty($product->image) && file_exists($product->image)): ?>
            <div class="current-img">
                <img src="/project1/<?php echo $product->image; ?>" alt="Ảnh hiện tại">
                <small>Ảnh hiện tại (upload ảnh mới để thay thế)</small>
            </div>
            <?php endif; ?>
            <input type="file" name="image" accept="image/jpeg,image/png,image/gif,image/webp">
            <small>Để trống nếu không muốn thay đổi ảnh</small>
        </div>
        <div class="button-group">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Lưu thay đổi</button>
            <a href="/project1/Product/list" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
</body>
</html>