<?php
    include("../link.php");
    session_start();
    $id = $_SESSION["id"];
    if(!isset($_GET['date'])){
        $date = date("Y-m-d");
        header("location:front.php?date=$date");
    }$date = $_GET["date"];

    if(isset($_POST["new"])){
        header("location:new.php?date=$date");
    }
    if(isset($_POST["jump"])){
        $newdate = $_POST['newdate'];
        header("location:front.php?date=$newdate");
    }
    if(isset($_POST["select"])){
        header("location:select.php?date=$date");   
    }
    if(isset($_POST["out"])){
        $time = date("Y-m-d H:i:s");
        $sql = "INSERT INTO `login`(`userid`,`in/out`, `time`) VALUES ('$id','0','$time')";
        $link -> query($sql);
        unset($_SESSION["id"],$_SESSION["1/0"]);
        header("location:../index.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="front.css">
    <script src="../jquery-3.6.0.min.js"></script>
</head>
<body>
    <h1>TO DO 工作表</h1>
    <form action="front.php?date=<?=$date?>" method="POST">
        <input type="submit" value="新增工作項目" name="new">
        <input type="date" value="<?=$date?>" name="newdate">
        <input type="submit" value="跳轉日期" name="jump">
        <input type="submit" value="篩選工作" name="select">
        <input type="submit" value="登出" name="out">
    </form>
    <div class="line" style='height:50px'>
        <p style='flex:1'>時間</p>
        <p style='flex:1'>工作計畫</p>
    </div>
    <?php
        function num($i){
            $i = str_pad($i,2,"0",STR_PAD_LEFT);
            return $i;
        }
        for($i=0;$i<24;$i+=2){
            $j = $i+2;
            $i = num($i);
            $j = num($j);
            echo"<p class='line'>{$i}:00-{$j}:00</p>";
        }
        if(isset($_SESSION["sql"])){
            $sql = $_SESSION["sql"];
            unset($_SESSION["sql"]);
        }else{
           $sql = "SELECT * FROM `work` WHERE `userid`='$id' AND `date` = '$date'"; 
        }
        $row = $link -> query($sql) -> fetchAll();
        $start_array = array();
        $end_array = array();
        $x_array = array();
        $i=0;
        while(1){
            if(@$row[$i][0]==""){
                break;
            }
            $x=0;
            for($j=0;$j<$i;$j++){
                if($row[$i][5]<=$start_array[$j]&&$row[$i][6]>$start_array[$j]){
                    if($x==$x_array[$j]){
                        $x++;
                    }
                }
                if($row[$i][5]<$end_array[$j]&&$row[$i][6]>=$end_array[$j]){
                    if($x==$x_array[$j]){
                        $x++;
                    }
                }
                if($row[$i][5]>=$start_array[$j]&&$row[$i][6]<=$end_array[$j]){
                    if($x==$x_array[$j]){
                        $x++;
                    }
                }
            }
            $top = $row[$i][5]* 50+ 160;
            $height = ($row[$i][6] - $row[$i][5])* 50;
            $left = $x* 160 + 130;
            if($row[$i][4]=="最速件"){
                $color = "red";
            }elseif($row[$i][4]=="速件"){
                $color = "orange";
            }else{
                $color = "yellow";
            }
            $row[$i][5] = num($row[$i][5]);
            $row[$i][6] = num($row[$i][6]);
            echo"<div class='box' id='{$row[$i][0]}' style='height: {$height}px;top: {$top}px;left: {$left}px;background-color: {$color}'>
                <p class='time'>{$row[$i][5]}:00-{$row[$i][6]}:00</p>
                <p>{$row[$i][2]}</p>
                <p>{$row[$i][3]}</p>
                <p>{$row[$i][4]}</p>
                <a href='set.php?id={$row[$i][0]}'><button class='button'>修改</button></a>
            </div>";
            $start_array[] = $row[$i][5];
            $end_array[] = $row[$i][6];
            $x_array[] = $x;
            $i++;
        }
    ?>
    <script>
        let downbox = undefined;
        let dis = undefined;
        $(".button").mousedown(function(){
            event.stopPropagation();
        })
        $(".box").mousedown(function(){
            let box = this;
            downbox = box.id;
            let b = $("#"+downbox);

            dis = event.pageY - parseInt(b.css("top").replace("px",""));
        })
        $("body").mousemove(function(){
            if(downbox===undefined){
                return;
            }
            let box = $("#"+downbox);
            let start = Math.round((event.pageY-160-dis)/50);
            let height = box.css("height").replace("px","")/50;
            if(start<=0){
                start = 0;
            }else if(start + height >= 24){
                start = 24 - height;
            }
            let end = start + height;
            let y = start* 50+ 160;
            box.css("top", y+"px");
            start = num(start);
            end = num(end);
            $("#"+downbox+" .time").text(start+":00-"+end+":00");
        })
        $("body").mouseup(function(){
            let box = $("#"+downbox);
            let start = (parseInt(box.css("top").replace("px",""))-160)/50;
            let height = box.css("height").replace("px","")/50;
            let end = start + height;
            $.get("save.php?id="+downbox+"&start="+start+"&end="+end,function(){
                location.reload();
            })
            downbox = undefined;
        })

        function num(i){
            if(i<10){
                i = "0"+i;
            }return i;
        }
    </script>
</body>
</html>