<?php

function sumMainDiagonal(array $matrix): int|float
{
    $sum = 0;
    $n = count($matrix);

    for ($i = 0; $i < $n; $i++) {
         
        if (isset($matrix[$i][$i])) {
            $sum += $matrix[$i][$i];
        }
    }

    return $sum;
}


$matrix1 = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9]
];

$matrix2 = [
    [10, 2,  3,  4],
    [5,  20, 7,  8],
    [9,  1,  30, 4],
    [5,  6,  7,  40]
];

echo "Сумма главной диагонали 1: " . sumMainDiagonal($matrix1) . "\n";  // 15
echo "Сумма главной диагонали 2: " . sumMainDiagonal($matrix2) . "\n";  // 100