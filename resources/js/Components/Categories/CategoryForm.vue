<template>
  <div class="flex flex-col gap-6">
    <FormButtonAndHeaderSection title="Category" :is-editing="isEditing" :is-saving="isSaving" :button-text="buttonText" @save="save"/>

    <div class="card">
      <div class="p-6">
        <div v-if="!isSaving">
          <div class="grid lg:grid-cols-3 gap-3">
            <div class="col-span-2">
              <Label :required="true">Category Name</Label>
              <Input
                  id="title"
                  v-model="form.title"
                  autocomplete="title"
                  name="title"
                  type="text"
                  @input="validateField('title', form)"
              />
              <InputError :message="errors.title" class="mt-2"/>
            </div>

            <div class="col-span-1">
              <Label :required="true">Is Parent</Label>
              <RadioGroupInput
                  v-model="form.isParent"
                  :items="categoryTypesOption"
                  index="categoryTypesOption"
                  @change="validateField('isParent', form)"
              />
              <InputError :message="errors.isParent" class="mt-2"/>
            </div>
          </div>

          <div class="grid lg:grid-cols-2 gap-3 mt-4" v-show="form.isParent === 'child'">
            <div class="col-span-2">
              <Label :required="true">Select The Parent </Label>
              <Multiselect
                  v-model="form.parent"
                  class="p-0"
                  mode="single"
                  placeholder="Search a parent category"
                  :multiple="false"
                  :taggable="false"
                  :hide-selected="true"
                  :close-on-select="true"
                  :searchable="true"
                  :create-option="true"
                  :preselect-first="true"
                  :options="parentCategories"
                  :loading="false"
                  :object="true"
                  @select="validateField('parent', form)"
              />
              <InputError :message="errors.parent" class="mt-2"/>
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
import Button from "@/Components/Button.vue";
import {Inertia} from "@inertiajs/inertia";
import {useForm} from "@inertiajs/vue3";
import {computed, onMounted, onUnmounted, reactive, ref} from "vue";
import InputError from "@/Components/InputError.vue";
import Textarea from "@/Components/Textarea.vue";
import { fetchRules, validateField, errors } from '@/Components/Services/Validation';
import Saving from "@/Components/Widgets/Saving.vue";
import FormButtonAndHeaderSection from "@/Components/Widgets/FormButtonAndHeaderSection.vue";
import RadioGroupInput from "@/Components/RadioGroupInput.vue";
import Multiselect from "@vueform/multiselect";

let props = defineProps({
  modelValue: {
    type: Object,
    required: true,
  },
  isEditing: {
    type: Boolean,
    default: false,
  },
  parentCategories: {
    type: Object,
    required: true,
  },
});

const form = useForm({...props.modelValue});

let isLoading = ref(true)
const isSaving = ref(false);
const isLoginViaMobile = ref(true);

const categoryTypesOption = ref([
  {name: 'categoryTypesOption', value: 'parent', label: 'Parent', checked: true},
  {name: 'categoryTypesOption', value: 'child', label: 'Child', checked: false},
])

const buttonText = computed(() => {
  if (isSaving.value) {
    return props.isEditing ? 'Updating...' : 'Saving...';
  }

  return props.isEditing ? 'Update' : 'Save';
});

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
    Inertia.post(route("admin.categories.update", props.modelValue.id), form, {
      onError: handleError,
      onSuccess: handleSuccess,
    });
    return;
  }

  Inertia.post(route("admin.categories.store"), form, {
    onError: handleError,
    onSuccess: handleSuccess,
  });
}

onMounted(() => {
  fetchRules(route("admin.categories.rules"));
});

</script>

<style src="@vueform/multiselect/themes/default.css"></style>
