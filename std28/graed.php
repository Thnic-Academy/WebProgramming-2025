<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณเกรด</title>
</head>
<body>

<?php
if (isset($_POST['score'])) {
    $score = $_POST['score'];

    if ($score >= 80) {
        $grade = 4;
    } elseif ($score >= 70) {
        $grade = 3;
    } elseif ($score >= 60) {
        $grade = 2;
    } else {
        $grade = "ตก";
    }

    echo "<h2>คะแนนที่กรอก: $score</h2>";
    echo "<h3>ได้เกรด: $grade</h3>";
} else {
    echo "<h3>กรุณากรอกคะแนนจากหน้า score.php</h3>";
}
?>

</body>
</html>