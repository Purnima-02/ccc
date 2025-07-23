<template>
  <BaseTableTr>
    <BaseTableTd>
      {{ index }}
    </BaseTableTd>

    <BaseTableTd>
      {{ log.actionType }}
    </BaseTableTd>

    <BaseTableTd class="uppercase">
      {{ log.ipAddress }}
    </BaseTableTd>

    <BaseTableTd class="capitalize">
      {{ log.user.name }}
    </BaseTableTd>

    <BaseTableTd>
      {{ log.createdAt }}
    </BaseTableTd>

    <BaseTableTd class="relative">
      <ActionDropDown :actions="actions"/>
    </BaseTableTd>
  </BaseTableTr>
</template>

<script setup>
import {defineEmits} from "vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr";
import BaseTableTd from "@/Components/BaseTable/BaseTableTd";
import {EyeIcon } from "@heroicons/vue/solid";
import ActionDropDown from "@/Components/ActionDropDown.vue";

let props = defineProps({
  log: {
    type: Object,
    required: true,
  },
  index: {
    type: Number,
    required: true,
  }
});

const emit = defineEmits(["select-row", "click-view-more", "update-status"]);

const actions = [
  {
    active: true,
    name: "View More",
    callback: () => {
      clickViewMoreAction()
    },
    icon: EyeIcon,
  },
];
function clickViewMoreAction() {
  return emit("click-view-more", props.log);
}
</script>

<style scoped></style>
