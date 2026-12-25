import { defineStore } from "pinia";

const use = defineStore("theme_setting_form", {
  state: () => {
    return {
      openFlag: false,
    };
  },
  actions: {
    /**
     * 打开
     */
    open() {
      this.openFlag = true;
    },

    /**
     * 关闭
     */
    close() {
      this.openFlag = false;
    },
  },
});

export default {
  use,
};
