<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>ผลการคำนวณส่วนลด</title>
</head>
<body>

<?php
if (isset($_POST['amount'])) {
    $amount = $_POST['amount'];

    if ($amount < 1000) {
        $discountRate = 0;
    } elseif ($amount < 5000) {
        $discountRate = 0.05;
    } elseif ($amount < 10000) {
        $discountRate = 0.10;
    } else {
        $discountRate = 0.15;
    }

    $discount = $amount * $discountRate;
    $total = $amount - $discount;

    echo "<h2>ยอดซื้อ: ".number_format($amount,2)." บาท</h2>";
    echo "<h2>ส่วนลดที่ได้รับ: ".($discountRate*100)." %</h2>";
    echo "<h2>จำนวนเงินส่วนลด: ".number_format($discount,2)." บาท</h2>";
    echo "<h2>ยอดสุทธิหลังหักส่วนลด: ".number_format($total,2)." บาท</h2>";
}
else {
    echo "<h3>กรุณากรอกยอดซื้อจากหน้า price.php</h3>";
}
?>

</body>
</html>