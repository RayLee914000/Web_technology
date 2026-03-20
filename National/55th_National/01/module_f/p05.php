<?php
    $num = readline();
    $result = [];
    $n = [50, 10, 5, 1];
    for ($i = 0; $i < 4; $i++) { 
        $result[] = (($num - $num % $n[$i]) / $n[$i]);
        $num = $num % $n[$i];
    }
    $num = 0;
    for($i = 3; $i >= 0; $i--){
        echo $n[$i] . " " . $result[$i] . "\n";
        $num += $result[$i];
    }
    echo $num;
    
    