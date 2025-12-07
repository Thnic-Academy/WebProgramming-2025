<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
    echo $_get["score"];
    echo"<br>";
    if($get(point >= 80)){
        echo "4";
    }
     elseif($get(point >=70)){
        echo "3";
    }
      elseif($get(point >=60)){
        echo "2";
    }
     else($get(point < 60)){
        echo "ตกค้าบบ";
     }
?> 
</body>
</html>