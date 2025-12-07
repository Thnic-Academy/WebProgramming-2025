<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>สูตรคูณแม่ <?php echo $_GET["multiplicand"]; ?></title>
</head>
<body>

    <h3>สูตรคูณแม่ <?php echo $_GET["multiplicand"]; ?></h3>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>แม่สูตรคูณ</th>
            <th>ผลลัพธ์</th>
        </tr>

        <?php
        $multiplicand = $_GET["multiplicand"];
        $limit = $_GET["limit"];
        
        for($i=1; $i<=$limit; $i++){
            echo "<tr>";
                echo "<td>" . $multiplicand . " x " . $i . "</td>";
                echo "<td>" . ($multiplicand * $i) . "</td>";
            echo "</tr>";
        }
        ?> 
        
        <form action="./muti.php" method="get">
        <input type="submit" value="ย้อนกลับ">
        </form>
        <br><br>
    </table>
</body>
</html>