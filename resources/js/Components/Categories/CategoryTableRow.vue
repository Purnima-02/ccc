<template>
  <BaseTableTr>
    <BaseTableTd>
      {{ index }}
    </BaseTableTd>

    <BaseTableTd class="uppercase">
      {{ category.data.title }}
    </BaseTableTd>

    <BaseTableTd class="capitalize">
      <RoleWidget :title="category.data.isParent ? 'No' : 'Yes' " :color="category.data.isParent ? 'green' : 'indigo' "/>
    </BaseTableTd>

    <BaseTableTd>
      <RoleWidget v-if="category.data.isParent" :title="category.data.parent.title" :color="'green'"/>
      <RoleWidget v-if="!category.data.isParent" title="Not Assigned" :color="'dark'"/>
    </BaseTableTd>

    <BaseTableTd v-if="isAdminLogin">
      {{ category.data.lastAccessedBy }}
    </BaseTableTd>

    <BaseTableTd v-if="isAdminLogin">
      {{ category.data.addedBy.name }}
    </BaseTableTd>

    <BaseTableTd class="relative">
      <ActionDropDown :actions="actions"/>
    </BaseTableTd>

  </BaseTableTr>
</template>

<script setup>
import {computed, defineEmits, ref} from "vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr";
import BaseTableTd from "@/Components/BaseTable/BaseTableTd";
import {Inertia} from "@inertiajs/inertia";
import {PencilIcon, TrashIcon, CheckCircleIcon, XCircleIcon  } from "@heroicons/vue/solid";
import ActionDropDown from "@/Components/ActionDropDown.vue";
import RoleWidget from "@/Components/Widgets/RoleWidget.vue";
import {usePage} from "@inertiajs/inertia-vue3";

let page = usePage().props.value;
let role = page.role;
let urlSearchParams = new URLSearchParams(window.location.search);
const activeTab = ref(urlSearchParams.get('tab') || 'pending-approval');

const isCompany = computed(() => role.name === 'company')
const isApprovedTab = computed(() => activeTab.value === 'approved')

let props = defineProps({
  category: {
    type: Object,
    required: true,
  },
  index: {
    type: Number,
    required: true,
  },
  isAdminLogin: {
    type: Boolean,
    default: false,
  }
});

const emit = defineEmits(["select-row", "click-delete", "update-status"]);

const actions = [
  {
    active: !isCompany.value,
    name: isApprovedTab.value ? 'Reject' : 'Approve',
    callback: () => {
      return emit("update-status", {
        category: props.category.data,
        isApproved: !isApprovedTab.value,
        tab: isApprovedTab.value ? 'approved' : 'pending-approval',
      });
    },
    icon: isApprovedTab.value ? XCircleIcon : CheckCircleIcon,
    color: isApprovedTab.value ? 'red' : 'green',
  },
  {
    active: true,
    name: "Edit",
    callback: () => {
      Inertia.visit(route("admin.categories.show", {id: props.category.data.id}));
    },
    icon: PencilIcon,
  },
  {
    active: true,
    name: "Delete",
    callback: () => {
      clickDeleteAction();
    },
    icon: TrashIcon,
  },
];
function clickDeleteAction() {
  return emit("click-delete", props.category);
}
</script>

<style scoped></style>
