<script setup>
import { onMounted } from 'vue';
import { Terminal } from 'xterm';
import { FitAddon } from 'xterm-addon-fit';
import 'xterm/css/xterm.css';
import {usePage} from "@inertiajs/inertia-vue3";

let page = usePage().props.value;
let websocketUrl = page.websocketUrl;

onMounted(() => {
  const terminal = new Terminal();
  const fitAddon = new FitAddon();
  terminal.loadAddon(fitAddon);

  const terminalContainer = document.getElementById('terminal-container');
  terminal.open(terminalContainer);
  fitAddon.fit();

  const socket = new WebSocket(websocketUrl);

  // Queue data until WebSocket is ready
  let isSocketReady = false;
  const messageQueue = [];

  socket.onopen = () => {
    console.info('WebSocket connection established.');
    isSocketReady = true;
    while (messageQueue.length > 0) {
      socket.send(messageQueue.shift());
    }
  };

  terminal.onData((data) => {
    if (isSocketReady) {
      socket.send(data);
    } else {
      messageQueue.push(data);
    }
  });

  socket.onmessage = (event) => terminal.write(event.data);

  socket.onerror = (error) => {
    terminal.write('\r\n\x1b[31mError: Unable to connect to the server\x1b[0m\r\n');
    console.info('WebSocket Error:', error);
    console.info('WebSocket URL:', socket.url);
  };

  socket.onclose = () => {
    terminal.write('\r\n\x1b[31mConnection to the server has been closed\x1b[0m\r\n');
    console.info('WebSocket connection closed:', event);
  };
});
</script>

<template>
  <div class="flex flex-col items-center justify-center">
    <div class="w-full bg-white rounded-lg shadow-md p-4">
      <div id="terminal-container" class="w-full bg-black text-white rounded-lg"></div>
    </div>
  </div>
</template>

<style scoped>

</style>