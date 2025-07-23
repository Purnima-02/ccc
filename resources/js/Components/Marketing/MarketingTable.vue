<template>
  <BaseTable
      :title="`Marketing`"
      :has-button="true"
      :button-text="`Create`"
      :button-route="`marketing/create`"
      :is-drop-down-filter="false"
      @clear="emit('clear')"
      @search="emit('search', $event)"
      :items="marketing"
      :data-length="12"
  >
    <BaseTableThead>
      <BaseTableTr>
        <BaseTableTh>S.No</BaseTableTh>
        <BaseTableTh>Name</BaseTableTh>
        <BaseTableTh>Username</BaseTableTh>
        <BaseTableTh>Phone</BaseTableTh>
        <BaseTableTh>Email</BaseTableTh>
        <BaseTableTh>Address</BaseTableTh>
        <BaseTableTh>Action</BaseTableTh>
      </BaseTableTr>
    </BaseTableThead>

    <BaseTableTbody>
      <MarketingTableRow
          v-for="marketing in marketing.data"
          :key="marketing.id"
          :marketing="marketing"
          @click-delete="emit('click-delete', $event)"
          @update-status="emit('update-status', $event)"
      />
    </BaseTableTbody>
  </BaseTable>
  <Pagination :items="marketing"/>
</template>

<script setup>

import BaseTable from "@/Components/BaseTable/BaseTable.vue";
import BaseTableThead from "@/Components/BaseTable/BaseTableThead.vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";
import BaseTableTbody from "@/Components/BaseTable/BaseTableTbody.vue";
import MarketingTableRow from "@/Components/Marketing/MarketingTableRow.vue";
import Pagination from "@/Components/Pagination.vue";
import {defineEmits} from "vue";

const emit = defineEmits(["click-delete", "update-status", 'search',
  "dropDownFilters",
  "clear",]);

let props = defineProps({
  marketing: {
    type: Object,
    required: true,
  },
});

</script>

<style scoped>

</style>
