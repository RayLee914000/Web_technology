<?php
    $content = strtolower(readline());
    $content = str_replace(",", "", $content);
    $content = str_replace(".", "", $content);
    $content = explode(" ", $content);
    $data = [];
    for ($i = 0; $i < count($content); $i++){
        $state = false;
        for($j = 0; $j < count($data); $j++){
            if($data[$j][0] == $content[$i]){
                $data[$j][1] += 1;
                $state  = true;
            }
        }
        if(!$state){
            $data[] = [$content[$i], 1];
        }
    }
    usort($data, function($a, $b){
        return strcmp($a[0], $b[0]);
    });
    usort($data, function($a, $b){
        return $b[1] - $a[1];
    });
    $i = 0;
    foreach ($data as $key => $val){
        if($i < 3){
            $i++;
            echo $val[0] . "\n";
        }
    }