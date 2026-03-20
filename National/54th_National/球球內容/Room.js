export default class Room {
    constructor() {
        this.currentRoundPlayer = null;
        this.players = [];
        this.mapping = [];
    }

    start() {
        if (this.players.length !== 2) {
            return;
        }
        this.currentRoundPlayer = this.players[0];
    }

    place(player, x, y) {
        this.mapping[x][y] = player.color;
        this.update();
    }

    update() {
        for (let player of this.players) {
            player.sendMessage(this.mapping);
        }
    }
}