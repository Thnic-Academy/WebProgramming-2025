<?php
     $amount = $_POST["score"]; 

    if ($amount <1000) {
        echo $amount;
    } 
    elseif ($amount < 5000) {
        echo $amount - $amount*0.95;
    } 
    elseif ($amount < 10000) {
        echo $amount - $amount*0.9;
    }
     else{
        echo $amount - $amount*0.85;
     }


?>