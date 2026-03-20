<?php
    $search = str_split(readline());
    $string = "";
    do {
        $input = readline();
        $string = $string . $input;
    } while ($input != "</body>" && $input != "");
    $arr = str_split($string);
    $max = 1;
    $deep = 1;
    for ($i = 0; $i < count($arr); $i++) { 
        if($arr[$i] == ">" && $arr[$i - 1] != "/") $deep++;
        if($arr[$i] == "/" && $arr[$i - 1] == "<") $deep-=2;
        if($arr[$i] == $search[0]){
            $state = 1;
            for($j = 1; $j < count($search); $j++){
                if($arr[$i + $j] != $search[$j]) $state = 0;
            }
            if($state == 1)
                $max = ($max > $deep)? $max: $deep;
        }
    }
    print_r($max);