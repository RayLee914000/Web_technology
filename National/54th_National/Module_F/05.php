<?php
$arr = [50,10,5,1];
$num = readline();
for($i = 0; $i < 4; $i++){
    echo $arr[$i] . " " . intval($num / $arr[$i]) . "\n";
    $num = $num % $arr[$i];
}