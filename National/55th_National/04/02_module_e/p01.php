<?php
    function fun($n){
        if($n == 1)
            return "N";
        if($n > 2 && $n % 2== 0)
            return "N";
        if($n > 3 && $n % 3 == 0)
            return "N";
        if($n > 5 && $n % 5 == 0)
            return "N";
       $state = true;
        for($i = 5; $i < sqrt($n); $i+=2){
            if($n % $i == 0) {
                $state = false;
                break;
            }
        }
        return ($state)? "Y": "N";
    }
    $n = readline();
    for ($i = 0 ;$i < $n; $i++)
        echo fun(readline()) . "\n";