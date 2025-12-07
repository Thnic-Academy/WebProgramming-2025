<?php
require_once 'config.php';

// รับตำแหน่งจาก URL
$x = isset($_GET['x']) ? intval($_GET['x']) : 0;
$y = isset($_GET['y']) ? intval($_GET['y']) : 0;

// ตรวจสอบตำแหน่ง
if ($x < 1 || $x > GRID_COLS || $y < 1 || $y > GRID_ROWS) {
    header("Location: admin.php");
    exit;
}

$message = '';
$error = '';
$editing_stall = null;

// ดึงข้อมูลแผงถ้ามีอยู่แล้ว
$check_sql = "SELECT * FROM stalls WHERE x_position = $x AND y_position = $y";
$check_result = $conn->query($check_sql);
if ($check_result->num_rows > 0) {
    $editing_stall = $check_result->fetch_assoc();
}

// ประมวลผลการบันทึก
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save_stall'])) {
    $shop_name = $conn->real_escape_string(trim($_POST['shop_name']));
    $shop_description = $conn->real_escape_string(trim($_POST['shop_description']));
    $shop_category = $conn->real_escape_string(trim($_POST['shop_category']));
    $phone = $conn->real_escape_string(trim($_POST['phone']));

    $image_name = $editing_stall ? $editing_stall['image'] : ''; // เก็บชื่อรูปเดิม

    if (empty($shop_name)) {
        $error = "กรุณากรอกชื่อร้านค้า";
    } else {
        // จัดการอัพโหลดรูปภาพ
        if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];
            $filename = $_FILES['image']['name'];
            $filetype = $_FILES['image']['type'];
            $filesize = $_FILES['image']['size'];

            $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

            if (!in_array($ext, $allowed)) {
                $error = "อนุญาตเฉพาะไฟล์ JPG, JPEG, PNG และ GIF เท่านั้น";
            } elseif ($filesize > 5 * 1024 * 1024) { // 5MB
                $error = "ขนาดไฟล์ต้องไม่เกิน 5MB";
            } else {
                // ลบรูปเดิม (ถ้ามี)
                if ($editing_stall && !empty($editing_stall['image'])) {
                    $old_image = 'uploads/' . $editing_stall['image'];
                    if (file_exists($old_image)) {
                        unlink($old_image);
                    }
                }

                // สร้างชื่อไฟล์ใหม่
                $image_name = 'stall_' . $x . '_' . $y . '_' . time() . '.' . $ext;
                $destination = 'uploads/' . $image_name;

                if (!move_uploaded_file($_FILES['image']['tmp_name'], $destination)) {
                    $error = "ไม่สามารถอัพโหลดรูปภาพได้";
                    $image_name = $editing_stall ? $editing_stall['image'] : '';
                }
            }
        }

        if (empty($error)) {
            if ($editing_stall) {
                // อัพเดทข้อมูล
                $sql = "UPDATE stalls SET shop_name = '$shop_name', shop_description = '$shop_description',
                        shop_category = '$shop_category', phone = '$phone', image = '$image_name'
                        WHERE x_position = $x AND y_position = $y";
            } else {
                // เพิ่มข้อมูลใหม่
                $sql = "INSERT INTO stalls (x_position, y_position, shop_name, shop_description, shop_category, phone, image)
                        VALUES ($x, $y, '$shop_name', '$shop_description', '$shop_category', '$phone', '$image_name')";
            }

            if ($conn->query($sql)) {
                header("Location: admin.php");
                exit;
            } else {
                $error = "เกิดข้อผิดพลาด: " . $conn->error;
            }
        }
    }
}

// ประมวลผลการลบ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_stall'])) {
    // ลบรูปภาพ (ถ้ามี)
    if ($editing_stall && !empty($editing_stall['image'])) {
        $image_path = 'uploads/' . $editing_stall['image'];
        if (file_exists($image_path)) {
            unlink($image_path);
        }
    }

    $sql = "DELETE FROM stalls WHERE x_position = $x AND y_position = $y";
    if ($conn->query($sql)) {
        header("Location: admin.php");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $editing_stall ? 'แก้ไข' : 'เพิ่ม'; ?>แผงตลาด</title>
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
            max-width: 600px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h1 {
            color: #333;
            margin-bottom: 10px;
            text-align: center;
        }
        .position-badge {
            display: block;
            text-align: center;
            background: #007bff;
            color: white;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 18px;
        }
        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            text-align: center;
        }
        .message.error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
            font-size: 16px;
        }
        .form-group input,
        .form-group textarea,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
            font-family: 'Sarabun', 'Tahoma', sans-serif;
        }
        .form-group textarea {
            resize: vertical;
            min-height: 100px;
        }
        .form-group input:focus,
        .form-group textarea:focus,
        .form-group select:focus {
            outline: none;
            border-color: #007bff;
        }
        .current-image {
            margin-top: 10px;
            text-align: center;
        }
        .current-image img {
            max-width: 200px;
            max-height: 200px;
            border: 2px solid #ddd;
            border-radius: 5px;
            padding: 5px;
        }
        .current-image p {
            margin-top: 5px;
            color: #666;
            font-size: 14px;
        }
        .btn-group {
            display: flex;
            gap: 10px;
            margin-top: 30px;
        }
        .btn {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-family: 'Sarabun', 'Tahoma', sans-serif;
            font-weight: bold;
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
        .btn-danger {
            background: #dc3545;
            color: white;
        }
        .btn-danger:hover {
            background: #c82333;
        }
        .divider {
            margin: 30px 0;
            border: 0;
            border-top: 2px solid #eee;
        }
        .delete-section {
            text-align: center;
            padding: 20px;
            background: #fff3cd;
            border-radius: 5px;
        }
        .delete-section h3 {
            color: #856404;
            margin-bottom: 15px;
        }
        .help-text {
            font-size: 13px;
            color: #666;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1><?php echo $editing_stall ? 'แก้ไข' : 'เพิ่ม'; ?>แผงตลาด</h1>
        <div class="position-badge">
            ตำแหน่ง: (<?php echo $x; ?>, <?php echo $y; ?>)
        </div>

        <?php if ($error): ?>
            <div class="message error"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="shop_name">ชื่อร้านค้า *</label>
                <input type="text" id="shop_name" name="shop_name" required
                       value="<?php echo $editing_stall ? htmlspecialchars($editing_stall['shop_name']) : ''; ?>"
                       placeholder="กรอกชื่อร้านค้า">
            </div>

            <div class="form-group">
                <label for="phone">เบอร์โทรศัพท์</label>
                <input type="tel" id="phone" name="phone"
                       value="<?php echo $editing_stall ? htmlspecialchars($editing_stall['phone']) : ''; ?>"
                       placeholder="0xx-xxx-xxxx">
                <div class="help-text">ตัวอย่าง: 081-234-5678</div>
            </div>

            <div class="form-group">
                <label for="shop_category">หมวดหมู่ร้านค้า</label>
                <select id="shop_category" name="shop_category">
                    <option value="">-- เลือกหมวดหมู่ --</option>
                    <option value="อาหาร" <?php echo ($editing_stall && $editing_stall['shop_category'] == 'อาหาร') ? 'selected' : ''; ?>>อาหาร</option>
                    <option value="เครื่องดื่ม" <?php echo ($editing_stall && $editing_stall['shop_category'] == 'เครื่องดื่ม') ? 'selected' : ''; ?>>เครื่องดื่ม</option>
                    <option value="เสื้อผ้า" <?php echo ($editing_stall && $editing_stall['shop_category'] == 'เสื้อผ้า') ? 'selected' : ''; ?>>เสื้อผ้า</option>
                    <option value="ของใช้" <?php echo ($editing_stall && $editing_stall['shop_category'] == 'ของใช้') ? 'selected' : ''; ?>>ของใช้</option>
                    <option value="อื่นๆ" <?php echo ($editing_stall && $editing_stall['shop_category'] == 'อื่นๆ') ? 'selected' : ''; ?>>อื่นๆ</option>
                </select>
            </div>

            <div class="form-group">
                <label for="shop_description">รายละเอียดร้านค้า</label>
                <textarea id="shop_description" name="shop_description"
                          placeholder="กรอกรายละเอียดร้านค้า (ถ้ามี)"><?php echo $editing_stall ? htmlspecialchars($editing_stall['shop_description']) : ''; ?></textarea>
            </div>

            <div class="form-group">
                <label for="image">รูปภาพร้านค้า</label>
                <input type="file" id="image" name="image" accept="image/*">
                <div class="help-text">อนุญาต: JPG, PNG, GIF (ขนาดไม่เกิน 5MB)</div>

                <?php if ($editing_stall && !empty($editing_stall['image'])): ?>
                    <div class="current-image">
                        <img src="uploads/<?php echo htmlspecialchars($editing_stall['image']); ?>" alt="รูปปัจจุบัน">
                        <p>รูปภาพปัจจุบัน</p>
                    </div>
                <?php endif; ?>
            </div>

            <div class="btn-group">
                <button type="submit" name="save_stall" class="btn btn-primary">
                    <?php echo $editing_stall ? 'บันทึกการแก้ไข' : 'บันทึก'; ?>
                </button>
                <a href="admin.php" class="btn btn-secondary" style="text-align: center; line-height: 20px; text-decoration: none;">ยกเลิก</a>
            </div>
        </form>

        <?php if ($editing_stall): ?>
            <hr class="divider">

            <div class="delete-section">
                <h3>⚠️ ลบแผงนี้</h3>
                <p style="color: #856404; margin-bottom: 15px;">การลบจะไม่สามารถกู้คืนได้</p>
                <form method="POST" style="display: inline;">
                    <button type="submit" name="delete_stall" class="btn btn-danger"
                            onclick="return confirm('คุณแน่ใจหรือไม่ที่จะลบแผงนี้?');">
                        ลบแผงตลาด
                    </button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
