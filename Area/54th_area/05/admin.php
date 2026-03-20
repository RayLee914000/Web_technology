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
        <a href="transport.html">交通管理</a>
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
            <div style="display: flex;">
                <button class="btn" @click="reply(item.id)">回覆</button>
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
            <div>房間</div>
            <div></div>
        </div>
        <div class="content" v-for="(item, idx) in book" v-if="select=='book'">
            <div>{{item.room_id}}</div>
            <div>{{item.email}}</div>
            <div>{{item.first}}</div>
            <div>{{item.last}}</div>
            <div>{{item.room}}</div>
            <div>
                <button class="btn" @click="set_book(item.id)">編輯</button>
                <button class="btn" @click="del_book(item.id)">刪除</button>
            </div>
        </div>
        <div class="content" v-if="select=='order'">
            <div style="width:50%">內容</div>
            <div style="width:50%">總價</div>
        </div>
        <div class="content" v-for="item in order" v-if="select=='order'">
            <div style="width:50%">{{item.content}}</div>
            <div style="width:50%">{{item.sum}}</div>
        </div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted} = Vue
    Vue.createApp({
        setup(){
            let select = ref("comment")
            let comment = ref([])
            let book = ref([])
            let order = ref([])
            
            let reply = async(id) => {
                let content = ""
                if(content = prompt("回覆內容：")){
                    let resquest = await fetch(`api.php?reply=${content}&id=${id}`)
                    location.reload()
                }
            }

            let top = async(idx) => {
                let resquest = await fetch(`api.php?top&id=${comment.value[idx].id}&state=${(comment.value[idx].top+1)%2}`)
                location.reload()
            }

            let set_comment = (id) => {
                location.href=`set_comment.php?id=${id}`
            }

            let del_comment = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_comment&id=${id}`)
                    location.reload()
                }
            }

            let set_book = (id) => {
                location.href=`set_book.php?id=${id}`
            }

            let del_book = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?del_book&id=${id}`)
                }
            }

            onMounted(async() => {
                let Week = ["星期日", "星期一", "星期二", "星期三", "星期四", "星期五", "星期六"]
                let resquest = await fetch(`api.php?all_comment`)
                let json = await resquest.json()
                json.forEach(e => comment.value.push(e))
                resquest = await fetch(`api.php?all_book`)
                json = await resquest.json()
                json.forEach(e =>{
                    let d = new Date(e.first)
                    let date = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate() + Week[d.getDay()]
                    e.first = date
                    d = new Date(e.last)
                    date = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate() + Week[d.getDay()]
                    e.last = date
                    book.value.push(e)
                })
                resquest = await fetch(`api.php?all_order`)
                json = await resquest.json()
                json.forEach(e => order.value.push(e))
            })
            return{select, comment, book, order, reply, top, set_comment, del_comment, set_book, del_book}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        justify-content: start;
        overflow-y: auto;
    }
    .content{
        width: 90%; height: 75px;
        margin: 10px;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border: 1px solid cornflowerblue;
        border-radius: 8px;
    }
    .content > div{
        width: calc(100% / 6);
        text-align: center;
    }
</style>