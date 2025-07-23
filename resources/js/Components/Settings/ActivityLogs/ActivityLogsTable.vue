<template>
  <BaseTable
      :title="`Activity Logs`"
      :has-button="false"
      @search="emit('search', $event)"
      :items="logs"
      :data-length="7"
      :is-enabled-header="true"
      @update:activeTab="emit('update:activeTab', $event)"
      :tabs="tabs"
      :activeTab="activeTab"
      :isDisabled="isDisabled"
  >
    <BaseTableThead>
      <BaseTableTr>
        <BaseTableTh>S.No</BaseTableTh>

        <BaseTableTh>Route</BaseTableTh>

        <BaseTableTh>IP Address</BaseTableTh>

        <BaseTableTh>Accessed By</BaseTableTh>

        <BaseTableTh>Date/Time</BaseTableTh>

        <BaseTableTh>Actions</BaseTableTh>
      </BaseTableTr>
    </BaseTableThead>

    <BaseTableTbody>
      <ActivityLogTableRow
          v-for="(log, index) in logs.data"
          :key="log.id"
          :index="(logs.current_page - 1) * logs.per_page + index + 1"
          :log="log"
          @click-view-more="emit('click-view-more', $event)"
      />
    </BaseTableTbody>
  </BaseTable>
  <Pagination :items="logs" :is-inertia="false" @page-change="emit('page-change', $event)"/>
</template>

<script setup>

import BaseTable from "@/Components/BaseTable/BaseTable.vue";
import BaseTableThead from "@/Components/BaseTable/BaseTableThead.vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";
import BaseTableTbody from "@/Components/BaseTable/BaseTableTbody.vue";
import Pagination from "@/Components/Pagination.vue";
import {defineEmits} from "vue";
import ActivityLogTableRow from "@/Components/Settings/ActivityLogs/ActivityLogTableRow.vue";

const emit = defineEmits(["click-view-more", 'search', 'page-change', 'update:activeTab']);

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

<style scoped>

</style>
