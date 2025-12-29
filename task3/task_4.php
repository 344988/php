<?php

$a = rand(0, 1);
echo "a = $a\n";

$b = ($a === 0) ? null : rand(1, 3);
echo 'b = ';
var_dump($b);

switch ($b) {
    case null:
        echo "b равно null\n";
        break;
    case 1:
        echo "b равно 1\n";
        break;
    default:
        echo "b не null и не 1 (значит 2 или 3)\n";
}

var_dump(isset($b));

$c = $b ?? rand(20, 30);
echo "c = $c\n";
