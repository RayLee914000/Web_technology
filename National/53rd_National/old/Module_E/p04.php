<?php
$NL = explode(" ",readline());
$Vo = explode(" ",readline());
$mode = readline();
$min = 999999999999999999999;
$data = "";
for($i=0;$i<$NL[0];$i++){
    $d = explode(" ",readline());
    $num = 0;
    for($j=0;$j<$NL[1];$j++){
        if($mode==1){
            $num += ($Vo[$j] - $d[$j]) * ($Vo[$j] - $d[$j]);
        }else{
            if($d[$j]!==$Vo[$j]) $num++;
        }
    }
    if($num < $min){
        $min = $num;
        $data = join(" ", $d);
    }
}
echo $data;