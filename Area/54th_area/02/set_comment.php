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
        <h1>快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客留言 新增</h1>
        <div class="btn" onclick="location.href='comment.html'">返回留言列表</div>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>姓名</label>
        </div>
        <div class="input" style="display: flex; align-items: center;justify-content: space-between;">
            <input type="text" v-model="img" disabled style="width: 80%;">
            <button onclick="document.getElementById('file').click()" class="btn" style="width: 20%">選擇圖片</button>
            <input type="file" id="file" style="display: none;" @input="input">
            <label>圖片</label>
        </div>
        <div class="input" style="display: flex; align-items: center;">
            <input type="text" style="width: 80%;" v-model="email">
            <label>E-mail</label>
            <button :class="(email_state)?'btn':'cancel'" style="width: 20%;cursor: pointer;" @click="email_state=!email_state">{{(email_state)?'顯示':'隱藏'}}</button>
        </div>
        <div class="input" style="display: flex; align-items: center;">
            <input type="text" style="width: 80%;" v-model="phone" placeholder="XX-XXXX-XXXX">
            <label>電話</label>
            <button :class="(phone_state)?'btn':'cancel'" style="width: 20%;cursor: pointer;" @click="phone_state=!phone_state">{{(phone_state)?'顯示':'隱藏'}}</button>
        </div>
        
        <div class="input">
            <textarea style="height: 150px;" v-model="comment"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="reset">重設</button>
            <button class="important" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, Computed} = Vue
    Vue.createApp({
        setup(){
            let old = null
            let name = ref("")
            let email = ref("")
            let phone = ref("")
            let comment = ref("")
            let img = ref("")
            let email_state = ref(true)
            let phone_state = ref(true)
            let form = new FormData()

            const reset = () => {
                form = new FormData()
                name.value = old.name
                email.value = old.email
                phone.value = old.phone
                comment.value = old.content
                img.value = old.img
                email_state.value = old.email_state == 1
                phone_state.value = old.phone_state == 1
            }

            const send = async() => {
                let phone_check = /^\d{2}-\d{4}-\d{4}$/
                let serial_check = /^\d{4}$/
                if(name.value == ""){
                    alert("姓名不可為空")
                }else if(email.value == ""){
                    alert("E-mail不可為空")                    
                }else if(!email.value.includes("@")||!email.value.includes(".")){
                    alert("E-mail格式錯誤")
                }else if(phone.value == ""){
                    alert("電話不可為空")
                }else if(!phone_check.test(phone.value)){
                    alert("電話格式錯誤")
                }else{
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("email_state", (email_state.value)?1:0)
                    form.append("phone", phone.value)
                    form.append("phone_state", (phone_state.value)?1:0)
                    form.append("comment", comment.value)
                    let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`,{
                        method: "post",
                        body: form
                    })
                    location.href="index.html"
                }
            }
            const input = (e) => {
                img.value = e.target.files[0].name
                form.append("file", e.target.files[0])
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                old = json
                name.value = json.name
                email.value = json.email
                phone.value = json.phone
                comment.value = json.content
                img.value = json.img
                email_state.value = json.email_state == 1
                phone_state.value = json.phone_state == 1
            })
            return{name, email, phone, comment, reset, send, img, input, email_state, phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>

</style>