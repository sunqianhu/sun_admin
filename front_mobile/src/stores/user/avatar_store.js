import { defineStore } from "pinia";

const use = defineStore("user_avatar", {
  state: () => ({
    image: "",
  }),
});

export default {
  use,
};
