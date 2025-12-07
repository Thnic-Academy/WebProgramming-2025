<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มเพิ่มแผง</title>
</head>
<body>
    <form action="shop_add.php" method="post">
        <input type="text" name="x" value="<?=$_GET['x']?>" hidden>
        <input type="text" name="y" value="<?=$_GET['y']?>" hidden>
        <div class="form-warpper">
            <label for="shop_name">ชื่อร้านค้า</label>
            <input type="text" name="shop_name" id="shop_name">
        </div>
        <div class="form-warpper">
            <label for="shop_phone">เบอร์โทรศัพท์</label>
            <input type="text" name="shop_phone" id="shop_phone">
        </div class="form-warpper">
        <div class="form-warpper">
            <label for="shop_category">หมวดหมู่ร้านค้า</label>
            <select name="shop_category" id="shop_category">
                <option value="อาหาร">อาหาร</option>
                <option value="เสื้อผ้า">เสื้อผ้า</option>
                <option value="เครื่องดื่ม">เครื่องดื่ม</option>
            </select>
        </div>
        <div class="form-warpper">
            <label for="shop_description">รายละเอียดร้านค้า</label>
            <input type="text" name="shop_description" id="shop_description">
        </div>
        <input class="btn-success" type="submit" value="บันทึก">
    </form>
</body>
</html>