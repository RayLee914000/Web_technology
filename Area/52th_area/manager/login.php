<?php
    include("../link.php");
    $id = $_GET["id"];
    $sql = "SELECT * FROM `login` WHERE `userid`='$id'";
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
    <h1>TO DO登入/登出管理</h1>
    <a href="set.php?id=<?=$id?>"><button>返回</button></a>
    <div class="box">
        <p>登入/登出</p>
        <p>時間</p>
    </div>
    <?php
        $i=0;
        while(1){
            if(@$row[$i][0]==""){
                break;
            }
            if($row[$i][1]=="1"){
                $row[$i][1]="登入";
            }else{
                $row[$i][1]="登出";
            }
            echo"<div class='box'>
            <p>{$row[$i][1]}</p>
            <p>{$row[$i][2]}</p>
            </div>";
            $i++;
        }
    ?>
</body>
</html>