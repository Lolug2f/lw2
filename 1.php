<?php

function swapMaxAndMin(array &$arr): void
{
    if (count($arr) < 2) {
        return;
    }

    $minValue = min($arr);
    $maxValue = max($arr);

    $minIndex = array_search($minValue, $arr);
    $maxIndex = array_search($maxValue, $arr);

    
    [$arr[$minIndex], $arr[$maxIndex]] = [$arr[$maxIndex], $arr[$minIndex]];
}


$numbers = [7, 2, 9, 1, 5, 8, 3, 4];
echo "До:  " . implode(", ", $numbers) . "\n";

swapMaxAndMin($numbers);

echo "После: " . implode(", ", $numbers) . "\n";
