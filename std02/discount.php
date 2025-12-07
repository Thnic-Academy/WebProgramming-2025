<?php
    $price = $_GET["price"];
   if($price< 1000){
        echo $price;
    }
    elseif($price < 5000 ){
        echo $price*0.05;
    }
    elseif($price < 10000 ){
        echo $price*0.9;
    }
    else{
        echo $price*0.85;
    }

?>