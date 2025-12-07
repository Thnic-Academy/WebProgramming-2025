<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php 
        $name = "โน่";
        $a = 100;
        $b = 3;

        if($a >= 100 && $b > 5) { // true && false
           echo "พี่เยลเก่งมาก";
        } 

        if($a >= 80) {
            echo "พี่นุเก่งมาก";
        } elseif($b > 2) {
            //
        } else{
            //
        }

        if($a >= 60){
            echo "พี่สกายเก่งมาก";
        } else {
            echo "พี่คิวเก่งมาก";
        }

        //ตัวแปร count เก็บค่า 5
        // $count = 5;
        // echo $count;
        // echo "<br>";
        // echo ++$count;
        // echo ++$count;
        // echo ++$count;
        // //ตัวแปร $count = $count + 1;
        // echo "<br>";
        // echo $count;

    ?>
</body>
</html>