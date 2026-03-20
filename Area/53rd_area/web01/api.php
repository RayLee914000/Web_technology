<?php
    include ("link.php");
    session_start();
    function record($id,$act,$y){
        include ("link.php");
        $time = date("Y-m-d H:i:s");
        $_link -> query("INSERT INTO `record` (`id`, `user`, `time`, `action`, `y/n`) VALUES (NULL, '$id', '$time', '$act', '$y')");
    }
    if(isset($_GET['login'])){
        $acc = $_POST['acc'];
        $rows = $_link -> query("SELECT * FROM `user` WHERE `account` = '$acc'") -> fetch();
        $id = 'NULL';
        $error = 1;
        if(!$rows){
            ?><script>alert("帳號有誤")</script><?php
        }else{
            $id = $rows[0];
            if($_POST['pw']==$rows[2]){
                ?><script>alert("成功登入")</script><?php
                if($_POST['ans']==$_POST['verify']){
                    unset($_SESSION['error']);
                    record($id,"登入","成功");
                    $_SESSION['id'] = $rows[0];
                    $error = 0;
                    ?><script>
                        localStorage.setItem("admin",<?=$rows[4]?>)
                        localStorage.setItem("time",60)
                        location.href='check.html'
                    </script><?php
                }else{
                    ?><script>alert("圖形驗證碼有誤")</script><?php
                }
            }else{
                ?><script>alert("密碼有誤")</script><?php
            }
        }
        if($error==1){
            record($id,"登入","失敗");
            (isset($_SESSION['error']))?$_SESSION['error']++:$_SESSION['error']=1;
            if($_SESSION['error']>=3){
                unset($_SESSION['error']);
                ?><script>location.href='error.html'</script><?php
            }else{
                ?><script>location.href='index.html'</script><?php
            }
        }
    }
    if(isset($_GET['logout'])){
        $id = $_SESSION['id'];
        record($id,"登出","成功");
        ?><script>
            localStorage.clear()
            location.href='index.html'
        </script><?php
    }
    if(isset($_GET['upstore'])){
        if(!isset($_GET['id'])){
            $rows = [0,"",1,"","","",0,date("Y-m-d")];
        }else{
            $id = $_GET['id'];
            $rows = $_link -> query("SELECT * FROM `store` WHERE `id` = '$id'") -> fetch();
        }
        ?><script>
            let a = ["<?=$rows[0]?>","<?=$rows[1]?>","<?=$rows[2]?>","<?=$rows[3]?>","<?=$rows[4]?>","<?=$rows[5]?>","<?=$rows[6]?>","<?=$rows[7]?>",]
            localStorage.setItem("data",JSON.stringify(a))
            location.href='store.php?page=layout'
        </script><?php
    }
    if(isset($_GET['newstore'])){
        $data = JSON_decode($_POST['data']);
        $_link -> query("INSERT INTO `store` (`id`, `name`, `layout`, `introduction`, `img`, `link`, `money`, `date`) VALUES (NULL, '$data[1]', '$data[2]', '$data[3]', '$data[4]', '$data[5]', '$data[6]', '$data[7]')");
    }
    if(isset($_GET['setstore'])){
        $data = JSON_decode($_POST['data']);
        $_link -> query("UPDATE `store` SET `name` = '$data[1]', `layout` = '$data[2]', `introduction` = '$data[3]', `img` = '$data[4]', `link` = '$data[5]', `money` = '$data[6]', `date` = '$data[7]' WHERE `store`.`id` = '$data[0]'");
    }
    if(isset($_GET['store'])){
        $rows = $_link -> query("SELECT * FROM `store` ORDER BY `id` DESC ") -> fetchAll();
        echo JSON_encode($rows);
    }
    if(isset($_GET['layout'])){
        $rows = $_link -> query("SELECT * FROM `layout`") -> fetchAll();
        echo JSON_encode($rows);
    }
    if(isset($_GET['file'])){
        $route = "img/" . $_POST['name'];
        move_uploaded_file($_FILES['file']['tmp_name'],$route);
    }
if(isset($_GET['user'])){
    $rows = $_link -> query("SELECT * FROM `user`") -> fetchAll();
    $row = [];
    foreach ($rows as $r){
        $a = str_pad($r[0]-1,4,"0",0);
        $r[] = $a;
        $row[] = $r;
    }
    echo JSON_encode($row);
}
if(isset($_GET['newuser'])){
    $data = JSON_decode(($_POST['data']));
    $rows = $_link -> query("SELECT * FROM `user` WHERE `account` = '$data[1]'") ->fetch();
    if($rows){
        echo JSON_encode("錯誤");
    }else{
        $_link -> query("INSERT INTO `user` (`id`, `account`, `password`, `name`, `admin`) VALUES (NULL, '$data[1]', '$data[2]', '$data[3]', '$data[4]')");
        echo JSON_encode("成功");
    }
}
if(isset($_GET['setuser'])){
    $data = JSON_decode(($_POST['data']));
    $rows = $_link -> query("SELECT * FROM `user` WHERE `account` = '$data[1]'") ->fetch();
    if($rows&&$rows[0]!=$data[0]){
        echo JSON_encode("錯誤");
    }else{
        $_link -> query("UPDATE `user` SET `account` = '$data[1]', `password` = '$data[2]', `name` = '$data[3]', `admin` = '$data[4]' WHERE `user`.`id` = '$data[0]'");
        echo JSON_encode("成功");
    }
}
if(isset($_GET['deluser'])){
    $id = $_GET['id'];
    $_link -> query("DELETE FROM user WHERE `user`.`id` = '$id'");
}
if(isset($_GET['upuser'])){
    if(!isset($_GET['id'])){
        $rows = [0,"","","",0];
    }else{
        $id = $_GET['id'];
        $rows = $_link -> query("SELECT * FROM `user` WHERE `id` = '$id'") ->fetch();
    }
    ?><script>
        let a = ["<?=$rows[0]?>","<?=$rows[1]?>","<?=$rows[2]?>","<?=$rows[3]?>","<?=$rows[4]?>"]
        localStorage.setItem("data",JSON.stringify(a))
        location.href='user.html'
    </script><?php
}
if(isset($_GET['record'])){
    $rows = $_link -> query("SELECT * FROM `record`") -> fetchAll();
    $row = [];
    foreach ($rows as $r){
        if($r[1]=="NULL"){
            $a = "NULL";
        }else{
            $a = str_pad(intval($r[1])-1,4,"0",0);
        }
        $r[] = $a;
        $row[] = $r;
    }
    echo JSON_encode($row);
}
if(isset($_GET['newlayout'])){
    $data = JSON_decode($_POST['data']);
    $_link -> query("INSERT INTO `layout` (`id`, `1`, `2`, `3`, `4`, `5`, `6`, `7`) VALUES (NULL, '$data[0]', '$data[1]', '$data[2]', '$data[3]', '$data[4]', '$data[5]', '$data[6]')");
}
