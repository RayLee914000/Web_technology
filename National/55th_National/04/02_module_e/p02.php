<?php
    $val = [
        "I" => 1,
        "V" => 5,
        "X" => 10,
        "L" => 50,
        "C" => 100,
        "D" => 500,
        "M" => 1000,
    ];
    $last = 999999999999;
    $v = 0;
    $str = str_split(readline());
    foreach ($str as $s){
        if($val[$s] > $last)
            $v -= 2 * $last;
        $v += $val[$s];
        $last  = $val[$s];
    }
    echo $v;