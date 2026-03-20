<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset("control.css")}}">
    <script src="{{asset("vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>公司管理</h1>
        <div>
            <button :class="(state)?'selected':''" @click="state = 1">所有公司</button>
            <button :class="(!state)?'selected':''" @click="state = 0">停用公司</button>
        </div>
        <div>
            <button class="selected" onclick="location='{{asset('company')}}'">管理公司</button>
            <button class="selected" onclick="location='{{asset('product')}}'">管理產品</button>
        </div>
        <button class="selected" onclick="location='{{asset("create_company")}}'">新增公司</button>
        <button onclick="location='{{asset("logout")}}'">登出</button>
    </nav>
    <div class="box">
        <p>公司名稱</p>
        <p>公司地址</p>
        <p>公司電話號碼</p>
        <p>公司電子郵件地址</p>
        <p>擁有者姓名</p>
        <p>擁有者手機號碼</p>
        <p>擁有者電子郵件地址</p>
        <p>聯絡人姓名</p>
        <p>聯絡人手機號碼</p>
        <p>聯絡人電子郵件地址</p>
        <p>狀態</p>
        <p>操作</p>
    </div>
    <div v-for="item, idx in company" class="box">
        <p>@{{item.id}}</p>
        <p>@{{item.address}}</p>
        <p>@{{item.telephone}}</p>
        <p>@{{item.email}}</p>
        <p>@{{item.owner["name"]}}</p>
        <p>@{{item.owner["mobile"]}}</p>
        <p>@{{item.owner["email"]}}</p>
        <p>@{{item.contact["name"]}}</p>
        <p>@{{item.contact["mobile"]}}</p>
        <p>@{{item.contact["email"]}}</p>
        <p>
            <button class="selected" v-if="item.stop==1" @click="change(item.id,0)">啟用中</button>
            <button v-else @click="change(item.id, 1)">停用中</button>
        </p>
        <p>
            <button @click="update(item.id)">修改</button>
        </p>
    </div>
</div>
<script>
    const {ref, computed} = Vue
    Vue.createApp({
        setup(){
            let now = ref(@json($data))
            let state = ref(1)

            let company = computed(() => {
                let data = [];
                now.value.forEach(e => {
                    if(state.value === 1)
                        data.push(e)
                    else if(e.stop === 0)
                        data.push(e)
                })
                return data
            })

            const change = async(idx, state) => {
                let body = new FormData()
                body.append("id", idx)
                body.append("stop", state)
                await fetch("{{asset("update_company")}}",{
                    method: "post",
                    body: body
                });
                location.reload()
            }

            const update = async(idx) => {
                location.href = `{{asset("update_company")}}?id=${idx}`
            }

            return{now, state, company, change, update}
        }
    }).mount("#app")
</script>
</body>
</html>

