<?php
$arr = [];
for($i=0;$i<4;$i++)$arr[] = rand(0,9);
echo json_encode($arr);
session_start();
sort($arr);
$_SESSION['verify'] = implode($arr);