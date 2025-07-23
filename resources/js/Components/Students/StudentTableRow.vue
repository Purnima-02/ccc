<template>
  <BaseTableTr>
    <BaseTableTd>
      <CheckOne
          :record="student.data"
          :selected="selected"
          value="id"
          @update-selected="handleSelection"
      />
    </BaseTableTd>
    <BaseTableTd>
      {{ student.data.studentId }}
    </BaseTableTd>
    <BaseTableTd>
      {{ student.data.firstName }} {{ student.data.lastName }}
    </BaseTableTd>

    <BaseTableTd>
      {{ student.data.email }}
    </BaseTableTd>

    <BaseTableTd>
      {{ student.data.mobileNumber }}
    </BaseTableTd>

    <BaseTableTd>
      <img :src="student.data.profilePicture" class="w-auto h-12"/>
    </BaseTableTd>

    <BaseTableTd>
      {{ student.data.branch.name }}
    </BaseTableTd>

    <BaseTableTd
        v-for="(column, index) in additionalColumns"
        :key="index"
        v-show="column.access"
    >
      <span :class="column.classes">
        {{ resolveValue(student.data, column.columnName) }}
      </span>
    </BaseTableTd>

    <BaseTableTd>
      <ActionDropDown :actions="actions"/>
    </BaseTableTd>
  </BaseTableTr>
</template>


<script setup>
import {defineEmits, onMounted, ref} from "vue";
import BaseTableTr from "@/Components/BaseTable/BaseTableTr";
import BaseTableTd from "@/Components/BaseTable/BaseTableTd";
import {Inertia} from "@inertiajs/inertia";
import {PencilIcon, TrashIcon} from "@heroicons/vue/solid";
import ActionDropDown from "@/Components/ActionDropDown.vue";
import CheckOne from "@/Components/BaseTable/CheckOne.vue";
import BaseTableTh from "@/Components/BaseTable/BaseTableTh.vue";

let props = defineProps({
  student: {
    type: Object,
    required: true,
  },
  selected: {
    type: Array,
    required: true,
  },
  isAdminLogin: {
    type: Boolean,
    default: false,
  },
  additionalColumns: {
    type: Array,
    default: false,
  },
});

const emit = defineEmits(["select-row", "click-delete", "update-status", "update-selected"]);

const selectedColumns = ref([]);

const actions = [
  {
    active: true,
    name: "Edit",
    callback: () => {
      Inertia.visit(route("admin.students.show", {id: props.student.data.id}));
    },
    icon: PencilIcon,
  },
  {
    active: true,
    name: "Delete",
    callback: () => {
      clickDeleteAction();
    },
    icon: TrashIcon,
  },
];

const resolveValue = (obj, path) => {
  if (path.includes(".")) {
    return path.split(".").reduce((acc, key) => acc && acc[key], obj);
  }
  return obj[path];
};

function clickDeleteAction() {
  return emit("click-delete", props.student);
}

function handleSelection(id) {
  emit("update-selected", id); // Emit selection event to parent
}

onMounted(() => {
  selectedColumns.value = JSON.parse(localStorage.getItem("selectedColumns") || "[]");
});
</script>

<style scoped></style>
