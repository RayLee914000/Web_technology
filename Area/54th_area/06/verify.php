<?php
$arr = [];
for($i=0;$i<4;$i++){
    $arr[] = rand(0,9);
}
echo json_encode(implode($arr));
sort($arr);
session_start();
$_SESSION['verify'] = implode($arr);