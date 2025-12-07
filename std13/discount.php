<?php
$number = $_GET["Price"];
?>
<?php
    if ($number < 1000) {
        echo "$number" ;
    }elseif ($number < 5000) {
        echo $number-$number*0.05;
    }elseif ($number  < 10000) {
        echo $number-$number*0.1;
    }elseif($number >= 10000) {
        echo $number-$number*0.15;
    }
    ?>