<?php
$method = [];
$state = [];
$error = [];

while(true){
    $input = readline();
    if($input == "") break;
    $d = explode(" ", $input);
    $s = true;
    for($i = 0; $i < count($method); $i++) {
        if ($d[2] == $method[$i][0]) {
            $s = false;
            $method[$i][1]++;
        }
    }
    if($s) $method[] = [$d[2], 1];
    $st = "";
    for ($i = 5 ; $i < count($d);$i++)
        $st = $st . $d[$i] . " ";
    $s = true;
    for($i = 0; $i < count($state); $i++) {
        if ($st == $state[$i][0]) {
            $s = false;
            $state[$i][1]++;
        }
    }
    if($s)$state[] = [$st, 1];

    if($d[5][0] != "1" && $d[5][0] != "2" && $d[5][0] != "3"){
        if(!isset($error[$d[5]])){
            $error[$d[5]][] = [$d[3], 1];
        }else{
            $s = true;
            for($i = 0; $i < count($error[$d[5]]); $i++){
                if($error[$d[5]][$i][0] == $d[3]) {
                    $error[$d[5]][$i][1]++;
                    $s = false;
                }
            }
            if($s) $error[$d[5]][] = [$d[3], 1];
        }
    }
}
usort($method, function($a, $b){
    return $b[1] - $a[1];
});
usort($state, function($a, $b){
    return $b[1] - $a[1];
});
foreach($error as $e){
//    print_r($e);
    $sss = usort($e, function($a, $b){
        return $b[1] - $a[1];
    });
//    print_r($sss);
}

echo "Request Method Statistics\n";
foreach ($method as $s) echo $s[0] . ": " . $s[1] . "\n";
echo "\nStatus Code Statistic\n";
foreach ($state as $s) echo $s[0] . ": " . $s[1] . "\n";
foreach($error as $key => $e2){
    echo "\nThe path and number of visits corresponding to the " . $key . " status\n";
    usort($e2, function($a, $b){
        return $b[1] - $a[1];
    });
    foreach($e2 as $e) echo $e[0] . ": " . $e[1] . "\n";
}

//2023-06-01 08:12:30 POST /home HTTP/1.1 200 OK
//2023-06-01 08:15:20 POST /login HTTP/1.1 302 Found
//2023-06-01 08:20:45 POST /products/12345 HTTP/1.1 404 Not Found

//2023-06-01 08:12:30 POST /home HTTP/1.1 200 OK
//2023-06-01 08:15:20 POST /login HTTP/1.1 302 Found
//2023-06-01 08:20:45 POST /products/12345 HTTP/1.1 404 Not Found
//2023-06-01 08:20:45 POST /products/67890 HTTP/1.1 404 Not Found
//2023-06-01 08:20:45 POST /products/67890 HTTP/1.1 401 Server
//2023-06-01 08:22:15 GET /home HTTP/1.1 200 OK
//2023-06-01 08:25:30 GET /products/67890 HTTP/1.1 404 Not Found
//2023-06-01 08:28:40 POST /login HTTP/1.1 200 OK

//2023-06-01 08:12:30 GET /home HTTP/1.1 200 OK
//2023-06-01 08:15:20 POST /login HTTP/1.1 302 Found
//2023-06-01 08:20:45 GET /products/12345 HTTP/1.1 404 Not Found|&|2023-06-01 08:12:30 GET /home HTTP/1.1 200 OK
//2023-06-01 08:15:20 POST /login HTTP/1.1 302 Found
//2023-06-01 08:20:45 GET /products/12345 HTTP/1.1 404 Not Found
//2023-06-01 08:22:15 GET /home HTTP/1.1 200 OK
//2023-06-01 08:25:30 GET /products/67890 HTTP/1.1 200 OK
//2023-06-01 08:28:40 POST /login HTTP/1.1 200 OK|&|2023-06-01 08:12:30 GET /home HTTP/1.1 200 OK
//2023-06-01 08:22:15 GET /home HTTP/1.1 200 OK
//2023-06-01 08:25:30 GET /products/67890 HTTP/1.1 200 OK
//2023-06-01 08:28:40 POST /login HTTP/1.1 200 OK
//2023-06-01 08:15:20 POST /login HTTP/1.1 302 Found
//2023-06-01 08:20:45 GET /products/12345 HTTP/1.1 404 Not Found
//2023-06-01 08:20:46 GET /products/12345 HTTP/1.1 401 Unauthorized
//2023-06-01 08:20:47 GET /products/12346 HTTP/1.1 401 Unauthorized
//2023-06-01 08:20:48 GET /products/12346 HTTP/1.1 401 Unauthorized
//2023-06-01 08:19:49 PUT /products/12346 HTTP/1.1 500 Internal Server Error
//2023-06-01 08:19:48 PUT /products/12347 HTTP/1.1 500 Internal Server Error

//Request Method Statistics
//GET: 2
//POST: 1
//
//Status Code Statistic
//200 OK: 1
//302 Found: 1
//404 Not Found: 1
//
//The path and number of visits corresponding to the 404 status
///products/12345: 1|&|Request Method Statistics
//GET: 4
//POST: 2
//
//Status Code Statistic
//200 OK: 4
//302 Found: 1
//404 Not Found: 1
//
//The path and number of visits corresponding to the 404 status
///products/12345: 1|&|Request Method Statistics
//GET: 7
//POST: 2
//PUT: 2
//
//Status Code Statistic
//200 OK: 4
//401 Unauthorized: 3
//500 Internal Server Error: 2
//302 Found: 1
//404 Not Found: 1
//
//The path and number of visits corresponding to the 500 status
///products/12347: 1
///products/12346: 1
//
//The path and number of visits corresponding to the 404 status
///products/12345: 1
//
//The path and number of visits corresponding to the 401 status
///products/12345: 1
///products/12346: 2