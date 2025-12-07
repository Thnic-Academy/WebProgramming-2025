<?php
    //เชื่อมต่อ database ตาม
    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std09;
        charset=utf8mb4",
        "user07",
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
    <div class="shop_container">
        <div class="shop_img">
            <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcQqGDVCxTX0j-4Cu4LsHWIEGohvjAx5qvWjJw&s" alt="">
        </div>
        <h1>เพิ่มแผงตลาด</h1>
        <div class="position">ตำแหน่ง: (<?=$_GET['x']?>, <?=$_GET['y']?>)</div>
        <form action="shop_add.php" method="post" enctype="multipart/form-data">
            <input type="text" name="id" value="<?=$row['id'] ?? ''?>" hidden>
            <input type="text" name="old_img" value="<?=$row['shop_img'] ?? ''?>" hidden>
            <input type="text" name="x" value="<?=$_GET['x']?>" hidden>
            <input type="text" name="y" value="<?=$_GET['y']?>" hidden>
            <div class="form-warpper">
                <label for="shop_name">ชื่อร้านค้า</label>
                <input type="text" name="shop_name" id="shop_name" value="<?= $row["shop_name"] ?? '' ?>">
            </div>
            <div class="form-warpper">
                <label for="shop_phone">เบอร์โทรศัพท์</label>
                <input type="text" name="shop_phone" id="shop_phone" value="<?= $row["shop_phone"] ?? '' ?>">
            </div class="form-warpper">
            <div class="form-warpper">
                <label for="shop_category">หมวดหมู่ร้านค้า</label>
                <select name="shop_category" id="shop_category" value="<?= $row["shop_category"] ?? '' ?>">
                    <option value="อาหาร">อาหาร</option>
                    <option value="เสื้อผ้า">เสื้อผ้า</option>
                    <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                </select>
            </div>
            <div class="form-warpper">
                <label for="shop_img">รูปภาพร้านค้า</label>
                <input type="file" name="shop_img" id="shop_img" accept="image/*">
            </div>
            <div class="form-warpper">
                <label for="shop_description">รายละเอียดร้านค้า</label>
                <input type="text" name="shop_description" id="shop_description" value="<?= $row["shop_description"] ?? '' ?>">
            </div>
            <input class="btn-success" type="submit" value="บันทึก">
            <a href="home.php" class="link">
                <button class="btn-success">Back</button>
            </a>
        </form>
    </div>
</body>
</html>