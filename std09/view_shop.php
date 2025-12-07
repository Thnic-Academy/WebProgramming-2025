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
    // print_r($row);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ดูรายละเอียดแผง</title>
    <!-- <link rel="stylesheet" href="template.css"> -->
    <link rel="stylesheet" href="shop.css">
</head>
<body>
    <div class="shop_container">
        <h1>แผง <?= $row["shop_name"] ?? '' ?></h1>
        <div class="position">ตำแหน่ง: (<?=$_GET['x']?>, <?=$_GET['y']?>)</div>
        <form action="shop_add.php" method="post">
            <input disabled type="text" name="id" value="<?=$row['id'] ?? ''?>" hidden>
            <input disabled type="text" name="x" value="<?=$_GET['x']?>" hidden>
            <input disabled type="text" name="y" value="<?=$_GET['y']?>" hidden>
            <img src="<?= $row["shop_img"]?>" alt="รูปภาพร้านค้า">
            <div class="form-warpper">
                <label for="shop_name">ชื่อร้านค้า</label>
                <input disabled  type="text" name="shop_name" id="shop_name" value="<?= $row["shop_name"] ?? '' ?>">
            </div>
            <div class="form-warpper">
                <label for="shop_phone">เบอร์โทรศัพท์</label>
                <input disabled type="text" name="shop_phone" id="shop_phone" value="<?= $row["shop_phone"] ?? '' ?>">
            </div class="form-warpper">
            <div class="form-warpper">
                <label for="shop_category">หมวดหมู่ร้านค้า</label>
                <select disabled name="shop_category" id="shop_category" value="<?= $row["shop_category"] ?? '' ?>">
                    <option value="อาหาร">อาหาร</option>
                    <option value="เสื้อผ้า">เสื้อผ้า</option>
                    <option value="เครื่องดื่ม">เครื่องดื่ม</option>
                </select>
            </div>
            <div class="form-warpper">
                <label for="shop_description">
                    <span>รายละเอียดร้านค้า</span>
                    <button type="button" onclick="playVoice('shop_description')">เล่นเสียง</button>
                </label>
                <input disabled type="text" name="shop_description" id="shop_description" value="<?= $row["shop_description"] ?? '' ?>">
            </div>
        </form>
        <div style="margin-top: 20px;">
            <a href="view.php">
                <button class="btn btn-success">Back</button>
            </a>
        </div>
    </div>
    <script>
        speechSynthesis.onvoiceschanged = function() {
            console.log(speechSynthesis.getVoices())
            const thVoices = 
                speechSynthesis.getVoices().filter(s => s.lang === "th-TH");
            window.playVoice = function(id, voice = 2) {
                const element = document.getElementById(id);
                const utterance = new SpeechSynthesisUtterance(element.value || element.textContent);
                if (thVoices[voice || 0]) {
                    utterance.voice = thVoices[voice || 0];
                } else {
                    utterance.voice = speechSynthesis.getVoices()[2];
                }
                speechSynthesis.speak(utterance);
            }
        }
    </script>
</body>
</html>