<?php
    $string = str_split(readline());
    $left = [];
    for($i = 0 ; $i < count($string); $i++){
        if($string[$i] == "(") $left[] = $i;
        else if(count($left) > 0){
            $string[$i] = ".";
            $string[array_pop($left)] = ".";
        }
    }
    $n = 0; $max = 0;
    for ($i = 0; $i < count($string); $i++){
        if($string[$i] == ".")
            $n++;
        else {
            $max = max($max, $n);
            $n = 0;
        }
    }
    $max = max($max, $n);
    echo $max;