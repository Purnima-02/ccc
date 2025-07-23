<template>
  <AppLayout
      title="Settings"
  >
    <div class="text-medium text-gray-500 dark:text-gray-400 dark:bg-gray-800 rounded-lg w-full">
      <Logs v-if="activeTab === 'activity-logs'"
            :logs="activityLogs"
            @page-change="handlePageChange"
            @click-view-more="handleClickViewMore"
            :tabs="tabs"
            :activeTab="activeTab"
            :isDisabled="isDisabled"
            @update:activeTab="setActiveTab"
            @search="search"
      />
    </div>

    <JetDialogModal :show="isShowingViewMoreDialog" @close="closeForm">
      <template #title>
        <span class="text-center font-bold text-lg text-secondary-700">Additional Details</span>
      </template>

      <template #content>
        <div class="p-4 bg-gray-100 rounded-lg shadow-md">
          <div class="mb-4">
            <h5 class="text-secondary-600 font-semibold mb-2">Metadata</h5>
            <ul v-if="selectedRow.metadata && Object.keys(selectedRow.metadata).length > 0"
                class="list-disc pl-5 space-y-1">
              <li v-for="(value, key) in selectedRow.metadata" :key="key">
                <strong class="capitalize text-gray-800">{{ key }}:</strong> <span
                  class="text-gray-600">{{ value }}</span>
              </li>
            </ul>
            <RoleWidget v-else title="No metadata available" :color="'secondary'" class="text-secondary-500 text-sm"/>
          </div>

          <div class="border-t border-gray-300 pt-4">
            <h5 class="text-secondary-600 font-semibold mb-2">User Details</h5>
            <p><strong class="text-gray-800 capitalize">Role:</strong> <span class="text-gray-600">{{ selectedRow.user.role }}</span>
            </p>
            <p><strong class="text-gray-800">ID:</strong> <span class="text-gray-600">{{ selectedRow.user.id }}</span>
            </p>
            <p><strong class="text-gray-800 capitalize">Name:</strong> <span class="text-gray-600">{{ selectedRow.user.name }}</span>
            </p>
            <p><strong class="text-gray-800">Username:</strong> <span class="text-blue-600">{{ selectedRow.user.username }}</span>
            </p>
            <p><strong class="text-gray-800">Email:</strong> <span class="text-gray-600">{{ selectedRow.user.email ?? "Not Available" }}</span>
            </p>
            <p><strong class="text-gray-800">Phone:</strong> <span class="text-gray-600">{{ selectedRow.user.pgone ?? "Not Available" }}</span>
            </p>
          </div>

          <div class="border-t border-gray-300 pt-4">
            <h5 class="text-secondary-600 font-semibold mb-2">Other Details</h5>
            <p><strong class="text-gray-800">User Agent:</strong> <span class="text-gray-600">{{ selectedRow.userAgent }}</span>
            </p>
            <p><strong class="text-gray-800">Description:</strong> <span class="text-gray-600">{{ selectedRow.description }}</span>
            </p>
            <p><strong class="text-gray-800">URL:</strong> <span
                class="text-blue-600 underline">{{ selectedRow.url }}</span></p>
            <p><strong class="text-gray-800">Model Class:</strong> <span class="text-gray-600">{{ selectedRow.modelClass ?? "Not Available" }}</span>
            </p>
            <p><strong class="text-gray-800">Model ID:</strong> <span class="text-gray-600">{{ selectedRow.modelId ?? "Not Available" }}</span>
            </p>
          </div>
        </div>
      </template>
    </JetDialogModal>
  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {onMounted, onUnmounted, ref, watch} from "vue";
import Logs from "@/Pages/Settings/Partials/Logs.vue";
import JetDialogModal from "@/Components/DialogModal.vue";
import RoleWidget from "@/Components/Widgets/RoleWidget.vue";

let urlSearchParams = new URLSearchParams(window.location.search);
const activeTab = ref(urlSearchParams.get('tab') || 'activity-logs');
let activityLogs = ref({});
let selectedRow = ref(null);
let isShowingViewMoreDialog = ref(false);

const tabs = [
  {value: 'activity-logs', label: 'Activity Logs', icon: 'UserCircleIcon', isCompleted: false},
  {value: 'new', label: 'New tab', icon: 'UserCircleIcon', isCompleted: false},
];

const fetchActivityLogs = async (query = null, page = 1) => {
  try {
    window.dispatchEvent(new Event("start"));
    const queryParams = new URLSearchParams(query || window.location.search);
    queryParams.set('page', page);

    const response = await axios.get(route("admin.settings.fetch"), {
      params: queryParams,
    });
    activityLogs.value = response.data.data;
  } catch (error) {
    console.error("Error fetching data:", error);
  } finally {
    window.dispatchEvent(new Event("finish"));
  }
};

const isDisabled = (tab) => {
  return false;
};

const setActiveTab = (tab) => {
  activeTab.value = tab;
  window.history.pushState({}, '', `?tab=${tab}`);

  if (activeTab.value === 'activity-logs') {
    fetchActivityLogs();
  }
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

  if (activeTab.value === 'activity-logs') {
    fetchActivityLogs();
  }
});

function handlePageChange(page) {
  const queryParams = new URLSearchParams(window.location.search);

  queryParams.set('page', page);

  const newUrl = `${window.location.pathname}?${queryParams.toString()}`;
  window.history.replaceState(null, "", newUrl);

  if (activeTab.value === 'activity-logs') {
    fetchActivityLogs(queryParams, page);
  }
}

function handleClickViewMore(item) {
  selectedRow.value = item;

  isShowingViewMoreDialog.value = true;
}

function closeForm() {
  isShowingViewMoreDialog.value = false
}

function search(event) {
  const queryParams = new URLSearchParams(window.location.search);

  queryParams.set('search', event);

  const newUrl = `${window.location.pathname}?${queryParams.toString()}`;
  window.history.replaceState(null, "", newUrl);
  fetchActivityLogs(queryParams);
}
</script>
