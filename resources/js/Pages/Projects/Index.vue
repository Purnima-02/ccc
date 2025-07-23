<template>
  <AppLayout
      title="Projects"
  >
    <ProjectsTable
        :projects="projects"
        :types="types"
        @update-status="updateStatus"
        @click-delete="handleClickDelete"
        @dropDown-filters="handleDropdownFilters"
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
      <template #title>Delete Project</template>
      <template #content>
        Are you sure you want to delete this Project? Once a Project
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
            @click="deleteProject"
        >
          Delete Project
        </JetDangerButton>
      </template>
    </ConfirmationModal>

  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import ProjectsTable from "@/Components/Projects/ProjectsTable.vue";
import {Inertia} from "@inertiajs/inertia";
import {onMounted, onUnmounted, ref, watch} from "vue";
import ConfirmationModal from "@/Components/ConfirmationModal.vue";
import JetSecondaryButton from "@/Components/SecondaryButton.vue";
import JetDangerButton from "@/Components/DangerButton.vue";

let props = defineProps({
  project: {
    type: Object,
    required: true,
  },
  projects: {
    type: Object,
    required: true,
  },
  types: {
    type: Object,
    required: true,
  },
});

function updateStatus(status) {
  Inertia.put(route("admin.projects.status", status.id), status);
}

let selectedRow = ref({});
let deleteButtonStatus = ref(false);

const isShowingDeleteConfirmationDialog = ref(false);

let params = new URLSearchParams(window.location.search);
const typeTerm = ref(params.get("type") || "all");
const activeTab = ref(params.get('period') || 'upcoming');

const tabs = [
  {value: 'upcoming', label: 'Upcoming', icon: 'FastForwardIcon', isCompleted: false},
  {value: 'completed', label: 'Completed', icon: 'CheckIcon', isCompleted: false},
];

function getProjects() {
  Inertia.get(route("admin.projects.index"), {
    period: activeTab.value
  });
}

const isDisabled = (tab) => {
  return false;
};

const setActiveTab = (tab) => {
  activeTab.value = tab;
  window.history.pushState({}, '', `?period=${tab}`);

  getProjects();
};

watch(() => activeTab.value, (newTab) => {
  if (newTab) {
    watchUrl()
  }
}, {immediate: true, deep: true});

function watchUrl() {
  const params = new URLSearchParams(window.location.search);
  const newTab = params.get('period');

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

const closeModal = () => {
  isShowingDeleteConfirmationDialog.value = false;
};

function handleClickDelete(item) {
  selectedRow.value = item;

  isShowingDeleteConfirmationDialog.value = true;
}

function deleteProject() {
  deleteButtonStatus.value = true;
  Inertia.delete(route("admin.projects.destroy", selectedRow.value.data.id), {
    onSuccess: () => {
      isShowingDeleteConfirmationDialog.value = false;
      deleteButtonStatus.value = false;
    },
  });
}

function search(event) {
  Inertia.get(route("admin.projects.index"), {
    search: event
  });
}

function updateInertiaRequest(params) {
  Inertia.get(route("admin.projects.index"), params);
}

function handleDropdownFilters(event) {
  typeTerm.value = event;
}

watch(typeTerm, (type) => {
  params.set("type", type);

  if (typeTerm.value) {
    params.set("type", typeTerm.value);
  }

  updateInertiaRequest(Object.fromEntries(params));
});

</script>
<style>

</style>
