<?php
    session_start();
    if(isset($_SESSION['login'])){
        header("location:admin.php");
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        <h1>網站管理 登入</h1>
    </div>
    <form method="post" action="api.php?login" class="box">
        <div class="input">
            <input type="text" v-model="account" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input" style="width:50%">
            <input type="text" v-model="verify" name="verify" @input="input">
            <label>圖片驗證碼</label>
        </div>
        <div style="display: flex; align-items: center; justify-content: space-around;">
            <h2 style="margin: 5px;">由小到大排序</h2>
            <img v-for="i in img" :src="'img.php?val='+i" alt="" style="width: 50px;margin: 5px;">
            <button class="btn" type="button" @click="get_img">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="button" @click="reset">重設</button>
            <button class="btn" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let img = ref([])

            const reset = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            
            const get_img = async() => {
                img.value = []
                let resquest = await fetch("verify.php")
                let json = await resquest.json()
                json.split("").forEach(element => {
                    img.value.push(element)
                });
            }

            const input = () => {
                let url = location.href.replace("admin.php","") + "img.php?val="
                verify.value = verify.value.replace(url, "")
            }

            onMounted(() => {
                get_img()
            })

            return{account, password, verify, img, get_img, reset, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
</style>