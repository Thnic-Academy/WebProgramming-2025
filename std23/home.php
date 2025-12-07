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
    $stmt = $con->query("SELECT * FROM shops");

    $rows = [];
    while ($row = $stmt->fetch()) {
        array_push($rows,$row);
    }

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแผนผังตลาด</title>
    <link rel="stylesheet" href="template.css">
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <div class="bigcon">

        <div class="container">
            <div class="box1">
    
                <h1></h1>
            </div>
            <div class="button-container">
                <button>จัดการแผง</button>
                <a href="view.php">
                    <button>ดูแผนผังตลาด</button>
                    </a>
            </div>
            <div class="guideline">
                <div class="head">ระบบจัดการตลาดแอดมิน</div>
            </div>
            <div class="box2">
                <div>ช่องสีเขียว = แผงที่จองแล้ว </div>
                <div>ช่องสีขาว = แผงว่าง</div>
                
            </div>
            <div class="box3"> <h1> </h1> </div>
    </div>

        <div class="grid-container">
            <?php
                for ($y=1; $y <= 30; $y++) {
                    for ($x=1; $x <= 30; $x++) { 
                        $has_value = "";
                        foreach ($rows as $row) {
                            if($row["shop_x"] == $x && $row["shop_y"] == $y){
                                $has_value = "darkgreen";
                            }
                        }
                        echo '
                        <div class="cell"> 
                            <form action="shop.php" method="get">
                                <input type="text" name="x" value="'.$x.'" hidden>
                                <input type="text" name="y" value="'.$y.'" hidden>
                                <button style="background:'.$has_value.';" type="submit"></button>
                            </form>
                        </div>
                        ';
                    }
                }
            ?>
        </div>
    </div>
    <footer>
    <div>
        
    </div>
    </footer>
</body>
</html>