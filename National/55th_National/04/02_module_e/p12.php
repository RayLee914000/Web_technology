<?php
function diff($a, $b){
    $d = 0;
    for($i = 0; $i < strlen($a); $i++)
        if($a[$i] != $b[$i]) $d++;
    return $d;
}

function fun($a, $b, $n, $max){
    global $data;
    $arr = [];
    if($n > $max) return 0;
    foreach($a as $a2){
        foreach($data as $d){
            if(diff($a2, $d) == 1){
                $arr[] = $d;
                if($d == $b) return $n;
            }
        }
    }
    return fun($arr, $b, $n + 1, $max);
}

$input = explode(" ", readline());
$n = readline();
$data = [];
for ($i = 0; $i < $n; $i++)
    $data[] = readline();

$ans = fun([$input[0]], $input[1], 1 , $n);
if($input[0] == $input[1]) echo 1;
else echo ($ans > 0)?$ans + 1: 0;