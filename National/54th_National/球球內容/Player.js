import { WebSocket } from "ws";
import App from "./App";

export default class Player {
    /**
     * 
     * @param {App} app 
     * @param {WebSocket} client 
     */
    constructor(app, client) {
        this.app = app;
        this.client = client;
        this.bindEvent();
        this.nickname = null;
    }

    bindEvent() {
        this.client.addEventListener("close", this.onClose.bind(this))
        this.client.addEventListener("message", this.onMessage.bind(this))
    }

    onMessage(_message) {
        const message = JSON.parse(_message);
        if (message.action === "create-player") {
            this.createPlayer(data);
        }
    }

    createPlayer(data) {
        this.nickname = data.nickname;
    }

    onClose() {
        this.app.removeClick(this)
    }

    sendMessage(message) {
        this.client.send(JSON.stringify(message))
    }
}