<?php
    $con = new PDO("mysql:
        host=classroom.thnic.or.th;
        dbname=std08;
        charset=utf8mb4",
        "user06",
        "thnicacademy"
    );

    //ดึงข้อมูล จากตาราง shops
    $stmt = $con->query("SELECT * FROM user");
    $rows = [];
    while ($row = $stmt->fetch()) {
        array_push($rows,$row);
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="admin.css">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="" method="post">
    <h1 class="text">Admin login</h1><br>
    <div>
    <input class="input" type="text" name="user"><br>
    <input class="input" type="password" name="pass"><br><br>
    <button type="submit">Login</button>
    <?php 
    $stmt = $con->prepare("SELECT *
    FROM user
    WHERE user = '?'
    AND pass = '?'");
    $stmt->execute();
    $result = $stmt->fetch();
    if($result>$rows['id'] and $rows>0) {
        header("Location: dashboard.php");
        exit();
    } else {
        echo "รหัสหรือชื่อไม่ถูกต้อง";
    }
    ?>
    </div>
    </form>
</body>
</html>