<template>
  <div class="w-full mx-auto p-4 bg-secondary-50 shadow-md rounded-lg flex flex-col sm:flex-row items-center space-y-4 sm:space-y-0 sm:space-x-6 mb-4 transform transition duration-300 hover:shadow-lg">
    <img class="w-20 h-20 sm:w-24 sm:h-24 rounded-full" :src="resume.avatar" :alt="resume.name">

    <div class="flex-1 text-center sm:text-left">
      <h3 class="text-xl font-semibold text-gray-800">{{ resume.name }}</h3>
      <p class="text-sm text-gray-600">Experience: {{ resume.userDetail?.noOfExperiences }}</p>

      <p class="text-sm text-gray-600 flex flex-wrap justify-center sm:justify-start items-center" v-if="resume.keySkills.length > 0">
        Skills:&nbsp;
        <span
            v-for="(skill, index) in resume.keySkills"
            :key="index"
            class="rounded-full bg-indigo-100 text-indigo-800 text-xs font-medium px-1.5 py-0.5 dark:bg-gray-700 dark:text-indigo-400 border border-indigo-400 mr-1 mt-1"
        >
        {{ skill.title }}
      </span>
      </p>
      <p v-else class="text-sm text-gray-600 italic">No skills specified</p>

      <p class="text-sm text-gray-600">Education: {{ resume.userDetail?.qualification ?? 'Not Specified' }}</p>
    </div>

    <div>
      <Button btn-size="xm" btn-color="blue" @click="viewResume">
        View
      </Button>
    </div>
  </div>
</template>

<script setup>
import { computed } from "vue";
import Button from "@/Components/Button.vue";
import { Inertia } from "@inertiajs/inertia";

const props = defineProps({
  resume: {
    type: Object,
    required: true
  },
  routeName: {
    type: String,
    default: null
  }
});

const computedRouteName = computed(() => {
  return props.routeName || route('admin.resumes.show', { user: props.resume.id });
});

const latestCompany = computed(() => {
  return props.resume.workExperiences?.[0];
});

const preferredLocation = computed(() => {
  return props.resume.userDetail.preferredJobLocation ?? props.resume.userDetail.country;
});

function viewResume() {
  Inertia.visit(computedRouteName.value);
}
</script>
