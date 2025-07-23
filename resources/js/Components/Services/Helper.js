import { Inertia } from '@inertiajs/inertia';

export function goBack() {
    const lastInertiaUrl = sessionStorage.getItem('previousInertiaUrl');
    const currentAxiosUrl = sessionStorage.getItem('currentAxiosUrl');

    if (lastInertiaUrl && currentAxiosUrl) {
        console.info(lastInertiaUrl)
        console.info(currentAxiosUrl)
        window.location.href = lastInertiaUrl;
    } else {
        window.history.back();
    }
}