<?php
$input = readline();
$val = [
    "I" => 1,
    "V" => 5,
    "X" => 10,
    "L" => 50,
    "C" => 100,
    "D" => 500,
    "M" => 1000,
];
$result = 0;
$last = 0;
for($i = strlen($input) - 1; $i >= 0 ; $i-- ){
    ($val[$input[$i]] < $last)?$result -= $val[$input[$i]]: $result += $val[$input[$i]];
    $last = $val[$input[$i]];
}
echo $result;