<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>discount</title>
</head>
<body>
    <?php
    $_GET["price"];
    if($_GET["price"] <1000){
        echo "0%";
    }
    elseif($_GET["price"] <=4999){
        echo "5% discount";
    }
    elseif($_GET["price"] <=9999){
        echo "10% discount";
    }
    elseif{
        echo "15% discount";
    }
    ?>
</body>
</html>