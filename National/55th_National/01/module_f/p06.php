<?php
    $left = [];
    $length = 0;
    $max = 0;
    $str = str_split(readline());
    
    foreach ($str as $key => $v) {
        if($v == "(") $left[] = $key;
        if($v == ")"){
            if(count($left) > 0){
                $str[$key] = ".";
                $str[$left[count($left) - 1]] = ".";
                unset($left[count($left) - 1]);
            }
        }
    }
    foreach ($str as $key => $value) {
        echo $value;
        if($value == ".") $length++;
        else{
            $max = ($max > $length)?$max: $length;
            $length = 0;
        }
    }
    $max = ($length > $max)?$length: $max;
    echo $max;