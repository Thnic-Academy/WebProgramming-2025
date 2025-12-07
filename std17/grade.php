<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php 
    echo $_GET["name"]; 
    echo "<br>";
    
    if( $_GET["name"] >= 80 ){
        echo "4";
    } elseif( $_GET["name"] >=70){
        echo "3";
    } elseif( $_GET["name"]>=60){
     echo "2";
    }else{
        echo "0";
    }

?>
</body>
</html>