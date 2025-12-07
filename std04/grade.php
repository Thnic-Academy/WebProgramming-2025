<?php

    if($_GET["score"] >= 80 ) {
        echo "เกรด4<br>"
    }elseif($_GET["score"] >= 70 ) {
        echo "เกรด3<br>"
    }elseif($_GET["score"] >= 60 ) {
        echo "เกรด2<br>"
    }elseif($_GET["score"] <= 60 ) {
        echo "ตก<br>"
    }

?>  