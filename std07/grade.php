<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    echo $_GET["score"];
    echo"<br>";
    if($_GET["score"]>=80){
        echo "4";
    }
     elseif($_GET["score"]>=70){
        echo "3";
    }
      elseif($_GET["score"]>=80){
        echo "2";
    }
     else{
        echo "ตกค้าบบ";
     }
?> 
</body>
</html>