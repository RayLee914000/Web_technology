<?php
    session_start();
    $arr = [];
    for($i = 0; $i<4;$i++){
        $arr[] = rand(0,9);
    }
    $verify = implode($arr);
    sort($arr);
    $_SESSION['verify'] = implode($arr);
    echo json_encode($verify);