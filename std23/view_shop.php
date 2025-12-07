<?php
    //เชื่อมต่อ database ตาม
    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std23;
        charset=utf8mb4",
        "user04",
        "thnicacademy"
    );

    //ดึงข้อมูล จากตาราง shops
    $stmt = $con->prepare("SELECT * FROM shops WHERE shop_x = ? AND shop_y = ?");
    $stmt->execute([$_GET['x'], $_GET['y']]);

    $row = $stmt->fetch();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มเพิ่มแผง</title>
    <link rel="stylesheet" href="template.css">
    <link rel="stylesheet" href="shop.css">
</head>
<body>
    <div class="container">
        <h1>เพิ่มแผงตลาด</h1>
        <div class="position">ตำแหน่ง: (<?=$_GET['x']?>, <?=$_GET['y']?>)</div>
        <form action="shop_add.php" method="post">
            <input disabled type="text" name="id" value="<?=$row['id'] ?? ''?>" hidden>
            <input disabled type="text" name="old_img" value="<?=$row['old_img'] ?? ''?>" hidden>
            <input disabled type="text" name="x" value="<?=$_GET['x']?>" hidden>
            <input disabled type="text" name="y" value="<?=$_GET['y']?>" hidden>
            <img src="<?=$row['shop_img']?>" alt="รูปร้าน">
            <div class="form-warpper">
                <label for="shop_name">ชื่อร้านค้า</label>
                <input disabled type="text" name="shop_name" id="shop_name" value="<?=$row["shop_name"] ?? 'x'?>">
            </div>
            <div class="form-warpper">
                <label for="shop_phone">เบอร์โทรศัพท์</label>
                <input disabled type="text" name="shop_phone" id="shop_phone"  value="<?=$row["shop_phone"] ?? 'x'?>">
            </div class="form-warpper">
            <div class="form-warpper">
                <label for="shop_category">หมวดหมู่ร้านค้า</label>
                <select name="shop_category" id="shop_category" value="<?=$row["shop_category"] ?? 'x'?>">
                    <option value="อาหาร">อาหาร</option>
                    <option value="เสื้อผ้า">เสื้อผ้า</option>
                    <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                </select>
            </div>
            <div class="form-warpper">
                <label for="shop_description">รายละเอียดร้านค้า</label>
                <input disabled type="text" name="shop_description" id="shop_description" value="<?=$row["shop_description"] ?? 'x'?>">
            </div>
            <a href="view.php">กลับ</a>
        </form>
    </div>
</body>
</html>