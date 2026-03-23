<?php

function findLongestSequence(array $arr): array
{
    if (empty($arr)) {
        return ['length' => 0, 'number' => null, 'start' => -1];
    }

    $maxLength = 1;
    $currentLength = 1;
    $maxNumber = $arr[0];
    $currentNumber = $arr[0];
    $maxStartIndex = 0;
    $currentStartIndex = 0;

    for ($i = 1; $i < count($arr); $i++) {
        if ($arr[$i] === $currentNumber) {
            $currentLength++;
        } else {
            
            if ($currentLength > $maxLength) {
                $maxLength = $currentLength;
                $maxNumber = $currentNumber;
                $maxStartIndex = $currentStartIndex;
            }
            
            $currentNumber = $arr[$i];
            $currentLength = 1;
            $currentStartIndex = $i;
        }
    }

    if ($currentLength > $maxLength) {
        $maxLength = $currentLength;
        $maxNumber = $currentNumber;
        $maxStartIndex = $currentStartIndex;
    }

    return [
        'length' => $maxLength,
        'number' => $maxNumber,
        'start'  => $maxStartIndex
    ];
}

$tests = [
    [1, 1, 2, 2, 2, 2, 3, 1, 1, 1, 1, 1],
    [5, 5, 5, 5, 7, 7, 2, 2, 2],
    [1, 2, 3, 4, 5],
    [7, 7, 7, 7, 7, 7, 7],
    []
];

foreach ($tests as $i => $arr) {
    $result = findLongestSequence($arr);
    echo "Тест " . ($i + 1) . ": ";
    if ($result['length'] === 0) {
        echo "массив пустой\n";
    } else {
        echo "число {$result['number']} повторяется {$result['length']} раз подряд ";
        echo "(начиная с индекса {$result['start']})\n";
    }
}