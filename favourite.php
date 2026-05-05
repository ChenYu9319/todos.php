<?php
    $favorites = ["Wuthering Waves", "Punishing Gray Raven", "NTE", "GTA5", "Minecraft"];
    $intro = "Here is a list of my favorite games:";
    $highlight = true;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Favorites Games</title>
</head>
<body>
    <?= $intro ?>
    <ol>
        <?php 
        foreach ($favorites as $index => $fav) : $style = "";
            if ($highlight && $index === 0) {
                $style = ' style="color: blue;"';
            }
        ?>
            <li<?= $style ?>><?= $fav ?></li>
        <?php endforeach; ?>

    </ol>
</body>
</html>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?= $intro ?>
    <ol>
        <?php foreach($favorites as $index => $fav): // 开始循环, 让favorites变成index, index是从farvoties里面选出来?> 
            <li <?= $index == 0 && $highlight ? "style='color: blue'" : "" // 如果index是第0和highlight是true, 就会执行color blue?>><?= $fav // 把后面的也放出来?></li>
        <?php endforeach; // 结束执行?>
    </ol>
</body>
</html>