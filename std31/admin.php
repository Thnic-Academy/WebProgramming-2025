<?php
require_once 'config.php';

// ดึงข้อมูลแผงทั้งหมด
$stalls_sql = "SELECT * FROM stalls";
$stalls_result = $conn->query($stalls_sql);
$stalls = [];
while ($row = $stalls_result->fetch_assoc()) {
    $stalls[$row['x_position'] . '_' . $row['y_position']] = $row;
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - จัดการตลาด</title>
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
            max-width: 1400px;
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
        .info-box {
            background: #e7f3ff;
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            text-align: center;
        }
        .info-box h3 {
            color: #007bff;
            margin-bottom: 10px;
        }
        .grid-container {
            overflow: auto;
            max-height: 700px;
            border: 2px solid #ddd;
            padding: 10px;
            background: #fafafa;
            margin-bottom: 20px;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(<?php echo GRID_COLS; ?>, 30px);
            gap: 2px;
            width: fit-content;
            margin: 0 auto;
        }
        .grid-cell {
            width: 30px;
            height: 30px;
            border: 1px solid #ccc;
            background: #fff;
            padding: 0;
            font-size: 10px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .grid-cell:hover {
            background: #e3f2fd;
            transform: scale(1.1);
            z-index: 10;
        }
        .grid-cell.occupied {
            background: #4CAF50;
            color: white;
            font-weight: bold;
        }
        .grid-cell.occupied:hover {
            background: #45a049;
        }
        .legend {
            padding: 15px;
            background: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            max-width: 600px;
            margin: 0 auto 20px auto;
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
        }
        .stall-list {
            max-width: 800px;
            margin: 0 auto;
        }
        .stall-list h3 {
            color: #333;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #007bff;
        }
        .stall-item {
            background: white;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .stall-item-info {
            flex: 1;
        }
        .stall-item-name {
            font-weight: bold;
            color: #333;
            margin-bottom: 3px;
        }
        .stall-item-pos {
            font-size: 12px;
            color: #666;
        }
        .stall-item-action a {
            padding: 5px 15px;
            background: #ffc107;
            color: #333;
            text-decoration: none;
            border-radius: 3px;
            font-size: 14px;
        }
        .stall-item-action a:hover {
            background: #ffb300;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>ระบบจัดการตลาด - Admin</h1>

        <div class="nav">
            <a href="admin.php">จัดการแผง</a>
            <a href="home.php">ดูแผนผังตลาด</a>
        </div>

        <div class="info-box">
            <h3>คลิกที่ช่องเพื่อเพิ่มหรือแก้ไขแผง</h3>
            <p>ช่องสีเขียว = แผงที่จองแล้ว | ช่องสีขาว = แผงว่าง</p>
        </div>

        <div class="grid-container">
            <div class="grid">
                <?php for ($y = 1; $y <= GRID_ROWS; $y++): ?>
                    <?php for ($x = 1; $x <= GRID_COLS; $x++): ?>
                        <?php
                        $key = $x . '_' . $y;
                        $is_occupied = isset($stalls[$key]);
                        $class = 'grid-cell';
                        if ($is_occupied) $class .= ' occupied';
                        ?>
                        <form method="GET" action="stalls_add.php" style="display: inline;">
                            <input type="hidden" name="x" value="<?php echo $x; ?>">
                            <input type="hidden" name="y" value="<?php echo $y; ?>">
                            <button type="submit" class="<?php echo $class; ?>"
                                    title="<?php echo $is_occupied ? $stalls[$key]['shop_name'] . ' (' . $x . ',' . $y . ')' : 'แผงว่าง (' . $x . ',' . $y . ')'; ?>">
                                <?php echo $is_occupied ? '✓' : ''; ?>
                            </button>
                        </form>
                    <?php endfor; ?>
                <?php endfor; ?>
            </div>
        </div>

        <div class="legend">
            <h4>คำอธิบาย</h4>
            <div class="legend-items">
                <div class="legend-item">
                    <div class="legend-color" style="background: white;"></div>
                    <span>แผงว่าง</span>
                </div>
                <div class="legend-item">
                    <div class="legend-color" style="background: #4CAF50;"></div>
                    <span>แผงที่จองแล้ว</span>
                </div>
            </div>
        </div>

        <div class="stall-list">
            <h3>รายการแผงทั้งหมด (<?php echo count($stalls); ?> แผง)</h3>
            <?php if (count($stalls) > 0): ?>
                <?php
                $stalls_array = array_values($stalls);
                usort($stalls_array, function($a, $b) {
                    if ($a['x_position'] == $b['x_position']) {
                        return $a['y_position'] - $b['y_position'];
                    }
                    return $a['x_position'] - $b['x_position'];
                });
                ?>
                <?php foreach ($stalls_array as $stall): ?>
                    <div class="stall-item">
                        <div class="stall-item-info">
                            <div class="stall-item-name"><?php echo htmlspecialchars($stall['shop_name']); ?></div>
                            <div class="stall-item-pos">
                                ตำแหน่ง: (<?php echo $stall['x_position']; ?>, <?php echo $stall['y_position']; ?>)
                                <?php if (!empty($stall['shop_category'])): ?>
                                    | <?php echo htmlspecialchars($stall['shop_category']); ?>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="stall-item-action">
                            <a href="stalls_add.php?x=<?php echo $stall['x_position']; ?>&y=<?php echo $stall['y_position']; ?>">แก้ไข</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; color: #999; padding: 20px;">ยังไม่มีแผงที่จอง</p>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
