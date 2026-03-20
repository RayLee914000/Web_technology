<?php
if(isset($_GET['factor'])){
    $num = $_GET['factor'];
}else{
    $num = "41";
}

$num = (isset($_GET['factor']))?$_GET['factor']:"41";

$num = $_GET['factor']??"41";

$arr = [];
function fun($n){
    global $num,$arr;
    if($n>40) return;
    if($n%$num==0) $arr[] = "$n is a multiple of $num**";
    else $arr[] = $n;
    fun($n+1);
}
fun(1);
echo "<pre>Modified ";
print_r($arr);
echo "</pre>";