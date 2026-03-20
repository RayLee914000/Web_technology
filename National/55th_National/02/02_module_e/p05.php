<?php
    $data = [50,10,5,1];
    $number = readline();
    $result = [];
    for($i = 0; $i < 4; $i++){
        $result[] = intval($number / $data[$i]);
        $number %= $data[$i];
    }
    $total = 0;
    for($i = 3; $i >= 0; $i--) {
        $total += $result[$i];
        echo $data[$i] . " " . $result[$i] . "\n";
    }
    echo $total;