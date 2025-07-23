<template>
  <AppLayout
      title="Terminal"
  >
    <div class="">
      <h1 class="text-2xl font-bold text-center py-6">Interactive Terminal</h1>
      <Terminal />
    </div>
  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import Terminal from "@/Components/Terminals/Terminal.vue";
</script>
<style>

</style>
