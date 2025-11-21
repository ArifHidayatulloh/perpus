import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Auto-reset kiosk after idle
let idleTimer;
const IDLE_TIME = 30000; // 30 seconds

function resetIdleTimer() {
    clearTimeout(idleTimer);
    idleTimer = setTimeout(() => {
        if (window.location.pathname !== '/') {
            window.location.href = '/';
        }
    }, IDLE_TIME);
}

document.addEventListener('click', resetIdleTimer);
document.addEventListener('touchstart', resetIdleTimer);
resetIdleTimer();