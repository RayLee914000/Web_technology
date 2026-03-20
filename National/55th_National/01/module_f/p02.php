<?php
    $data = [
        "I" => 1,
        "V" => 5,
        "X" => 10,
        "L" => 50,
        "C" => 100,
        "D" => 500,
        "M" => 1000
    ];
    $last = 0;
    $num = 0;
    $str = str_split(readline());
    foreach ($str as $v) {
        if($data[$v] > $last)
            $num -= 2 * $last;
        $num += $data[$v];
        $last = $data[$v];
    }
    echo $num;

