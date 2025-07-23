<template>
  <AppLayout
      title="Categories"
  >
    <CategoryForm
        :model-value="category"
        :isEditing="isEditing"
        :parent-categories="parentCategories"
    />

  </AppLayout>
</template>

<script setup>

import AppLayout from "@/Layouts/AppLayout.vue";
import CategoryForm from "@/Components/Categories/CategoryForm.vue";
import {computed, ref} from "vue";

let props = defineProps({
  category: {
    type: Object,
    required: true,
  },
  parentCategories: {
    type: Object,
    required: true,
  },
});

let isLoading = ref(true)

const isEditing = computed(() => {
  return route().current("admin.categories.show");
});

const title = computed(() => {
  if (isEditing.value) return "Edit Category";
  if (!isEditing.value) return "Add Category";
});

const pages = [
  {name: "Categories", route: "admin.categories.index", current: false},
  {name: title.value, route: "admin.categories.create", current: true},
];

</script>

<style scoped>

</style>
