import axios from 'axios';
import Echo from "laravel-echo";

window.axios = axios;

window.Pusher = require('pusher-js');

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

Pusher.logToConsole = true;

let pusher = new Pusher('1aa87a6ef5917b319b07', {
    cluster: 'ap2'
});

// let channel = pusher.subscribe('notifications');
// channel.bind('notification.sent', function(data) {
//     app.messages.push(JSON.stringify(data));
//     console.info('Notification 1:', JSON.stringify(data));
// });
//
// window.Echo = new Echo({
//     broadcaster: 'pusher',
//     key: '1aa87a6ef5917b319b07',
//     cluster: 'ap2',
//     forceTLS: false,
//     wsHost: window.location.hostname,
//     wsPort: 6001,
// });
//
// window.Echo.channel('notifications')
//     .listen('.notification.sent', (e) => {
//         console.info('Notification:', e.message);
//     });
