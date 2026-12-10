import { createSocket } from './socket';
import { initCalls } from './call';

const root = document.getElementById('chat-notify');

if (root && !root.dataset.notifyReady) {
    root.dataset.notifyReady = '1';

    const cfg = root.dataset;
    const me = Number(cfg.me);
    const socket = createSocket(cfg.socketUrl, cfg.token);

    initCalls({ socket, me, cfg });
}