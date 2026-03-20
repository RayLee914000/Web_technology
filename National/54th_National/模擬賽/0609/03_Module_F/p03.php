<?php
$num = readline();
$val1 = 0;
$val2 = 1;
for($i = 0 ;$i < $num - 1; $i++){
    $s = $val2;
    $val2 = $val2 + $val1;
    $val1 = $s;
}
echo number_format($val2,0,'','');