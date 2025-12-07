<?php
require_once 'config.php';

// ดึงข้อมูลแผงทั้งหมด
$stalls_sql = "SELECT * FROM stalls ORDER BY x_position, y_position";
$stalls_result = $conn->query($stalls_sql);
$stalls = [];
while ($row = $stalls_result->fetch_assoc()) {
    $stalls[$row['x_position'] . '_' . $row['y_position']] = $row;
}

// หาขนาด grid ที่ใช้งานจริง
$max_x = 0;
$max_y = 0;
foreach ($stalls as $stall) {
    if ($stall['x_position'] > $max_x) $max_x = $stall['x_position'];
    if ($stall['y_position'] > $max_y) $max_y = $stall['y_position'];
}

// เพิ่ม padding
$max_x = max($max_x, 10);
$max_y = max($max_y, 10);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แผนผังตลาด</title>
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
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 20px;
            text-align: center;
        }
        .nav {
            text-align: center;
            margin-bottom: 20px;
        }
        .nav a {
            display: inline-block;
            padding: 10px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 0 5px;
        }
        .nav a:hover {
            background: #0056b3;
        }
        .stats {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px;
            background: #e7f3ff;
            border-radius: 5px;
        }
        .stats h3 {
            color: #333;
            margin-bottom: 15px;
        }
        .stats-grid {
            display: flex;
            justify-content: center;
            gap: 40px;
            flex-wrap: wrap;
        }
        .stat-item {
            text-align: center;
        }
        .stat-number {
            font-size: 36px;
            font-weight: bold;
            color: #007bff;
        }
        .stat-label {
            color: #666;
            font-size: 16px;
        }
        .info-box {
            text-align: center;
            padding: 15px;
            background: #fff3cd;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .info-box h3 {
            color: #856404;
            margin-bottom: 5px;
        }
        .grid-container {
            overflow: auto;
            max-height: 600px;
            border: 2px solid #ddd;
            padding: 20px;
            background: #fafafa;
            margin-bottom: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(<?php echo $max_x; ?>, 30px);
            gap: 2px;
            width: fit-content;
            margin: 0 auto;
        }
        .grid-cell {
            width: 30px;
            height: 30px;
            border: 1px solid #ddd;
            background: #f0f0f0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 11px;
            color: #999;
        }
        .grid-cell.occupied {
            background: #4CAF50;
            color: white;
            font-weight: bold;
            border: 1px solid #45a049;
            cursor: pointer;
            transition: all 0.2s;
        }
        .grid-cell.occupied:hover {
            background: #45a049;
            transform: scale(1.2);
            z-index: 10;
            box-shadow: 0 2px 8px rgba(0,0,0,0.3);
        }
        .legend {
            padding: 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 600px;
            margin: 0 auto 30px auto;
        }
        .legend h4 {
            margin-bottom: 10px;
            color: #333;
        }
        .legend-items {
            display: flex;
            gap: 30px;
            justify-content: center;
        }
        .legend-item {
            display: flex;
            align-items: center;
        }
        .legend-color {
            width: 30px;
            height: 30px;
            margin-right: 10px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
        .stall-list {
            max-width: 1000px;
            margin: 0 auto;
        }
        .stall-list h3 {
            color: #333;
            margin-bottom: 20px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }
        .stall-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 15px;
        }
        .stall-card {
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            overflow: hidden;
            transition: all 0.2s;
            cursor: pointer;
        }
        .stall-card:hover {
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            transform: translateY(-2px);
        }
        .stall-card-header {
            background: #007bff;
            color: white;
            padding: 12px 15px;
        }
        .stall-card-name {
            font-weight: bold;
            font-size: 18px;
            margin-bottom: 5px;
        }
        .stall-card-pos {
            font-size: 13px;
            opacity: 0.9;
        }
        .stall-card-body {
            padding: 15px;
        }
        .stall-card-category {
            display: inline-block;
            background: #28a745;
            color: white;
            padding: 4px 12px;
            border-radius: 15px;
            font-size: 13px;
            margin-bottom: 10px;
        }
        .stall-card-description {
            color: #666;
            font-size: 14px;
            line-height: 1.5;
            margin-top: 10px;
            max-height: 60px;
            overflow: hidden;
        }
        .stall-card-link {
            display: block;
            text-align: center;
            padding: 10px;
            background: #f8f9fa;
            color: #007bff;
            text-decoration: none;
            border-top: 1px solid #ddd;
            font-weight: bold;
        }
        .stall-card-link:hover {
            background: #e9ecef;
        }
        .empty-state {
            text-align: center;
            color: #999;
            padding: 60px 20px;
        }
        .empty-state-icon {
            font-size: 80px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>แผนผังตลาด</h1>

        <div class="nav">
            <a href="home.php">หน้าแรก</a>
            <a href="admin.php">จัดการแผง (Admin)</a>
        </div>

        <?php if (count($stalls) > 0): ?>
            <div class="info-box">
                <h3>คลิกที่แผงสีเขียวเพื่อดูรายละเอียด</h3>
            </div>

            <div class="grid-container">
                <div class="grid">
                    <?php for ($y = 1; $y <= $max_y; $y++): ?>
                        <?php for ($x = 1; $x <= $max_x; $x++): ?>
                            <?php
                            $key = $x . '_' . $y;
                            $is_occupied = isset($stalls[$key]);
                            ?>
                            <?php if ($is_occupied): ?>
                                <form method="GET" action="stalls_view.php" style="display: inline;">
                                    <input type="hidden" name="x" value="<?php echo $x; ?>">
                                    <input type="hidden" name="y" value="<?php echo $y; ?>">
                                    <button type="submit" class="grid-cell occupied"
                                            title="<?php echo htmlspecialchars($stalls[$key]['shop_name']); ?> (<?php echo $x; ?>,<?php echo $y; ?>)">
                                        ✓
                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="grid-cell"></div>
                            <?php endif; ?>
                        <?php endfor; ?>
                    <?php endfor; ?>
                </div>
            </div>

            <div class="legend">
                <h4>คำอธิบาย</h4>
                <div class="legend-items">
                    <div class="legend-item">
                        <div class="legend-color" style="background: #4CAF50;"></div>
                        <span>แผงที่จองแล้ว (คลิกเพื่อดูรายละเอียด)</span>
                    </div>
                    <div class="legend-item">
                        <div class="legend-color" style="background: #f0f0f0;"></div>
                        <span>พื้นที่ว่าง</span>
                    </div>
                </div>
            </div>

            <div class="stall-list">
                <h3>รายการร้านค้าทั้งหมด (<?php echo count($stalls); ?> ร้าน)</h3>

                <div class="stall-grid">
                    <?php
                    $stalls_array = array_values($stalls);
                    usort($stalls_array, function($a, $b) {
                        return strcmp($a['shop_name'], $b['shop_name']);
                    });
                    ?>

                    <?php foreach ($stalls_array as $stall): ?>
                        <div class="stall-card">
                            <div class="stall-card-header">
                                <div class="stall-card-name"><?php echo htmlspecialchars($stall['shop_name']); ?></div>
                                <div class="stall-card-pos">
                                    ตำแหน่ง: (<?php echo $stall['x_position']; ?>, <?php echo $stall['y_position']; ?>)
                                </div>
                            </div>
                            <div class="stall-card-body">
                                <?php if (!empty($stall['shop_category'])): ?>
                                    <span class="stall-card-category">
                                        <?php echo htmlspecialchars($stall['shop_category']); ?>
                                    </span>
                                <?php endif; ?>

                                <?php if (!empty($stall['shop_description'])): ?>
                                    <div class="stall-card-description">
                                        <?php echo nl2br(htmlspecialchars($stall['shop_description'])); ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <a href="stalls_view.php?x=<?php echo $stall['x_position']; ?>&y=<?php echo $stall['y_position']; ?>" class="stall-card-link">
                                ดูรายละเอียด →
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state">
                <div class="empty-state-icon">📦</div>
                <h3>ยังไม่มีแผงที่จอง</h3>
                <p>กรุณาติดต่อผู้ดูแลระบบเพื่อจองแผงตลาด</p>
                <a href="admin.php" class="nav a" style="margin-top: 20px;">ไปหน้าจัดการแผง</a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
