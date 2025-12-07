<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>หน้าแผนผังตลาด</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="grid-container">
        <?php
            for ($y=1; $y <= 2; $y++) {
                for ($x=1; $x <= 2; $x++) { 
                    echo '
                    <div class="cell" style="margin-bottom: 20px;"> 
                        <form action="shop.php" method="get">
                            <input type="text" name="x" value="'.$x.'" hidden>
                            <input type="text" name="y" value="'.$y.'" hidden>
                            <button type="submit">submit</button>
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

        
</body>
</html>