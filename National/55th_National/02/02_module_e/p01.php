<?php
    $number = readline();
    $result = [];
    for($i = 0; $i < $number; $i++){
        $n = readline();
        if($n == 1)
            echo "N\n";
        else if($n > 2 && $n % 2 == 0)
            echo "N\n";
        else if($n > 3 && $n % 3 == 0)
            echo "N\n";
        else if($n > 5 && $n % 5 == 0){
            echo "N\n";
        }else{
            $state = true;
            $limit = sqrt($n);
            for ($j = 5; $j < $limit; $j += 2)
                if($n % $j == 0) {
                    $state = false;
                    break;
                }
            echo ($state)? "Y\n": "N\n";
        }
    }