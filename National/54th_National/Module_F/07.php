<?php
$str = readline();
$str = str_replace("null", "0", $str);
$arr = json_decode($str);
$x = 0;
$val1 = [];
$val2 = [];
$idx = 1;
$result = true;
while(true){
    $val1 = array_slice($arr, $idx, pow(2, $x));
    $idx += pow(2, $x);
    $val2 = array_reverse(array_slice($arr, $idx, pow(2, $x)));
    if($val2 != $val1) {
        $result = false;
        break;
    }
    $idx += pow(2, $x);
    if(!isset($arr[$idx])) break;
    $x++;
}
echo ($result)? "Y": "N";