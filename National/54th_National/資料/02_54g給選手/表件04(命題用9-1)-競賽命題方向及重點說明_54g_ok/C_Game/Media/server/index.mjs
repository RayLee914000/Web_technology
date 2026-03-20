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
