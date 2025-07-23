<template>
  <div class="app-menu bg-secondary-600 overflow-y-scroll overflow-x-hidden flex flex-col h-screen" ref="sidebar" style="z-index: 999 !important;">
    <a class="logo-box">
<!--      <div class="flex flex-col h-screen transition-all duration-300 z-10 relative">-->
<!--        <button-->
<!--            @click="toggleSidebarMenu"-->
<!--            class="fixed top-4 right-[9.7rem] sm:right-16 md:right-[46.5rem] lg:right-40 text-white focus:outline-none bg-red-700 hover:bg-red-200 z-[99999] hover:text-gray-900 rounded-full text-sm p-1 lg:hidden"-->
<!--            style="z-index: 99999;"-->
<!--        >-->
<!--          <span class="flex items-center justify-center h-6 w-6">-->
<!--              <ChevronLeftIcon class="text-2xl" />-->
<!--          </span>-->
<!--        </button>-->
<!--      </div>-->

      <img :src="logoWhite" class="logo-light h-28" alt="Light logo" />
      <img :src="logoWhite" class="logo-dark h-28" alt="Dark logo" />
    </a>

    <div class="flex justify-center">
      <h2 class="text-sm font-bold text-white capitalize">{{ authUser.name }}</h2>
      <h2 class="text-sm font-bold text-white ml-1">
        <BadgeCheckIcon class="h-4 w-4" />
      </h2>
    </div>

    <div class="flex justify-center">
      <h2 class="text-sm text-white capitalize">{{ role.name }}</h2>
    </div>

    <div data-simplebar class="flex-grow pb-20">
      <ul class="menu">
        <template
            v-for="item in combinedMenus.filter(menu => menu.access)"
            :key="item.name"
        >
          <SideBarItem
              v-if="!item.hasChildren"
              :item="item"
              :aria-current="item.current ? 'page' : undefined"
              class="px-3 py-2 rounded-sm mb-0.5 last:mb-0 cursor-pointer"
              @click="handleMenuItemClick(item)"
          />
          <SideBarGroupItem
              v-else
              :item="item"
              :has-active-child="isActiveItem(item) || hasActiveChild(item)"
              :active-condition="hasActiveChild(item)"
              class="px-3 py-2 rounded-sm mb-0.5 last:mb-0 cursor-pointer"
          />
        </template>
      </ul>

      <div class="h-20"></div>
    </div>
  </div>
</template>

<script setup>
import {Inertia} from "@inertiajs/inertia";
import {usePage} from "@inertiajs/inertia-vue3";
import {
  HomeIcon,
  UserGroupIcon,
  FlagIcon,
  ViewListIcon,
  BadgeCheckIcon,
  ChartBarIcon,
  OfficeBuildingIcon,
  DocumentSearchIcon,
  PlusIcon,
  SearchIcon,
  BookmarkIcon,
  UploadIcon,
  ChevronLeftIcon,
  CogIcon,
  CursorClickIcon,
  DocumentReportIcon,
  AdjustmentsIcon,
  BriefcaseIcon,
  CollectionIcon,
  UserAddIcon,
  DatabaseIcon,
  ViewGridAddIcon,
  SwitchHorizontalIcon,
  MenuAlt1Icon,
  TrendingUpIcon,
  TerminalIcon,
} from "@heroicons/vue/solid";

import {onMounted, onUnmounted, ref, watch} from "vue";
import SideBarItem from "@/Components/SideBarItem.vue";
import SideBarGroupItem from "@/Components/SideBarGroupItem.vue";

const props = defineProps({
  sidebarOpen: {
    type: Boolean,
    default: false,
  },
  authUser: {
    type: Object,
    required: true,
  },
});

defineEmits(["update:modelValue", "close-sidebar"]);
let page = usePage().props.value;
let logo = page.logo;
let logoWhite = page.logoWhite;
let role = page.role;
let menus = page.menus;

const trigger = ref(null);

const sidebarOpen = ref(false);  // Main sidebar state
const htmlElement = ref(null);
const view = ref('hidden');

const iconMap = {
  HomeIcon: HomeIcon,
  UserGroupIcon: UserGroupIcon,
  FlagIcon: FlagIcon,
  ViewListIcon: ViewListIcon,
  ChartBarIcon: ChartBarIcon,
  OfficeBuildingIcon: OfficeBuildingIcon,
  DocumentSearchIcon: DocumentSearchIcon,
  PlusIcon: PlusIcon,
  SearchIcon: SearchIcon,
  BookmarkIcon: BookmarkIcon,
  UploadIcon: UploadIcon,
  CogIcon: CogIcon,
  CursorClickIcon: CursorClickIcon,
  DocumentReportIcon: DocumentReportIcon,
  AdjustmentsIcon: AdjustmentsIcon ,
  BriefcaseIcon: BriefcaseIcon,
  CollectionIcon: CollectionIcon,
  UserAddIcon: UserAddIcon,
  DatabaseIcon: DatabaseIcon,
  ViewGridAddIcon: ViewGridAddIcon,
  SwitchHorizontalIcon: SwitchHorizontalIcon,
  MenuAlt1Icon: MenuAlt1Icon,
  TrendingUpIcon: TrendingUpIcon,
  TerminalIcon: TerminalIcon,
};

function processMenu(menu, index = 0) {
  const menuItem = {
    name: menu.name,
    access: menu.access,
    hasChildren: menu.hasChildren,
    isActive: menu.isActive,
    id: index,
    order: menu.order || index,
  };

  if (menu.params) {
    menuItem.params = menu.params;
  }

  if (menu.icon) {
    menuItem.icon = iconMap[menu.icon];
  }

  if (menu.route && !menu.hasChildren) {
    menuItem.route = menu.route;
    menuItem.callback = (component) => {
      inertiaVisit(menu.route, component, menuItem.params);
    };
  }

  if (menu.component) {
    menuItem.component = menu.component;
  }

  if (menu.children && menu.children.length > 0) {
    menuItem.children = menu.children.map((childMenu, childIndex) =>
        processMenu(childMenu, childIndex + 1)
    );
  }

  return menuItem;
}

const navigation = menus.map((menu, index) => processMenu(menu, index));
const singleMenus = navigation.filter((menu) => !menu.hasChildren);
const nestedMenus = navigation.filter((menu) => menu.hasChildren);
const combinedMenus = [...singleMenus, ...nestedMenus].sort((a, b) => a.order - b.order);

function handleMenuItemClick(item) {
  if (typeof item.callback === "function") {
    item.callback(item.component);
  }
}

function inertiaVisit(path, component, params) {
  Inertia.visit(route(path, params));
  isActiveItem(component);
}

function hasActiveChild(item) {
  return item.children.some((child) => isActiveItem(child));
}

function isActiveItem(item) {
  return item.isActive
}

const storedSidebarExpanded = localStorage.getItem("sidebar-expanded");
const sidebarExpanded = ref(
    storedSidebarExpanded === null ? false : storedSidebarExpanded === "true"
);

watch(
    () => view.value,
    () => {
      view.value = htmlElement.value.getAttribute('data-sidebar-view')
    }
);
// const toggleSidebarMenu = () => {
//   sidebarOpen.value = !sidebarOpen.value;
//   document.documentElement.classList.toggle("sidebar-open", sidebarOpen.value);
// };

const closeSidebar = () => {
  if (sidebarOpen.value) {
    sidebarOpen.value = false;
    document.documentElement.classList.remove("sidebar-open");
  }
};

const handleClickOutside = (event) => {
  const sidebar = document.querySelector('.app-menu');
  const menuToggleBtn = document.querySelector('#button-toggle-menu');

  if (
      sidebar && !sidebar.contains(event.target) &&
      menuToggleBtn && !menuToggleBtn.contains(event.target)
  ) {
    document.documentElement.classList.remove('sidebar-open');
  }
};

const clickHandler = (e) => {
  const sidebar = document.querySelector(".app-menu");
  const menuToggleBtn = document.querySelector('#button-toggle-menu');

  if (
      sidebarOpen.value &&
      sidebar &&
      !sidebar.contains(e.target) &&
      !menuToggleBtn.contains(e.target)
  ) {
    closeSidebar();
  }
};

onMounted(() => {
  htmlElement.value = document.documentElement;
  view.value = htmlElement.value.getAttribute('data-sidebar-view');
  document.addEventListener("click", handleClickOutside);
  document.addEventListener("keydown", handleClickOutside);
});

onUnmounted(() => {
  document.removeEventListener("click", handleClickOutside);
  document.removeEventListener("keydown", handleClickOutside);
});
</script>
