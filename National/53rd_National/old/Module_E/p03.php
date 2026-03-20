<?php
$number = readline();
$array = [];
for($k=0;$k<$number;$k++){
    $num = readline();
    $arr = [];
    for($i=2;$i<=$num;$i++){
        $n = 0;
        while($num%$i==0){
            $n++;
            $num = $num / $i;
        }
        if($n==1) $arr[] = $i;
        if($n>1) $arr[] = "$i^$n";
    }
    $array[] = join("*",$arr);
}
foreach ($array as $a){
    echo $a . "\n";
}