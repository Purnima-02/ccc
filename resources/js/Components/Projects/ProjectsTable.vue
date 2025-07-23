<template>
  <BaseTable
      :title="`Projects`"
      :has-button="true"
      :button-text="`Create`"
      :button-route="`projects/create`"
      @search="emit('search', $event)"
      :is-drop-down-filter="true"
      :drop-down-filters="types"
      @clear="emit('clear')"
      @dropDown-filters="emit('dropDownFilters', $event)"
      :items="projects"
      :data-length="7"
      :is-enabled-header="true"
      @update:activeTab="emit('update:activeTab', $event)"
      :tabs="tabs"
      :activeTab="activeTab"
      :isDisabled="isDisabled"
  >
    <BaseTableThead>
      <BaseTableTr>
        <BaseTableTh>Name</BaseTableTh>
        <BaseTableTh>Type</BaseTableTh>
        <BaseTableTh>Branch</BaseTableTh>
        <BaseTableTh>Semester</BaseTableTh>
        <BaseTableTh>Start date</BaseTableTh>
        <BaseTableTh>End date</BaseTableTh>
        <BaseTableTh v-if="isAdminLogin">Added By</BaseTableTh>
        <BaseTableTh>Actions</BaseTableTh>
      </BaseTableTr>
    </BaseTableThead>

    <BaseTableTbody>
      <ProjectTableRow
          v-for="project in projects.data"
          :key="project.id"
          :project="project"
          :is-admin-login="isAdminLogin"
          @click-delete="emit('click-delete', $event)"
          @update-status="emit('update-status', $event)"
      />
    </BaseTableTbody>
  </BaseTable>
  <Pagination :items="projects"/>
</template>

<script setup>

import BaseTable from "@/Components/BaseTable/BaseTable.vue";
import BaseTableThead from "@/Components/BaseTable/BaseTableThead.vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";
import BaseTableTbody from "@/Components/BaseTable/BaseTableTbody.vue";
import ProjectTableRow from "@/Components/Projects/ProjectTableRow.vue";
import Pagination from "@/Components/Pagination.vue";
import {defineEmits} from "vue";
import LeadTableRow from "@/Components/Leads/LeadTableRow.vue";
import {usePage} from "@inertiajs/inertia-vue3";

const emit = defineEmits(["click-delete", "update-status", 'search', 'dropDownFilters', 'update:activeTab']);

let props = defineProps({
  projects: {
    type: Object,
    required: true,
  },
  types: {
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
