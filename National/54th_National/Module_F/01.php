<?php
$num = readline();
$result = [];
for($i = 0; $i < $num; $i++){
    $state = true;
    $n = readline();
    for($j = 2; $j < $n - 1; $j++) {
        if ($n % $j == 0) $state = false;
        if(!$state)break;
    }
    $result[] = $state;
}
foreach($result as $r) echo ($r)?"Y\n":"N\n";