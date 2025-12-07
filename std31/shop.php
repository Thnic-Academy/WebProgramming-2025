<!DOCTYPE html>
<html lang="th">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>Market Map Grid</title>
    <link rel="stylesheet" href="style.css" />
</head>

<body>
    <?php
    $rows = 50;
    $cols = 50;
    ?>
    <div class="main">
        <div class="mainBox">
            <table id="gridBox" class="grid">
                <?php for ($r = 0; $r < $rows; $r++) : ?>
                    <tr>
                        <?php for ($c = 0; $c < $cols; $c++) : ?>
                            <td>
                                <button class="positionBtn" data-x="<?= $c ?>" data-y="<?= $r ?>" title="x: <?= $c ?>, y: <?= $r ?>"></button>
                            </td>
                        <?php endfor; ?>
                    </tr>
                <?php endfor; ?>
            </table>
        </div>
    </div>
</body>
</html>