<?php
    if ( $_GET["score"]>=80 ){
        echo "4<br>";
    } elseif($_GET["score"]>=70){
        echo "3<br>";
    } elseif($_GET["score"]>=60){
        echo "2<br>";
    } else{
        echo "ตก";
    }

?>

<?php
    if ($_GET["score"] >= 80) {
        echo "4<br>";
    }elseif ($_GET["score"] >= 70) {
        echo "3<br>";
    }elseif ($_GET["score"] >= 60) {
        echo "2<br>";
    } else {
        echo "ตก";
    }
?>