<template>
  <AppLayout
      title="My Profile"
  >
    <div class="flex justify-center items-start py-6 px-4 sm:px-6">
      <div class="bg-white w-full rounded-lg shadow-lg p-4 sm:p-6 md:p-10">
        <div class="flex flex-col md:flex-row md:justify-between items-start md:items-center border-b pb-4">
          <h2 class="text-lg font-semibold capitalize">{{ activeTabLabel }}</h2>
        </div>

        <div class="flex flex-col md:flex-row mt-4 md:mt-6">
          <div class="flex flex-col text-gray-600 w-full md:w-1/4 mb-4 md:mb-0 md:pr-6">
            <div class="flex flex-col items-center mb-4">
              <input
                  id="photo"
                  ref="photoInput"
                  type="file"
                  class="hidden"
                  accept="image/x-png,image/gif,image/jpeg"
                  @change="updatePhotoPreview"
              >
              <div class="mt-2 h-24 w-24 object-cover">
                <img :src="user.avatar" :alt="user.name" class="rounded-full h-24 w-24 object-cover">
              </div>
            </div>

            <div class="flex flex-col items-center md:items-start space-y-2 mb-4">
              <span class="block text-lg text-gray-800 font-semibold">{{ user.name }}</span>
              <span class="block text-md text-gray-500">{{ user.email }}</span>

              <div class="flex space-x-2 mt-2">
                <SecondaryButton type="button" @click.prevent="selectNewPhoto">
                  New
                </SecondaryButton>
                <SecondaryButton
                    v-if="user.avatar"
                    type="button"
                    @click="deletePhoto"
                >
                  Remove
                </SecondaryButton>
              </div>
            </div>

            <nav class="mt-4">
              <ul>
                <li
                    v-for="tab in tabs"
                    :key="tab.value"
                    v-show="tab.access"
                    :class="[
                  activeTab === tab.value ? 'border-l-4 border-secondary-500 text-secondary-500 font-semibold' : '',
                  'py-2 cursor-pointer text-center md:text-left pl-4'
                ]"
                    @click="changeTab(tab)"
                >
                  {{ tab.label }}
                </li>
              </ul>
            </nav>
          </div>

          <div class="w-full md:w-3/4 mt-6 md:mt-0">
            <PersonalInformation
                :errors="errors"
                :form="form"
                :validateField="validateField"
                :is-saving="isSaving"
                v-if="isAcceptedRole && activeTab === 'personal-details'"
                @save="updateUserInformation"
            />

            <UpdatePasswordForm
                :user="$page.props.authUser"
                v-if="activeTab === 'change-password' || isAdminOrMarketing"
            />
          </div>
        </div>
      </div>
    </div>

  </AppLayout>
</template>

<script setup>
import AppLayout from "@/Layouts/AppLayout.vue";
import {usePage} from "@inertiajs/inertia-vue3";
import {computed, onMounted, ref} from "vue";
import UpdatePasswordForm from "@/Pages/Profile/Partials/UpdatePasswordForm.vue";
import Button from "@/Components/Button.vue";
import {Inertia} from "@inertiajs/inertia";
import PersonalInformation from "@/Pages/Profile/Partials/PersonalInformation.vue";
import {errors, fetchRules, validateField} from '@/Components/Services/Validation';
import {useForm} from "@inertiajs/vue3";
import SecondaryButton from "@/Components/SecondaryButton.vue";
import FileInput from "@/Components/FileInput.vue";

let props = defineProps({
  candidate: {
    type: Object,
    required: true,
  },
});

let form = useForm({...props.candidate});

let page = usePage().props.value;
let user = page.authUser
let role = page.role
let isSaving = ref(false);
const photoPreview = ref(null);
const photoInput = ref(null);

const imageForm = useForm({
  _method: 'POST',
  photo: null,
});

const isGovernment = computed(() => role.name === 'government')
const isCandidate = computed(() => role.name === 'candidate')
const isInstitution = computed(() => role.name === 'institution')
const isCompany = computed(() => role.name === 'company')
const isAdminOrMarketing = computed(() => role.name === 'admin' || role.name === 'master' || role.name === 'marketing')
const isAcceptedRole = computed(() => {
  return isGovernment.value || isCandidate.value || isInstitution.value || isCompany.value;
});

let urlSearchParams = new URLSearchParams(window.location.search);
const activeTab = ref(urlSearchParams.get('tab') || ( isAdminOrMarketing.value ? 'change-password' : 'personal-details'));
const activeTabLabel = ref(isAdminOrMarketing.value ? 'Change Password' : 'Personal Details');

const tabs = [
  {value: 'personal-details', label: 'Personal Details', access: isAcceptedRole.value},
  {value: 'change-password', label: 'Change Password', access: isAcceptedRole.value === true ? true : isAdminOrMarketing.value},
];

onMounted(() => {
  fetchRules(route("admin.my-accounts.rules"));
});
const changeTab = (tab) => {
  activeTab.value = tab.value;
  activeTabLabel.value = tab.label;
  window.history.pushState({}, '', `?tab=${tab.value}`);
};

const handleError = (errorResponse) => {
  if (errorResponse) {
    const newErrors = {};

    for (const [field, message] of Object.entries(errorResponse)) {
      newErrors[field] = message;
    }

    Object.assign(errors, newErrors);
    form.clearErrors();
    form.setError(newErrors);
  }

  isSaving.value = false;
};

const handleSuccess = () => {
  form.reset();
  Object.keys(errors).forEach(key => {
    errors[key] = '';
  });
  isSaving.value = false;
  location.reload()
};

function updateUserInformation(form) {
  isSaving.value = true
  Inertia.post(route("admin.my-accounts.update", props.candidate.id), form, {
    onError: handleError,
    onSuccess: handleSuccess,
  });
}

const selectNewPhoto = () => {
  photoInput.value.click();
};

function deletePhoto() {
  Inertia.post(route("admin.my-accounts.remove", props.candidate.id), imageForm, {
    onSuccess: () => {
      photoPreview.value = null;
      clearPhotoFileInput();
      location.reload()
    },
  });
}

function updateProfileInformation() {
  if (photoInput.value) {
    form.photo = photoInput.value.files[0];
  }

  Inertia.post(route("admin.my-accounts.info", props.candidate.id), form, {
    onSuccess: () => {
      clearPhotoFileInput();
      location.reload()
    },
  });
}

const updatePhotoPreview = () => {
  const photo = photoInput.value.files[0];

  if (!photo) return;

  const reader = new FileReader();

  reader.onload = (e) => {
    user.avatar = e.target.result;
  };

  reader.readAsDataURL(photo);

  updateProfileInformation()
};

const clearPhotoFileInput = () => {
  if (photoInput.value?.value) {
    photoInput.value.value = null;
  }
};
</script>