<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

</head>
<body>
<?php
if ($_GET["ราคารวม"]<1000){
echo($_GET["ราคารวม"]);
}
elseif ($_GET["ราคารวม"]<5000){
echo($_GET["ราคารวม"]*0.95);
}
elseif ($_GET["ราคารวม"]<10000){
echo($_GET["ราคารวม"]*0.9);
}
else{
echo($_GET["ราคารวม"]*0.85);
}

?>

</body>
</html>