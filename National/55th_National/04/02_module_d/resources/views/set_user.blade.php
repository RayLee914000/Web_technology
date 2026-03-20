<!doctype html>
<html lang="">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>設定使用者</title>
    <link rel="stylesheet" href="{{asset("public/user.css")}}">
    <script src="{{asset("public/vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>管理使用者</h1>
        <div>
            <button>管理公司</button>
            <button>管理產品</button>
            <button>管理使用者</button>
        </div>
        <button onclick="location.href='set_user'">新增使用者</button>
        <button onclick="location.href='logout'">登出</button>
    </nav>
    <form class="form" action="set_user" method="post">
        <input type="text" placeholder="名稱" v-model="data.name" name="name">
        <input type="text" placeholder="Email" v-model="data.email" name="email">
        <input type="text" placeholder="密碼" v-model="data.pass" name="pass">
        <button class="send">送出</button>
        <input type="text" name="id" style="display: none" v-model="data.id">
    </form>
</div>
<script>
    const {ref} = Vue
    Vue.createApp({
        setup(){
            let data = ref(@json($data))
            return{data}
        }
    }).mount("#app")
</script>
</body>
</html>
