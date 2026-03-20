<?php
    function fun($n, $max = null, $arr = []){
        if($max == null)
            $max = $n;
        if($n == 0)
            echo implode(" ", $arr) . "\n";
        for ($i = min($n, $max); $i >= 1; $i--)
            fun($n - $i, $i, array_merge($arr, [$i]));
    }
    fun(readline());
?>