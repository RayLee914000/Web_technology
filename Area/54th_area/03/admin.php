<?php
    session_start();
    if(!isset($_SESSION['login'])){
        header("location:login.php");
    }
?>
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
        <h1 style="font-size: 35px;">快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <button :class="(selected=='comment')?'cancel':'btn'" @click="selected='comment'">留言管理</button>
        <button :class="(selected=='book')?'cancel':'btn'" @click="selected='book'">訂房管理</button>
        <button :class="(selected=='order')?'cancel':'btn'" @click="selected='order'">訂餐館裡</button>
    </div>
    <div class="box">
        <div class="data" v-if="selected=='comment'">
            <div>姓名</div>
            <div>E-mail</div>
            <div>電話</div>
            <div>內容</div>
            <div></div>
            <div></div>
        </div>
        <div class="data" v-for="(item, idx) in comment" v-if="selected=='comment'">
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

        <div class="data" v-if="selected=='order'">
            <div>內容</div>
            <div>總價</div>
        </div>
        <div class="data" v-for="item in order" v-if="selected=='order'">
            <div>{{item.content}}</div>
            <div>{{item.sum}}</div>
        </div>

        <div class="data" v-if="selected=='book'">
            <div>訂房編號</div>
            <div>E-mail</div>
            <div>入住日期</div>
            <div>退房前日</div>
            <div>房號</div>
            <div></div>
        </div>
        <div class="data" v-for="item in book" v-if="selected=='book'">
            <div>{{item.room_id}}</div>
            <div>{{item.email}}</div>
            <div>{{item.first}}</div>
            <div>{{item.last}}</div>
            <div>Room{{item.room}}</div>
            <div>
                <buuton class="btn" @click="set_book(item.id)">編輯</buuton>
                <buuton class="btn" @click="del_book(item.id)">刪除</buuton>
            </div>
        </div>
    </div>
    <div class="send">
        <div class="cancel" @click="logout">登出</div>
    </div>
</div>
<script>
    const {ref, reactive, onMounted} = Vue
    Vue.createApp({
        setup(){
            let comment = ref([])
            let book = ref([])
            let order = ref([])
            let selected = ref("comment")

            let set_book = (id) => {
                location.href=`set_book.php?id=${id}`
            }

            let del_book = async(id) => {
                if(confirm("確定要刪除？")){
                    let resquest = await fetch(`api.php?del_book&id=${id}`)
                    location.reload()
                }
            }

            let reply = async(id) => {
                let content = ""
                if(content = prompt("請輸入回覆內容")){
                    let resquest = await fetch(`api.php?reply&id=${id}&content=${content}`)
                    location.reload()        
                }
            }

            let top = async(idx) => {
                let state = (comment.value[idx].top==1)?0:1
                let resquest = await fetch(`api.php?top&id=${comment.value[idx].id}&state=${state}`)
                location.reload()
            }

            const set_comment = (id) => {
                location.href=`set_comment.php?id=${id}`
            }

            const del_comment = async(id) => {
                if(confirm("確定要刪除嗎？")){
                    let resquest = await fetch(`api.php?delete_comment&id=${id}`)
                    location.reload()
                }
            }

            onMounted(async() => {
                let resquest = await fetch("api.php?all_comment")
                let json = await resquest.json()
                json.forEach(e => {
                    comment.value.push(e)
                });
                resquest = await fetch("api.php?all_book")
                json = await resquest.json()
                json.forEach(e => {
                    let d = new Date(e.first)
                    let date = d.getFullYear()+'-'+(d.getMonth() + 1)+'-'+d.getDate()
                    e.first = date
                    d = new Date(e.last)
                    date = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()
                    e.last = date
                    book.value.push(e)
                });
                resquest = await fetch("api.php?all_order")
                json = await resquest.json()
                json.forEach(e => {
                    order.value.push(e)
                });
            })

            const logout = async() => {
                let resquest = await fetch("api.php?logout")
                location.href='login.php'
            }
            return{logout, comment, book, order, selected, set_comment, del_comment, reply, top, set_book, del_book}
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
    .data{
        width: 90%; height: 100px;
        border: 1px solid cornflowerblue;
        margin: 5px;
        border-radius: 8px;
        display: flex;
        justify-content: space-around;
        align-items: center;
    }
    .data > div{
        width: 300px;
        overflow: hidden;
        display: flex;
        justify-content: center;
    }
</style>