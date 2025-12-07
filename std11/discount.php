<?php
    if($_GET["price"] <1000){
        echo("ราคา ".$_GET["price"] ." ไม่มีส่วนลดนะค้าบ");
    }
    elseif($_GET["price"] <5000){
        echo("ราคา ".$_GET["price"]-($_GET["price"]*0.05) ." ส่วนลด 5% นะค้าบ");
    }
    elseif($_GET["price"] <10000){
        echo("ราคา ".$_GET["price"]-($_GET["price"]*0.1) ." ส่วนลด 10% นะค้าบ");
    }
    else{
        echo("ราคา ".$_GET["price"]-($_GET["price"]*0.15) ." ส่วนลด 15% นะค้าบ");
    }
?>