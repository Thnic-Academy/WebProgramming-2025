<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
       echo $_GET["price"]; 
    echo "<br>";
    $price = $_GET["price"];
    echo "<br>";
if ($price < 1000) {
    echo 0%(ไม่มีส่วนลด)<br>;
} 
elseif ($price < 5000 ) {
    echo $price - ($price*0.05);
}
elseif ($price < 4999) {
    echo ;
} 
elseif ($price > 10000) {
    echo 15%<br>;
} 



    ?>
</body>
</html>