<?php

    $shop_name = $_POST["shop_name"];
    $shop_phone = $_POST["shop_phone"];
    $shop_category = $_POST["shop_category"];
    $shop_description = $_POST["shop_description"];

    $shop_x = $_POST["x"];
    $shop_y = $_POST["y"];

    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std08;
        charset=utf8mb4",
        "user10",
        "thnicacademy"
    );

    $stmt = $con->prepare("INSERT INTO `shops`
    (`shop_name`, `shop_phone`, `shop_description`, `shop_category`, `shop_x`, `shop_y`) 
        VALUES (?,?,?,?,?,?)");

    $stmt->execute([$shop_name,$shop_phone,$shop_description,$shop_category,$shop_x,$shop_y]);

    header("Location: home.php");

                    