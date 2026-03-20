<?php
    $data = [
        "I" => 1,
        "V" => 5,
        "X" => 10,
        "L" => 50,
        "C" => 100,
        "D" => 500,
        "M" => 1000,
    ];
    $str = readline();
    $last = 999999999;
    $n = 0;
    for($i = 0; $i < strlen($str); $i++){
        if($data[$str[$i]] > $last)$n -= $last * 2;
        $n += $data[$str[$i]];
        $last = $data[$str[$i]];
    }
    echo $n;