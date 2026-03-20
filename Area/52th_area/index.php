<?php
    session_start();
    $array = array();
    for($i=0;$i<4;$i++){
        switch (rand(1,3)) {
            case 1:
                $array[] = rand(0,9);
                break;
            case 2:
                $array[] = chr(rand(65,90));
                break;
            case 3:
                $array[] = chr(rand(97,122));
                break;
        }
    }
    $a = implode($array);
    $_SESSION["ans"] = $a;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="index.css">
    <script src="jquery-3.6.0.min.js"></script>
</head>
<body>
    <form action="index_2.php" method="POST" class="box">
        <h1>TO DO 登入</h1><br>
        <div>
            <p>帳號:</p>
            <input type="text" name="user">
        </div><br>
        <div>
            <p>密碼:</p>
            <input type="text" style='-webkit-text-security: disc;' name="passwd">
        </div><br>
        <div>
            <p>驗證碼:</p>
            <a href="index.php"><img src="page.php?value=<?=$a?>" style='height: 40px;'></a>
            <input type="button" onclick="location.href='index.php'" value="重新產生">
        </div><br>
        <div>
            <?php
                shuffle($array);
                foreach($array as $a){
                    echo"<img src='page_2.php?value={$a}' style='height: 30px;margin: 10px;'>";
                }
            ?>
        </div>
        <div>
            <input type="text" id='v_code' name="v_code" style='font-size:20px;'>
        </div><br>
        <input type="submit" value="登入">
    </form>
    <script>
        $("#v_code").on("input",function(){
            let value = $("#v_code").val();
            value = value.replace("http://127.0.0.1/area_7/page_2.php?value=","");
            $("#v_code").val(value);
        })
    </script>
</body>
</html>