<?php
require_once 'config.php';

// รับตำแหน่งจาก URL
$x = isset($_GET['x']) ? intval($_GET['x']) : 0;
$y = isset($_GET['y']) ? intval($_GET['y']) : 0;

// ตรวจสอบตำแหน่ง
if ($x < 1 || $x > GRID_COLS || $y < 1 || $y > GRID_ROWS) {
    header("Location: home.php");
    exit;
}

// ดึงข้อมูลแผง
$sql = "SELECT * FROM stalls WHERE x_position = $x AND y_position = $y";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    header("Location: home.php");
    exit;
}

$stall = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($stall['shop_name']); ?> - รายละเอียด</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Sarabun', 'Tahoma', sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }
        .header {
            background: #007bff;
            color: white;
            padding: 40px 30px;
            text-align: center;
            border-bottom: 4px solid #0056b3;
        }
        .header h1 {
            font-size: 32px;
            margin-bottom: 15px;
        }
        .position-badge {
            display: inline-block;
            background: #0056b3;
            padding: 8px 20px;
            border-radius: 5px;
            font-size: 16px;
        }
        .content {
            padding: 40px;
        }
        .info-section {
            margin-bottom: 30px;
        }
        .info-label {
            font-weight: bold;
            color: #555;
            font-size: 14px;
            text-transform: uppercase;
            margin-bottom: 10px;
            letter-spacing: 1px;
        }
        .info-value {
            font-size: 18px;
            color: #333;
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #007bff;
            border-radius: 5px;
            line-height: 1.6;
        }
        .category-badge {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 8px 20px;
            border-radius: 20px;
            font-size: 16px;
            font-weight: bold;
        }
        .meta-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 5px;
            margin-top: 30px;
        }
        .meta-item {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #dee2e6;
        }
        .meta-item:last-child {
            border-bottom: none;
        }
        .meta-label {
            color: #666;
            font-size: 14px;
        }
        .meta-value {
            color: #333;
            font-weight: bold;
            font-size: 14px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 40px;
        }
        .btn {
            flex: 1;
            padding: 15px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-family: 'Sarabun', 'Tahoma', sans-serif;
            font-weight: bold;
            text-align: center;
            text-decoration: none;
            display: block;
        }
        .btn-primary {
            background: #007bff;
            color: white;
        }
        .btn-primary:hover {
            background: #0056b3;
        }
        .btn-secondary {
            background: #6c757d;
            color: white;
        }
        .btn-secondary:hover {
            background: #5a6268;
        }
        .icon {
            font-size: 60px;
            text-align: center;
            margin-bottom: 20px;
        }
        .shop-image {
            text-align: center;
            margin-bottom: 30px;
        }
        .shop-image img {
            max-width: 100%;
            max-height: 400px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .contact-box {
            background: #e7f3ff;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        .contact-icon {
            font-size: 32px;
        }
        .contact-info h3 {
            color: #007bff;
            margin-bottom: 5px;
            font-size: 16px;
        }
        .contact-info p {
            color: #333;
            font-size: 20px;
            font-weight: bold;
        }
        .divider {
            height: 1px;
            background: #dee2e6;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><?php echo htmlspecialchars($stall['shop_name']); ?></h1>
            <div class="position-badge">
                📍 ตำแหน่ง: (<?php echo $x; ?>, <?php echo $y; ?>)
            </div>
        </div>

        <div class="content">
            <?php if (!empty($stall['image'])): ?>
                <div class="shop-image">
                    <img src="uploads/<?php echo htmlspecialchars($stall['image']); ?>" alt="<?php echo htmlspecialchars($stall['shop_name']); ?>">
                </div>
            <?php else: ?>
                <div class="icon">🏪</div>
            <?php endif; ?>

            <?php if (!empty($stall['phone'])): ?>
                <div class="contact-box">
                    <div class="contact-icon">📞</div>
                    <div class="contact-info">
                        <h3>เบอร์โทรศัพท์</h3>
                        <p><?php echo htmlspecialchars($stall['phone']); ?></p>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($stall['shop_category'])): ?>
                <div class="info-section">
                    <div class="info-label">หมวดหมู่</div>
                    <div style="margin-top: 10px;">
                        <span class="category-badge">
                            <?php echo htmlspecialchars($stall['shop_category']); ?>
                        </span>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (!empty($stall['shop_description'])): ?>
                <div class="divider"></div>

                <div class="info-section">
                    <div class="info-label">รายละเอียดร้านค้า</div>
                    <div class="info-value">
                        <?php echo nl2br(htmlspecialchars($stall['shop_description'])); ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="divider"></div>

            <div class="meta-info">
                <div class="meta-item">
                    <span class="meta-label">ตำแหน่ง X</span>
                    <span class="meta-value"><?php echo $stall['x_position']; ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">ตำแหน่ง Y</span>
                    <span class="meta-value"><?php echo $stall['y_position']; ?></span>
                </div>
                <div class="meta-item">
                    <span class="meta-label">วันที่สร้าง</span>
                    <span class="meta-value"><?php echo date('d/m/Y H:i น.', strtotime($stall['created_at'])); ?></span>
                </div>
                <?php if ($stall['updated_at'] != $stall['created_at']): ?>
                    <div class="meta-item">
                        <span class="meta-label">แก้ไขล่าสุด</span>
                        <span class="meta-value"><?php echo date('d/m/Y H:i น.', strtotime($stall['updated_at'])); ?></span>
                    </div>
                <?php endif; ?>
            </div>

            <div class="btn-group">
                <a href="home.php" class="btn btn-primary">← กลับหน้าแรก</a>
                <a href="admin.php" class="btn btn-secondary">จัดการแผง (Admin)</a>
            </div>
        </div>
    </div>
</body>
</html>
