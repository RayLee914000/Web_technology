<?php
//function dfs($re, $max, $arr = [])
//{
//    if ($re == 0) {
//        echo implode(" ", $arr) . "\n";
//        return;
//    }
//    for ($i = min($re, $max); $i >= 1; $i--) {
//        $arr[] = $i;
//        dfs($re - $i, $i, $arr);
//        array_pop($arr);
//    }
//}
//
//$num = readline();
//dfs($num, $num);
//function dfs ($arr = []){
//    echo implode(" ", $arr) . "\n";
//    for ($i = 0 ;$i < count($arr); $i++){
//        if($arr[$i] > 1 && (!isset($arr[$i + 1]) || $arr[$i + 1] == 1)){
//            $arr[] = 1;
//            $arr[$i] -= 1;
//            dfs($arr);
//            array_pop($arr);
//            $arr[$i]+=1;
//        }
//        if(isset($arr[$i + 1]) && $arr[$i + 1] + 1 < $arr[$i] ){
//            $arr[$i + 1] += 1;
//            $arr[$i] -= 1;
//            dfs($arr);
//            $arr[$i + 1] -= 1;
//            $arr[$i] += 1;
//        }
//    }
//}
//$number = readline();
//dfs([$number]);
function fun($arr){
    while($arr[0] != 1){
        echo implode(" ", $arr) . "\n";
        for($i = count($arr) - 1; $i >= 0; $i--){
            if($arr[$i] != 1){
                $arr[$i] -= 1;
                if(!isset($arr[$i + 1]) || $arr[$i] == 1)
                    $arr[] = 1;
                else
                    $arr[$i + 1] += 1;
                break;
            }
        }
    }
    echo implode(" ", $arr) . "\n";
}
fun([readline()]);
