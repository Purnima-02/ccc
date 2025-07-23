<template>
  <BaseTable
      :title="`Workshops`"
      :has-button="true"
      :button-text="`Create`"
      :button-route="`workshops/create`"
      @search="emit('search', $event)"
      :items="workshops"
      :data-length="6"
      :is-enabled-header="true"
      @update:activeTab="emit('update:activeTab', $event)"
      :tabs="tabs"
      :activeTab="activeTab"
      :isDisabled="isDisabled"
  >
    <BaseTableThead>
      <BaseTableTr>
        <BaseTableTh>Name</BaseTableTh>
        <BaseTableTh>Branch</BaseTableTh>
        <BaseTableTh>Semester</BaseTableTh>

        <BaseTableTh>Start date</BaseTableTh>

        <BaseTableTh>End date</BaseTableTh>

        <BaseTableTh v-if="isAdminLogin">Added By</BaseTableTh>

        <BaseTableTh>Actions</BaseTableTh>
      </BaseTableTr>
    </BaseTableThead>

    <BaseTableTbody>
      <WorkshopTableRow
          v-for="workshop in workshops.data"
          :key="workshop.id"
          :workshop="workshop"
          :is-admin-login="isAdminLogin"
          @click-delete="emit('click-delete', $event)"
          @update-status="emit('update-status', $event)"
      />
    </BaseTableTbody>
  </BaseTable>
  <Pagination :items="workshops"/>
</template>

<script setup>

import BaseTable from "@/Components/BaseTable/BaseTable.vue";
import BaseTableThead from "@/Components/BaseTable/BaseTableThead.vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";
import BaseTableTbody from "@/Components/BaseTable/BaseTableTbody.vue";
import WorkshopTableRow from "@/Components/Workshops/WorkshopTableRow.vue";
import Pagination from "@/Components/Pagination.vue";
import {defineEmits} from "vue";
import {usePage} from "@inertiajs/inertia-vue3";
import ProjectTableRow from "@/Components/Projects/ProjectTableRow.vue";

const emit = defineEmits(["click-delete", "update-status", 'search', 'update:activeTab']);

let props = defineProps({
  workshops: {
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

let page = usePage().props.value;
const isAdminLogin = page.isAdminLogin;

</script>

<style scoped>

</style>
