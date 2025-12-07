<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>discount</title>
</head>
<body>
    <?php 
    $price = $_GET["price"];
    if($price <1000){
        echo $price;
    }elseif($price <= 4999){
            echo $price*0.95;
    }elseif($price <= 9999){
            echo $price*0.9;
    }else{
            echo $price*0.85;
        }
    
    ?>
</body>
</html>