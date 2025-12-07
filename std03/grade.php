<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>grade</title>
</head>
<body>
    <?php 
    $_GET["grade"];
    if($_GET["grade"] >= 80){
        echo "4";
    }   elseif($_GET["grade"] >= 70){
            echo "3";
    }elseif($_GET["grade"] >= 60){
            echo "2";
    }else {
            echo "ตก";
        }
    
    ?>
</body>
</html>