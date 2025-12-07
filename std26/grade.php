<?php
    
     $score = $_POST["score"]; 
    echo "<br>";
    if ($_POST["score"] >=80) {
        echo "คุณได้เกรด 4 !";
    } elseif ($_POST["score"] >=70) {
        echo "คุณได้เกรด 3 !";
    } elseif ($_POST["score"] >=60) {
        echo "คุณได้เกรด 2 !";
    } elseif ($_POST["score"] <=60){
        echo "คุณสอบตก :<";
    }

?>