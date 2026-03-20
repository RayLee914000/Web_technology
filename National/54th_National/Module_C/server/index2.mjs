import {WebSocketServer} from 'ws';

const wss = new WebSocketServer({
    host: '127.54.54.54',
    port: 1022,
    perMessageDeflate: false,
});

const users = []
const rooms = []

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
            }else if(data.action === 'create-player'){
                if(!users.includes(data.nickname)){
                    users.push(data.nickname)
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "create-player",
                        "success": true,
                    }))
                }else{
                    ws.send(JSON.stringify({
                        "type": "response",
                        "action": "create-player",
                        "success": false,
                        "message": "玩家名重複"
                    }))
                }
            }else if(data.action === "create-room"){
                let room_id = new Date().getTime()
                ws.send(JSON.stringify({
                    "type": "response",
                    "action": "create-room",
                    "success": true,
                    "room_id": room_id,
                }))
                rooms.push({
                    "id" : new Date().getTime(),
                    "name" : data.name,
                    "player" : []
                })
            }else if(data.action === "list-rooms"){
                ws.send(JSON.stringify({
                    "type": "response",
                    "action" : "last-rooms",
                    "success": true,
                    "rooms" : rooms.map((item) => {
                        return{
                            "name" : item.name,
                            "room_id": item.id,
                            "total_player": item.player.length
                        }
                    })
                }))
            }else if(data.action === "join-room"){

            }else if(data.action === "update-room"){

            }else if(data.action === "start-game"){

            }else if(data.action === "update-board"){

            }else if(data.action === "put-stone"){

            }else{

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
