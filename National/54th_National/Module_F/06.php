<?php
$str = readline();
$state = 0;
$total = 0;
for($i = 0; $i < strlen($str); $i++){
    if($str[$i] == "(") $state++;
    if($str[$i] == ")" && $state > 0){
        $state--;
        $total+=2;
    }
}
echo $total;