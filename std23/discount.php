<?php
    $money = $_GET["money"];
    if($money <= 1000 ){
        echo $money;
}elseif($money < 5000 ){
    echo $money*0.95;
}
elseif($money < 10000 ){
    echo $money*0.9;
}else {
    echo $money*0.85;
}

?>   