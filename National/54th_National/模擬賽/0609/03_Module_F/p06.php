<?php
    $input = readline();
    $left = 0;
    $result = 0;
    for($i = 0; $i < strlen($input); $i++){
        if($input[$i] == "(") $left++;
        if($input[$i] == ")" && $left > 0) {
            $result += 2;
            $left--;
        }
    }
    echo $result;