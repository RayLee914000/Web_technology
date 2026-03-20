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
        <a href="login.html">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客留言編輯</h1>
        <button class="btn" onclick="location.href='comment.html'">返回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="data.name">
            <label>姓名</label>
        </div>
        <div class="input">
            <input type="text" v-model="data.img" disabled style="width: 70%">
            <input type="file" id="file" accept=".jpg,.png,.gif" @input="input" style="display: none">
            <button class="btn" onclick="document.getElementById('file').click()">選擇圖片</button>
            <label>圖片</label>
        </div>
        <div class="input">
            <input type="text" v-model="data.email" style="width: 75%">
            <button :class="data.email_state==1?'btn':'cancel'" @click="data.email_state=(data.email_state+1)%2">{{(data.email_state==1)?'顯示':'隱藏'}}</button>
            <label>E-mail</label>
        </div>
        <div class="input">
            <input type="text" v-model="data.phone" style="width: 75%">
            <button :class="data.phone_state==1?'btn':'cancel'" @click="data.phone_state=(data.phone_state+1)%2">{{(data.phone_state==1)?'顯示':'隱藏'}}</button>
            <label>聯絡電話</label>
        </div>
        <div class="input">
            <textarea v-model="data.content" style="height: 150px"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="cancel">重設</button>
            <button class="important" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let old = null
            let data = ref({
                "name" : "",
                "img" : "",
                "email" : "",
                "email_state" : 1,
                "phone" : "",
                "phone_state" : 1,
                "content" : "",
                "serial" : "",
            })
            let form = new FormData()
            const cancel = () => {
                data.value = {
                    "name" : old.name,
                    "img" : old.img,
                    "email" : old.email,
                    "email_state" : old.email_state,
                    "phone" : old.phone,
                    "phone_state" : old.phone_state,
                    "content" : old.content,
                    "serial" : old.serial,
                }
                form = new FormData()
            }
            const input = (e) => {
                data.value.img = e.target.files[0].name
                form.append("file", e.target.files[0])
            }
            const send = async () => {
                let phone = /[^0-9-]/
                let serial = /^\d{4}$/
                if(data.value.name==""){
                    alert("姓名不可為空")
                }else if(data.value.email==""){
                    alert("E-mail不可為空")
                }else if(!data.value.email.includes("@") || !data.value.email.includes(".")){
                    alert("E-mail格式錯誤")
                }else if(data.value.phone==""){
                    alert("電話不可為空")
                }else if(phone.test(data.value.phone)){
                    alert("電話格式錯誤")
                }else if(!serial.test(data.value.serial)){
                    alert("留言序號格式錯誤")
                }else{
                    form.append("data", JSON.stringify(data.value))
                    await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`,{
                        method:"post",
                        body: form
                    })
                    location.href="comment.html"
                }
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                data.value = {
                    "name" : old.name,
                    "img" : old.img,
                    "email" : old.email,
                    "email_state" : old.email_state,
                    "phone" : old.phone,
                    "phone_state" : old.phone_state,
                    "content" : old.content,
                    "serial" : old.serial,
                }
            })
            return{data, cancel, input, send}
        }
    }).mount("#app")
</script>
</body>
</html>