<?php
$num = readline();
$arr = ["0", "1"];
for ($i = 2; $i <= $num; $i++) {
    $arr[$i] = bcadd($arr[$i - 1], $arr[$i - 2]);
}
echo $arr[$num];
