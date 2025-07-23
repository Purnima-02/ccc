<template>
  <div class="bg-white shadow-md shadow-gray-400 rounded-lg p-4">
    <div class="grid gap-3 px-2 sm:px-4 grid-cols-1 sm:grid-cols-2 lg:grid-cols-5">
      <div class="col-span-1 sm:col-span-2 lg:col-span-2 relative">
        <TagInput
            v-model="keywordTags"
            placeholder="Job title, company or keywords"
            class="relative w-full"
            required
        >
          <template #icon>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
              <SearchIcon class="h-6 w-6 text-secondary-500"/>
            </div>
          </template>
        </TagInput>
      </div>

      <div class="col-span-1 sm:col-span-2 lg:col-span-2 relative">
        <TagInput
            v-model="locationTags"
            placeholder="Search for locations"
            class="relative w-full"
            required
        >
          <template #icon>
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
              <LocationMarkerIcon class="h-6 w-6 text-secondary-500"/>
            </div>
          </template>
        </TagInput>
      </div>

      <div class="col-span-1 sm:col-span-2 lg:col-span-1">
        <Button
            class="w-full rounded-xl"
            theme="block"
            @click="triggerSearch"
            additional-class="py-3"
        >
          {{ buttonText }}
        </Button>
      </div>
    </div>

    <div class="my-2 border-t border-gray-300"></div>

    <div class="px-2 sm:px-4 md:hidden">
      <button @click="toggleFilterSection"
              class="flex items-center text-sm text-gray-700 cursor-pointer hover:text-gray-900">
        <FilterIcon class="h-5 w-5 mr-2"/>
        <span>Filters</span>
      </button>
    </div>

    <transition name="fade">
      <div v-if="shouldShowFilters" class="flex flex-col md:flex-row items-center px-2 sm:px-4 mt-2">
        <div class="flex flex-wrap items-center gap-2 grow justify-center md:justify-start">
          <FilterDropdown
              v-for="(filter, index) in filters"
              :key="index"
              :filter="filter"
              :index="filter.index"
              :selectedFilters="selectedFilters"
              :isOpen="openDropdown === filter.index"
              @toggle="toggleDropdown"
              @update-filter="updateSelectedFilters"
          />

          <div class="col-span-2 ml-2 flex items-center space-x-3" v-if="!isAdminLogin">
            <label
                for="appliedJobsToggle"
                class="text-sm text-gray-700 cursor-pointer hover:text-gray-900"
            >
              Show only applied jobs
            </label>
            <input
                type="checkbox"
                id="appliedJobsToggle"
                @click="appliedJob"
                v-model="appliedJobsToggle.isActive"
                class=""
            />
          </div>
        </div>
        <span
            v-if="hasFilter"
            class="mt-2 text-sm text-gray-700 cursor-pointer md:mt-0 hover:text-gray-900 ml-auto"
            @click="clearFilters"
        >
              Clear
            </span>
      </div>
    </transition>
  </div>
</template>

<script setup>
import {FilterIcon, LocationMarkerIcon, SearchIcon} from "@heroicons/vue/outline";
import Input from "@/Components/Input.vue";
import Button from "@/Components/Button.vue";
import FilterDropdown from "@/Components/Global/FilterDropdown.vue";
import {computed, onBeforeUnmount, onMounted, ref} from 'vue';
import TagInput from "@/Components/TagInput.vue";
import Label from "@/Components/Label.vue";

const props = defineProps({
  filters: {
    type: [Array, Object],
    required: true,
  },
  isSearching: {
    type: Boolean,
    default: false,
  },
  isAdminLogin: {
    type: Boolean,
    default: false,
  }
});

const emit = defineEmits(['onSearch']);

const keywordTags = ref([]);
const locationTags = ref([]);
const selectedFilters = ref({});
const openDropdown = ref(null);
const appliedJobs = ref(null);
const timePeriod = ref(null);
const isFilterVisible = ref(false);

let appliedJobsToggle = ref({
  isActive: false
});

const shouldShowFilters = computed(() => {
  return isFilterVisible.value || screenWidth.value >= 768;
});

const screenWidth = ref(window.innerWidth);

const updateScreenWidth = () => {
  screenWidth.value = window.innerWidth;
};

onMounted(() => {
  const queryString = window.location.search;
  const urlParams = new URLSearchParams(queryString);

  // Process standard filters
  Object.keys(props.filters).forEach((filterKey) => {
    const filter = props.filters[filterKey];
    const filterValues = urlParams.getAll(`${filter.index}[]`) ?? [];
    if (filterValues.length > 0) {
      selectedFilters.value[filter.index] = filterValues.map(value => ({
        label: value,
        value: value
      }));
    }
  });

  // Process special filters
  Object.keys(props.filters).forEach((filterKey) => {
    const filter = props.filters[filterKey];
    if (filter?.isSpecialFilter) {
      selectedFilters.value[filterKey] = [{
        frequency: urlParams.get(`salary[frequency]`) ?? 'per-month',
        min: urlParams.get(`salary[min]`) ?? '',
        max: urlParams.get(`salary[max]`) ?? '',
        isSpecialFilter: true,
      }];
    }
  });

  window.addEventListener('resize', updateScreenWidth);
  window.addEventListener('resize', updateScreenWidth);
});

onBeforeUnmount(() => {
  window.removeEventListener('resize', updateScreenWidth);
});

const toggleFilterSection = () => {
  isFilterVisible.value = !isFilterVisible.value;
};

function appliedJob() {
  appliedJobs.value = appliedJobs.value === 'yes' ? null : 'yes';
  appliedJobsToggle.value.isActive = appliedJobs.value === 'yes';
  triggerSearch()
}

const buttonText = computed(() => {
  return props.isSearching ? 'Searching ....' : 'Search';
});

const hasFilter = computed(() => {
  return (
      keywordTags.value.length > 0 ||
      locationTags.value.length > 0 ||
      Object.values(selectedFilters.value).some(filterArray => filterArray.length > 0) ||
      appliedJobs.value != null
  );
});

const clearFilters = () => {
  keywordTags.value = [];
  locationTags.value = [];
  selectedFilters.value = {};
  appliedJobs.value = null;
  appliedJobsToggle.value.isActive = false;
  triggerSearch();
};

const updateSelectedFilters = ({index, payload}) => {
  if (payload.isSpecialFilter) {
    selectedFilters.value[index] = [payload];
  } else {
    if (!selectedFilters.value[index]) {
      selectedFilters.value[index] = [];
    }

    const filterIndex = selectedFilters.value[index].findIndex(
        (item) => item.value === payload.item.value
    );

    if (payload.checked) {
      if (filterIndex === -1) {
        selectedFilters.value[index].push(payload.item);
      }
    } else {
      if (filterIndex !== -1) {
        selectedFilters.value[index].splice(filterIndex, 1);
      }
    }
  }
  console.info(selectedFilters.value)
};

const toggleDropdown = (index) => {
  openDropdown.value = openDropdown.value === index ? null : index;
};

const triggerSearch = () => {
  const params = {};

  if (keywordTags.value.length) {
    params.keywords = keywordTags.value;
  }

  if (locationTags.value.length) {
    params.locations = locationTags.value;
  }

  if (appliedJobs.value === 'yes') {
    params['applied-jobs'] = appliedJobs.value;
  }

  // Object.keys(selectedFilters.value).forEach((filterKey) => {
  //   params[filterKey] = selectedFilters.value[filterKey].map(filterItem => filterItem.value);
  // });

  Object.keys(selectedFilters.value).forEach((filterKey) => {
    const filterValue = selectedFilters.value[filterKey];

    if ((filterKey === 'salary' && Array.isArray(filterValue)) && (filterValue[0]?.min && filterValue[0]?.max && filterValue[0]?.frequency)) {
      params['salary[min]'] = filterValue[0]?.min ?? null;
      params['salary[max]'] = filterValue[0]?.max ?? null;
      params['salary[frequency]'] = filterValue[0]?.frequency ?? null;
    } else if (Array.isArray(filterValue)) {
      params[filterKey] = filterValue.map((filterItem) => filterItem.value);
    } else {
      params[filterKey] = filterValue || '';
    }

    if (filterKey === 'salary' && (
        !Array.isArray(filterValue) ||
        !filterValue[0]?.min ||
        !filterValue[0]?.max ||
        !filterValue[0]?.frequency
    )) {
      delete params['salary[min]'];
      delete params['salary[max]'];
      delete params['salary[frequency]'];
      delete params.salary;
    }
  });

  console.info(params)

  emit('onSearch', params);
};
</script>

<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity 0.3s;
}
.fade-enter, .fade-leave-to {
  opacity: 0;
}
</style>
