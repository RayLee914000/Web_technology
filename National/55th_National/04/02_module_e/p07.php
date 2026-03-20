<?php
    $arr = str_replace(["[","]"],"", readline());
    $arr = explode(",", $arr);
    $idx = 1;
    $len = 2;
    $state = true;
    while(isset($arr[$idx + $len - 1]) && $state){
        $d = [];
        for($i = 0; $i < $len; $i++)
            $d[] = $arr[$idx + $i];
        if($d != array_reverse($d))
            $state = false;
        $idx += $len;
        $len *= 2;
    }
    echo ($state)? "Y": "N";