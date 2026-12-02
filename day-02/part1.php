<?php

$pattern = 'roygbv';
$currentPos = 'r';
$distanceTraveled = 0;

$instructions = file_get_contents('input1.txt');
for ($i = 0;$i < strlen($instructions);++$i) {
    $line = $instructions[$i];
    // determine if its in the same loop, and add the distance
    // otherwise, add the distance from current position to end, and from beginning to letter
    $loopPos = strpos($pattern, $currentPos);
    $nextPos = strpos($pattern, $line);
    $add = 0;
    if ($nextPos > $loopPos) {
        $add = $nextPos - $loopPos;
    } else {
        $add = strlen($pattern) - $loopPos + $nextPos;
    }
    echo "Traveling from {$currentPos} to {$line} adds {$add}",PHP_EOL;
    $distanceTraveled += $add;
    $currentPos = $line;
}

echo "Total Distance {$distanceTraveled}",PHP_EOL;
