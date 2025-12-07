<?php
    $number = $_GET["number"];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, inital-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table border="1">
        <thead>
            <tr>
                <th>แม่สูตรคูณ</th>-$_COOKIE
                <th>ผลลัพธ์</th>
            </tr>
        </thead>
        <tbody>
            <?php
                for ($i = 1; $i <= $_GET["count"]; $i++) {
                    echo "<tr>";
                       echo "<td>$number*$i</td>";
                       echo "<td>".$number*$i."</td>";
                    echo "</tr>";
                }
            ?>
        </tbody>
    </table>
</body>
</html>