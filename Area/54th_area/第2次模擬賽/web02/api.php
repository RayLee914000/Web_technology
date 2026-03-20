<?php
    session_start();
    include("pdo.php");
    if(isset($_GET['new_comment'])){
        $name = $_POST['name'];
        $email = $_POST['email'];
        $phone = $_POST['phone'];
        $comment = $_POST['comment'];
        $serial = $_POST['serial'];
        $pdo -> query("INSERT INTO `comment` (`id`, `name`, `email`, `phone`, `comment`, `serial`, `top`, `create_time`, `update_time`, `delete_time`) VALUES (NULL, '$name', '$email', '$phone', '$comment', '$serial', '0', current_timestamp(), current_timestamp(), NULL)");
        echo json_encode("success");
    }
    if(isset($_GET['all_comment'])){
        $first = $pdo -> query("SELECT * FROM `comment` WHERE `top` = 1" ) -> fetchAll(2);
        $rows = $pdo -> query("SELECT * FROM `comment` WHERE `top` = 0" ) -> fetchAll(2);
        $rows = array_reverse($rows);
        $data = array_merge($first,$rows);
        echo json_encode($data);
    }
    if(isset($_GET['get_comment'])){
        $id = $_GET['id'];
        $rows = $pdo -> query("SELECT * FROM `comment` WHERE `id` = $id" ) -> fetch(2);
        echo json_encode($rows);
//        print_r("SELECT * FROM `comment` WHERE `id` = $id");
    }
    if(isset($_GET['set_comment'])){
        $id=$_GET['id'];
        $name = $_POST['name'];
        $email = $_POST['email'];
        $email_state = $_POST['email_state'];
        $phone = $_POST['phone'];
        $phone_state = $_POST['phone_state'];
        $comment = $_POST['comment'];
        $pdo -> query("UPDATE `comment` SET `name` = '$name', `email` = '$email', `email_state` = '$email_state', `phone` = '$phone', `phone_state` = '$phone_state', `comment` = '$comment' WHERE `comment`.`id` = '$id'");
        echo json_encode("success");
    }
    if(isset($_GET['del_comment'])){
        $id = $_GET['id'];
        $pdo -> query("UPDATE `comment` SET `delete_time` = current_timestamp() WHERE `comment`.`id` = $id");
        echo json_encode("success");
    }
    if(isset($_GET['login'])){
        $account = $_POST['account'];
        $password = $_POST['password'];
        $verify = $_POST['verify'];
        $row = $pdo -> query("SELECT * FROM `user` WHERE `account` = '$account' AND `password` = '$password'") -> fetch(2);
        if($row!=null){
            if($verify == $_SESSION['ans']){
                ?>
                <script>
                    alert("登入成功")
                    location.href="admin.html"
                </script>
                <?php
            }
        }
        ?>
        <script>
            alert("登入失敗")
            location.href="admin.php"
        </script>
        <?php
    }
    if(isset($_GET['order'])){
        $content = $_POST['content'];
        $pice = $_POST['pice'];
        $pdo -> query("INSERT INTO `orders` (`id`, `content`, `pice`) VALUES (NULL, '$content', '$pice')");
        echo json_encode("success");
    }
    if(isset($_GET['delete_comment'])){
        $id = $_GET['id'];
        $pdo -> query("DELETE FROM comment WHERE `comment`.`id` = $id");
        echo json_encode("success");
    }
    if(isset($_GET['top'])){
        $id= $_GET['id'];
        $state = $_GET['state'];
        $pdo -> query("UPDATE `comment` SET `top` = '$state' WHERE `comment`.`id` = $id");
        echo json_encode("success");
    }
    if(isset($_GET['all_order'])){
        $rows = $pdo -> query("SELECT * FROM `orders`") -> fetchAll(2);
        echo json_encode($rows);
    }