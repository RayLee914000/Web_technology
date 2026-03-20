<?php
    $html = "";
    $search = readline();
    $input = "";
    do{
        $input = readline();
        $html = $html . $input;
    }while($input != "</body>" && $input != "");
    $deep = 1;
    $max = 1;
    for($i = 0; $i < strlen($html); $i++){
        if($html[$i] == ">" && $html[$i - 1] != "/") $deep += 1;
        else if($html[$i] == "/" && $html[$i - 1] == "<") $deep -= 2;
        if($html[$i] == $search[0] && $html[$i - 1] == "<"){
            $state = true;
            for($j = 1; $j < strlen($search); $j++)
                if($html[$i + $j] != $search[$j]) $state = false;
            if($state) $max = max($max, $deep);
        }
    }
    echo $max;