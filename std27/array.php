<?php
    $arr = ["bmw","audi","toyota"];
    foreach($arr as $car) {
        echo $car."<br>";
    }
    for ($i=0; $i < 3; $i++) { 
        echo $arr[$i]."<br>";
    }
        for ($i=0; $i < count($arr); $i++) { 
        echo $arr[$i]."<br>";
    }
    //if(in_array)(bmw, $arr)
        
?>