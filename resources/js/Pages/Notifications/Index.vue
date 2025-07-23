<template>
  <AppLayout title="Notifications">
    <div v-if="!isSaving" class="flex flex-col lg:flex-row bg-gray-100 h-screen">
      <div
          class="w-full lg:w-1/3 bg-white shadow-md border-r overflow-y-auto h-full"
      >
        <ul class="divide-y divide-gray-200">
          <li
              v-for="notification in notifications.data"
              :key="notification.data.id"
              @click="selectNotification(notification.data.id)"
              class="p-4 hover:bg-gray-50 transition-colors cursor-pointer"
              :class="{ 'bg-gray-100': selectedNotificationId === notification.data.id }"
          >
            <div class="flex items-center">
              <div
                  class="bg-blue-500 text-white rounded-full h-10 w-10 flex items-center justify-center"
              >
                <span class="text-lg font-bold">
                  <img :src="notification.data.icon" class="h-full w-full object-cover"/>
                </span>
              </div>
              <div class="ml-4 flex-1">
                <p class="text-base font-medium text-gray-900 truncate">
                  {{ notification.data.title }}
                </p>
                <p class="text-sm text-gray-500 truncate">{{ notification.data.message }}</p>
              </div>
              <span class="ml-auto text-xs text-gray-400 self-start">
                {{ notification.data.addedAt }}
              </span>
            </div>
          </li>
        </ul>

        <div class="p-4 border-t flex justify-between items-center">
          <button
              :disabled="!notifications.prev_page_url"
              @click="fetchNotifications(notifications.prev_page_url)"
              class="px-4 py-2 text-sm text-gray-600 bg-gray-200 rounded disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Previous
          </button>
          <button
              :disabled="!notifications.next_page_url"
              @click="fetchNotifications(notifications.next_page_url)"
              class="px-4 py-2 text-sm text-gray-600 bg-gray-200 rounded ml-2 disabled:opacity-50 disabled:cursor-not-allowed"
          >
            Next
          </button>
        </div>
      </div>

      <div class="flex-1 p-6 bg-white h-full overflow-y-auto">
        <div v-if="selectedNotification" class="space-y-4">
          <h2 class="text-2xl font-bold text-gray-800">{{ selectedNotification.title }}</h2>
          <div class="flex items-center space-x-4">
            <img
                :src="selectedNotification.user.avatar"
                alt="User Avatar"
                class="h-16 w-16 object-cover rounded-full"
            />
            <div>
              <p class="text-lg font-medium text-gray-900">{{ selectedNotification.user.name }}</p>
              <p class="text-sm text-gray-500">User Type: {{ selectedNotification.userType }}</p>
            </div>
          </div>
          <p class="text-gray-600">{{ selectedNotification.message }}</p>
          <p class="text-sm text-gray-400">Received: {{ selectedNotification.addedAt }}</p>
          <p class="text-sm text-gray-400">Read At: {{ selectedNotification.readAt }}</p>

          <div v-if="selectedNotification.additionalInfo" class="pt-4">
            <span
                @click="visitProviedRouet(selectedNotification.additionalInfo.route)"
                class="text-blue-600 hover:underline text-sm"
            >{{ selectedNotification.additionalInfo.routeName }}</span
            >
          </div>
        </div>
        <div v-else class="flex items-center justify-center h-full text-gray-500">
          <p>Select a notification to view details</p>
        </div>
      </div>
    </div>

    <Saving v-else message="Fetching..."/>
  </AppLayout>
</template>


<script setup>
import {ref} from 'vue';
import AppLayout from "@/Layouts/AppLayout.vue";
import {Inertia} from "@inertiajs/inertia";
import Saving from "@/Components/Widgets/Saving.vue";

let props = defineProps({
  notifications: {
    type: Object,
    required: true,
  },
});

const selectedNotificationId = ref(null);
const selectedNotification = ref(null);
const isSaving = ref(false);

function selectNotification(id) {
  selectedNotificationId.value = id;
  selectedNotification.value = props.notifications.data.find(
      (notification) => notification.data.id === id
  ).data;
  readNotification(id)
}

function readNotification(id) {
  isSaving.value = true;
  axios.post(route('admin.notifications.read'), {
    id: id,
    type: 'single'
  })
      .then(function (response) {
        console.log(response);
        isSaving.value = false;
      })
      .catch(function (error) {
        console.log(error);
        isSaving.value = false;
      });
}

function fetchNotifications(url) {
  Inertia.visit(url)
}
</script>
