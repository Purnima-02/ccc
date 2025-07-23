<script setup>
import Button from "@/Components/Button.vue";
import {goBack} from "@/Components/Services/Helper";
import {computed} from "vue";

let props = defineProps({
  isSaving: {
    type: Boolean,
    default: false,
  },
  isEditing: {
    type: Boolean,
    default: false,
  },
  buttonText: {
    type: String,
    default: "Save",
  },
  title: {
    type: String,
    required: true,
  },
});

const headerText = computed(() => {
  return (props.isEditing ? 'Update' : 'Add') + ' ' + props.title;
});

let emit = defineEmits(["save"]);

function save() {
  emit("save")
}
</script>

<template>
  <div class="flex items-center justify-between mt-4">
    <h4 class="text-slate-900 text-lg font-medium">{{ headerText }}</h4>

    <div class="flex ml-auto">
      <Button
          class="mr-3"
          btn-color="dark"
          :is-rounded="true"
          @click="goBack()"
      >
        Back
      </Button>

      <Button
          :disabled="isSaving"
          :is-rounded="true"
          @click="save"
      >
        {{ buttonText }}
      </Button>
    </div>
  </div>
</template>

<style scoped>

</style>