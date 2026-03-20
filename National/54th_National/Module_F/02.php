<?php
    $string = readline();
    $total = 0;
    $last = -1;
    for($i = strlen($string) - 1; $i >= 0; $i--){
        $roma = array(
            "I" => 1,
            "V" => 5,
            "X" => 10,
            "L" => 50,
            "C" => 100,
            "D" => 500,
            "M" => 1000,
        );

        ($roma[$string[$i]] < $last)?$total -= $roma[$string[$i]]: $total += $roma[$string[$i]];
        $last = $roma[$string[$i]];
    }
    echo $total;