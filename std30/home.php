<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแผนผังตลาด</title>
    <link rel="stylesheet" href="home.css">
</head>
<body>
    <h1>แผนผังตลาด</h1>
    <div>
        <bottom> จัดการแผงค้า </bottom>
        <bottom> ดูแผนผังตลาด </bottom>
    </div>
    <div class="grid-container">
        <?php
            for ($y=1; $y <= 5; $y++) {
                for ($x=1; $x <= 5; $x++) { 
                    echo '
                    <div class="cell" style="margin-bottom: 20px;"> 
                        <form action="shop.php" method="get">
                            <input type="text" name="x" value="'.$x.'" hidden>
                            <input type="text" name="y" value="'.$y.'" hidden>
                            <button type="submit"></button>
                        </form>
                    </div>
                    ';
                }
                echo "<br>";
            }
        ?>
    </div>
    
</body>
</html>