<?php
$result = explode(" ",readline());
$num = readline();
$arr = [];
for($i=0;$i<$num;$i++) $arr[] = readline();
$search = [$result[0]];
$run = true;
$ans = false;
$number = 1;
while($run&&!$ans){
    $sea = [];
    foreach($search as $s){
        for($i=0;$i<count($arr);$i++){
            if(fun($s,$arr[$i])){
                if($arr[$i]==$result[1]) $ans = true;
                $sea[] = $arr[$i];
                array_splice($arr,$i,1);
            }
        }
    }
    $number += 1;
    $search = $sea;
    if(count($search)==0) $run = false;
}
if($ans) echo $number;
else echo "0";
function fun($a,$b){
    $val1 = str_split($a);
    $val2 = str_split($b);
    $num = 0;
    for($i=0;$i<count($val1);$i++) if($val1[$i]===$val2[$i])$num++;
    return $num == 1;
}