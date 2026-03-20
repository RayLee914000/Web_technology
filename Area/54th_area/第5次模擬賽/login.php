<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">'
    <script src="vue3.js"></script>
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
    <form method="post" action="api.php?login" class="box">
        <div class="input">
            <input type="text" name="account" v-model="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" name="password" v-model="password">
            <label>密碼</label>
        </div>
        <div class="input" style="width: 30%">
            <input type="text" name="verify" v-model="verify" @input="input">
            <label>圖形驗證碼</label>
        </div>
        <div style="display: flex; width: 50%; align-items: center; justify-content: space-around">
            <p>由小到大排序</p>
            <div style="display: flex">
                <img v-for="item in img" :src="'img.php?val='+item" alt="" style="width: 30px">
            </div>
            <button class="btn" type="button" @click="getImg">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="button" @click="cancel">重設</button>
            <button class="important" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let account = ref("")
            let password = ref("")
            let verify = ref("")
            let img = ref([])
            const getImg = async() => {
                img.value = []
                let resquest = await fetch("verify.php")
                let json = await resquest.json()
                json.split("").forEach(e => img.value.push(e))
                console.log(img.value)
            }
            onMounted(async() => {
                getImg()
            })
            const cancel = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            const input = () => {
                let url = location.href.replace("login.php",'') +"img.php?val="
                verify.value = verify.value.replace(url, "")
            }
            return{account, password, verify, img, getImg, cancel, input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>