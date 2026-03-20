<?php
$arr = [];
for($i=0;$i<=3;$i++){
    switch(rand(1,3)){
        case 1 :
            $arr[] = rand(0,9);
            break;
        case 2:
            $arr[] = chr(rand(65,90));
            break;
        case 3:
            $arr[] = chr(rand(97,122));
            break;
    }
}
$sort = rand(0,1);
($sort)?sort($arr):rsort($arr);
$ans = implode($arr);
echo JSON_encode([$arr,$sort,$ans]);
// $arr = [];
// for($i=0;$i<=3;$i++){
//     $arr[] = rand(0, 9);
// }
// sort($arr);
// $ans = implode($arr));
// $_SESSION['ans'] = $ans;
