<?php
    include("../link.php");
    session_start();
    $id = $_SESSION["id"];
    $date = $_GET["date"];
    if(isset($_POST["yes"])){
        $workname = $_POST['workname'];
        $state = $_POST['state'];
        $a_b = $_POST['a_b'];
        $start = $_POST['start'];
        $end = $_POST['end'];
        $work = $_POST['work'];
        $array = array();
        if($workname != ""){
            $array[] = "`workname` like '%$workname%'";
        }
        if($state != ""){
            $array[] = "`state` like '%$state%'";
        }
        if($a_b != ""){
            $array[] = "`a_b` like '%$a_b%'";
        }
        if($work != ""){
            $array[] = "`work` like '%$work%'";
        }
        if($array!=null){
            $a = join("AND",$array);
            $sql_array = array("SELECT * FROM `work` WHERE ",$a,"AND `start`>='$start' AND `end` <='$end' AND `date` = '$date'");
            $sql = join($sql_array);
            $_SESSION['sql'] = $sql;
            header("location:front.php?date=$date");            
        }
    }
    if(isset($_POST["no"])){
        header("location:front.php?date=$date");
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
    <script src='../jquery-3.6.0.min.js'></script>
</head>
<body>
    <form action="select.php?date=<?=$date?>" method="POST" class="box">
        <h1>工作編輯</h1><br/>
        <div>
            <p>工作名稱</p>
            <input type="text" name="workname">
        </div><br/>
        <div>
            <p>處理狀態</p>
            <select name="state">
                <option></option>
                <option>未處理</option>
                <option>處理中</option>
                <option>已完成</option>
            </select>
            <p>優先順序</p>
            <select name="a_b">
                <option></option>
                <option>普通件</option>
                <option>速件</option>
                <option>最速件</option>
            </select>
        </div><br/>
        <div>
            <p>開始時間:</p>
            <select name="start" id='start'>
            <?php
                function num($i){
                    $i = str_pad($i,2,"0",STR_PAD_LEFT);
                    return $i;
                }
                for($i=0;$i<25;$i++){
                    $j = num($i);
                    echo"<option value='{$i}'>{$j}:00</option>";    
                }
            ?>
            </select>
            <p>結束時間</p>
            <select name="end" id='end'>
            <?php
                for($i=0;$i<24;$i++){
                    $j = num($i);
                    echo"<option value='{$i}'>{$j}:00</option>";    
                }
            ?>
                <option value="24" selected>24:00</option>
            </select>
        </div><br/>
        <div>
            <p>工作內容:</p><br/>
            <textarea name="work" style='width: 300px;height: 100px;'></textarea>

        </div><br/>
        <div>
            <input type="submit" value="篩選" name="yes">
            <input type="submit" value="取消" name="no">
        </div>
    </form>
    <script>
        $("#start").change(function(){
            let start = $("#start").val();
            start = parseInt(start);
            let end = $("#end").val();
            end = parseInt(end);
            console.log(start);
            console.log(end);
            if(start>end){
                $("#end").val(start+1);
            }
            $("#end>option").each(function(index, option){
                let endtime = $(option).val();
                endtime = parseInt(endtime);
                if(endtime<=start){
                    option.disabled = true;
                }else{
                    option.disabled = false;
                }
            })
        })
    </script>
</body>
</html>