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
        <h1>訪客留言</h1>
        <button class="btn" onclick="location.href='comment.html'">返回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <label>姓名</label>
            <input type="text" v-model="name">
        </div>
        <!--        <div class="input">-->
        <!--            <label>圖片</label>-->
        <!--            <input type="text" v-model="name">-->
        <!--        </div>-->
        <div class="input">
            <label>E-mail</label>
            <input type="text" v-model="email">
            <div class="state">
                <input type="checkbox" v-model="email_state">
                <label>顯示</label>
            </div>
        </div>
        <div class="input">
            <label>電話</label>
            <input type="text" v-model="phone">
            <div class="state">
                <input type="checkbox" v-model="phone_state">
                <label>顯示</label>
            </div>
        </div>
        <div class="input">
            <label>內容</label>
            <textarea style="height: 150px" v-model="comment"></textarea>
        </div>
        <div class="send">
            <button class="cancel" @click="cancel">重設</button>
            <button class="btn" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted} = Vue
    Vue.createApp({
        setup(){
            let name = ref("")
            let email = ref("")
            let phone = ref("")
            let comment = ref("")
            let email_state = ref(true)
            let phone_state = ref(true)

            const cancel = () => {
                name.value = ""
                email.value = ""
                phone.value = ""
                comment.value = ""
                email_state.value = true
                phone_state.value = true
            }
            const send = async() => {
                if(name.value == ""){
                    alert("姓名不可為空")
                    return
                }
                if(email.value == ""){
                    alert("E-mail不可為空")
                    return
                }
                let email_check = /[@.]+/g
                if(!email_check.test(email.value)){
                    alert("E-mail格式錯誤")
                    return
                }
                if(phone.value == ""){
                    alert("電話不可為空")
                    return
                }
                let phone_check = /[^0-9-]/g
                if(phone_check.test(phone.value)){
                    alert("電話格式錯誤")
                    return
                }
                let form = new FormData()
                form.append("name", name.value)
                form.append("email", email.value)
                form.append("phone", phone.value)
                form.append("comment", comment.value)
                form.append("email_state", (email_state.value)?1:0)
                form.append("phone_state", (phone_state.value)?1:0)
                let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`, {
                    method: "POST",
                    body: form
                })
                let json = await resquest.json()
                if(json=="success")
                    location.href="comment.html"
                else
                    alert(json)
            }
            onMounted(async () => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                name.value = json.name
                email.value = json.email
                phone.value = json.phone
                comment.value = json.comment
                email_state.value = json.email_state == 1
                phone_state.value = json.phone_state == 1

            })
            return{name, email, phone, comment, cancel, send, email_state, phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .state{
        position: absolute;
        right: -100px;
        top: 20px;
    }
    .state>label{
        font-size: 20px;
        color: cornflowerblue;
    }
</style>