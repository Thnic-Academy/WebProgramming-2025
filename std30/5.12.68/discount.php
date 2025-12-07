<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ได้ลดราคา</title>
</head>
<body>
    <?php 
    $_GET["price"]; 

    if($_GET["price"] > 10000){
        $discount = $_GET["price"]*(15/100);
    } else if($_GET["price"] >= 5000){ 
        $discount = $_GET["price"]*(10/100);
    } else if($_GET["price"] >= 1000){
        $discount = $_GET["price"]*(5/100);
    } else {
        $discount = 0;
    }
    echo ($_GET["price"] - $discount) ." บาท";

    ?>
    <br>
    <form action="./price.php" method="get">
        <input type="submit" value="ย้อนกลับ">
    </form>
</body>
</html>