<?php
    $number = readline();
     for($i = 0; $i < $number; $i++){
        $num = readline();
        $state = 1;
        for($j=2;$j <= sqrt($num);$j++){
        }
        // if($num % 2 == 0 && $num != 2)
        //     $state = 0;
        // else if($num % 3 == 0 && $num != 3)
        //     $state = 0;
        // else{
        //     for($j = 5; $j < $num; $j += 2){
        //     }
        // }
        echo ($state)?"Y\n": "N\n";
    }