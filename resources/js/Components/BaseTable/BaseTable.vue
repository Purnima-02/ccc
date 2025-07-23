<template>
  <div v-if="isEnabledHeader" class="flex justify-between items-center py-1 mb-2">
    <Tabs
        v-if="tabs"
        :tabs="tabs"
        :activeTab="activeTab"
        :isDisabled="isDisabled"
        @update:activeTab="setActiveTab"
    />
    <h4 class="card-title hidden lg:block mr-2" v-else> {{ title }}</h4>
    <div class="hidden sm:block"></div>

    <div class="flex items-center overflow-x-auto whitespace-normal cursor-grab w-full sm:w-auto space-x-2">
      <Button
          v-if="hasSelectedIds"
          @click="bulkDelete"
          btn-size="xm"
          btn-color="red"
      >
        Delete Selected
      </Button>

      <SearchBar :has-search="hasSearch" @search="emit('search', $event)"/>

      <input
          v-if="startDate"
          v-model="startDateTerm"
          @input="handleStartDateChange"
          type="date"
          class="border-2 border-gray-300 bg-white h-10 px-3 sm:px-5 rounded-lg text-sm focus:outline-none w-full sm:w-auto mx-2 sm:mx-3"
      />

      <input
          v-if="endDate"
          v-model="endDateTerm"
          @input="handleEndDateChange"
          type="date"
          class="border-2 border-gray-300 bg-white h-10 px-3 sm:px-5 text-sm rounded-full focus:outline-none w-full sm:w-auto mx-2 sm:mx-3"
      />

      <Select
          v-if="isDropDownFilter"
          v-model="selectedDropDownFilter"
          @input="handleDropDownFilterChange"
          class="border-2 border-gray-300 bg-white h-10 px-3 sm:px-5 text-sm rounded-full focus:outline-none w-40 sm:w-auto mx-2 sm:mx-3">
        <option
            v-for="dropDownFilter in dropDownFilters"
            :key="dropDownFilter.value"
            :value="dropDownFilter.value"
        >
          {{ dropDownFilter.label }}
        </option>
      </Select>

      <svg
          v-if="clear"
          @click="handleClear"
          class="h-8 w-8 hover:text-red-500 text-gray-500 cursor-pointer mx-2 sm:mx-3"
          viewBox="0 0 24 24"
          fill="none"
          stroke="currentColor"
          stroke-width="2"
          stroke-linecap="round"
          stroke-linejoin="round"
      >
        <rect x="3" y="3" width="18" height="18" rx="2" ry="2"/>
        <line x1="9" y1="9" x2="15" y2="15"/>
        <line x1="15" y1="9" x2="9" y2="15"/>
      </svg>

      <div v-if="hasButton">
        <Button v-if="buttonRoute && isButton && showButton"
                @click="redirect(buttonRoute)">
          {{ buttonText }}
        </Button>
        <Button v-else-if="!buttonRoute && isButton && showButton"
                @click="$emit('button-clicked')"
                class="btn btn-sm bg-secondary-700 !text-sm text-white">
          {{ buttonText }}
        </Button>
      </div>

      <div v-if="additionalColumns" ref="popupContainer">
        <span @click="togglePopup" class="cursor-pointer">
          <AdjustmentsIcon class="h-6 w-6" />
        </span>
      </div>
    </div>
  </div>

  <div
      v-show="isPopupOpen && additionalColumns"
      class="absolute right-4 z-50 inline-block text-sm text-gray-500 transition-opacity duration-300 bg-white border border-gray-200 rounded-lg shadow-sm w-72 dark:bg-gray-800 dark:border-gray-600 dark:text-gray-400"
      @click.stop
  >
    <div class="p-3 space-y-2">
      <ul
          class="px-3 pb-3 overflow-y-auto text-sm text-gray-700 dark:text-gray-200"
          aria-labelledby="dropdownSearchButton"
      >
        <li
            v-for="(column, index) in additionalColumns"
            :key="index"
            v-show="column.access"
        >
          <div class="flex items-center p-2 rounded hover:bg-gray-100 dark:hover:bg-gray-600">
            <input
                :id="`additional-column-${index}`"
                type="checkbox"
                :value="column"
                v-model="selectedColumns"
                class="w-4 h-4 text-secondary-600 bg-gray-100 border-gray-300 rounded focus:ring-secondary-500 dark:focus:ring-secondary-600 dark:ring-offset-gray-700 dark:focus:ring-offset-gray-700 focus:ring-2 dark:bg-gray-600 dark:border-gray-500"
            />
            <label
                :for="`additional-column-${index}`"
                class="w-full ms-2 text-sm font-medium text-gray-900 rounded dark:text-gray-300"
            >
              {{ column.columnTitle }}
            </label>
          </div>
        </li>
      </ul>

      <div class="pt-3 border-t border-gray-200 dark:border-gray-600">
        <button
            @click="updateChanges"
            class="w-full px-4 py-1.5 text-white bg-secondary-600 rounded-lg hover:bg-secondary-700 focus:ring-2 focus:ring-secondary-500 focus:outline-none"
        >
          Update Changes
        </button>
      </div>
    </div>
  </div>

  <div class="card relative overflow-x-auto">
    <div class="min-w-full inline-block align-middle whitespace-nowrap">
      <div class="overflow-x-visible">
        <table class="min-w-full divide-y divide-gray-300 bg-[#FBF7F3]" id="main-table">
          <slot></slot>
        </table>
      </div>
    </div>
  </div>
</template>

<script setup>
import {computed, defineEmits, onMounted, onUnmounted, ref, watch} from 'vue';
import SearchBar from "@/Components/SearchBar.vue";
import Select from "@/Components/Select.vue";
import Button from "@/Components/Button.vue";
import {Inertia} from "@inertiajs/inertia";
import eventBus from '@/Components/Widgets/Events/EventBus.js';
import Tabs from "@/Components/Candidates/Partials/Tabs.vue";
import {AdjustmentsIcon} from "@heroicons/vue/solid"

const emit = defineEmits(["search", "start-date", "end-date", "clear", 'dropDownFilters', "bulk-delete", 'update:activeTab', 'update:additionalColumnState']);

const props = defineProps({
  title: {type: String, default: 'Table'},
  hasButton: {type: Boolean, default: true},
  buttonText: {type: String, default: 'Create'},
  buttonRoute: {type: String, default: null},
  isButton: {type: Boolean, default: true},
  showButton: {type: Boolean, default: true},
  hasSearch: {type: Boolean, default: true},
  startDate: {type: Boolean, default: false},
  endDate: {type: Boolean, default: false},
  clear: {type: Boolean, default: false},
  isEnabledHeader: {type: Boolean, default: true},
  isDropDownFilter: {type: Boolean, default: false},
  dropDownFilters: {type: Array, required: false},
  dropDownUrlParamLabel: {type: String, default: 'type'},
  items: {type: Object, default: {}},
  dataLength: {
    type: Number,
    require: true,
  },
  selectedIds: {type: Array, default: []},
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
  additionalColumns: {
    type: Array,
    default: null,
  },
});

let urlSearchParams = new URLSearchParams(window.location.search);
let startDateTerm = ref(urlSearchParams.get('startDate') || '');
let endDateTerm = ref(urlSearchParams.get('endDate') || '');
let selectedDropDownFilter = ref(urlSearchParams.get(props.dropDownUrlParamLabel) || "all")
const isPopupOpen = ref(false);
const popupContainer = ref(null);
const selectedColumns = ref([]);

const updateChanges = () => {
  localStorage.setItem("selectedColumns", JSON.stringify(selectedColumns.value));
  togglePopup()
  emit("update:additionalColumnState")
};

const togglePopup = () => {
  isPopupOpen.value = !isPopupOpen.value;
};

const closePopup = (event) => {
  if (popupContainer.value && !popupContainer.value.contains(event.target)) {
    isPopupOpen.value = false;
  }
};

let hasSelectedIds = computed(() => {
  return props.selectedIds && props.selectedIds.length > 0;

});
const handleStartDateChange = () => emit('startDate', startDateTerm.value);
const handleEndDateChange = () => emit('endDate', endDateTerm.value);
const handleDropDownFilterChange = () => emit('dropDownFilters', selectedDropDownFilter.value);
const handleClear = () => emit('clear');

function redirect(link) {
  Inertia.replace(link)
}

onMounted(() => {
  appendFooterIfNoData();
  removeFooterIfExists();
  document.addEventListener("click", closePopup);
  selectedColumns.value = JSON.parse(localStorage.getItem("selectedColumns") || "[]");
});

onUnmounted(() => {
  document.removeEventListener("click", closePopup);
});

const reactiveItems = computed(() => props.items);

watch(
    () => reactiveItems.value,
    (newItems) => {
      if (newItems?.data && newItems.data.length > 0) {
        removeFooterIfExists();
      } else {
        appendFooterIfNoData();
      }
    },
    {immediate: true, deep: true}
);

function appendFooterIfNoData() {
  const tableElement = document.getElementById("main-table");
  if (tableElement) {
    // const dataTable = new DataTable(tableElement, {
    //   paging: false,
    //   searchable: false,
    //   sortable: true,
    //   footer: false,
    //   header: true,
    //   labels: {
    //     noRows: ''
    //   }
    // });

    const tableBody = tableElement.querySelector("tbody");
    if (tableBody && !document.getElementById("no-data-footer")) {
      const footerHTML = `
        <tfoot id="no-data-footer">
          <tr>
            <td colspan="${props.dataLength}" class="px-2 first:pl-5 last:pr-5 whitespace-nowrap py-4 pl-4 pr-3 text-sm text-center font-medium text-gray-500 sm:pl-6">
              No data available
            </td>
          </tr>
        </tfoot>
      `;
      tableBody.insertAdjacentHTML("afterend", footerHTML);
    }
  }
}

function removeFooterIfExists() {
  const footerElement = document.getElementById("no-data-footer");
  if (footerElement) {
    if (reactiveItems.value?.data && reactiveItems.value.data.length > 0) {
      footerElement.remove();
    }
  }
}

eventBus.on('clear-selected-ids', () => {
  console.log('event bus called')
  hasSelectedIds.value = false;
  props.selectedIds = null
});

function bulkDelete() {
  emit("bulk-delete", props.selectedIds)
}

function setActiveTab(tabValue) {
  emit('update:activeTab', tabValue);
}
</script>

<style scoped>
</style>
