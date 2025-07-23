<script setup>
const props = defineProps({
  item: {
    type: Object,
    required: true,
  },
  isChecked: {
    type: Boolean,
    default: false,
  },
  index: {
    type: String,
    required: true,
  },
});

const emit = defineEmits(['toggle-filter']);

const toggleCheckbox = () => {
  emit('toggle-filter', { item: props.item, checked: !props.isChecked });
};
</script>

<template>
  <label :for="`checkbox-item-${index}-${item.value}`" class="block px-4 py-2 text-xs text-gray-700">
    <input
        type="checkbox"
        :id="`checkbox-item-${index}-${item.value}`"
        :value="item.value"
        :checked="isChecked"
        @change="toggleCheckbox"
        class="mr-2"
    >
    {{ item.label }}
  </label>

</template>
