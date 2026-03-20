<?php
    $string = readline();
    $left = [];
    $max = 0;
    for($i = 0; $i < strlen($string); $i++){
        if($string[$i] == "(") $left[] = $i;
        else if(count($left) >= 1){
                $p = array_pop($left);
                $string[$p] = ".";
                $string[$i] = ".";
        }
    }
//    print_r($string);
    $length = 0;
    for ($i = 0; $i < strlen($string); $i++){
        if($string[$i] == ".") $length++;
        else {
            $max = ($max > $length) ? $max : $length;
            $length = 0;
        }
    }
    echo ($max > $length)? $max: $length;