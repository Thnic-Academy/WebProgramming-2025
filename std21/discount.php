<?php
    if ($_GET["number"] < 1000) {
        echo "number";
    }elseif ($_GET["number"] < 5000) {
        echo "number"*0.95 ;
    }elseif ($_GET["number"] < 10000) {
        echo "number"*0.9 ;
    }else {
        echo "number"*0.85;
    }
?>