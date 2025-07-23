import axios from 'axios';

let idleTime = 0;

const checkSession = async () => {
    try {
        const response = await axios.get('/check-session');
        if (!response.data.authenticated) {
            window.location.href = '/session-expired';
        }
    } catch (error) {
        console.error('Error checking session:', error);
    }
};

const resetIdleTime = () => {
    idleTime = 0;
};

const shouldCheckSession = () => {
    const excludedRoutes = ['/login', '/register', '/admin/login', '/marketing/login', '/marketing'];
    return !excludedRoutes.includes(window.location.pathname);
};

const startSessionCheck = () => {
    if (shouldCheckSession()) {
        setInterval(() => {
            idleTime++;
            if (idleTime >= 15) {
                checkSession();
            }
        }, 60000);

        window.onload = resetIdleTime;
        window.onmousemove = resetIdleTime;
        window.onkeypress = resetIdleTime;
        window.onclick = resetIdleTime;
        window.onscroll = resetIdleTime;
    }
};

startSessionCheck();
