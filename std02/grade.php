<?php
    if($_GET["score"] >= 80){
        echo "4";
    }
    elseif($_GET["score"] >= 70 ){
        echo "3";
    }
    elseif($_GET["score"] >= 60 ){
        echo "2";
    }
    elseif($_GET["score"] >=50 ){
        echo "1";
    }
     else{
        echo "ตก";
    }
?>