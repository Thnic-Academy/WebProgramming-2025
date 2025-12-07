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

    $bb = $_GET["price"]; 

    if ($bb < 1000){
        echo $bb ;
    } elseif ($bb < 5000){
        echo $bb - $bb*0.05;
    } elseif ($bb < 10000){
        echo $bb - $bb*0.1;
    } else {
        echo $bb - $bb*0.15;
    }
?>
</body>
</html>