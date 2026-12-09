<template></template>

<script setup>
import { onMounted } from "vue";
import { driver } from "driver.js";
import "driver.js/dist/driver.css";
import { useThemeStore } from "@/stores/theme";

const themeStore = useThemeStore();

/**
 * 引导
 */
const guide = () => {
  if (localStorage.getItem("guide") == "1") {
    return;
  }

  localStorage.setItem("guide", 1);
  let steps = [
    {
      element: ".sidebar__left",
      popover: {
        title: "功能菜单",
        description: "从左侧菜单选择功能，打开对应的业务页面。",
      },
    },
    {
      element: ".header__hamburger",
      popover: {
        title: "折叠按钮",
        description: "点击收起或展开左侧菜单，为工作区留出更多空间。",
      },
    },
  ];
  if (themeStore.mainLayout_quickNavigation) {
    steps.push({
      element: ".quick-navigation",
      popover: {
        title: "快捷导航",
        description: "这里显示已打开的页面，点击标签即可快速切换。",
      },
    });
  }
  steps.push(
    ...[
      {
        element: ".header__message-navigation",
        popover: {
          title: "系统消息",
          description: "点击查看系统消息，图标上的数字表示未读消息数量。",
        },
      },
      {
        element: ".header__fullscreen",
        popover: {
          title: "全屏",
          description: "点击进入全屏模式，再次点击退出全屏模式。",
        },
      },
      {
        element: ".header__theme-setting",
        popover: {
          title: "主题设置",
          description: "在这里调整布局、配色和页面切换动画，设置适合自己的界面。",
        },
      },
      {
        element: ".header__light-dark",
        popover: {
          title: "暗黑模式",
          description: "在浅色与深色模式之间切换，适应不同的使用环境。",
        },
      },
      {
        element: ".header__avatar",
        popover: {
          title: "头像",
          description: "从这里查看账号信息、修改头像或密码，也可以退出登录。",
        },
      },
      {
        element: ".sidebar__workspace",
        popover: {
          title: "工作区",
          description: "当前功能页面将在这里显示，日常查询和业务操作都在这里完成。",
        },
      },
    ],
  );

  const driverObj = driver({
    showProgress: true,
    steps: steps,
    prevBtnText: "上一个",
    nextBtnText: "下一个",
    doneBtnText: "完成",
  });
  driverObj.drive();
};

onMounted(() => {
  guide();
});
</script>

<style lang="scss" scoped></style>
