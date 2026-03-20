<?php
session_start();
$arr=[];
for($i=0;$i<=3;$i++){
    $arr[] = rand(0,9);
}
$verify = implode($arr);
sort($arr);
$ans = implode($arr);
$_SESSION['ans'] = $ans;
echo json_encode([$verify, $ans]);