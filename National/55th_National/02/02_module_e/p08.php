<?php
    $search = readline();
    $html = "";
    do{
        $input = readline();
        $html = $html . $input;
    }while($input != "</body>" && $input != "");

    $deep = 1;
    $max = 0;
    for($i = 0; $i < strlen($html); $i++){
        if($html[$i] == ">" && $html[$i - 1] != "/") $deep += 1;
        if($html[$i] == "/" && $html[$i - 1] == "<") $deep -= 2;
        if($html[$i] == "<"){
            $state = true;
            for($j = 0; $j < strlen($search); $j++){
                if($html[$i + $j + 1] != $search[$j]) $state = false;
            }
            if($state)$max = ($max > $deep)? $max: $deep;
        }
    }
    echo $max;
