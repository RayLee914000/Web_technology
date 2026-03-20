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
        <a href="login.html">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客訂房 選擇訂房資訊</h1>
    </div>
    <div class="box" style="flex-direction: row">
        <div class="data">
            <div class="date_title">
                <p style="cursor: pointer" @click="monthChange(-1)">前一個月<<</p>
                <p>{{year}}年 {{month}}月</p>
                <p style="cursor: pointer" @click="monthChange(1)">>>下一個月</p>
            </div>
            <div class="date">
                <div style="height: 30px; background: gainsboro">日</div>
                <div style="height: 30px; background: gainsboro">一</div>
                <div style="height: 30px; background: gainsboro">二</div>
                <div style="height: 30px; background: gainsboro">三</div>
                <div style="height: 30px; background: gainsboro">四</div>
                <div style="height: 30px; background: gainsboro">五</div>
                <div style="height: 30px; background: gainsboro">六</div>
                <div v-for="(item, idx) in DayForMonth" :class="DayState(item.time)?'choose':'option'" @click="DaySelect(item.time)">
                    <p v-if="item!=''">{{item.number}}</p>
                    <p v-if="item!=''">${{item.money}}/{{item.state.filter(e=>e).length}}間</p>
                </div>
            </div>
        </div>
        <div class="data">
            <div class="input" style="width: 70%">
                <select v-model="room_num">
                    <option v-for="i in 8" :value="i">{{i}}間</option>
                </select>
                <label>訂房間數</label>
            </div>
            <div class="input" style="width: 70%">
                <input type="text" :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input" style="width: 70%">
                <input type="text" :value="first_day">
                <label>入住日期</label>
            </div>
            <div class="input" style="width: 70%">
                <input type="text" :value="last_day">
                <label>退房前日</label>
            </div>
            <div class="input" style="width: 70%">
                <input type="text" :value="'Room'+room.toString()">
                <label>房號</label>
            </div>
            <div class="input" style="width: 70%">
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
            <h1>訪客訂房 選擇房號</h1>
        </div>
        <div class="box">
            <h1>{{first_day}}</h1>
            <div style="width: 80%; display: flex; justify-content: space-around" v-for="i in 2">
                <div class="room" v-for="j in 4" :style="{ background: (!room_state[(i-1)*4+j-1])? 'cornflowerblue': (room_select.includes((i-1)*4+j))? 'blueviolet': 'white'}"
                     @click="(room_state[(i-1)*4+j-1] && !room_select.includes((i-1)*4+j) && room_num > room_select.length) && room_select.push((i-1)*4+j)">
                    <h2>Room{{(i-1)*4+j}}{{ room_state[(i-1)*4+j-1]?'空房':'已訂'}}</h2>
                </div>
            </div>
            <div class="send">
                <button class="cancel" @click="select=false">放棄離開</button>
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
                <input type="text" disabled :value="'$' + sum * room_num + '元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$' + sum * room_num * 0.3 + '元(總金額之30%)'">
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
    const {ref, computed, onMounted} = Vue
    Vue.createApp({
        setup(){
            let year = ref(2024)
            let month = ref(3)
            let DayForMonth = ref([])
            let first = ref(null)
            let last = ref(null)
            let Week = ["禮拜日", "禮拜一", "禮拜二", "禮拜三", "禮拜四", "禮拜五", "禮拜六"]
            let room_num = ref(1)
            let day_num = ref(0)
            let first_day = ref(null)
            let last_day = ref(null)
            let room = ref([])
            let room_state = ref([])
            let room_select = ref([])
            let check = ref(false)
            let select = ref(false)
            const sum = computed(() => {
                let s = 0
                DayForMonth.value.forEach(e => {
                    if(e.time >= first.value && e.time <= last.value) s += e.money
                })
                if(day_num.value > 6) s *= 0.65
                else if(day_num.value > 4 ) s *= 0.8
                else if(day_num.value > 2) s *= 0.9
                return s
            })
            const cancel = () => {
                first.value = null
                last.value = null
                day_num.value = 0
                first_day.value = null
                last_day.value = null
                room.value = []
            }
            const send = () => {
                if(room.value.length == room_num.value){
                    localStorage.setItem("first", first.value)
                    localStorage.setItem("last", last.value)
                    localStorage.setItem("room", room.value.toString())
                    localStorage.setItem("sum", sum.value)
                    location.href=`set_book_data.php?id=${<?=$_GET['id']?>}`
                }else{
                    alert("請選擇相符數量的房間")
                }
            }
            const AutoSelectRoom = () => {
                if(first.value == null){
                    alert("請先選擇日期")
                }else{
                    getRoomState()
                    if(room_state.value.filter(e => e).length >= room_num.value){
                        room.value = []
                        for(let i = 0; i < room_num.value; i++){
                            let rand = Math.floor(Math.random() * 8)
                            while(! room_state.value[rand]) rand = Math.floor(Math.random() * 8)
                            room_state.value[rand] = false
                            room.value.push(rand+1)
                        }
                    }else{
                        alert("無空房")
                        cancel()
                    }
                }
            }
            const SelectRoom = () => {
                if(first.value == null){
                    alert("請先選擇日期")
                }else if(first.value != last.value){
                    alert("只可以在單日使用")
                }else{
                    getRoomState()
                    room_select.value = []
                    room.value.forEach(e => room_select.value.push(e))
                    select.value = true
                }
            }
            const getRoomState = () =>{
                room_state.value = [true,true,true,true,true,true,true,true]
                DayForMonth.value.forEach(e => {
                    if(e.time >= first.value && e.time <= last.value ) for(let i = 0; i < 8; i++) if(!e.state[i]) room_state.value[i] = false
                })
            }
            const monthChange = (idx) => {
                month.value += idx
                if(month.value == 13) year.value++
                if(month.value == 0) year.value--
                month.value = month.value % 12
                if(month.value == 0) month.value = 12
                DayData()
            }
            const DaySelect = (time) => {
                let d = new Date(time)
                let date = d.getFullYear() +"-"+(d.getMonth()+1).toString().padStart(2,"0")+"-"+d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                if(first.value == null){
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
                return time >= first.value && time <= last.value
            }
            const DayData = async() => {
                DayForMonth.value = []
                let num = new Date(year.value, month.value, 0).getDate()
                for(let i = 0; i < new Date(year.value, month.value - 1, 1).getDay(); i++) DayForMonth.value.push("")
                for(let i = 1; i <= num; i++){
                    let d = new Date(year.value, month.value - 1, i)
                    let state = [true,true,true,true,true,true,true,true]
                    let resquest = await fetch(`api.php?get_set_room&time=${d.getTime()}&id=${<?=$_GET['id']?>}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => state[e2 - 1] = false)
                    })
                    DayForMonth.value.push({
                        "number" : i,
                        "state" : state,
                        "time" : d.getTime(),
                        "money" : d.getDay() > 4 ? 7500: 5000,
                    })
                }
                for(let i = new Date(year.value, month.value, 0).getDay(); i < 6;i++) DayForMonth.value.push("")
            }
            onMounted(async() => {
                DayData()
                let resquest = await fetch(`api.php?get_book&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                first.value = json.first
                last.value = json.last
                day_num.value = (json.last - json.first) / 86400000 + 1
                let d = new Date(json.first)
                first_day.value = d.getFullYear() +"-"+(d.getMonth()+1).toString().padStart(2,"0")+"-"+d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                d = new Date(json.last)
                last_day.value = d.getFullYear() +"-"+(d.getMonth()+1).toString().padStart(2,"0")+"-"+d.getDate().toString().padStart(2,"0")+Week[d.getDay()]
                json.room.split(",").forEach(e => room.value.push(parseInt(e)))
                room_num.value = room.value.length
            })
            return{year, month, DayForMonth, DayState, DaySelect, monthChange, room_num, day_num, first_day, last_day, room,
                AutoSelectRoom, SelectRoom, check, select, room_state, room_select, cancel, send, sum}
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
        align-items: center;
        justify-content: center;
    }
    .date_title{
        width: 100%; height: 50px;
        border-radius: 8px;
        background: cornflowerblue;
        display: flex;
        justify-content: space-around;
        align-items: center;
        color: white;
    }
    .date{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
    .date > div{
        height: 75px; border: 3px solid white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .choose{
        background: blueviolet;
        color: white;
    }
    .option{
        background: gainsboro;
    }
    .room{
        width: 180px; height: 130px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        border: 1px solid blueviolet;
        margin: 10px;
    }
    .select{
        width: 100vw; height: 100vh;
        position: absolute;
        top: 0;
        background: rgb(0,0,0,0.5);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
</style>