<?php
    include("../link.php");
    session_start();
    $id = $_GET["id"];
    $sql = "SELECT * FROM `user` WHERE `id` = '$id'";
    $row = $link -> query($sql) -> fetch();
    if(isset($_POST["1/0"])){
        if($id!=$_SESSION["id"]){
            if($row[3]=="1"){
                $sql = "UPDATE `user` SET `1/0`='0' WHERE `id` = '$id'";
            }else{
                $sql = "UPDATE `user` SET `1/0`='1' WHERE `id` = '$id'";
            }
            $link -> query($sql);
            header("location:manager.php");
        }else{
            echo"<script>alert('不能修改自己帳號')</script>";
        }
    }
    if(isset($_POST["login"])){
        header("location:login.php?id=$id");
    }
    if(isset($_POST["delete"])){
        if($id!=$_SESSION["id"]){
            $sql="DELETE FROM `user` WHERE `id` = '$id'";
            $link -> query($sql);
            header("location:manager.php");
        }else{
            echo"<script>alert('不能刪除自己帳號')</script>";
        }
    }
    if(isset($_POST["yes"])){
        $user = $_POST["user"];
        $passwd = $_POST["passwd"];
        $sql = "SELECT * FROM `user` WHERE `user` = '$user' AND `id` != '$id'";
        $row = $link ->query($sql) -> fetch();
        if($row==""){
            $sql = "UPDATE `user` SET `user`='$user',`passwd`='$passwd' WHERE `id` = '$id'";
            $link -> query($sql);
            header("location:manager.php");
        }else{
            echo"<script>alert('已有此帳號')</script>";
        }
    }
    if(isset($_POST["no"])){
        header("location:manager.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="new.css">
</head>
<body>
    <form action="set.php?id=<?=$id?>" method="POST">
        <input type="submit" value="修改權限" name="1/0">
        <input type="submit" value="登入/登出紀錄" name="login">
        <input type="submit" value="刪除帳號" name="delete">
        <div class="box">
        <h1>變更帳號</h1>
        <p>帳號</p>
        <input type="text" name="user">
        <p>密碼</p>
        <input type="text" name="passwd">
        <br>
        <div>
            <input type="submit" value="確定" name="yes">
            <input type="submit" value="取消" name="no">
        </div>
        </div>
    </form>
</body>
</html>