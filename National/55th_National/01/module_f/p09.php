<?php
    $arr = [];
    function my_sort($arr, $index){
        for ($i = 0; $i < count($arr); $i++){
            if($index == 0){
                for ($j = $i; $j < count($arr); $j++) {
                    if($arr[$i][0] > $arr[$j][0]){
                        $temp = $arr[$i];
                        $arr[$i] = $arr[$j];
                        $arr[$j] = $temp;
                    }
                }
            }else{
                for ($j = $i; $j < count($arr); $j++) {
                    if($arr[$i][1] < $arr[$j][1]){
                        $temp = $arr[$i];
                        $arr[$i] = $arr[$j];
                        $arr[$j] = $temp;
                    }
                }
            }
            if($index == 1)
                for ($j = 0; $j < count($arr); $j++) 
                    echo $arr[$j][0] . $arr[$j][1] . "\n";
        }
        return $arr;
    }

    $string = explode(" ", strtolower(str_replace(".", "", str_replace(",", "", readline()))));
    foreach ($string as $s) {
        $state = 0;
        foreach ($arr as $key => $value) {
            if($value[0] == $s){
                $arr[$key][1] += 1;
                $state = 1;
            }
        }
        if($state == 0)
            $arr[] = [$s,1];
    }
    $arr = my_sort($arr, 0);
    for ($i = 0; $i < count($arr); $i++) { 
        echo $arr[$i][0] . $arr[$i][1] . "\n";
    }
    echo "\n";
    $arr = my_sort($arr, 1);
    for ($i = 0; $i < count($arr); $i++) { 
        echo $arr[$i][0] . $arr[$i][1] . "\n";
    }