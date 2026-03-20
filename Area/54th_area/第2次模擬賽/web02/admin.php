<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>快樂旅遊網</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue-3.2.31.global.js"></script>
</head>
<body>
<div id="app">
    <nav>
        <button onclick="location.href='index.html'">首頁</button>
        <button onclick="location.href='comment.html'">訪客留言</button>
        <button onclick="location.href='book.html'">訪客訂房</button>
        <button onclick="location.href='order.html'">訪客訂餐</button>
        <button onclick="location.href='transport.html'">交通資訊</button>
        <button onclick="location.href='admin.php'">網站管理</button>
    </nav>
    <div class="title">
        <h1>網站管理 登入</h1>
    </div>
    <form action="api.php?login" method="post" class="box">
        <div class="input">
            <input type="text" v-model="account" name="account">
            <label>帳號</label>
        </div>
        <div class="input">
            <input type="text" v-model="password" name="password">
            <label>密碼</label>
        </div>
        <div class="input">
            <input type="text" v-model="verify" name="verify" @input="input">
            <label>驗證碼</label>
        </div>
        <div class="verify">
            <p>由小到大排序</p>
            <div class="img">
                <img v-for="item in data" :src="'verify.php?val='+ item" alt="">
            </div>
            <button class="btn" type="button" @click="get_verify">驗證碼重新產生</button>
        </div>
        <div class="send">
            <button class="cancel" type="button" @click="reset">重設</button>
            <button  class="btn" type="submit">送出</button>
        </div>
    </form>
</div>
<script>
    const {ref,reactive,onMounted} = Vue
    Vue.createApp({
        setup(){
            let account = ref("");
            let password = ref("")
            let verify = ref("")
            let data = ref([])

            const reset = () => {
                account.value = ""
                password.value = ""
                verify.value = ""
            }
            const input = () => {
                let url = (location.href).replace("admin.php","") + "verify.php?val="
                verify.value = verify.value.replace(url,"")
            }
            const get_verify = async () => {
                data.value = []
                let resquest = await fetch("create_verify.php")
                let json = await resquest.json()
                json[0].split("").forEach(e => {
                    data.value.push(e)
                })
            }
            onMounted(() => {
                get_verify()
            })
            return{account, password,verify,data,get_verify,reset,account,password,verify,input}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .verify{
        display: flex;
        align-items: center;
        justify-content: space-around;
    }
</style>