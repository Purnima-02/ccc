<script setup>
import FilterItem from "@/Components/Global/FilterItem.vue";
import {computed} from "vue";
import {allowOnlyNumbers} from "@/Components/Services/Validation";
import Input from "@/Components/Input.vue";
import Button from "@/Components/Button.vue";

const props = defineProps({
  filter: {
    type: Object,
    required: true,
  },
  index: {
    type: String,
    required: true,
  },
  selectedFilters: {
    type: Object,
    required: true,
  },
});

const hasSpecialFilter = computed(() => props.filter?.isSpecialFilter === true);

const emit = defineEmits(['update-filter']);

function handleSalarySearch() {
  const payload = {
    frequency: props.filter.frequency,
    min: props.filter.min,
    max: props.filter.max,
    isSpecialFilter: props.filter?.isSpecialFilter,
  };
  emit("update-filter", payload);
}

if (props.selectedFilters[props.index] && props.selectedFilters[props.index].length) {
  const salaryFilter = props.selectedFilters[props.index][0];
  if (salaryFilter?.isSpecialFilter) {
    props.filter.frequency = salaryFilter.frequency ?? 'per-month';
    props.filter.min = salaryFilter.min ?? 0;
    props.filter.max = salaryFilter.max ?? 0;
  }
}

const handleToggleFilter = (payload) => {
  emit('update-filter', payload);
};
</script>

<template>
  <div class="py-1">
    <div v-if="!hasSpecialFilter">
      <FilterItem
          v-for="(item, key) in filter.value"
          :key="key"
          :item="item"
          :index="index"
          :isChecked="selectedFilters[index]?.some(filterItem => filterItem.value === item.value) || false"
          @toggle-filter="handleToggleFilter"
      />
    </div>

    <div v-else class="bg-white shadow-md rounded-md p-4 w-96">
      <div class="grid grid-cols-1 gap-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Paid Every</label>
          <select
              v-model="filter.frequency"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
          >
            <option value="per-month">Month</option>
            <option value="per-annum">Year</option>
          </select>
        </div>
      </div>

      <div class="grid grid-cols-2 gap-4 mt-4">
        <div>
          <label class="block text-sm font-medium text-gray-700">Min Salary</label>
          <input
              type="text"
              v-model="filter.min"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
              @keydown="allowOnlyNumbers"
          />
        </div>
        <div>
          <label class="block text-sm font-medium text-gray-700">Max Salary</label>
          <input
              type="text"
              v-model="filter.max"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm"
              @keydown="allowOnlyNumbers"
          />
        </div>
      </div>

      <div class="flex justify-end items-center mt-4">
        <Button
                type="button"
                btn-size="xm"
                btn-color="blue"
                class="flex"
                @click="handleSalarySearch"
        >
          <span>Update</span>
        </Button>
      </div>
    </div>
  </div>
</template>
