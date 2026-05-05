<?php

function calculateAverage($number){
    if (empty($number)){
    return 0;
   }
    $sum = array_sum($number);
    $count = count($number);
    $average = $sum / $count;
    return $average ;
}

$numbers = [10, 20, 30, 40, 90];
$result = calculateAverage($numbers);
echo "The average of the array is: " . $result;

?>