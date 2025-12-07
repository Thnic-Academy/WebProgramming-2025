<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=, initial-scale=1.0">
    <title>Document</title>
</head>
<?php
$name = "น้ำค้าง";
$a = 10;
$b = 5.55;

   echo "My first PHP script!";
   echo $name;
   echo $a + $b;
   echo "<br>";

   $firt_name = "yelly";
   $last_name = "thnic";
   echo $firt_name . $last_name;
   echo "<br>";

   $count = 5 ;
   echo ++$count;
   echo "<br>";
   echo $count++;

   echo "<br>";
   $count = 5 ;
   echo $count++;
   echo $count++;
   echo $count++;
   echo "<br>";
   echo $count;

    echo "<br>";
$score = 85;
if ($score >= 80) {
    echo "สอบผ่าน";
}

    echo "<br>";
$ccv = 85;
if ($ccv - 20 > 80) {
    echo "สอบผ่าน";
} else {
    echo "สอบตก";
}

$omg = 65;
if ($omg >= 80) {
    echo "A";
} elseif ($omg >= 70) {
    echo "b";
} elseif ($omg >= 60) {
    echo "c";
} elseif ($omg >= 50) {
    echo "d";
} else ($omg <= 50) {
    echo "f";
}

   //&&
   //||
   //!
?>
</body>
</html>