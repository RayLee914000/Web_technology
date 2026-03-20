<?php
session_start();
if(isset($_SESSION['login'])){
    ?><script>location.href='admin.php'</script><?php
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
    <script src="vue3.js"></script>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div id="app">
    <nav>
        <h1>快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>網站管理</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <input type="text" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" name="verify" v-model="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div class="input">
            <p>由小到大排序</p>
            <div>
                <img v-for="i in image" :src="'image.php?val='+i" alt="" style="width: 30px">
            </div>
            <button class="btn" type="button" @click="getImg">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="reset">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let verify = ref("")
            let image = ref([])
            const getImg = async() => {
                image.value = []
                let resquest = await fetch(`verify.php`)
                image.value = await resquest.json()
            }
            const input = () => {
                let url = location.href.replace("login.php","") + "image.php?val="
                verify.value = verify.value.replace(url, "")
            }
            onMounted(() => {
                getImg()
            })
            return {verify, image, getImg, input}
        }
    }).mount("#app")
</script>
</body>
</html>