<?php
function calculateRectangleArea($length, $width) { //设长和宽，并储存在$calculateRectangleArea里面。
    $area = $length * $width; // $area 可以计算$length，width
    return $area; // 输出和储存$area在$calculateRectangleArea里面（缩写）
}

$len = 10;
$wid = 5;

$result = calculateRectangleArea($len, $wid); // index $len是$length index $wid是$width

echo "The area of the rectangle is: " . $result; // 输出文本和计算

?>