<template>
  <div class="flex flex-col gap-6">
    <FormButtonAndHeaderSection title="Marketing User" :is-editing="isEditing" :is-saving="isSaving" :button-text="buttonText" @save="save"/>

    <div class="card">
      <div class="p-6">
        <div v-if="!isSaving">
          <div class="grid gap-3 lg:grid-cols-4 md:grid-cols-2 sm:grid-cols-1">
            <div class="col-span-1" v-if="!isEditing">
              <Label for="via" value="Login Using?" :required="true"/>
              <RadioGroupInput
                  v-model="form.via"
                  :items="loginOption"
                  index="loginOption"
                  @change="validateField('username', form)"
              />
              <InputError class="mt-2" :message="errors.via"/>
            </div>
          </div>

          <div class="grid gap-3 lg:grid-cols-3 md:grid-cols-2 sm:grid-cols-1 mt-4">
            <div class="col-span-1" v-if="!isEditing">
              <Label for="username" :value="form.via === 'email' ? 'Username (Email)' : 'Username (Phone)'" :required="true"/>

              <PhoneNumber
                  v-if="form.via === 'phone'"
                  id="username"
                  :isEditing="isEditing"
                  v-model="form.username"
                  type="text"
                  class="block w-full"
                  autocomplete="username"
                  @input="validateField('username', form)"
                  @keydown="allowOnlyNumbers"
              />

              <Input
                  v-if="form.via === 'email'"
                  id="username"
                  v-model="form.username"
                  type="email"
                  class="block w-full"
                  autofocus
                  autocomplete="username"
                  @input="validateField('username', form)"
              />
              <InputError :message="errors.username" class="mt-2"/>
            </div>

            <div class="col-span-1">
              <Label :required="true">Name</Label>
              <Input
                  id="name"
                  v-model="form.name"
                  autocomplete="name"
                  name="name"
                  type="text"
                  @input="validateField('name', form)"
              />
              <InputError :message="errors.name" class="mt-2"/>
            </div>
          </div>

          <div class="grid gap-3 lg:grid-cols-2 sm:grid-cols-1 mt-4">
            <div>
              <Label :required="true">Mobile Number</Label>
              <PhoneNumber
                  id="mobileNumber"
                  :isEditing="isEditing"
                  v-model="form.mobileNumber"
                  autocomplete="mobileNumber"
                  name="mobileNumber"
                  type="text"
                  maxlength="12"
                  @input="validateField('mobileNumber', form)"
                  @keydown="allowOnlyNumbers"
              />
              <InputError :message="errors.mobileNumber" class="mt-2"/>
            </div>

            <div>
              <Label :required="true">Email</Label>
              <Input
                  id="email"
                  v-model="form.email"
                  autocomplete="email"
                  name="email"
                  type="email"
                  @input="validateField('email', form)"
              />
              <InputError :message="errors.email" class="mt-2"/>
            </div>
          </div>

          <div class="grid gap-3 lg:grid-cols-2 sm:grid-cols-1 mt-4">
            <div class="col-span-2">
              <Label :required="true">Address</Label>
              <Textarea
                  id="address"
                  v-model="form.address"
                  rows="2"
                  name="address"
                  @input="validateField('address', form)"
              />
              <InputError :message="errors.address" class="mt-2"/>
            </div>
          </div>
        </div>

        <Saving v-else/>
      </div>
    </div>
  </div>

</template>

<script setup>
import Label from "@/Components/Label.vue";
import Input from "@/Components/Input.vue";
import {Inertia} from "@inertiajs/inertia";
import {useForm} from "@inertiajs/vue3";
import {computed, onMounted, ref} from "vue";
import InputError from "@/Components/InputError.vue";
import FileInput from "@/Components/FileInput.vue";
import Multiselect from "@vueform/multiselect";
import Textarea from "@/Components/Textarea.vue";
import {fetchRules, validateField, errors, maxDate, allowOnlyNumbers, minDate} from '@/Components/Services/Validation';
import Saving from "@/Components/Widgets/Saving.vue";
import RadioGroupInput from "@/Components/RadioGroupInput.vue";
import FormButtonAndHeaderSection from "@/Components/Widgets/FormButtonAndHeaderSection.vue";
import Calendar from "@/Components/Widgets/Calendar.vue";
import PhoneNumber from "@/Components/Widgets/PhoneNumber.vue";

let props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
  isEditing: {
    type: Boolean,
    default: false,
  },
});

const form = useForm({...props.modelValue});

let isLoading = ref(true)
const isSaving = ref(false);

const buttonText = computed(() => {
  if (isSaving.value) {
    return props.isEditing ? 'Updating...' : 'Saving...';
  }

  return props.isEditing ? 'Update' : 'Save';
});

const loginOption = ref([
  { name: 'loginOption', value: 'email', label: 'Email', checked: true },
  { name: 'loginOption', value: 'phone', label: 'Phone', checked: false },
])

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
};
function save() {
  isSaving.value = true;

  if (props.isEditing) {
    Inertia.post(route("admin.marketing.update", props.modelValue.id), form, {
      onError: handleError,
      onSuccess: handleSuccess,
    });
    return;
  }
  Inertia.post(route("admin.marketing.store"), form, {
    onError: handleError,
    onSuccess: handleSuccess,
  });
}

onMounted(() => {
    fetchRules(route("admin.marketing.rules"));
});

</script>

<style src="@vueform/multiselect/themes/default.css"></style>
