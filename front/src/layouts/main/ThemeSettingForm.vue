<template>
  <el-drawer
    v-model="themeSettingFormStore.openFlag"
    title="主题设置"
    direction="rtl"
    size="350px"
    class="theme-setting-form"
    @close="close"
  >
    <el-form :model="theme" scroll-to-error class="form">
      <el-form-item label="暗黑模式" prop="isDark">
        <el-switch v-model="isDark" />
      </el-form-item>

      <el-divider content-position="center">主布局</el-divider>
      <el-form-item label="布局方式" prop="mainLayout_layoutType">
        <div class="select-layout-type">
          <el-row>
            <el-col :span="12">
              <img
                src="@/assets/main/sidebar_icon.png"
                class="select-layout-type__icon"
                :class="{
                  'select-layout-type__icon--selected':
                    theme.mainLayout_layoutType === 'sidebar',
                }"
                @click="selectLayoutType('sidebar')"
              />
            </el-col>
            <el-col :span="12">
              <img
                src="@/assets/main/top_navigation_icon.png"
                class="select-layout-type__icon"
                :class="{
                  'select-layout-type__icon--selected':
                    theme.mainLayout_layoutType === 'top_navigation',
                }"
                @click="selectLayoutType('top_navigation')"
              />
            </el-col>
          </el-row>
        </div>
      </el-form-item>
      <el-form-item label="快捷导航栏" prop="mainLayout_quickNavigation">
        <el-switch
          v-model="theme.mainLayout_quickNavigation"
          @change="
            (value) => {
              setAttribute('mainLayout_quickNavigation', value);
            }
          "
        />
      </el-form-item>

      <el-form-item label="页面切换动画" prop="mainLayout_pageEnterAnimation">
        <el-select
          v-model="theme.mainLayout_pageEnterAnimation"
          :empty-values="[null, undefined]"
          filterable
          @change="
            (value) => {
              setAttribute('mainLayout_pageEnterAnimation', value);
            }
          "
        >
          <el-option
            v-for="pageEnterAnimation in pageEnterAnimations"
            :key="pageEnterAnimation.value"
            :label="pageEnterAnimation.label"
            :value="pageEnterAnimation.value"
          />
        </el-select>
      </el-form-item>

      <el-divider content-position="center">侧边栏布局</el-divider>
      <el-form-item label="宽度" prop="sidebar_leftWidth">
        <el-input-number
          v-model="theme.sidebar_leftWidth"
          :min="200"
          :max="500"
          @change="
            (value) => {
              setAttribute('sidebar_leftWidth', value);
            }
          "
        />
      </el-form-item>
      <template v-if="!isDark">
        <el-form-item label="背景颜色" prop="sidebar_light_leftBgColor">
          <el-color-picker
            v-model="theme.sidebar_light_leftBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_leftBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item label="文字颜色" prop="sidebar_light_leftTextColor">
          <el-color-picker
            v-model="theme.sidebar_light_leftTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_leftTextColor', value);
              }
            "
          />
        </el-form-item>

        <el-form-item label="菜单背景颜色" prop="sidebar_light_menuBgColor">
          <el-color-picker
            v-model="theme.sidebar_light_menuBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item label="菜单文字颜色" prop="sidebar_light_menuTextColor">
          <el-color-picker
            v-model="theme.sidebar_light_menuTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项背景颜色"
          prop="sidebar_light_menuActiveBgColor"
        >
          <el-color-picker
            v-model="theme.sidebar_light_menuActiveBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuActiveBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项文字颜色"
          prop="sidebar_light_menuActiveTextColor"
        >
          <el-color-picker
            v-model="theme.sidebar_light_menuActiveTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuActiveTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项背景颜色"
          prop="sidebar_light_menuHoverBgColor"
        >
          <el-color-picker
            v-model="theme.sidebar_light_menuHoverBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuHoverBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项文字颜色"
          prop="sidebar_light_menuHoverTextColor"
        >
          <el-color-picker
            v-model="theme.sidebar_light_menuHoverTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_light_menuHoverTextColor', value);
              }
            "
          />
        </el-form-item>
      </template>
      <template v-else>
        <el-form-item label="背景颜色" prop="sidebar_dark_leftBgColor">
          <el-color-picker
            v-model="theme.sidebar_dark_leftBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_leftBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item label="文字颜色" prop="sidebar_dark_leftTextColor">
          <el-color-picker
            v-model="theme.sidebar_dark_leftTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_leftTextColor', value);
              }
            "
          />
        </el-form-item>

        <el-form-item label="菜单背景颜色" prop="sidebar_dark_menuBgColor">
          <el-color-picker
            v-model="theme.sidebar_dark_menuBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item label="菜单文字颜色" prop="sidebar_dark_menuTextColor">
          <el-color-picker
            v-model="theme.sidebar_dark_menuTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项背景颜色"
          prop="sidebar_dark_menuActiveBgColor"
        >
          <el-color-picker
            v-model="theme.sidebar_dark_menuActiveBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuActiveBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项文字颜色"
          prop="sidebar_dark_menuActiveTextColor"
        >
          <el-color-picker
            v-model="theme.sidebar_dark_menuActiveTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuActiveTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项背景颜色"
          prop="sidebar_dark_menuHoverBgColor"
        >
          <el-color-picker
            v-model="theme.sidebar_dark_menuHoverBgColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuHoverBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项文字颜色"
          prop="sidebar_dark_menuHoverTextColor"
        >
          <el-color-picker
            v-model="theme.sidebar_dark_menuHoverTextColor"
            @change="
              (value) => {
                setAttribute('sidebar_dark_menuHoverTextColor', value);
              }
            "
          />
        </el-form-item>
      </template>

      <el-divider content-position="center">顶部导航布局</el-divider>
      <template v-if="!isDark">
        <el-form-item
          label="菜单背景颜色"
          prop="topNavigation_light_menuBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单文字颜色"
          prop="topNavigation_light_menuTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项背景颜色"
          prop="topNavigation_light_menuActiveBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuActiveBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuActiveBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项文字颜色"
          prop="topNavigation_light_menuActiveTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuActiveTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuActiveTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项背景颜色"
          prop="topNavigation_light_menuHoverBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuHoverBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuHoverBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项文字颜色"
          prop="topNavigation_light_menuHoverTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_light_menuHoverTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_light_menuHoverTextColor', value);
              }
            "
          />
        </el-form-item>
      </template>
      <template v-else>
        <el-form-item
          label="菜单背景颜色"
          prop="topNavigation_dark_menuBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单文字颜色"
          prop="topNavigation_dark_menuTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项背景颜色"
          prop="topNavigation_dark_menuActiveBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuActiveBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuActiveBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单激活项文字颜色"
          prop="topNavigation_dark_menuActiveTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuActiveTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuActiveTextColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项背景颜色"
          prop="topNavigation_dark_menuHoverBgColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuHoverBgColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuHoverBgColor', value);
              }
            "
          />
        </el-form-item>
        <el-form-item
          label="菜单鼠标经过项文字颜色"
          prop="topNavigation_dark_menuHoverTextColor"
        >
          <el-color-picker
            v-model="theme.topNavigation_dark_menuHoverTextColor"
            @change="
              (value) => {
                setAttribute('topNavigation_dark_menuHoverTextColor', value);
              }
            "
          />
        </el-form-item>
      </template>

      <el-form-item>
        <el-button type="primary" style="width: 100%" @click="resetToDefault">
          恢复默认
        </el-button>
      </el-form-item>
    </el-form>
  </el-drawer>
</template>

<script setup>
import { ref } from "vue";
import { useDark } from "@vueuse/core";
import { useThemeStore } from "@/stores/theme";
import { useThemeSettingFormStore } from "@/stores/theme_setting_form";

const isDark = useDark();
const themeStore = useThemeStore();
const themeSettingFormStore = useThemeSettingFormStore();

const theme = ref({ ...themeStore });
theme.value.isDark = isDark.value;

const pageEnterAnimations = [
  { label: "无动画", value: "" },
  { label: "淡入（fadeIn）", value: "fadeIn" },
  { label: "从左淡入（fadeInLeft）", value: "fadeInLeft" },
  { label: "从右淡入（fadeInRight）", value: "fadeInRight" },
  { label: "从下淡入（fadeInUp）", value: "fadeInUp" },
  { label: "从上淡入（fadeInDown）", value: "fadeInDown" },
  { label: "从左滑入（slideInLeft）", value: "slideInLeft" },
  { label: "从右滑入（slideInRight）", value: "slideInRight" },
  { label: "从下滑入（slideInUp）", value: "slideInUp" },
  { label: "从上滑入（slideInDown）", value: "slideInDown" },
  { label: "缩放进入（zoomIn）", value: "zoomIn" },
  { label: "从左缩放进入（zoomInLeft）", value: "zoomInLeft" },
  { label: "从右缩放进入（zoomInRight）", value: "zoomInRight" },
  { label: "从下缩放进入（zoomInUp）", value: "zoomInUp" },
  { label: "从上缩放进入（zoomInDown）", value: "zoomInDown" },
  { label: "弹入（bounceIn）", value: "bounceIn" },
  { label: "从左弹入（bounceInLeft）", value: "bounceInLeft" },
  { label: "从右弹入（bounceInRight）", value: "bounceInRight" },
  { label: "从下弹入（bounceInUp）", value: "bounceInUp" },
  { label: "从上弹入（bounceInDown）", value: "bounceInDown" },
  { label: "上下翻转进入（flipInX）", value: "flipInX" },
  { label: "左右翻转进入（flipInY）", value: "flipInY" },
  { label: "旋转进入（rotateIn）", value: "rotateIn" },
  { label: "快速从右进入（lightSpeedInRight）", value: "lightSpeedInRight" },
];

/**
 * 关闭
 */
const close = () => {
  themeStore.themeSetting_formFlag = false;
};

/**
 * 更新属性
 */
const setAttribute = (attribute, value) => {
  try {
    themeStore.setAttribute(attribute, value);
  } catch (e) {
    ElMessage({
      message: e.message,
      type: "error",
    });
  }
};

/**
 * 选择布局类型
 */
const selectLayoutType = (value) => {
  theme.value.mainLayout_layoutType = value;
  setAttribute("mainLayout_layoutType", value);
};

/**
 * 恢复默认
 */
const resetToDefault = () => {
  themeStore.resetToDefault();
  theme.value = { ...themeStore };
  ElMessage({
    message: "恢复成功",
    type: "success",
  });
};
</script>

<style lang="scss" scoped>
:deep(.theme-setting-form) {
  .el-drawer__header {
    margin-bottom: var(--margin);
  }
}
.theme-setting-form {
  .select-layout-type {
    .select-layout-type__icon {
      width: 80px;
      border: 1px solid transparent;
      cursor: pointer;
      margin-right: var(--margin-sm);
      &:hover {
        border-color: #409eff;
      }
    }
    .select-layout-type__icon--selected {
      border-color: #409eff;
    }
  }
}
</style>
