<?php
$str = readline();
$str = str_replace("null", "0", $str);
$arr = json_decode($str);
$result = true;
$idx = 1;
$length = 1;
while(true){
    $val1 = array_slice($arr, $idx, $length);
    $val2 = array_reverse(array_slice($arr, $idx + $length, $length));
    if($val2 !== $val1) $result = false;
    $idx = $idx + $length * 2;
    $length *= 2;
    if(!isset($arr[$idx])) break;
}
echo ($result)?"Y":"N";