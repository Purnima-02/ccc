<template>
  <AppLayout
      title="Marketing"
  >
    <MarketingForm
        :model-value="marketing"
        :isEditing="isEditing"
    />

  </AppLayout>
</template>

<script setup>

import AppLayout from "@/Layouts/AppLayout.vue";
import MarketingForm from "@/Components/Marketing/MarketingForm.vue";
import {computed, ref} from "vue";

let props = defineProps({
  marketing: {
    type: Object,
    required: true,
  },
});

let isLoading = ref(true)

const isEditing = computed(() => {
  return route().current("admin.marketing.show");
});

const pageTitle = computed(() => {
  return isEditing.value ? 'Update Marketing' : "Add Marketing";
});

const title = computed(() => {
  if (isEditing.value) return "Edit Marketing";
  if (!isEditing.value) return "Add Marketing";
});

const pages = [
  {name: "Marketing", route: "admin.marketing.index", current: false},
  {name: title.value, route: "admin.marketing.create", current: true},
];

</script>

<style scoped>

</style>
