<template>
  <div
      class="bg-secondary-50 shadow-md rounded-lg p-4 flex flex-col justify-between relative mb-4 transform transition duration-300 hover:shadow-lg">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between relative">
      <div class="flex items-center space-x-4">
        <img class="h-12 w-12 sm:h-16 sm:w-16 object-cover mx-auto sm:mx-0" :src="job.company.avatar" alt="Logo">
        <div>
          <h3 class="text-lg font-semibold capitalize">{{ job.title }}</h3>
          <p class="text-gray-500 capitalize">{{ job.company.name }}</p>

          <div class="flex items-center space-x-2 text-sm text-gray-400 mt-2 sm:hidden">
            <span>{{ job.readableDate }}</span>
          </div>
        </div>
      </div>

      <div class="hidden sm:block sm:ml-auto text-center">
        <BookmarkIcon
            v-if="!isAdminLogin"
            :class="[
                job.isSaved ? 'text-green-400 hover:text-green-500' : 'hover:text-purple-500',
              'w-8 h-8 cursor-pointer'
            ]"
            class="mx-auto"
            @click="addToSave"
        />
        <span class="text-gray-400 text-sm mt-2 block">{{ job.readableDate }}</span>
      </div>
    </div>

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mt-4 sm:mt-1">
      <div class="text-gray-400 flex items-center mb-2 sm:mb-0">
        <LocationMarkerIcon class="w-4 h-4 text-gray-400 mr-0.5"/>
        <div class="capitalize text-gray-700">
          <template v-if="job.locations && job.locations.length > 0">
                    <span v-for="(location, index) in limitedLocations" :key="location">
                        {{ location }}<span v-if="index < limitedLocations.length - 1">, </span>
                    </span>
          </template>
          <template v-else>
            Not Specified
          </template>
        </div>
      </div>

      <div class="flex space-x-2">
        <BookmarkIcon
            v-if="!isAdminLogin"
            :class="[
                job.isSaved ? 'text-green-400 hover:text-green-500' : 'hover:text-purple-500',
              'w-8 h-8 cursor-pointer'
            ]"
            class="block sm:hidden"
            @click="addToSave"
        />

        <Button
            type="button"
            btn-size="xm"
            btn-color="light"
            @click="view"
        >
          <span>View</span>
        </Button>

        <Button v-if="!isAdminLogin"
                :disabled="job.isApplied"
                type="button"
                btn-size="xm"
                btn-color="blue"
                class="flex"
                @click="clickSaveAction(job)">
          <span>{{ job.isApplied ? 'Applied' : 'Apply' }}</span>
          <ExternalLinkIcon v-if="job.applicationMethod === 'external' && !job.isApplied" class="h-4 w-4"/>
        </Button>
      </div>
    </div>
  </div>
</template>
<script setup>
import {BookmarkIcon, ExternalLinkIcon, LocationMarkerIcon} from "@heroicons/vue/solid";
import {computed, defineEmits, onMounted, ref} from "vue";
import Button from "@/Components/Button.vue";
import {Inertia} from "@inertiajs/inertia";

const props = defineProps({
  job: {
    type: Object,
    required: true
  },
  isAdminLogin: {
    type: Boolean,
    default: false,
  }
});

const emit = defineEmits(["click-save", "add-to-save"]);

const screenWidth = ref(window.innerWidth);

const updateScreenWidth = () => {
  screenWidth.value = window.innerWidth;
};

onMounted(() => {
  window.addEventListener("resize", updateScreenWidth);
});

const limitedLocations = computed(() => {
  return screenWidth.value < 640 ? props.job.locations.slice(0, 3) : props.job.locations;
});

function clickSaveAction(job) {
  if (job.applicationMethod === 'internal') {
    return emit("click-save", props.job);
  } else {
    window.open(job.externalLink, '_blank');
  }
}

function addToSave() {
  return emit("add-to-save", props.job);
}

function view() {
  Inertia.visit(route('admin.jobs.show', props.job.id));
}

</script>

<style scoped>
</style>
