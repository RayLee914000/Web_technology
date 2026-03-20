<?php
    function fun($n, $max = null, $curr = []){
        if($max == null)
            $max = $n;
        if($n == 0){
            echo implode(" ", $curr) . "\n";
        }
        for ($i = min($n, $max); $i >= 1; $i--){
            fun($n - $i, $i , array_merge($curr, [$i]));
        }
    }
    fun(readline());