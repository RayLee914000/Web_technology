<?php
    $arr = [0, 1];
    $n = readline();
    for ($i = 2; $i <= $n; $i++){
        $arr[] = bcadd($arr[$i - 1], $arr[$i - 2]);
    }
    echo $arr[$n];