<?php
    $result = [];
    $min = 99999999999999;
    $type = explode(" ", readline());
    usort($type, function ($a, $b){ return $b - $a;} );
    function fun($n, $arr){
        global $type, $result, $min;
        if($n == 0 && $min > array_sum($arr)) {
            $result = $arr;
            $min = array_sum($arr);
        }
        for($i = 0; $i < count($type); $i++)
            if($n >= $type[$i]){
                $arr[$i] += 1;
                fun($n - $type[$i], $arr);
                $arr[$i] -= 1;
            }
    }
    $arr = array_fill(0, count($type), 0);
    fun(readline(), $arr);
    for($i = count($type) - 1; $i >= 0 ; $i--)
        echo $type[$i] . " " . $result[$i] . "\n";
    echo $min;