<?php
$array = [50,10,5,1];
$result = [];
$number = readline();
foreach ($array as $arr){
    $result[] = intval($number / $arr);
    $number = $number % $arr;
}
$n = 0;
for($i=3;$i>=0;$i--){
    echo "$array[$i] $result[$i] \n";
    $n += $result[$i];
}
echo $n;