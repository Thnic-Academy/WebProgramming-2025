<?php 
    echo $_GET["number"]; 
    echo "<br>";

    $number = $_GET["number"]; 
    $ijk = $_GET["ijk"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>แม่สูตรคูณ</th>
                <th>ผลลัพธ์</th>
            </tr>
    </thead>
    <tbody>
        <?php
        for ($i = 1; $i <= $ijk; $i++) {
            echo "<tr>";
              echo "<td>$number*$i</td>";
              echo "<td>".$number*$i."</td>"
              echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</body>
</html>