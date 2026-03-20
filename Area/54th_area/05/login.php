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
        <a href="transport.html">交通管理</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>網站管理 登入</h1>
    </div>
    <form class="box" method="post" action="api.php?login">
        <div class="input">
            <input type="text" v-model="account" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" v-model="verify" @input="input" name="verify">
            <label>圖形驗證碼</label>
        </div>
        <div class="input" style="align-items: center;">
            <h2>由小到大排序</h2>
            <div style="display: flex;">
                <img v-for="item in img" :src="'img.php?val='+item" style="width: 30px;" alt="">
            </div>
            <button class="btn" @click="getimg" type="button">重新產生驗證碼</button>
        </div>
        <div class="send">
            <button class="cancel" @click="reset" type="button">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, reactive, onMounted} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let img = ref(null)
            const reset = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            const getimg = async() => {
                let resquest = await fetch(`verify.php`)
                json = await resquest.json()
                img.value = json.split("")
            }
            const input = () => {
                let url = location.href.replace("login.php", "") + "img.php?val="
                verify.value = verify.value.replace(url, "")
            }
            onMounted(() => {
                getimg()
            })
            return{account, password, verify, img, getimg, input, reset}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>