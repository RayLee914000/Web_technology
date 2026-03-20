<?php
$content = strtolower(readline());
$content = str_replace([",", "."], "", $content);
$content = explode(" ", $content);

$data = [];
foreach ($content as $c){
    $state = true;
    for($i = 0; $i < count($data); $i++){
        if($data[$i][0] == $c) {
            $data[$i][1] += 1;
            $state = false;
            break;
        }
    }
    if($state){
        $data[] = [$c, 1];
    }
}

usort($data, function($a, $b) {
    if ($a[1] == $b[1]) {
        return strcmp($a[0], $b[0]);
    }
    return $b[1] - $a[1];
});

for($i = 0 ; $i < min(3, count($data)); $i++){
    echo $data[$i][0] . "\n";
}
