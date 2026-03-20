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
        <h1>快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <button :class="(select=='comment')?'cancel':'btn'" @click="select='comment'">留言管理</button>
        <button :class="(select=='book')?'cancel':'btn'" @click="select='book'">訂房管理</button>
        <button :class="(select=='order')?'cancel':'btn'" @click="select='order'">訂餐管理</button>
    </div>
    <div class="box">
        <div class="content" v-if="select=='comment'">
            <div>姓名</div>
            <div>E-mail</div>
            <div>電話</div>
            <div>內容</div>
            <div></div>
            <div></div>
        </div>
        <div class="content" v-for="(item, idx) in comment" v-if="select=='comment'">
            <div>{{item.name}}</div>
            <div>{{item.email}}</div>
            <div>{{item.phone}}</div>
            <div>{{item.content}}</div>
            <div>
                <button class="btn" @click="reply(item.id)">回復</button>
                <button :class="(item.top==1)?'btn':'cancel'" @click="top(idx)">置頂</button>
            </div>
            <div>
                <button class="btn" @click="set_comment(item.id)">編輯</button>
                <button class="btn" @click="del_comment(item.id)">刪除</button>
            </div>
        </div>
        <div class="content" v-if="select=='book'">
            <div>訂房編號</div>
            <div>E-mail</div>
            <div>入住日期</div>
            <div>退房前日</div>
            <div>房號</div>
            <div></div>
        </div>
        <div class="content" v-if="select=='book'" v-for="(item, idx) in book">
            <div>{{item.room_id}}</div>
            <div>{{item.email}}</div>
            <div>{{item.first}}</div>
            <div>{{item.last}}</div>
            <div>Room{{item.room.toString()}}</div>
            <div>
                <button class="cancel" @click="set_book(item.id)">編輯</button>
                <button class="cancel" @click="del_book(item.id)">刪除</button>
            </div>
        </div>
        <div class="content" v-if="select=='order'">
            <div style="width: 50%">內容</div>
            <div style="width: 50%">總價</div>
        </div>
        <div class="content" v-if="select=='order'" v-for="item in order">
            <div style="width: 50%">{{item.content}}</div>
            <div style="width: 50%">{{item.sum}}</div>
        </div>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let select = ref("comment")
            let comment = ref([])
            let book = ref([])
            let order = ref([])

            const set_book = (id) =>{

            }
            const del_book = (id) => {
                if(confirm("確定要刪除嗎？")){
                    fetch(`api.php?del_book&id=${id}`)
                    location.reload()
                }
            }
            const reply = async(id) => {
                let content = ""
                if(content = prompt("回覆內容：")){
                    fetch(`api.php?reply=${content}&id=${id}`)
                    location.reload()
                }
            }
            const top = async (idx) => {
                let state = (comment.value[idx].top+1)%2
                fetch(`api.php?top=${state}&id=${comment.value[idx].id}`)
                location.reload()
            }
            const set_comment = (id) => {
                location.href=`set_comment.php?id=${id}`
            }
            const del_comment = async (id) => {
                if(confirm("確定要刪除嗎？")){
                    fetch(`api.php?delete_comment&id=${id}`)
                    location.reload()
                }
            }
            onMounted(async() => {
                let resquest = await fetch(`api.php?all_comment`)
                comment.value = await resquest.json()
                resquest = await fetch(`api.php?all_book`)
                let json = await resquest.json()
                json.forEach(e => {
                    let Week = ["禮拜日","禮拜一","禮拜二","禮拜三","禮拜四","禮拜五","禮拜六"]
                    let d = new Date(e.first)
                    e.first = d.getFullYear()+"-"+(d.getMonth()+1).toString().padStart(2,"0")+"-"+d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                    d = new Date(e.last)
                    e.last = d.getFullYear()+"-"+(d.getMonth()+1).toString().padStart(2,"0")+"-"+d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                    book.value.push(e)
                })
                resquest = await fetch(`api.php?all_order`)
                order.value = await resquest.json()
            })
            return{select, comment, book, order, reply, top, set_comment, del_comment,del_book}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        overflow-y: auto;
        justify-content: start;
    }
    .content{
        width: 95%; height: 75px;
        display: flex;
        align-items: center;
        border: 1px solid cornflowerblue;
        border-radius: 8px;
        margin: 10px;
    }
    .content >div{
        width: calc(100% / 6);
        display: flex;
        align-items: center;
        justify-content: center;
    }
</style>