<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
    //echo $_GET["score"]; 
    //echo "<br>";

//$score = $_GET["score"];

if ($_GET["score"] >= 80) {
    echo "4";
} elseif ($_GET["score"] >= 70) {
    echo "3";
} elseif ($_GET["score"] >= 60) {
    echo "2";
} elseif ($_GET["score"] < 60) {
    echo "0";
} 
?>
</body>
</html>