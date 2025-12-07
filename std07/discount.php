<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    $discount = $_POST["price"];
    $price;
    if($discount >= 10000){
        $price=$discount*(85/100);
        echo $price;
    }
     elseif($discount >=5000){
        $price=$discount*(90/100);
        echo $price;
    }
    elseif($discount >=5000){
      $price=$discount*(95/100);
        echo $price;
    }
     else{
      $price=$discount;
        echo $price;
    }
    ?>


    
</body>
</html>