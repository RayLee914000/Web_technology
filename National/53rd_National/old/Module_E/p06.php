<?php
$data = explode(" ", readline());
$add = [[],[],[]];
$other = [[],[],[]];
$result = [];
$left = 0;
foreach ($data as $d){
    if($d == "+" || $d == "-") $add[$left][] = $d;
    else if($d == "*" || $d == "/") $other[$left][] = $d;
    else if($d=="(") $left++;
    else if($d==")"){
        foreach($other[$left] as $v) $result[] = $v;
        foreach($add[$left] as $v) $result[] = $v;
        $left--;
    }else $result[] = $d;
}
foreach($other[0] as $v) $result[] = $v;
foreach($add[0] as $v) $result[] = $v;
echo join(" ",$result) . "\n";
$num = join(" ",$data);
echo eval("return $num;");