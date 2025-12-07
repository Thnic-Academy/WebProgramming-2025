<?php
    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std25;
        charset=utf8mb4",
        "user03",
        "thnicacademy"
    );

    //ดึงข้อมูล จากตาราง shops
    $stmt = $con->prepare("SELECT * FROM shops WHERE shop_x = ? AND shop_y = ?");
    $stmt->execute([$_GET['x'],$_GET['y']]);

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
            <input type="text" name="x" value="<?=$_row['id'] ?? '' ?>" hidden>
            <input type="text" name="x" value="<?=$_GET['x']?>" hidden>
            <input type="text" name="y" value="<?=$_GET['y']?>" hidden>
            <div class="form-warpper">
                <label for="shop_name">ชื่อร้านค้า</label>
                <input type="text" name="shop_name" id="shop_name" value="<?= $row["shop_name"] ?? '' ?>">
            </div>
            <div class="form-warpper">
                <label for="shop_phone">เบอร์โทรศัพท์</label>
                <input type="text" name="shop_phone" id="shop_phone"<?= $row["shop_phone"] ?? '' ?>">
            </div class="form-warpper">
            <div class="form-warpper">
                <label for="shop_category">หมวดหมู่ร้านค้า</label>
                <select name="shop_category" id="shop_category"<?= $row["shop_category"] ?? '' ?>">
                    <option value="อาหารทั่วไป">อาหารทั่วไป</option>
                    <option value="อาหารประจำจังหวัด">อาหารประจำจังหวัด</option>
                    <option value="อาหารเอเชียร์">อาหารเอเชียร์</option>
                    <option value="อาหารยุโรป">อาหารยุโรป</option>
                    <option value="อาหารอื่นๆ">อาหารอื่นๆ</option>
                    <option value="ขนมหวาน">ขนมหวาน</option>
                    <option value="บุฟเฟ่ต์">บุฟเฟ่ต์</option>
                    <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                    <option value="เครื่อมอื่มเเองกอฮอร์">เครื่องดื่มแองกอฮอร์</option>
                    <option value="เสื้อผ้าทั่วไป">เสื้อผ้าทั่วไป</option>
                    <option value="เสื้อผ้าสตรีท">เสื้อผ้าสตรีท</option>
                    <option value="เสื้อผ้าโอมันนี่">เสื้อผ้าโอมันนี่</option>
                    <option value="รองเท้า">รองเท้า</option>
                    <option value="กิฟช็อป">กิฟช็อป</option>
                    <option value="อาหารสัตว์เลี้ยง">อาหารสัตว์เลี้ยง</option>
                    <option value="สินค้าสัตว์เลี้ยง">สินค้าสัตว์เลี้ยง</option> 
                    <option value="สินค้ามือสอง">สินค้ามือสอง</option>
                    <option value="เสื้อผ้ามือสอง">เสื้อผ้ามือสอง</option> 
                    <option value="อื่นๆ">อื่นๆ</option>
                </select>
            </div>
            <div class="form-warpper">
                <label for="shop_img">รูปภาพร้านค้า</label>
                <input type="file" name="shop_img" id="shop_img" accept="image/*">
            </div>
            <div class="form-warpper">
                <label for="shop_description">รายละเอียดร้านค้า</label>
                <input type="text" name="shop_description" id="shop_description"<?= $row["shop_description"] ?? '' ?>">
            </div>
            <input class="btn-success" type="submit" value="บันทึก">
        </form>
    </div>
</body>
</html>
