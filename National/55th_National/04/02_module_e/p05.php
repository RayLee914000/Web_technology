<?php
    $val = [50, 10 ,5 ,1];
    $result = [];
    $num = readline();
    for($i = 0; $i < 4; $i++){
        $result[] = intval($num / $val[$i]);
        $num %= $val[$i];
    }
    $total = 0;
    for ($i = 3; $i >= 0 ; $i--){
        echo $val[$i] . " " . $result[$i] . "\n";
        $total += $result[$i];
    }
    echo $total;