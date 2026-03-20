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
        <h1>快樂旅遊網</h1>
        <a href="index.html">首頁</a>
        <a href="comment.html">訪客留言</a>
        <a href="book.html">訪客訂房</a>
        <a href="order.html">訪客訂餐</a>
        <a href="transport.html">交通資訊</a>
        <a href="login.php">網站管理</a>
    </nav>
    <div class="title">
        <h1>訪客訂房</h1>
    </div>
    <div class="box">
        <div class="data">
            <div class="data_title">
                <p style="user-select: none; cursor: pointer;" @click="ChangeDate(-1)">前一個月<<</p>
                <p style="user-select: none; ">{{year}}年 {{month}}月</p>
                <p style="user-select: none; cursor: pointer;" @click="ChangeDate(1)">>>下一個月</p>
            </div>
            <div class="calendar">
                <div style="height: 30px; background: gainsboro;">日</div>
                <div style="height: 30px; background: gainsboro;">一</div>
                <div style="height: 30px; background: gainsboro;">二</div>
                <div style="height: 30px; background: gainsboro;">三</div>
                <div style="height: 30px; background: gainsboro;">四</div>
                <div style="height: 30px; background: gainsboro;">五</div>
                <div style="height: 30px; background: gainsboro;">六</div>
            </div>
            <div class="calendar">
                <div v-for="(item, idx) in DayForMonth"  @click="SelectDay(idx)" :class="(DayState(idx))?'choose':'option'">
                    <p v-if="item!=''">{{item.number}}</p>
                    <p v-if="item!=''"  >${{item.pice}}/{{item.state.filter(e => e).length}}間</p>
                </div>
            </div>
        </div>
        <div class="data">
            <div class="input">
                <select style="width: 100%;" v-model="room_num">
                    <option v-for="i in 8" :value="i">{{i}}間</option>
                </select>
                <label>訂房間數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input">
                <input type="text" disabled v-model="first_day">
                <label>入住日期</label>
            </div>
            <div class="input">
                <input type="text" disabled v-model="last_day">
                <label>退房前日</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="room.toString()">
                <label>房號</label>
            </div>
            <div class="input" style="display: flex; justify-content: space-between;">
                <button class="btn" @click="AutoSelectRoom">自動產生房號</button>
                <button class="btn" @click="SelectRoom">選擇房號</button>
            </div>
            <div class="send">
                <div class="cancel" @click="cancel">取消</div>
                <div class="important" @click="check=true">確定訂房</div>
            </div>
        </div>
    </div>
    <div class="book" v-if="book">
        <div class="title">
            <h1>訪客訂房 選擇房間</h1>
        </div>
        <div class="box" style="flex-direction: column;">
            <h1>{{first_day}}</h1>
            <div v-for="i in 2" style="display: flex; align-items: center; justify-content: space-around; width: 100%;">
                <div class="room" v-for="j in 4" @click="(room_state[(i-1)*4+j-1]&&!room_select.includes((i-1)*4+j)&&room_select.length<room_num) && room_select.push((i-1)*4+j)" :style="{background: (!room_state[(i-1)*4+j-1])?'blue':(room_select.includes((i-1)*4+j))?'blueviolet':'gainsboro'}">
                    <p>Room{{(i-1)*4+j}}</p>
                    <p>{{(!room_state[(i-1)*4+j-1])?'已訂':'空房'}}</p>
                </div>
            </div>
            <div class="send">
                <button class="cancel" @click="book=false">放棄離開</button>
                <button class="cancel" @click="room_select=[]">取消選取</button>
                <button class="important" @click="room=room_select; book=false">確定選取</button>
            </div>
        </div>
    </div>
    <div class="book" v-if="check">
        <div class="title">
            <h1>訪客訂房 已選擇的訂房資訊再確認</h1>
        </div>
        <div class="box" style="flex-direction: column;">
            <div class="input">
                <input type="text" disabled :value="room_num+'間'">
                <label>訂房間數</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'Room'+room">
                <label>房號</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="day_num+'天'">
                <label>入住天數</label>
            </div>
            <div class="input">
                <input type="text" disabled v-model="first_day">
                <label>入住日期</label>
            </div>
            <div class="input">
                <input type="text" disabled v-model="last_day">
                <label>退房前日</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+day_num*5000+'元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+day_num*1500+'元(總金額之30%)'">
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
    const {ref, reactive, onMounted, Computed} = Vue
    Vue.createApp({
        setup(){
            let old = null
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
            let book = ref(false)
            let check = ref(false)

            let send = () => {
                localStorage.setItem("first", first.value)
                localStorage.setItem("last", last.value)
                localStorage.setItem("room", room.value.toString())
                location.href=`set_book_data.php?id=${<?=$_GET['id']?>}`
            }

            let cancel = () => {
                room_num.value = 1
                day_num.value = 0
                first.value = null
                first_day.value = ""
                last.value = null
                last_day.value = ""
                room.value = []
            }
            
            let AutoSelectRoom = () => {
                if(first.value == null){
                    alert("請先選擇日期")
                    return
                }
                room.value = []
                room_state.value = [true, true, true, true, true, true, true, true]
                DayForMonth.value.forEach(e => {
                    if(e.time >= first.value && e.time <= last.value){
                        for(let i = 0; i < 8; i++){
                            room_state.value[i] = (!e.state[i])?e.state[i]:room_state.value[i]
                        }
                    }
                })
                if(room_state.value.filter(e => e).length >= room_num.value){
                    for(let i = 0; i < room_num.value; i++){
                        let rand = Math.floor(Math.random() * 8)
                        while(!room_state.value[rand]){
                            rand = Math.floor(Math.random() * 8)
                        }
                        room_state.value[rand] = false
                        room.value.push(rand+1)
                    }
                }else{
                    alert("沒有符合的房間")
                }
            }

            let SelectRoom = () => {
                if(first.value == null){
                    alert("請先選擇日期")
                }
                else if(first.value != last.value){
                    alert("只能在單日使用")
                }else{
                    room_select.value = room.value
                    room_state.value = [true, true, true, true, true, true, true, true]
                    DayForMonth.value.forEach(e => {
                        if(e.time >= first.value && e.time <= last.value){
                            for(let i = 0; i < 8; i++){
                                room_state.value[i] = (!e.state[i])?e.state[i]:room_state.value[i]
                            }
                        }
                    })
                    if(room_state.value.filter(e => e).length >= room_num.value){
                        book.value = true
                    }else{
                        alert("沒有符合的房間")
                    }
                }
            }

            let ChangeDate = (idx) => {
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

            let SelectDay = (idx) => {
                let d = DayForMonth.value[idx].date
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                // let d = new Date(time)
                let time = DayForMonth.value[idx].time
                let date = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()+Week[d.getDay()]
                if(first.value == null){
                    first.value = time
                    last.value = time
                    first_day.value = date
                    last_day.value = date
                }
                if(first.value == last.value && time >= first.value){
                    last.value = time
                    last_day.value = date
                }
                day_num.value = (last.value - first.value) / 86400000 + 1
                room.value = []
            }

            let DayState = (idx) => {
                if(first.value==null) return
                let time = DayForMonth.value[idx].time
                return first.value <= time && last.value >= time
            }

            let getDay = async() => {
                DayForMonth.value = []
                let num = new Date(year.value, month.value, 0).getDate()
                for(let i = 0; i < new Date(year.value, month.value-1, 1).getDay(); i++) DayForMonth.value.push("")
                for(let i = 1; i <= num; i++){
                    let date = new Date(year.value, month.value-1, i);
                    let resquest = await fetch(`api.php?room_num&time=${date.getTime()}`)
                    let json = await resquest.json()
                    let state = [true, true, true, true, true, true, true, true]
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => {
                            state[e2 - 1] = false
                        })
                    })
                    DayForMonth.value.push({
                        "number" : i,
                        "state" : state,
                        // "pice" : (date.getDay()==0||date.getDay()==6)?8000:5000,
                        "pice" : 5000,
                        "time" : date.getTime(),
                        "date" : date
                    })
                }
                for(let i = new Date(year.value, month.value, 0).getDay() + 1; i < 7; i++)DayForMonth.value.push("")
            }

            onMounted(async() => {
                getDay()
                let resquest = await fetch(`api.php?get_book&id=${<?=$_GET['id']?>}`)
                let json = await resquest.json()
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                old = json
                room_num.value = old.room.split(",").length
                day_num.value = (old.last - old.first) / 86400000
                first.value = old.first
                let d = new Date(first.value)
                first_day.value = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()+Week[d.getDay()]
                last.value = old.last
                d = new Date(last.value)
                last_day.value = d.getFullYear()+"-"+(d.getMonth()+1)+"-"+d.getDate()+Week[d.getDay()]
                room.value = old.room.split(",")
            })
            return{
                year, month, DayForMonth, DayState, SelectDay, ChangeDate, day_num, room_num, first_day, last_day, room,
                AutoSelectRoom, SelectRoom, cancel, book, room_select, room_state, check, send
            }
        }
    }).mount("#app")
</script>
</body>
</html>
<style>
    .box{
        flex-direction: row;
    }
    .data{
        width: 45%;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .data_title{
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-around;
        border-radius: 8px;
        background: cornflowerblue;
        color: white;
    }
    .calendar{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
    .calendar > div{
        user-select: none;
        border: 3px solid white;
        height: 75px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .calendar > div > p {
        margin: 0;
    }
    .choose{
        background: blueviolet;
        color: white;
    }
    .option{
        background: gainsboro;
        color: black;
    }
    .book{
        width: 100vw; height: 100vh;
        background: rgb(0,0,0,0.5);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        position: absolute;
        top: 0; left: 0;
    }
    .room{
        background: gainsboro;
        border-radius: 8px;
        width: 150px; height: 100px;
        margin: 5px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        user-select: none;
    }
    .room>p{
        margin: 0;
    }
</style>