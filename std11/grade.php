<?php
    if($_GET["score"]>=80){
        echo("ได้เกรด 4 นะค้าบบ");
    }
    elseif($_GET["score"]>=70){
        echo("ได้เกรด 3 นะค้าบบ");
    }
    elseif($_GET["score"]>=60){
        echo("ได้เกรด 2 นะค้าบบ");
    }
    else{
        cho("ตกนะค้าบบ ไปเรียนมาใหม่");
    }
?>