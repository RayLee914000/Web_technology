import {WebSocketServer} from 'ws';

const wss = new WebSocketServer({
    host: '127.54.54.54',
    port: 1022,
    perMessageDeflate: false,
});

process.on('SIGINT', function () {
    wss.clients.forEach(ws => ws.terminate());
    wss.close();
});

const users = []
const rooms = []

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
                if(!users.includes(data.nickname)){
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "create-player",
                        "success": true,
                    }))
                    users.push(data.nickname)
                }else{
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "create-player",
                        "success": false,
                        "message": "玩家名稱重複",
                    }))
                    // wss.clients.forEach(function(client){
                    //     client.
                    // })
                }
            }else if(data.action === "create-room"){
                let id = new Date().getTime()
                rooms.push({
                    "id" : id,
                    "name" : data.name,
                    "player" : [],
                    "broad" : [],
                    "state": false
                })
                ws.send(JSON.stringify({
                    "type": "response",
                    "action": "create-room",
                    "success": false,
                    "room_id": id,
                }))
            }else if(data.action === "update-room"){
                let result = rooms.filter(e2 => {
                    return e2.id === data.room.id
                })[0]
                ws.send(JSON.stringify({
                    "type": "publish",
                    "room_id": result.id,
                    "action": "update-room",
                    "players": result.player,
                }))
            }else if(data.action === "list-rooms"){
                ws.send(JSON.stringify({
                    "type": "response",
                    "action": "list-rooms",
                    "success": true,
                    "rooms": rooms.map(e => {
                        return{
                            "name" : e.name,
                            "id" : e.id,
                            "total_player": e.player.length
                        }
                    }),
                }))
            }else if(data.action === "join-room"){
                let result = rooms.filter(e2 => {
                    return e2.id === data.room_id
                })[0]
                if(result.player.length !== 2){
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "join-room",
                        "room" : result,
                        "success": true,
                    }))
                    result.player.push({
                        "nickname": data.nickname,
                        "host": (result.player.length === 0)? true: false,
                    })
                    ws.send(JSON.stringify({
                        "type": "publish",
                        "room_id": result.id,
                        "action": "update-room",
                        "players": result.player,
                    }))
                }else{
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "join-room",
                        "success": false,
                        "message": "遊戲室人數過多，請更換其他遊戲室"
                    }))
                }
            }else if(data.action === "start-game"){
                console.log(data)
                let result = rooms.filter(e2 => {
                    return e2.id === data.id
                })[0]
                result.state = true
            }else if(data.action === "game_state"){
                let result = rooms.filter(e2 => {
                    return e2.id === data.room.id
                })[0]
                ws.send(JSON.stringify({
                    "action" : "game_state",
                    "state" : result.state
                }))
            }else if(data.action === "update-board"){

            }else if(data.action === "put-stone"){

            }else if(data.action === "end-room"){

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
