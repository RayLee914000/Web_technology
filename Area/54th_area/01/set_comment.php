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
        <h1>訪客留言 編輯</h1>
        <button class="btn" onclick="location.href='comment.html'">返回留言列表</button>
    </div>
    <div class="box">
        <div class="input">
            <input type="text" v-model="name">
            <label>留言訪客姓名</label>
        </div>
        <div class="input" style="display: flex;align-items: center;justify-content: space-between;">
            <input type="text" style="width: 80%;" disabled v-model="img">
            <button class="btn" onclick="document.getElementById('file').click()">點擊上傳圖片</button>
            <input type="file" id="file" @input="file_input" style="display: none;">
            <label>圖片</label>
        </div>
        <div class="input">
            <input type="text" v-model="email">
            <label>E-mail</label>
            <button :class="(email_state == 1)?'btn':'cancel'" @click="email_state = (email_state+1) % 2" class="state">{{(email_state == 1)?'顯示':'隱藏'}}</button>
        </div>
        <div class="input">
            <input type="text" v-model="phone" placeholder="XX-XXXX-XXXX">
            <label>電話</label>
            <button :class="(phone_state == 1)?'btn':'cancel'" @click="phone_state = (phone_state+1) % 2" class="state">{{(phone_state == 1)?'顯示':'隱藏'}}</button>
        </div>
        <div class="input">
            <textarea style="height: 150px;" v-model="content"></textarea>
            <label>內容</label>
        </div>
        <div class="send">
            <button class="cancel" @click="cancel">重設</button>
            <button class="btn" @click="send">送出</button>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let old = reactive([])

            let name = ref("")
            let img = ref("")
            let email = ref("")
            let phone = ref("")
            let content = ref("")
            let serial = ref("")
            let email_state = ref()
            let phone_state = ref()


            let form = new FormData()

            const cancel = () => {
                name.value = old.name
                img.value = old.img
                email.value = old.email
                email_state.value = old.email_state
                phone.value = old.phone
                phone_state.value = old.phone_state
                content.value = old.content
                form = new FormData()
            }
            const send = async() => {
                let email_check1 = /[@]/
                let email_check2 = /[.]/
                let phone_check1 =  /^\d{2}-\d{4}-\d{4}$/
                let serial_check = /^\d{4}$/
                if(name.value == "")
                    alert("姓名不可為空")
                else if(email.value == "")
                    alert("E-mail不可為空")
                else if(!email_check1.test(email.value) || !email_check2.test(email.value))
                    alert("E-mail格式錯誤")
                else if(phone.value == "")
                    alert("電話不可為空")
                else if(!phone_check1.test(phone.value))
                    alert("電話格式錯誤")
                else{
                    form.append("name", name.value)
                    form.append("email", email.value)
                    form.append("email_state", email_state.value % 2)
                    form.append("phone", phone.value)
                    form.append("phone_state", phone_state.value % 2)
                    form.append("content", content.value)
                    let resquest = await fetch(`api.php?set_comment&id=${<?=$_GET['id']?>}`,{
                        method:"post",
                        body: form
                    })
                    alert("編輯成功")
                    location.href="comment.html"
                }
            }

            const file_input = (e) => {
                img.value = e.target.files[0].name
                form.append("img", e.target.files[0])
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?get_comment&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                old = json
                name.value = json.name
                img.value = json.img
                email.value = json.email
                phone.value = json.phone
                content.value = json.content
                email_state.value = json.email_state
                phone_state.value = json.phone_state
            })
            return{name, img, email, phone, content, cancel, send, file_input, email_state, phone_state}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .state{
        position: absolute;
        top: -5px;
        right: -120px;
    }
</style>