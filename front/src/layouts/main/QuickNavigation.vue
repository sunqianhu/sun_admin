<template>
  <el-tabs
    v-model="quickNavigationState.active"
    type="card"
    tab-position="top"
    :stretch="false"
    :closable="quickNavigationState.quickNavigations?.length > 1"
    class="quick-navigation"
    @update:model-value="navigation"
    @tab-remove="remove"
  >
    <el-tab-pane
      v-for="quickNavigation in quickNavigationState.quickNavigations"
      :name="quickNavigation.key"
      :label="quickNavigation.label"
    />
  </el-tabs>
</template>

<script setup>
import { useRoute, useRouter } from "vue-router";
import quickNavigationStore from "../../stores/quick_navigation_store";

const route = useRoute();
const router = useRouter();
const quickNavigationState = quickNavigationStore.use();

/**
 * 导航
 * @param key
 */
const navigation = (key) => {
  const quickNavigation = quickNavigationState.quickNavigations.find(
    (item) => item.key === key,
  );
  if (quickNavigation && router.currentRoute.value.name !== key) {
    router.push({ path: quickNavigation.path });
  }
};

/**
 * 关闭
 * @param key
 */
const remove = (key) => {
  try {
    const isCurrentRoute = router.currentRoute.value.name === key;
    quickNavigationState.remove(key);
    if (isCurrentRoute) {
      const lastQuickNavigation = quickNavigationState.quickNavigations.find(
        (item) => item.key === quickNavigationState.active,
      );
      if (lastQuickNavigation) {
        router.push({ path: lastQuickNavigation.path });
      }
    }
  } catch (error) {
    ElMessage({
      message: error.message,
      type: "error",
    });
  }
};
</script>

<style lang="scss" scoped>
.quick-navigation {
  --el-tabs-header-height: 40px;
  background-color: var(--background-color-layout-main-header);
  :deep(.el-tabs__content) {
    display: none;
  }
  :deep(.el-tabs__header) {
    margin-bottom: 0px;
    border-bottom: none;
    .el-tabs__nav {
      border: none;
      .el-tabs__item {
        border: none;
      }
      .is-active {
        background-color: var(--background-color-body);
      }
    }
  }
}
</style>
