<?php
    include("../link.php");
    if(isset($_POST["yes"])){
        $user = $_POST["user"];
        $passwd = $_POST["passwd"];
        $v = $_POST["1/0"];
        $sql = "SELECT * FROM `user` WHERE `user` = '$user'";
        $row = $link ->query($sql) -> fetch();
        if($row==""){
            $sql = "INSERT INTO `user`(`user`, `passwd`, `1/0`) VALUES ('$user','$passwd','$v')";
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
    <form action="new.php" method="POST" class='box'>
        <h1>新增使用者</h1>
        <p>帳號</p>
        <input type="text" name="user">
        <p>密碼</p>
        <input type="text" name="passwd"><br>
        <div>
            <p style='display:inline'>權限:</p>
            <select name="1/0">
                <option value="0">使用者</option>
                <option value="1">管理員</option>
            </select>
        </div><br>
        <div>
            <input type="submit" value="確定" name="yes">
            <input type="submit" value="取消" name="no">
        </div>
    </form>
</body>
</html>