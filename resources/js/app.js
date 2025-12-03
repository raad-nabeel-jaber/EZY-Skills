import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY || "YOUR_PUSHER_KEY",
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER || "mt1",
    forceTLS: true,
    authEndpoint: "/broadcasting/auth",
    auth: {
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').content
        }
    }
});

// Get user ID from meta tag or window object
const userId = document.querySelector('meta[name="user-id"]')?.content || window.userId || null;

if (userId) {
    window.Echo.private(`user.${userId}`)
        .listen('.new.message', (data) => {
            console.log("User Channel:", data);
        })
        .listen('.course.enrolled', (data) => {
            console.log("Course Enrolled:", data);
        });
}

