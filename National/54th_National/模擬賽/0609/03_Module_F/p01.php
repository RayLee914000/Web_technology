<?php
$num = readline();
$result = [];
for($i = 0; $i < $num; $i++){
    $n = readline();
    $state = true;
    for($j = $n - 1; $j >= 2; $j--) {
        if($n % $j == 0) $state = false;
    }
    $result[] = ($state)?"Y":"N";
}
foreach($result  as $r){
    echo $r . "\n";
}