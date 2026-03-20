<?php
    $tree = json_decode(readline());
    $state = true;
    $index = 1;
    $length = 1;
    while($index < count($tree)){
        $arr = array_slice($tree, $index, $length * 2);
        if($arr != array_reverse($arr)) {
            $state = false;
        }
        $index += $length * 2;
        $length++;
    }
    echo ($state)? "Y": "N";

//$line = json_decode(readline());
//for ($i = 2; $i < count($line); $i = $i * $i) {
//    $temp = array_slice($line, $i - 1, $i);
//    for ($j = 0; $j < count($temp); $j++) {
//        if ($temp[$j] != $temp[(count($temp) - 1) - $j]) {
//            echo "N";
//            return;
//        }
//    }
//}
//echo "Y";