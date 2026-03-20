<?php
    $n = readline();
    $num1 = 0; $num2 = 1;
    for($i = 0;$i <= $n - 2; $i++){
        $x = $num2;
        $num2 = $num1 + $num2;
        $num1 = $x;
    }
    echo number_format($num2,0, '', '');