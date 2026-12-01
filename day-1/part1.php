<?php

$map = [];

$f = fopen('input.txt', 'r');
while($line = fgets($f)) {
    $number = trim($line);
    if (!isset($map[$number])) {
        $map[$number] = 0;
    }
    $map[$number]++;
}

arsort($map);
reset($map);

$nums = [];
for($i = 0;$i < 3;++$i) {
    $nums[] = key($map);
    echo key($map),PHP_EOL;
    next($map);
}

echo $nums[0] * $nums[1] * $nums[2],PHP_EOL;