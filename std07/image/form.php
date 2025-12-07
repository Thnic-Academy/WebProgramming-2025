<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ฟอร์มเพิ่มเเผง</title>
</head>
<body>
    <form action="" method="post">
        <div>
            <label for="shop_name">ชื่อร้านค้า</label>
            <input type="text" name="shop_name" id="shop_name">
        </div>
        
        <div>
            <label for="shop_phone">เบอร์โทรศัพท์</label>
            <input type="text" name="shop_phone" id="shop_phone">
        </div>
        
        <div>
            <label for="shop_catagory">หมวดหมู่ร้านค้า</label>
            <select name="shop_catagory" id="shop_catagory">
                <option value="อาหาร">อาหาร</option>
                <option value="เสื้อผ้า">เสื้อผ้า</option>
                <option value="เครื่องดื่ม">เครื่องดื่ม</option>
            </select>
        </div>
        
        <div>
            <label for="shop_description">รายละเอียดร้านค้า</label>
            <input type="text" name="shop_description" id="shop_description">
        </div>

    </form>
</body>
</html>