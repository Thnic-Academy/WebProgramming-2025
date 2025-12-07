<?php
    $a = $_GET["amount"];
    if ( $a < 1000 ){
        echo $a ;
    } 
    elseif ($a <4999 ){
        echo $a * 0.95;
    } 
    elseif ($a < 9999){
        echo $a * 0.90;
    }
    else ($a < 50000 ){
        echo $a *0.85;
    }

?>