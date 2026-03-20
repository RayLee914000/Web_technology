<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
    <script src="vue3.js"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1 style="font-size: 35px;">快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客留言 編輯</h1>
        <button class="cancel" onclick="location.href='comment.html'">回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input">
            <input type="file" id="file" @input="input" style="display: none;" accept=".png,.jpg,.jpeg">
            <input type="text" v-model="img" style="max-width: 72%;" disabled>
            <button class="btn" onclick="document.getElementById('file').click()">點擊選擇圖片</button>
            <label>圖片</label>
        </div>
        <div class="input">
            <input type="text" v-model="email" style="width: 83%;">
            <button class="btn" v-if="email_state==1" @click="email_state=0">顯示</button>
            <button class="cancel" v-if="email_state==0" @click="email_state=1">隱藏</button>
            <label>E-mail</label>
        </div>
        <div class="input">
            <input type="text" v-model="phone" style="width: 83%;">
            <button class="btn" v-if="phone_state==1" @click="phone_state=0">顯示</button>
            <button class="cancel" v-if="phone_state==0" @click="phone_state=1">隱藏</button>
            <label>電話</label>
        </div>
        <div class="input">
            <textarea style="height: 150px;" v-model="content"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="reset">重設</button>
            <button class="important" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let old = null
            let img = ref("")
            let name = ref("")
            let email = ref("")
            let phone = ref("")
            let content = ref("")
            let email_state = ref(true)
            let phone_state = ref(true)
            let form = new FormData()
            
            let reset = () => {
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                content.value = old.content
                email_state.value = old.email_state == 1
                phone_state.value = old.phone_state == 1
                img.value = old.img
            }
            let send = async() => {
                let serial_check = /^\d{4}$/g
                let phone_check = /[^0-9-]/g
                if(name.value == ""){
                    alert("姓名不可為空")
                }else if(email.value == ""){
                    alert("E-mail不可為空")
                }else if(!(email.value.includes("@")&&email.value.includes("."))){
                    alert("E-mail格式錯誤")
                }else if(phone.value == ""){
                    alert("電話不可為空")
                }else if(phone_check.test(phone.value)){
                    alert("電話格式錯誤")
                }else{
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("phone", phone.value)
                    form.append("content", content.value)
                    form.append("email_state", email_state.value)
                    form.append("phone_state", phone_state.value)
                    let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`,{
                        method: "post",
                        body: form
                    })
                    location.href='index.html'
                }
            }
            let input = (e) => {
                img.value = e.target.files[0].name
                form.append("file", e.target.files[0])
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                content.value = old.content
                email_state.value = old.email_state
                phone_state.value = old.phone_state
                img.value = old.img
            })
            return{name, email, phone, content, reset, send, img, input, email_state, phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
</style>