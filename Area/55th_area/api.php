<?php
    include "pdo.php";
    session_start();

    if(isset($_GET['action']) && $_GET['action'] == "getVerify"){
        $verify = rand(0,9);
        $_SESSION["verify"] = $verify;
        $array = [$verify,$verify,$verify];
        while(count($array) < 9){
            $rand = rand(0,9);
            if(!in_array($rand, $array)){
                $array[] = $rand; 
            }
        }
        shuffle($array);
        echo json_encode($array);
    }

    if(isset($_GET['action']) && $_GET['action'] == "login"){
        $account = $_POST['account'];
        $password = $_POST['password'];
        $verify =explode(",", $_POST['verify']);
        $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' and `password` = '$password'") -> fetch(2);
        if(!$row){
            echo json_encode("登入資料錯誤");
        }else{
            if(count($verify) == 3){
                if($verify[0] == $_SESSION['verify'] &&
                $verify[1] == $_SESSION['verify'] &&
                $verify[2] == $_SESSION['verify']){
                    echo json_encode("success");
                }else{
                    echo json_encode("驗證碼錯誤");
                }
            }else{
                echo json_encode("驗證碼錯誤");
            }
        }
    }
    
    if(isset($_GET['action']) && $_GET['action'] == "getMember"){
        $rows = $pdo -> query("SELECT * FROM `member`") -> fetchAll(2);
        echo json_encode($rows);
    }