<template>
  <BaseTableTr>
    <BaseTableTd>
      {{ marketing.data.id }}
    </BaseTableTd>

    <BaseTableTd>
      {{ marketing.data.name }}
    </BaseTableTd>

    <BaseTableTd>
      {{ marketing.data.username }}
    </BaseTableTd>

    <BaseTableTd>
      {{ marketing.data.phone }}
    </BaseTableTd>

    <BaseTableTd>
      {{ marketing.data.email }}
    </BaseTableTd>

    <BaseTableTd>
      {{ marketing.data.userDetail.address }}
    </BaseTableTd>

    <BaseTableTd>
      <ActionDropDown :actions="actions"/>
    </BaseTableTd>

  </BaseTableTr>
</template>

<script setup>
import {computed, defineEmits} from "vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr";
import BaseTableTd from "@/Components/BaseTable/BaseTableTd";
import {Inertia} from "@inertiajs/inertia";
import {PencilIcon, TrashIcon} from "@heroicons/vue/solid";
import Toggle from "@/Components/Toggle.vue";
import ActionDropDown from "@/Components/ActionDropDown.vue";
import RoleWidget from "@/Components/Widgets/RoleWidget.vue";

let props = defineProps({
  marketing: {
    type: Object,
    required: true,
  }
});

const emit = defineEmits(["select-row", "click-delete", "update-status"]);

const actions = [
  {
    active: true,
    name: "Edit",
    callback: () => {
      Inertia.visit(route("admin.marketing.show", {id: props.marketing.data.id}));
    },
    icon: PencilIcon,
  },
];

function clickDeleteAction() {
  return emit("click-delete", props.marketing);
}
</script>

<style scoped></style>
