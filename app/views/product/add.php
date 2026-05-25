<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Thêm sản phẩm</title>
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
        input, textarea { border: 1.5px solid #e2e8f0; border-radius: 24px; padding: 12px 18px; font-size: 0.95rem; outline: none; width: 100%; }
        input:focus, textarea:focus { border-color: #2c7da0; box-shadow: 0 0 0 3px rgba(44,125,160,0.12); }
        textarea { min-height: 100px; }
        small { font-size: 0.7rem; color: #6c8396; margin-top: 6px; margin-left: 30px; }
        .button-group { display: flex; gap: 1rem; margin-top: 2rem; flex-wrap: wrap; }
        .btn { font-weight: 600; padding: 12px 28px; border-radius: 44px; cursor: pointer; display: inline-flex; align-items: center; gap: 10px; border: none; font-size: 0.9rem; }
        .btn-primary { background: #0f2b3d; color: white; }
        .btn-primary:hover { background: #1b4f6e; transform: translateY(-2px); }
        .btn-secondary { background: #f1f5f9; color: #1e2f3e; border: 1px solid #e2e8f0; text-decoration: none; }
        .error { background: #fff2f0; border-left: 5px solid #e5484d; padding: 1rem; border-radius: 18px; margin: 0 2rem 1rem 2rem; color: #b91c1c; }
        @media (max-width: 560px) { body { padding: 1rem; } .button-group { flex-direction: column; } .btn { justify-content: center; } }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1><i class="fas fa-box-open"></i> Thêm sản phẩm mới</h1>
        <p>Nhập đầy đủ thông tin bên dưới</p>
    </div>

    <?php if (!empty($errors)): ?>
    <div class="error">
        <ul><?php foreach($errors as $e) echo "<li>$e</li>"; ?></ul>
    </div>
    <?php endif; ?>

    <!-- QUAN TRỌNG: action phải là /project1/Product/save -->
    <form method="POST" action="/project1/Product/save" enctype="multipart/form-data" onsubmit="return validateForm()">
        <div class="form-group">
            <label><i class="fas fa-tag"></i> Tên sản phẩm *</label>
            <input type="text" id="name" name="name" placeholder="Ví dụ: Áo thun cổ tròn" required>
            <small>10-100 ký tự</small>
        </div>
        <div class="form-group">
            <label><i class="fas fa-align-left"></i> Mô tả</label>
            <textarea id="description" name="description" placeholder="Mô tả chi tiết sản phẩm..."></textarea>
        </div>
        <div class="form-group">
            <label><i class="fas fa-dollar-sign"></i> Giá bán *</label>
            <input type="number" id="price" name="price" step="1000" placeholder="0" required>
            <small>Lớn hơn 0</small>
        </div>
        <div class="form-group">
            <label><i class="fas fa-image"></i> Ảnh sản phẩm *</label>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/gif,image/webp" required>
            <small>JPG, PNG, GIF, WEBP (max 5MB)</small>
        </div>
        <div class="form-group">
            <label><i class="fas fa-list"></i> Danh mục</label>
            <select name="category_id" style="padding: 12px; border-radius: 24px; border: 1px solid #ccc;">
                <option value="">-- Chọn danh mục --</option>
                <?php foreach ($categories as $cat): ?>
                <option value="<?php echo $cat->id; ?>"><?php echo htmlspecialchars($cat->name); ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="button-group">
            <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Thêm sản phẩm</button>
            <a href="/project1/Product/list" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Quay lại</a>
        </div>
    </form>
</div>
<script>
    function validateForm() {
        let name = document.getElementById('name').value.trim();
        let price = document.getElementById('price').value;
        let file = document.getElementById('image').files.length;
        if (name.length < 10 || name.length > 100) { alert('Tên phải có 10-100 ký tự'); return false; }
        if (price <= 0 || isNaN(price)) { alert('Giá phải lớn hơn 0'); return false; }
        if (file == 0) { alert('Vui lòng chọn ảnh'); return false; }
        return true;
    }
</script>
</body>
</html>