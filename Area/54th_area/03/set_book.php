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
        <h1>訪客訂房 選擇訂房資訊</h1>
    </div>
    <div class="box" style="flex-direction: row;">
        <div class="data">
            <div class="date_title">
                <p style="user-select: none; cursor: pointer;" @click="setDate(-1)">前一個月<<</p>
                <p style="user-select: none;">{{year}}年 {{month}}月</p>
                <p style="user-select: none; cursor: pointer;" @click="setDate(1)">>>下一個月</p>
            </div>
            <div class="date">
                <div style="height: 30px;background:gainsboro">日</div>
                <div style="height: 30px;background:gainsboro">一</div>
                <div style="height: 30px;background:gainsboro">二</div>
                <div style="height: 30px;background:gainsboro">三</div>
                <div style="height: 30px;background:gainsboro">四</div>
                <div style="height: 30px;background:gainsboro">五</div>
                <div style="height: 30px;background:gainsboro">六</div>
            </div>
            <div class="date">
                <div v-for="(item, idx) in DayForMonth" :class="DayState(idx)?'choose':'option'" @click="DaySelect(idx)">
                    <p>{{item.number}}</p>
                    <p v-if="item!=''">$5000/{{item.state.filter(e => e).length}}間</p>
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
                <input type="text" disabled v-model="day_num">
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
                <input type="text" disabled :value="'Room' + room.toString()">
                <label>房號</label>
            </div>
            <div class="input">
                <button class="btn" @click="AutoSelectRoom">自動產生房號</button>
                <button class="btn" @click="SelectRoom">選擇房號</button>
            </div>
            <div class="send">
                <button class="cancel" @click="cancel">取消</button>
                <button class="important" @click="check = true">確定訂房</button>
            </div>
        </div>
    </div>
    <div class="select" v-if="select">
        <div class="title">
            <h1>訪客訂房 選擇房間</h1>
        </div>
        <div class="box">
            <h1>{{first_day}}</h1>
            <div v-for="i in 2" style="width: 80%; display: flex; align-items: center; justify-content: space-around;">
                <div class="room" v-for="j in 4" :style="{background: (!room_state[(i-1)*4+j-1])?'blue':(room_select.includes((i-1)*4+j))?'blueviolet':'white'}" @click="(!room_select.includes((i-1)*4+j)&&room_state[(i-1)*4+j-1]&&room_select.length < room_num)&&room_select.push((i-1)*4+j)">
                    <p>Room{{(i-1)*4+j}}</p>
                    <p>{{(!room_state[(i-1)*4+j-1])?'已訂':'空房'}}</p>
                </div>
            </div>
            <div class="send">
                <button class="cancel" @click="select=false">放棄離開</button>
                <button class="cancel" @click="room_select=[]">取消選取</button>
                <button class="important" @click="room=room_select;select=false">確定選取</button>
            </div>
        </div>
    </div>
    <div class="select" v-if="check==true">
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
                <input type="text" disabled :value="day_num + '天'">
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
                <input type="text" disabled :value="'$'+day_num*5000+'元'">
                <label>總金額</label>
            </div>
            <div class="input">
                <input type="text" disabled :value="'$'+day_num*1500+'元 (總金額之30%)'">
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
    const {ref, reactive, onMounted} = Vue
    Vue.createApp({
        setup(){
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
            let room_state = ref([true,true,true,true,true,true,true,true])
            let room_select = ref([])
            let select = ref(false)
            let check = ref(false)
            let old = null

            let send = () => {
                if(room.value.length == room_num.value){
                    localStorage.setItem("first", first.value)
                    localStorage.setItem("last", last.value)
                    localStorage.setItem("room", room.value.toString())
                    location.href=`set_book_data.php?id=${<?=$_GET['id']?>}`
                }else{
                    alert("請選擇所有房間")
                }
            }

            let cancel = () => {
                first.value = null
                last.value = null
                day_num.value = 0
                first_day.value = null
                last_day.value = null
                room.value = []
            }

            let AutoSelectRoom = async() => {
                if(first.value == null){
                    alert("請先選擇日期")
                    return
                }
                room.value = []
                room_state.value = [true,true,true,true,true,true,true,true,]
                for(let i = first.value; i <= last.value; i+=86400000){
                    let resquest = await fetch(`api.php?room_num&time=${i}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => {
                            room_state.value[e2-1] = false
                        })
                    });
                }
                if(room_state.value.filter(e => e).length >= room_num.value){
                    for(let i = 0; i < room_num.value; i++){
                        let rand = Math.floor(Math.random() * 8)
                        while(!room_state.value[rand]){
                            rand = Math.floor(Math.random() * 8)
                        }
                        room_state.value[rand] = false
                        room.value.push(rand + 1)
                    }
                }else{
                    alert("沒有符合的房間")
                }
            }

            let SelectRoom = async() => {
                if(first.value == null){
                    alert("請先選擇日期")
                }else if(first.value != last.value){
                    alert("只可在單日使用")
                }else{
                    room_state.value = [true,true,true,true,true,true,true,true,]
                    let resquest = await fetch(`api.php?room_num&time=${first.value}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => {
                            room_state.value[e2-1] = false
                        })
                    });
                    if(room_state.value.filter(e => e).length >= room_num.value){
                        room_select.value = room.value
                        select.value = true
                    }else{
                        alert("沒有符合的房間")
                    }
                }
                
            }

            let DaySelect = (idx) => {
                room.value = []
                let time = DayForMonth.value[idx].time
                let d = new Date(time)
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                let date = d.getFullYear()+'-'+(d.getMonth() + 1)+'-'+d.getDate()+Week[d.getDay()]
                if(first.value == null){
                    first.value = time
                    last.value = time
                    first_day.value = date
                    last_day.value = date
                }else if(time >= first.value){
                    last.value = time
                    last_day.value = date
                }
                day_num.value = (last.value - first.value) / 86400000 + 1
                AutoSelectRoom()
            }

            let DayState = (idx) => {
                if(first.value==null) return false
                return first.value <= DayForMonth.value[idx].time && last.value >= DayForMonth.value[idx].time
            }

            let setDate = (idx) => {
                month.value+=idx
                if(month.value == 0){
                    year.value--
                    month.value = 12
                }
                if(month.value == 13){
                    year.value++
                    month.value = 1
                }
                getDay()
            }

            let getDay = async() => {
                DayForMonth.value = []
                let num = new Date(year.value, month.value, 0).getDate()
                for(let i = 0; i < new Date(year.value, month.value-1,1).getDay(); i++){
                    DayForMonth.value.push("")
                }
                for(let i = 1; i <= num; i++){
                    let date = new Date(year.value, month.value - 1, i)
                    let state = [true, true, true, true, true, true, true, true]
                    let resquest = await fetch(`api.php?room_num&time=${date.getTime()}`)
                    let json = await resquest.json()
                    json.forEach(e => {
                        e.room.split(",").forEach(e2 => {
                            state[e2-1] = false
                        })
                    });
                    DayForMonth.value.push({
                        "number": i,
                        "state": state,
                        "time": date.getTime()
                    })
                }
                for(let i = new Date(year.value, month.value,0).getDay(); i < 6; i++){
                    DayForMonth.value.push("")
                }
            }
            onMounted(async() => {
                getDay()
                let Week = ["星期日","星期一","星期二","星期三","星期四","星期五","星期六"]
                let resquest = await fetch(`api.php?get_book&id=${<?=$_GET['id']?>}`)
                old = await resquest.json()
                room_num.value = old.room.split(",").length
                day_num.value = (old.last - old.first) / 86400000 + 1
                first.value = old.first
                let d = new Date(old.first)
                let date = d.getFullYear()+'-'+(d.getMonth() + 1)+'-'+d.getDate()+Week[d.getDay()]
                first_day.value = date
                last.value = old.last
                d = new Date(old.last)
                date = d.getFullYear()+'-'+(d.getMonth() + 1)+'-'+d.getDate()+Week[d.getDay()]
                last_day.value = date
                room.value = old.room
            })
            return{year, month, DayForMonth, setDate, DayState, DaySelect, room_num, day_num, first_day, last_day, room,
                AutoSelectRoom, SelectRoom, cancel, room_select, room_state, select, check, send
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
        width: 100%;
        background: cornflowerblue;
        display: flex;
        align-items: center;
        justify-content: space-around;
        color: white;
        border-radius: 8px;
    }
    .date{
        width: 100%;
        display: grid;
        grid-template-columns: repeat(7, 1fr);
    }
    .date>div{
        user-select: none;
        height: 75px;
        border: 3px solid white;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
    .date>div>p{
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
    .select{
        width: 100vw; height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        background: rgb(0, 0, 0, 0.8);
        position: absolute;
        top: 0; left: 0;
    }
    .room{
        width: 150px; height: 100px;
        border: 1px solid black;
        border-radius: 8px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        margin: 10px;
        user-select: none;
    }
    .room>p{
        margin: 5px;
    }
</style>