<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    if ($_GET["price"] < 1000) {
        echo "0%(ไม่มีส่วนลด)";
    }elseif ($_GET["price"] > 1000) {
        echo "5%";
    }elseif ($_GET["price"] >= 60) {
        echo "10%";
    } elseif ($_GET["price"] >= 60) {
        echo "10%";
    }
?>
</body>
</html>