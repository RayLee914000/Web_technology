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
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客訂房 選擇訂房資訊</h1>
    </div>
    <div class="box" style="flex-direction: row">
        <div class="data">
            <div class="date_title">
                <p style="cursor: pointer" @click="DayChange(-1)">前一個月<<</p>
                <p>{{year}}年 {{month}}月</p>
                <p style="cursor: pointer" @click="DayChange(1)">>>下一個月</p>
            </div>
            <div class="date">
                <div style="background: gainsboro; height: 30px">日</div>
                <div style="background: gainsboro; height: 30px">一</div>
                <div style="background: gainsboro; height: 30px">二</div>
                <div style="background: gainsboro; height: 30px">三</div>
                <div style="background: gainsboro; height: 30px">四</div>
                <div style="background: gainsboro; height: 30px">五</div>
                <div style="background: gainsboro; height: 30px">六</div>
            </div>
            <div class="date">
                <div v-for="(item, idx) in DayForMonth" :class="(DayState(item.time))?'choose':'option'" @click="DaySelect(item.time)">
                    <p>{{item.number}}</p>
                    <p v-if="item != ''">$5000/{{item.state.filter(e => e).length}}間</p>
                </div>
            </div>
        </div>
        <div class="data">
            <div class="input">
                <select v-model="room_num" style="width: 100%">
                    <option v-for="i in 8" :value="i">{{i}}間</option>
                </select>
                <label>訂房數量</label>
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
            <div style="width: 70%; display: flex; align-items: center; justify-content: space-between">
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
            <div v-for="i in 2" style="display: flex; width: 70%; align-items: center;justify-content: space-around">
                <div class="room" v-for="j in 4" :style="{background:(!room_state[(i-1)*4+j-1])?'blue':(room_select.includes((i-1)*4+j))?'blueviolet':'white'}" @click="(room_state[(i-1)*4+j-1]&&!room_select.includes((i-1)*4+j)&&room_select.length<room_num)&&room_select.push((i-1)*4+j)">
                    <p>Room{{(i-1)*4+j}}</p>
                    <p>{{(!room_state[(i-1)*4+j-1])?'已訂':'空房'}}</p>
                </div>
            </div>
            <div class="send">
                <button class="cancel" @click="select=false">放棄離開</button>
                <button class="cancel" @click="room_select=[]">取消選取</button>
                <button class="important" @click="select=false; room=room_select">確定選取</button>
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
                <input type="text" disabled :value="'$'+day_num*5000*room_num+'元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+day_num*1500*room_num+'元 (總金額之30%)'">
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
            let year = ref(2024)
            let month = ref(3)
            let DayForMonth = ref([])
            let first = ref(null)
            let last = ref(null)
            let room_num = ref(1)
            let day_num = ref(0)
            let first_day = ref("")
            let last_day = ref("")
            let room = ref([])
            let room_state = ref([])
            let room_select = ref([])
            let select = ref(false)
            let check = ref(false)
            let cancel = () => {
                first.value = null
                last.value = null
                day_num.value = 0
                first_day.value = ""
                last_day.value = ""
                room.value = []
            }

            let send = () => {
                if(room_num.value != room.value.length){
                    alert("請選擇所有房間")
                    return
                }
                localStorage.setItem("first", first.value)
                localStorage.setItem("last", last.value)
                localStorage.setItem("room", room.value.toString())
                location.href=`set_book_data.php?id=${<?=$_GET['id']?>}`
            }

            let AutoSelectRoom = async() => {
                if(first.value == null){
                    alert("請先選擇住房日期")
                    return
                }
                room_state.value = [true,true,true,true,true,true,true,true]
                room.value = []
                DayForMonth.value.forEach(e => {
                    if(e.time >= first.value && e.time <=last.value){
                        for(let i = 0; i < 8; i++){
                            if(!e.state[i]) room_state.value[i] = false
                        }
                    }
                })
                if(room_num.value > room_state.value.filter(e => e).length){
                    alert("無空房")
                }else{
                    for(let i = 0; i < room_num.value; i++){
                        let rand = Math.floor(Math.random() * 8)
                        while(!room_state.value[rand]){
                            rand = Math.floor(Math.random() * 8)
                        }
                        room_state.value[rand] = false
                        room.value.push(rand + 1)
                    }
                }
            }

            let SelectRoom = () => {
                if(first.value == null){
                    alert("請先選擇住房日期")
                }else if(last.value != first.value){
                    alert("只可在單日使用")
                }else{
                    room_state.value = [true,true,true,true,true,true,true,true]
                    DayForMonth.value.forEach(e => {
                        if(e.time >= first.value && e.time <=last.value){
                            for(let i = 0; i < 8; i++){
                                if(!e.state[i]) room_state.value[i] = false
                            }
                        }
                    })
                    room_select.value = room.value
                    select.value = true
                }
            }

            let DaySelect = (time) => {
                if(time==undefined) return
                let d = new Date(time)
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                let date = d.getFullYear()+"-" + (d.getMonth()+1)+"-"+d.getDate() + Week[d.getDay()]
                if(first.value == null){
                    first.value = time
                    first_day.value = date
                    last.value = time
                    last_day.value = date
                    AutoSelectRoom()
                }else if(time > last.value){
                    last.value = time
                    last_day.value = date
                    AutoSelectRoom()
                }
                day_num.value = (last.value - first.value) / 86400000 + 1
            }

            let DayChange = (idx) => {
                month.value += idx
                if(month.value == 13){
                    month.value = 1
                    year.value++
                }
                if(month.value == 0){
                    month.value = 12
                    year.value--
                }
                getDay()
            }

            let DayState = (time) => {
                if(first.value == null) return false
                return first.value <= time && last.value >= time
            }

            let getDay = async () => {
                DayForMonth.value = []
                let num = new Date(year.value, month.value, 0).getDate();
                for(let i = 0; i < new Date(year.value, month.value - 1,1).getDay() ;i++){
                    DayForMonth.value.push("")
                }
                for(let i = 1; i<=num; i++){
                    let state = [true, true, true, true, true, true, true, true]
                    let d = new Date(year.value, month.value-1, i);
                    let resquest = await fetch(`api.php?set_room_num&time=${d.getTime()}&id=${<?=$_GET['id']?>}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => {
                            state[e2 - 1] = false
                        })
                    })
                    DayForMonth.value.push({
                        "number" : i,
                        "state" : state,
                        "time" : d.getTime()
                    })
                }
                for(let i = new Date(year.value, month.value,0).getDay(); i < 6 ;i++){
                    DayForMonth.value.push("")
                }
            }
            onMounted(async() => {
                getDay()
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                let resquest = await fetch(`api.php?get_book&id=${1}`)
                let json = await resquest.json()
                first.value = json.first
                last.value = json.last
                room_num.value = json.room.split(",").length
                day_num.value = (json.last - json.first) / 86400000 + 1
                let d = new Date(json.first)
                let date = d.getFullYear()+"-" + (d.getMonth()+1)+"-"+d.getDate() + Week[d.getDay()]
                first_day.value = date
                d = new Date(json.last)
                date = d.getFullYear()+"-" + (d.getMonth()+1)+"-"+d.getDate() + Week[d.getDay()]
                last_day.value = date
                room.value = json.room
            })
            return{year, month, DayForMonth, DayState, DayChange, DaySelect, room_num, day_num, first_day, last_day, room, AutoSelectRoom, SelectRoom, cancel,
                room_state, room_select, select, check, send
            }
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
        display: flex;
        align-items: center;
        justify-content: space-around;
        background: cornflowerblue;
        border-radius: 8px;
        color: white;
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
        background:  blueviolet;
        color: white;
        text-align: center;
    }
    .option{
        background: gainsboro;
        text-align: center;
    }
    .select{
        position: absolute;
        top: 0; left: 0;
        width: 100vw; height: 100vh;
        background: rgb(0,0,0,0.5);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
    }
    .room{
        width: 150px; height: 100px;
        border: 1px solid black ;
        border-radius: 8px;
        margin: 10px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        user-select: none;
        cursor: pointer;
    }
</style>