import {WebSocketServer} from 'ws';
import {reactive} from "../client/vue3.js"

const wss = new WebSocketServer({
    host: '127.54.54.54',
    port: 1022,
    perMessageDeflate: false,
});

const PlayerList = []
const RoomList = []

// const response = (ws, action, success, message) => {
//     let data = {
//         "type": "response",
//         "action": action,
//         "success": success
//     }
//     if(!success) data.message = message
//     ws.send(JSON.stringify(data))
// }

process.on('SIGINT', function () {
    wss.clients.forEach(ws => ws.terminate());
    wss.close();
});

wss.on('connection', function connection(ws) {
    ws.isAlive = true;

    ws.on('error', console.error);
    ws.on('pong', function heartbeat() {
        this.isAlive = true;
    });

    ws.on('close', function close() {

        console.log('disconnected');
    });

    ws.on('message', function message(dataStr) {
        console.log('received ' + dataStr);
        try {
            let data = JSON.parse(dataStr);
            if (data.action === 'close') {
                ws.terminate();
            }else if(data.action === "create-player"){
                let list = PlayerList.filter(e => {
                    return e.name === data.nickname
                })
                if(list.length === 0){
                    PlayerList.push({
                        name: data.nickname,
                        room_id: ""
                    })
                    ws.send(JSON.stringify({
                        "type" : "response",
                        "action": data.action,
                        "success": true
                    }))
                }else {
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": data.action,
                        "success": false,
                        "message": "玩家名稱重複"
                    }))
                }
            }else if(data.action === "getPlayer"){
                let d = PlayerList.filter(e => { return e.name === data.nickname })
                ws.send(JSON.stringify({ data: d[0] }))
            }else if(data.action === "create-room"){
                let roomID = new Date().getTime()
                RoomList.push({
                    name: data.name,
                    room_id: roomID,
                    playerCount: 0
                })
                ws.send(JSON.stringify({
                    "type": "response",
                    "action": data.action,
                    "success": true,
                    "room_id": roomID
                }))
            }else if(data.action === "list-rooms"){
                ws.send(JSON.stringify({
                    "type": "response",
                    "action": data.action,
                    "success": true,
                    "rooms": RoomList
                }))
            }else if(data.action === "join-room"){
                let r = RoomList.filter(e => {
                    return e.room_id === data.room_id
                })
                if(r[0].playerCount === 2){
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": data.action,
                        "success": false,
                        "message": "遊戲室人數過多，請更換其他遊戲是"
                    }))
                }else{
                    r[0].playerCount++
                    let player = PlayerList.filter(e => { return e.name === data.nickname })
                    player[0].room_id = r[0].room_id
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": data.action,
                        "success": true,
                    }))
                }
            }

        } catch (e) {
            console.error(e);
        }
    });

    ws.send(JSON.stringify({
        action: 'hello',
        data: 'world',
    }));
});

let heartbeatInterval = setInterval(function ping() {
    wss.clients.forEach(function each(ws) {
        if (ws.isAlive === false) return ws.terminate();

        ws.isAlive = false;
        ws.ping();
    });
}, 5 * 1000);

wss.on('close', function close() {
    console.log('Shutting down the server...');
    clearInterval(heartbeatInterval);
});

console.log(`Websocket Server listen at ${wss.options.host}:${wss.options.port}`);
