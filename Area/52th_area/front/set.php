<?php
    include("../link.php");
    session_start();
    $id = $_GET["id"];
    $sql = "SELECT * FROM `work` WHERE `id` = '$id'";
    $row = $link -> query($sql) -> fetch();
    if(isset($_POST["delete"])){
        $sql = "DELETE FROM `work` WHERE `id` = '$id'";
        $link -> query($sql);
        $date = $row[8];
        header("location:front.php?date=$date");
    }
    if(isset($_POST["yes"])){
        $workname = $_POST['workname'];
        $state = $_POST['state'];
        $a_b = $_POST['a_b'];
        $start = $_POST['start'];
        $end = $_POST['end'];
        $work = $_POST['work'];
        $sql = "UPDATE `work` SET `workname`='$workname',`state`='$state',`a_b`='$a_b',`start`='$start',`end`='$end',`work`='$work' WHERE `id` = '$id'";
        $link -> query($sql);
        $date = $row[8];
        header("location:front.php?date=$date");
    }
    if(isset($_POST["no"])){
        $date = $row[8];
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
    <form action="set.php?id=<?=$id?>" method="POST">
        <input type="submit" value="刪除工作" name="delete">
        <div class="box">
            <h1>工作編輯</h1><br/>
            <div>
                <p>工作名稱</p>
                <input type="text" name="workname" value="<?=$row[2]?>">
            </div><br/>
            <div>
                <p>處理狀態</p>
                <select name="state">
                    <?php
                        $array = array("未處理","處理中","已完成");
                        for($i=0;$i<3;$i++){
                            if($array[$i]==$row[3]){
                                echo"<option selected>{$array[$i]}</option>";
                            }else{
                                echo"<option>{$array[$i]}</option>";
                            }
                        }
                    ?>
                </select>
                <p>優先順序</p>
                <select name="a_b">
                    <?php
                        $array = array("普通件","速件","最速件");
                        for($i=0;$i<3;$i++){
                            if($array[$i]==$row[4]){
                                echo"<option selected>{$array[$i]}</option>";
                            }else{
                                echo"<option>{$array[$i]}</option>";
                            }
                        }
                    ?>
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
                    for($i=0;$i<=24;$i++){
                        $j = num($i);
                        if($i==$row[5]){
                            echo"<option value='{$i}' selected>{$j}:00</option>"; 
                        }else{
                            echo"<option value='{$i}'>{$j}:00</option>"; 
                        }
                    }
                ?>
                </select>
                <p>結束時間</p>
                <select name="end" id='end'>
                <?php
                    for($i=0;$i<=24;$i++){
                        $j = num($i);
                        if($i==$row[6]){
                            echo"<option value='{$i}' selected>{$j}:00</option>"; 
                        }else{
                            echo"<option value='{$i}'>{$j}:00</option>"; 
                        }
                    }
                ?>
                </select>
            </div><br/>
            <div>
                <p>工作內容:</p><br/>
                <textarea name="work" style='width: 300px;height: 100px;'><?=$row[7]?></textarea>

            </div><br/>
            <div>
                <input type="submit" value="修改" name="yes">
                <input type="submit" value="取消" name="no">
            </div>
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