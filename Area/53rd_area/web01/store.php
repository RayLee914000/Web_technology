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
    <style>
        .s{
            background: lightgray;
        }
        .select{
            border:3px solid black;
        }
        .data>div{
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
</head>
<body>
<div id="app">
    <h1 v-if="value[0]==0">上架商品</h1>
    <h1 v-else>修改商品</h1>
    <div class="btn">
        <div onclick="location.href='home.html'">返回</div>
    </div>
    <div class="body">
        <div class="btn">
            <div @click="jump('layout')" :class="{s:page=='layout'}">選擇版型</div>
            <div @click="jump('data')" :class="{s:page=='data'}">填寫資料</div>
            <div @click="jump('see')" :class="{s:page=='see'}">預覽</div>
            <div @click="jump('success')" :class="{s:page=='success'}">確定送出</div>
            <div @click="jump('newlayout')" v-if="page=='layout'">新增版型</div>
        </div>
        <div v-if="page=='layout'">
            <div class="box" v-for="layout in layouts" :class="{select:layout[0][0]==value[2]}" @click="click(layout[0][0])">
                <div>
                    <div v-for="item in layout[0]" v-show="layout[0][0]!=item" :class="item">
                        <p v-if="item=='name'">商品名稱</p>
                        <p v-if="item=='introduction'">商品簡介</p>
                        <p v-if="item=='link'">相關連結</p>
                        <p v-if="item=='money'">費用</p>
                        <p v-if="item=='date'">發佈日期</p>
                        <p v-if="item=='img'">圖片</p>
                    </div>
                </div>
                <div>
                    <div v-for="item in layout[1]" v-show="layout[0][0]!=item" :class="item">
                        <p v-if="item=='name'">商品名稱</p>
                        <p v-if="item=='introduction'">商品簡介</p>
                        <p v-if="item=='link'">相關連結</p>
                        <p v-if="item=='money'">費用</p>
                        <p v-if="item=='date'">發佈日期</p>
                        <p v-if="item=='img'">圖片</p>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="page=='data'" class="data">
            <div>
                <p>圖片：{{value[4]}}</p>
                <button onclick="document.getElementById('file').click()">上傳圖片</button>
                <input type="file" id="file" accept=".png,.jpg" @input="file"  style="display: none">
            </div>
            <div>
                <p>商品名稱：</p>
                <input type="text" v-model="value[1]">
            </div>
            <div>
                <p>商品簡介：</p>
                <input type="text" v-model="value[3]">
            </div>
            <div>
                <p>相關連結：</p>
                <input type="text" v-model="value[5]">
            </div>
            <div>
                <p>費用：</p>
                <input type="number" v-model="value[6]">
            </div>
        </div>
        <div v-if="page=='see'">
            <div v-for="layout in layouts">
                <div class="box" v-if="layout[0][0]==value[2]">
                    <div>
                        <div v-for="item in layout[0]" v-show="layout[0][0]!=item" :class="item">
                            <p v-if="item=='name'">商品名稱：{{value[1]}}</p>
                            <p v-if="item=='introduction'">商品簡介：{{value[3]}}</p>
                            <p v-if="item=='link'">相關連結：{{value[5]}}</p>
                            <p v-if="item=='money'">費用：{{value[6]}}</p>
                            <p v-if="item=='date'">發佈日期：{{value[7]}}</p>
                            <img v-if="item=='img'" :src="'img/'+value[4]" alt="">
                        </div>
                    </div>
                    <div>
                        <div v-for="item in layout[1]" v-show="layout[0][0]!=item" :class="item">
                            <p v-if="item=='name'">商品名稱：{{value[1]}}</p>
                            <p v-if="item=='introduction'">商品簡介：{{value[3]}}</p>
                            <p v-if="item=='link'">相關連結：{{value[5]}}</p>
                            <p v-if="item=='money'">費用：{{value[6]}}</p>
                            <p v-if="item=='date'">發佈日期：{{value[7]}}</p>
                            <img v-if="item=='img'" :src="'img/'+value[4]" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-if="page=='success'">
            <h1>請編輯者再確認是否要送出</h1>
            <div class="btn">
                <div @click="success">是</div>
            </div>
        </div>
    </div>
</div>
<script>
    const {ref,reactive,onMounted} = Vue
    Vue.createApp({
        setup(){
            page = ref("<?=$_GET['page']?>")
            value = reactive([])
            layouts = reactive([])
            const getlayouts = async () => {
                let res = await fetch("api.php?layout")
                let data = await res.json()
                data.forEach((e) => {
                    let a = []
                    for(let i in e){
                        if(e[i]=="")break
                        a.push(e[i])
                    }
                    let b = Object.values(e).filter((ele) => {
                        return !(a.includes(ele))&&ele!=""
                    })
                    layouts.push([a,b])
                })
            }
            const jump = (p) => {
                localStorage.setItem("data",JSON.stringify(value))
                if(p!="newlayout") location.href=`store.php?page=${p}`
                else location.href='newlayout.html'
            }
            onMounted(() => {
                getlayouts()
                let getv = localStorage.getItem("data")
                JSON.parse(getv).forEach((e) => value.push(e))
            })
            const click = (idx) => {
                value[2] = idx
            }
            const file = (e) => {
                let f = e.target.files[0]
                let data = new FormData()
                data.append("name",f.name)
                data.append("file",f)
                fetch("api.php?file",{method:"post",body:data})
                value[4] = f.name
            }
            const success = () => {
                let data = new FormData()
                data.append("data",JSON.stringify(value))
                if(value[0]==0){
                    fetch("api.php?newstore",{method:"post",body:data})
                }else{
                    console.log(data)
                    fetch("api.php?setstore",{method:"post",body:data})
                }
                location.href='home.html'
            }
            return{page,value,jump,layouts,click,file,success}
        }
    }).mount("#app")
</script>
</body>
</html>