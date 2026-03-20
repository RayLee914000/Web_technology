import { WebSocketServer } from "ws";
import Player from "./Player";

export default class App {
    constructor() {
        this.server = new WebSocketServer({
            host: '127.54.54.54',
            port: 1022,
            perMessageDeflate: false,
        });
        this.bindEvent();
        this.players = [];
    }

    bindEvent() {
        this.server.addListener("connection", this.onConnection.bind(this));
    }

    onConnection(client) {
        let player = new Player(this, client);
        this.pushPlayer(player)
    }

    pushPlayer(player) {
        this.players.push(player);
    }

    removePlayer(player) {
        this.players = this.players.filter((_player) => {
            return _player !== player
        });
    }
}