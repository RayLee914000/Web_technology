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
        <h1>訪客訂房 選擇訂房資料</h1>
    </div>
    <div class="box" style="flex-direction: row;">
        <div class="data">
            <div class="date_title">
                <p style="cursor: pointer;" @click="MonthChange(-1)">前一個月<<</p>
                <p>{{year}}年 {{month}}月</p>
                <p style="cursor: pointer;" @click="MonthChange(1)">>>下一個月</p>
            </div>
            <div class="date">
                <div style="height: 30px; background: gainsboro;">日</div>
                <div style="height: 30px; background: gainsboro;">一</div>
                <div style="height: 30px; background: gainsboro;">二</div>
                <div style="height: 30px; background: gainsboro;">三</div>
                <div style="height: 30px; background: gainsboro;">四</div>
                <div style="height: 30px; background: gainsboro;">五</div>
                <div style="height: 30px; background: gainsboro;">六</div>
                <div v-for="(item, idx) in DayForMonth" :class="(DayState(item.time))?'option':'choose'" @click="DaySelect(item.time)">
                    <p v-if="item!=''">{{item.number}}</p>
                    <p v-if="item!=''">$5000/{{item.state.filter(e=>e).length}}間</p>
                </div>
            </div>
        </div>
        <div class="data">
            <div class="input">
                <select v-model="room_num">
                    <option v-for="i in 8" :value="i">{{i}}間</option>
                </select>
                <label>訂房間數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="first_day">
                <label>入住日期</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="last_day">
                <label>退房前日</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'Room'+room.toString()">
                <label>房號</label>
            </div>
            <div class="input">
                <button class="btn" @click="AutoSelectRoom">自動產生房號</button>
                <button class="btn" @click="SelectRoom">選擇房號</button>
            </div>
            <div class="send">
                <button class="cancel" @click="cancel">取消</button>
                <button class="important" @click="check=true">確定訂房</button>
            </div>
        </div>
    </div>
    <div class="select" v-if="select">
        <div class="title">
            <h1>訪客訂房 選擇房間</h1>
        </div>
        <div class="box">
            <h1>{{first_day}}</h1>
            <div style="width: 90%; display: flex; align-items: center; justify-content: space-around;" v-for="i in 2">
                <div class="room" v-for="j in 4" :style="{background:(!room_state[(i-1)*4+j-1])?'blue':(room_select.includes((i-1)*4+j))?'blueviolet':'white'}"
                @click="( room_state[(i-1)*4+j-1]&&!room_select.includes((i-1)*4+j)&&room_num>room_select.filter(e=>e).length )&&room_select.push((i-1)*4+j) ">
                    <p>Room{{(i-1)*4+j}}</p>
                    <p>{{(room_state[(i-1)*4+j-1])?'空房':'已選'}}</p>
                </div>
            </div>
            <div class="send">
                <button class="cancel" @click="room_select=[];select=false">放棄離開</button>
                <button class="cancel" @click="room_select=[]">取消選取</button>
                <button class="important" @click="room=room_select;select=false">確定選取</button>
            </div>
        </div>
    </div>
    <div class="select" v-if="check">
        <div class="title">
            <h1>訪客訂房 已選擇的訂房資訊再確認</h1>
        </div>
        <div class="box">
            <div class="input">
                <input type="text" disabled :value="room_num+'間'">
                <label>訂房間數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'Room'+room.toString()">
                <label>房號</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="first_day">
                <label>入住日期</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="last_day">
                <label>退房前日</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+(5000*room_num*day_num)+'元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+(1500*room_num*day_num)+'元(總金額之30%)'">
                <label>需付討金</label>
            </div>
            <div class="send">
                <button class="cancel" @click="check=false">取消</button>
                <button class="important" @click="send">確定訂房</button>
            </div>
        </div>
    </div>
</div>
<script>
    const {ref, onMounted} = Vue
    Vue.createApp({
        setup(){
            let old = null
            let Week = ["禮拜日", "禮拜一", "禮拜二", "禮拜三", "禮拜四", "禮拜五", "禮拜六"]
            let year = ref(2024)
            let month = ref(3)
            let DayForMonth = ref([])
            let first = ref(null)
            let last = ref(null)
            let room_num = ref(1)
            let day_num = ref(0)
            let first_day = ref(null)
            let last_day = ref(null)
            let room = ref([])
            let room_select = ref([])
            let room_state = ref([true, true, true, true, true, true, true, true])
            let select = ref(false)
            let check = ref(false)
            const send = () => {
                if(room_num.value == room.value.length){
                    localStorage.setItem("first", first.value)
                    localStorage.setItem("last", last.value)
                    localStorage.setItem("room", room.value.toString())
                    location.href=`set_book_data.php?id=${<?=$_GET['id']?>}`
                }else{
                    alert("請選擇符合數量的房間")
                }
            }
            const cancel = () => {
                first.value = null
                last.value = null
                day_num,value = 0
                first_day.value = null
                last_day.value = null
                room.value = []
            }
            const AutoSelectRoom = () => {
                if(first.value==null){
                    alert("請先選擇房間")
                }else{
                    getRoomState()
                    room.value = []
                    if(room_state.value.filter(e => e).length >= room_num.value){
                        for(let i = 0; i < room_num.value; i++){
                            let rand = Math.floor(Math.random() * 8)
                            while(!room_state.value[rand]) rand = Math.floor(Math.random() * 8)
                            room_state.value[rand] = false
                            room.value.push(rand + 1)
                        }
                    }else{
                        alert("無空房")
                    }
                }
            }
            const SelectRoom = () => {
                if(first.value==null){
                    alert("請先選擇房間")
                }else if(first.value != last.value){
                    alert("只可在單日使用")
                }else{
                    getRoomState()
                    select.value = true
                    room_select.value = []
                    room.value.forEach(e => room_select.value.push(e))
                }
            }
            const getRoomState = () => {
                room_state.value = [true, true, true, true, true, true, true, true]
                DayForMonth.value.forEach(e => {
                    if(e.time >= first.value && e.time <= last.value){
                        for(let i = 0; i< 8;i++)if(!e.state[i])e.state[i] = false
                    }
                })
            }
            const MonthChange = (idx) => {
                month.value += idx
                if(month.value == 13){
                    month.value=1
                    year.value++
                }
                if(month.value==0){
                    month.value = 12
                    year.value--
                }
                getDay()
            }
            const DaySelect = (time) => {
                let d = new Date(time)
                let date = d.getFullYear() + "-" + (d.getMonth() + 1).toString().padStart(2,"0") + "-" + d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                if(first.value==null){
                    first.value = time
                    first_day.value = date
                    last.value = time
                    last_day.value = date
                }else if(time > last.value){
                    last.value = time
                    last_day.value = date
                }
                day_num.value = (last.value - first.value) / 86400000 + 1
                AutoSelectRoom()
            }
            const DayState = (time) => {
                if(first.value==null) return false
                return first.value <= time && last.value >= time
            }
            const getDay = async() => {
                let num = new Date(year.value, month.value, 0).getDate()
                DayForMonth.value = []
                for(let i = 0; i <= new Date(year.value, month.value - 1, 0).getDay(); i++) DayForMonth.value.push("")
                for(let i = 1; i <= num; i++){
                    let time = new Date(year.value, month.value - 1, i).getTime()
                    let state = [true, true, true, true, true, true, true, true]
                    let resquest = await fetch(`api.php?get_set_room&time=${time}&id=${<?=$_GET['id']?>}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => state[e2-1] = false)
                    })
                    DayForMonth.value.push({
                        "number":i,
                        "state":state,
                        "time":time
                    })
                }
                for(let i = new Date(year.value, month.value, 0).getDay(); i < 6;i++) DayForMonth.value.push("")
            }
            onMounted(async() => {
                getDay()
                let resquest = await fetch(`api.php?get_book&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                first.value = old.first
                last.value = old.last
                day_num.value = (old.last - old.first) / 86400000 + 1
                let d = new Date(old.first)
                let date = d.getFullYear() + "-" + (d.getMonth() + 1).toString().padStart(2,"0") + "-" + d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                first_day.value = date
                d = new Date(old.last)
                date = d.getFullYear() + "-" + (d.getMonth() + 1).toString().padStart(2,"0") + "-" + d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                last_day.value = date
                room.value = old.room
            })
            return{year, month, DayForMonth, DayState, DaySelect, MonthChange,room_num,day_num,first_day,last_day,room,
                AutoSelectRoom, SelectRoom, select, check, room_select, room_state, cancel, send}
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .data{
        width: 45%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .date_title{
        width: 100%; height: 50px;
        background: cornflowerblue;
        display: flex;
        align-items: center;
        justify-content: space-around;
        color: white;
        border-radius: 8px;
        user-select: none;
    }
    .date{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
    .date > div{
        height: 75px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border: 3px solid white;
        user-select: none;
    }
    .choose{
        background: gainsboro;
        cursor: pointer;
    }
    .option{
        background: blueviolet;
        color: white;
        cursor: pointer;
    }
    .select{
        background: rgb(0,0,0,0.5);
        width: 100vw; height: 100vh;
        display: flex; flex-direction: column;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 0;
    }
    .room{
        margin: 10px;
        width: 200px; height: 130px;
        border: 1px solid black;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        user-select: none;
    }
</style>