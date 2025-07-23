<template>
  <Head title="Session Expired" />

  <div class="min-h-screen flex items-center justify-center bg-gray-100">
    <div class="text-center">
      <div class="flex items-center justify-center space-x-2">
        <h1 class="text-6xl font-bold text-primary-600">401</h1>
        <EmojiSadIcon class="h-16 w-16 text-yellow-400" />
      </div>
      <p class="text-2xl mt-4 text-gray-700">Session Expired</p>
      <p class="text-lg mt-2 text-gray-500">Sorry, you are not authorized to access this page.</p>
      <p class="text-lg mt-4 text-gray-500 animate-pulse">
        Redirecting to login page in {{ countdown / 1000 }} seconds...
      </p>
    </div>
  </div>
</template>

<script setup>
import { EmojiSadIcon } from "@heroicons/vue/solid";
import { ref, onMounted, onUnmounted } from 'vue';
import {Head} from "@inertiajs/vue3";

let redirectTimeout = null;
let countdownInterval = null;

const countdownDuration = 5000;
const countdown = ref(countdownDuration);
const isActive = ref(false);

const startRedirectCountdown = () => {
  if (!redirectTimeout && !countdownInterval) {
    countdownInterval = setInterval(() => {
      if (countdown.value > 0) {
        countdown.value -= 1000;
      }
    }, 1000);

    redirectTimeout = setTimeout(() => {
      clearInterval(countdownInterval);
      window.location.href = '/login';
    }, countdownDuration);
  }
};

const resetCountdown = () => {
  clearTimeout(redirectTimeout);
  clearInterval(countdownInterval);
  redirectTimeout = null;
  countdownInterval = null;
  countdown.value = countdownDuration;
};

const handleUserActivity = () => {
  if (!isActive.value) {
    isActive.value = true;
    startRedirectCountdown();
  }
};

onMounted(() => {
  window.addEventListener('mousemove', handleUserActivity);
  window.addEventListener('keypress', handleUserActivity);
  window.addEventListener('touchstart', handleUserActivity);
});

onUnmounted(() => {
  window.removeEventListener('mousemove', handleUserActivity);
  window.removeEventListener('keypress', handleUserActivity);
  window.removeEventListener('touchstart', handleUserActivity);
  resetCountdown();
});
</script>

<style scoped>
</style>
