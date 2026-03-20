<?php
    $str = explode(",", str_replace("]", "", str_replace("[", "", readline())));
    $state = 1;
    $idx = 1;
    $num = 1;
    while(isset($str[$idx])){
        $a = array_slice($str, $idx, $num);
        $b = array_slice($str, $idx + $num, $num);
        $b = array_reverse($b);
        if($a != $b) $state = 0;
        $idx += $num * 2;
        $num += 1;
    }
    echo ($state)?"Y\n":"N\n";