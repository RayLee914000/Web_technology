<?php
    session_start();
    $arr = [];
    for($i = 0;$i <= 3; $i++){
        $arr[] = rand(0, 9);
    }
    $data = implode($arr);
    sort($arr);
    $ans = implode($arr);
    print_r($ans . ", " . $data);
