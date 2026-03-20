<?php
    session_start();
    if(isset($_SESSION['login'])){
        ?>
        <script>
            location.href='admin.html'
        </script>
        <?php
    }
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue3.js"></script>
</head>
<body>
<div id="app">
    <nav>
        <div onclick="location.href='index.html'">首頁</div>
        <div onclick="location.href='comment.html'">訪客留言</div>
        <div onclick="location.href='book.html'">訪客訂房</div>
        <div onclick="location.href='order.html'">訪客訂餐</div>
        <div onclick="location.href='transport.html'">交通資訊</div>
        <div onclick="location.href='admin.php'">網站管理</div>
    </nav>
    <div class="title">
        <h1>網站管理 登入</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <label>帳號</label>
            <input type="text" name="account" v-model="account">
        </div>
        <div class="input">
            <label>密碼</label>
            <input type="text" name="password" v-model="password">
        </div>
        <div class="input">
            <label>圖片驗證碼</label>
            <input type="text" name="verify" v-model="verify">
        </div>
        <div style="display: flex">
            <img :src="'verify.php?'+n" width="130" alt="">
            <button class="btn" @click="re" type="button">驗證碼重新產生</button>
        </div>
        <div style="display: flex;margin: 15px">
            <button class="cancel" @click="reset" type="button">重設</button>
            <button class="btn" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let n = ref(13)
            const re = () => {
                n.value = Math.random()
            }
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            const reset = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            return {n, re, reset,account, password, verify  }
        }
    }).mount("#app")
</script>
</body>
</html>