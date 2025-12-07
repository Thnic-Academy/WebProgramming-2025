<?php

    $shop_name = $_POST["shop_name"];
    $shop_phone = $_POST["shop_phone"];
    $shop_category = $_POST["shop_category"];
    $shop_description = $_POST["shop_description"];

    $shop_x = $_POST["x"];
    $shop_y = $_POST["y"];
    $id = $_POST["id"];

    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std01;
        charset=utf8mb4",
        "user01",
        "thnicacademy"
    );
    //อัพโหลดไฟล์ลง folder images
    $save_as = $_POST["old_img"] ?? '';
    
    if(isset($_FILES["shop_img"])){
        $filename = $_FILES["shop_img"]["name"];
        $save_as = "images/" . $shop_x ."_". $shop_y."_". $filename; //1_1_bird.jpg
        move_uploaded_file($_FILES["shop_img"]["tmp_name"],$save_as);
    }
    //แก้ไข
    if($id != '') {
        $stmt = $con->prepare("
        UPDATE `shops` 
        SET `shop_name` = ?,
         `shop_phone`= ?,
         `shop_description` = ?, 
         `shop_category` = ?,
         `shop_img` = ?
        WHERE id = ?
         ");
        $stmt->execute([$shop_name,$shop_phone,$shop_description,$shop_category,$save_as,$id]);
    } else {
        //เพิ่มข้อมูล
        $stmt = $con->prepare("INSERT INTO `shops`
        (`shop_name`, `shop_phone`, `shop_description`, `shop_category`, `shop_x`, `shop_y` ,`shop_img`) 
            VALUES (?,?,?,?,?,?,?)");

        $stmt->execute([$shop_name,$shop_phone,$shop_description,$shop_category,$shop_x,$shop_y,$save_as]);
    }
    header("Location: home.php");

                    