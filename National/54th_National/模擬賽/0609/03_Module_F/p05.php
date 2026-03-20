<?php
$arr = [50,10,5,1];
$num = readline();
$result = [];
$total =0;
for($i = 0 ;$i < 4; $i++){
    $result[] = intval($num / $arr[$i]);
    $num = $num % $arr[$i];
    $total += $result[$i];
}
for($i = 3; $i >= 0; $i--){
    echo $arr[$i] . " " . $result[$i] . "\n";
}
echo $total;