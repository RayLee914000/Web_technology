<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, user-scalable=no, initial-scale=1.0, maximum-scale=1.0, minimum-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>管理公司</title>
    <link rel="stylesheet" href="{{asset("public/company.css")}}">
    <script src="{{asset("public/vue.global.js")}}"></script>
</head>
<body>
<div id="app">
    <nav>
        <h1>管理公司</h1>
        <div>
            <button onclick="location.href='company'">管理公司</button>
            <button onclick="location.href='product'">管理產品</button>
            <button onclick="location.href='user'">管理使用者</button>
        </div>
        <div>
            <button :class="(state==1)?'selected':''" @click="state=1">所有公司</button>
            <button :class="(state==0)?'selected':''" @click="state=0">停用公司</button>
        </div>
        <button onclick="location.href='set_company'">新增公司</button>
        <button onclick="location.href='logout'">登出</button>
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
    <div class="box" v-for="item, idx in d">
        <p>@{{item.name}}</p>
        <p>@{{item.address}}</p>
        <p>@{{item.phone}}</p>
        <p>@{{item.email}}</p>
        <p>@{{item.owner.name}}</p>
        <p>@{{item.owner.phone}}</p>
        <p>@{{item.owner.email}}</p>
        <p>@{{item.contact.name}}</p>
        <p>@{{item.contact.phone}}</p>
        <p>@{{item.contact.email}}</p>
        <p>
            <button v-if="!item.stop" @click="change(idx)">啟用中</button>
            <button v-else @click="change(idx)">停用中</button>
        </p>
        <p>
            <button @click="set(item.id)">修改</button>
        </p>
    </div>
</div>
<script>
    const {ref, onMounted, computed} = Vue
    Vue.createApp({
        setup(){
            let state = ref(1)
            let data = ref([])
            const change = (idx) => {
                let d = data.value[idx]
                fetch(`ChangeMode?id=${d.id}&state=${d.stop}`)
                location.reload()
                console.log("sadfsd")
            }
            let d = computed(() => {
                let a = []
                data.value.forEach((e) => {
                    if(state.value == 1 || e.stop == 1)
                        a.push(e)
                })
                return a
            })
            const set = (idx) => {
                location.href=`set_company?id=${idx}`
            }
            onMounted(() => {
                data.value = (@json($data))
            })
            return{data, change, d, state, set}
        }
    }).mount("#app")
</script>
</body>
</html>
