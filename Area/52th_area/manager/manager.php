<?php
    include("../link.php");
    session_start();
    $id = $_SESSION["id"];
    if(isset($_POST["new"])){
        header("location:new.php");
    }
    if(isset($_POST["out"])){
        $time = date("Y-m-d H:i:s");
        $sql = "INSERT INTO `login`(`userid`,`in/out`, `time`) VALUES ('$id','0','$time')";
        $link -> query($sql);
        unset($_SESSION["id"],$_SESSION["1/0"]);
        header("location:../index.php");
    }
    $sql = "SELECT * FROM `user`";
    $row = $link -> query($sql) -> fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="manager.css">
</head>
<body>
    <h1>TO DO 會員管理</h1>
    <form action="manager.php" method="POST">
        <input type="submit" value="新增使用者" name="new">
        <input type="submit" value="登出" name="out">
    </form>
    <div class="box">
        <p>帳號</p>
        <p>密碼</p>
        <p>權限</p>
        <p>設定</p>
    </div>
    <?php
        $i=0;
        while(1){
            if(@$row[$i][0]==""){
                break;
            }
            if($row[$i][3]=="1"){
                $row[$i][3]="管理員";
            }else{
                $row[$i][3]="使用者";
            }
            echo"<div class='box'>
            <p>{$row[$i][1]}</p>
            <p>{$row[$i][2]}</p>
            <p>{$row[$i][3]}</p>
            <a href='set.php?id={$row[$i][0]}'><img src='1.png' style='width: 30px;'></a>
            </div>";
            $i++;
        }
    ?>
</body>
</html>