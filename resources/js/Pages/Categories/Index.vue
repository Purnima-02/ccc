<template>
  <AppLayout
      title="Categories"
  >
    <CategoriesTable
        :categories="categories"
        @update-status="updateStatus"
        @click-delete="handleClickDelete"
        @search="search"
        :tabs="tabs"
        :activeTab="activeTab"
        :isDisabled="isDisabled"
        @update:activeTab="setActiveTab"
    />

    <ConfirmationModal
        :show="isShowingDeleteConfirmationDialog"
        @close="isShowingDeleteConfirmationDialog = false"
    >
      <template #title>Delete Branch</template>
      <template #content>
        Are you sure you want to delete this Branch? Once a Branch
        is deleted, all of its resources and data will be
        permanently deleted.
      </template>
      <template #footer>
        <JetSecondaryButton
            @click="isShowingDeleteConfirmationDialog = false"
        >
          Cancel
        </JetSecondaryButton>

        <JetDangerButton
            :class="{ 'opacity-25': deleteButtonStatus }"
            :disabled="deleteButtonStatus"
            class="ml-3"
            @click="deleteBranch"
        >
          Delete Branch
        </JetDangerButton>
      </template>
    </ConfirmationModal>

  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import CategoriesTable from "@/Components/Categories/CategoriesTable.vue";
import {Inertia} from "@inertiajs/inertia";
import {onMounted, onUnmounted, ref, watch} from "vue";
import ConfirmationModal from "@/Components/ConfirmationModal.vue";
import JetSecondaryButton from "@/Components/SecondaryButton.vue";
import JetDangerButton from "@/Components/DangerButton.vue";

let props = defineProps({
  category: {
    type: Object,
    required: true,
  },
  categories: {
    type: Object,
    required: true,
  },
});

let urlSearchParams = new URLSearchParams(window.location.search);
const activeTab = ref(urlSearchParams.get('tab') || 'pending-approval');

const tabs = [
  {value: 'pending-approval', label: 'Pending', icon: 'FastForwardIcon', isCompleted: false},
  {value: 'approved', label: 'Approved', icon: 'CheckCircleIcon', isCompleted: false},
];

function getCategories() {
  Inertia.get(route("admin.categories.index"), {
    tab: activeTab.value
  });
}

const isDisabled = (tab) => {
  return false;
};

const setActiveTab = (tab) => {
  activeTab.value = tab;
  window.history.pushState({}, '', `?tab=${tab}`);

  getCategories();
};

watch(() => activeTab.value, (newTab) => {
  if (newTab) {
    watchUrl()
  }
}, {immediate: true, deep: true});

function watchUrl() {
  const params = new URLSearchParams(window.location.search);
  const newTab = params.get('tab');

  if (newTab && newTab !== activeTab.value) {
    activeTab.value = newTab;
  }
}

function setupUrlWatcher() {
  window.addEventListener('popstate', watchUrl);
  const interval = setInterval(() => {
    watchUrl();
  }, 1000);

  onUnmounted(() => {
    clearInterval(interval);
    window.removeEventListener('popstate', watchUrl);
  });
}

onMounted(() => {
  watchUrl();
  setupUrlWatcher();
});

function updateStatus(data) {
  console.info(data)
  Inertia.post(route("admin.categories.status", data.category.id), data);
}

let selectedRow = ref({});
let deleteButtonStatus = ref(false);

const isShowingDeleteConfirmationDialog = ref(false);
const closeModal = () => {
  isShowingDeleteConfirmationDialog.value = false;
};

function handleClickDelete(item) {
  selectedRow.value = item;

  isShowingDeleteConfirmationDialog.value = true;
}

function deleteBranch() {
  deleteButtonStatus.value = true;
  Inertia.delete(route("admin.categories.destroy", selectedRow.value.data.id), {
    onSuccess: () => {
      isShowingDeleteConfirmationDialog.value = false;
      deleteButtonStatus.value = false;
    },
  });
}

function search(event) {
  Inertia.get(route("admin.categories.index"), {
    search: event
  });
}

function updateInertiaRequest(params) {
    Inertia.get(route("admin.categories.index"), params);
}

</script>
<style>

</style>
