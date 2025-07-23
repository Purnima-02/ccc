<template>
  <AppLayout
      title="Marketing"
  >
    <MarketingTable
        :marketing="marketing"
        @update-status="updateStatus"
        @click-delete="handleClickDelete"
        @dropDown-filters="handleDropdownFilters"
        @clear="clearAll"
        @search="search"
    />

    <ConfirmationModal
        :show="isShowingDeleteConfirmationDialog"
        @close="isShowingDeleteConfirmationDialog = false"
    >
      <template #title>Delete Marketing</template>
      <template #content>
        Are you sure you want to delete this Marketing? Once a Marketing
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
            @click="deleteMarketing"
        >
          Delete Marketing
        </JetDangerButton>
      </template>
    </ConfirmationModal>

  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import MarketingTable from "@/Components/Marketing/MarketingTable.vue";
import {Inertia} from "@inertiajs/inertia";
import {ref, watch} from "vue";
import ConfirmationModal from "@/Components/ConfirmationModal.vue";
import JetSecondaryButton from "@/Components/SecondaryButton.vue";
import JetDangerButton from "@/Components/DangerButton.vue";

let props = defineProps({
  marketing: {
    type: Object,
    required: true,
  },
});
function updateStatus(status) {
  Inertia.put(route("marketing.status", status.id), status);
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

function deleteMarketing() {
  deleteButtonStatus.value = true;
  Inertia.delete(route("admin.marketing.destroy", selectedRow.value.data.id), {
    onSuccess: () => {
      isShowingDeleteConfirmationDialog.value = false;
      deleteButtonStatus.value = false;
    },
  });
}

function search(event) {
  Inertia.get(route("admin.marketing.index"), {
    search: event
  });
}

function updateInertiaRequest(params) {
    Inertia.get(route("admin.marketing.index"), params);
}

let params = new URLSearchParams(window.location.search);
const typeTerm = ref(params.get("type") || "all");

function handleDropdownFilters(event) {
  typeTerm.value = event;
}

function clearAll() {
  history.pushState({}, "", window.location.pathname);

  Inertia.get(route("admin.leads.index"), {});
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
