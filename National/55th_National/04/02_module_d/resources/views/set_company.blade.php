<!doctype html>
<html lang="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>設定公司</title>
    <link rel="stylesheet" href="{{asset("public/company.css")}}">
    <script src="{{asset("public/vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>管理公司</h1>
        <div>
            <button>管理公司</button>
            <button>管理產品</button>
            <button>管理使用者</button>
        </div>
        <div>
            <button class="selected">所有公司</button>
            <button>停用公司</button>
        </div>
        <button onclick="location.href='set_company'">新增公司</button>
        <button onclick="location.href='logout'">登出</button>
    </nav>
    <form class="form" action="set_company" method="post">
        <input type="text" placeholder="公司名稱" v-model="data.name" name="name">
        <input type="text" placeholder="公司地址" v-model="data.address" name="address">
        <input type="text" placeholder="公司電話號碼" v-model="data.phone" name="phone">
        <input type="text" placeholder="公司電子郵件地址" v-model="data.email" name="email">
        <input type="text" placeholder="擁有者姓名" v-model="data.owner.name" name="owner_name">
        <input type="text" placeholder="擁有者手機號碼" v-model="data.owner.phone" name="owner_phone">
        <input type="text" placeholder="擁有者電子郵件地址" v-model="data.owner.email" name="owner_email">
        <input type="text" placeholder="聯絡人姓名" v-model="data.contact.name" name="contact_name">
        <input type="text" placeholder="聯絡人手機號碼" v-model="data.contact.phone" name="contact_phone">
        <input type="text" placeholder="聯絡人電子郵件地址" v-model="data.contact.email" name="contact_email">
        <button class="send">送出</button>
        <input type="text" name="id" style="display: none" v-model="data.id">
        <input type="text" name="owner_id" style="display: none" v-model="data.owner.id">
        <input type="text" name="contact_id" style="display: none" v-model="data.contact.id">
    </form>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let data = ref(@json($data))
            const send = async () => {
                let form = new FormData()
                form.append("data", JSON.stringify(data.value))
                fetch("set_company",{
                    method: "post",
                    body: form
                })
            }
            return{data, send}
        }
    }).mount("#app")
</script>
</body>
</html>
