<?php
    include("link.php");
    session_start();
    $user = $_POST["user"];
    $passwd = $_POST["passwd"];
    $v_code = $_POST["v_code"];
    $ans = $_SESSION["ans"];
    $sql = "SELECT * FROM `user` WHERE `user` = '$user'";
    $row = $link -> query($sql) -> fetch();
    if($row!=""){
        if($row[2]===$passwd){
            if($ans===$v_code){
                echo"<script>alert('登入成功')</script>";
                $_SESSION["1/0"] = $row[3];
                $_SESSION["id"] = $row[0];
                unset($_SESSION["no"]);
                $time = date("Y-m-d H:i:s");
                $sql = "INSERT INTO `login`(`userid`,`in/out`, `time`) VALUES ('$row[0]','1','$time')";
                $link -> query($sql);
                if($row[3]=="1"){
                    echo"<script>location='manager/manager.php'</script>";
                }else{
                    echo"<script>location='front/front.php'</script>";
                }
            }else{
                $_SESSION["no"] = $_SESSION["no"] + 1;
                echo"<script>alert('圖形驗證碼有誤')</script>";
            }
        }else{
            $_SESSION["no"] = $_SESSION["no"] + 1;
            echo"<script>alert('密碼有誤')</script>";
        }
    }else{
        $_SESSION["no"] = $_SESSION["no"] + 1;
        echo"<script>alert('帳號有誤')</script>";
    }
    if($_SESSION["no"]>=3){
        unset($_SESSION["no"]);
        echo"<script>location='no.php'</script>"; 
    }else{
        echo"<script>location='index.php'</script>";
    }
?>