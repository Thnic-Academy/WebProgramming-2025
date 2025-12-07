<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        echo "<h1>เกดของคุณ</h1>";
        $score = floatval($_POST["score"]);
        if ($score >= 80 && $score <= 100){
            echo "<h1>เกรด 4<h1/>";
        }
        else if ($score >= 70 && $score < 80){
            echo "<h1>เกรด 3<h1/>";
        }
        else if ($score >= 60 && $score < 70){
            echo "<h1>เกรด 2<h1/>";
        }
        else {
            echo "<h1>ตก</h1>";
        }
    ?>
</body>
</html>