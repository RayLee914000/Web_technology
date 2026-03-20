<?php
session_start();
$arr = [];
for($i=0;$i<4;$i++){
    $arr[] = rand(0, 9);
}
echo implode($arr);
sort($arr);
$_SESSION["verify"] = implode($arr);