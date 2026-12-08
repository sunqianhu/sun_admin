<template>
  <el-menu
    v-loading="initLoading"
    element-loading-background="transparent"
    mode="vertical"
    :default-active="defaultActive"
    :collapse="sidebarStore.fold"
    :unique-opened="true"
    popper-class="main-menu-popper"
    class="menu"
  >
    <menu-item :tree-menu="treeMenu"></menu-item>
  </el-menu>
</template>

<script setup>
import { ref, onMounted, computed } from "vue";
import { useRoute } from "vue-router";
import { useSidebarStore } from "@/stores/layout/sidebar";
import axios from "@/helper/axios";
import MenuItem from "./MenuItem.vue";
import { useThemeStore } from "@/stores/theme";
import { useDark } from "@vueuse/core";

const sidebarStore = useSidebarStore();
const route = useRoute();
const defaultActive = computed(() => route.path); //默认活跃项
const treeMenu = ref([]);
const initLoading = ref(true);
const themeStore = useThemeStore();
const isDark = useDark();

const menuBgColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuBgColor
    : themeStore.sidebar_light_menuBgColor,
);
const menuTextColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuTextColor
    : themeStore.sidebar_light_menuTextColor,
);
const menuActiveBgColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuActiveBgColor
    : themeStore.sidebar_light_menuActiveBgColor,
);
const menuActiveTextColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuActiveTextColor
    : themeStore.sidebar_light_menuActiveTextColor,
);
const menuHoverBgColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuHoverBgColor
    : themeStore.sidebar_light_menuHoverBgColor,
);
const menuHoverTextColor = computed(() =>
  isDark.value
    ? themeStore.sidebar_dark_menuHoverTextColor
    : themeStore.sidebar_light_menuHoverTextColor,
);

/**
 * 初始化
 */
const init = async () => {
  initLoading.value = true;
  let response;
  try {
    response = await axios.get("desktop/layouts.main.sidebar.Menu/getTreeMenu");
  } finally {
    initLoading.value = false;
  }
  if (response.code != 0) {
    ElMessage({ message: response.message, type: "error" });
    return;
  }
  treeMenu.value = response.data;
};

onMounted(() => {
  init();
});
</script>

<style lang="scss" scoped>
.menu {
  --el-menu-bg-color: v-bind(menuBgColor);
  --el-menu-text-color: v-bind(menuTextColor);
  --el-menu-active-color: v-bind(menuActiveTextColor);
  --el-menu-hover-bg-color: v-bind(menuHoverBgColor);
  --el-menu-hover-text-color: v-bind(menuHoverTextColor);
  border-right: none;
  min-height: 200px;

  :deep(.el-menu-item.is-active) {
    background-color: v-bind(menuActiveBgColor);
  }
}
</style>
