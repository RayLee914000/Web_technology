<?php
$arr = [1,1];
for($i=1;$i<93;$i++)$arr[] = $arr[$i-1] + $arr[$i];
echo number_format($arr[readline()-1], 0,"",0);