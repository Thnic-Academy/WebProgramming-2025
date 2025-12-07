<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php

    if($_GET["คะแนนสอบ"] >=79){
        echo"คุณได้เกรด4";
    }
    elseif($_GET["คะแนนสอบ"]>=70){
        echo"คุณได้เกรด3";
    }
    elseif($_GET["คะแนนสอบ"]>=60){
        echo"คุณได้เกรด2";
    }
    else{
        echo"คุณตก";
    }
    ?>
    

</body>
</html>