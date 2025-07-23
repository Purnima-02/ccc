<script setup>
import ActivityLogsTable from "@/Components/Settings/ActivityLogs/ActivityLogsTable.vue";
import {defineEmits} from "vue";

const emit = defineEmits(["click-view-more", 'page-change', 'update:activeTab', 'search']);

let props = defineProps({
  logs: {
    type: Object,
    required: true,
  },
  tabs: {
    type: Array,
    required: false,
  },
  activeTab: {
    type: String,
    required: false,
  },
  isDisabled: {
    type: Function,
    required: false,
  },
});
</script>

<template>
  <ActivityLogsTable
      :logs="logs"
      @page-change="emit('page-change', $event)"
      @click-view-more="emit('click-view-more', $event)"
      @update:activeTab="emit('update:activeTab', $event)"
      @search="emit('search', $event)"
      :tabs="tabs"
      :activeTab="activeTab"
      :isDisabled="isDisabled"
  />
</template>

<style scoped>

</style>