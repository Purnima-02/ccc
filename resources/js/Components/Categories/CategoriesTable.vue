<template>
  <BaseTable
      :title="`Categories`"
      :has-button="true"
      :button-text="`Create`"
      :button-route="`categories/create`"
      @search="emit('search', $event)"
      :items="categories"
      :data-length="6"
      :is-enabled-header="true"
      @update:activeTab="emit('update:activeTab', $event)"
      :tabs="tabs"
      :activeTab="activeTab"
      :isDisabled="isDisabled"
  >
    <BaseTableThead>
      <BaseTableTr>
        <BaseTableTh>S.No</BaseTableTh>

        <BaseTableTh>Title</BaseTableTh>

        <BaseTableTh>Is Parent</BaseTableTh>

        <BaseTableTh>Parent</BaseTableTh>

        <BaseTableTh v-if="isAdminLogin">Last Accessed By</BaseTableTh>

        <BaseTableTh v-if="isAdminLogin">Added By</BaseTableTh>

        <BaseTableTh>Action</BaseTableTh>
      </BaseTableTr>
    </BaseTableThead>

    <BaseTableTbody>
      <CategoryTableRow
          v-for="(category, index) in categories.data"
          :key="category.id"
          :is-admin-login="isAdminLogin"
          :index="(categories.current_page - 1) * categories.per_page + index + 1"
          :category="category"
          @click-delete="emit('click-delete', $event)"
          @update-status="emit('update-status', $event)"
      />
    </BaseTableTbody>
  </BaseTable>
  <Pagination :items="categories"/>
</template>

<script setup>

import BaseTable from "@/Components/BaseTable/BaseTable.vue";
import BaseTableThead from "@/Components/BaseTable/BaseTableThead.vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";
import BaseTableTbody from "@/Components/BaseTable/BaseTableTbody.vue";
import CategoryTableRow from "@/Components/Categories/CategoryTableRow.vue";
import Pagination from "@/Components/Pagination.vue";
import {defineEmits} from "vue";
import CompanyTableRow from "@/Components/Companies/CompanyTableRow.vue";
import {usePage} from "@inertiajs/inertia-vue3";

const emit = defineEmits(["click-delete", "update-status", 'search', 'update:activeTab']);

let props = defineProps({
  categories: {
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
