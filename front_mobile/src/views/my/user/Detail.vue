<template>
  <div class="detail">
    <van-cell-group inset class="user">
      <avatar-edit :url="user.avatar_url"></avatar-edit>
      <van-cell title="姓名" :value="user.name" />
      <van-cell title="所属部门" :value="user.department_name" />
      <van-cell title="手机号码" :value="user.phone" />
    </van-cell-group>
    <div class="button-wrap">
      <van-button type="primary" block :loading="logoutLoading" @click="logout">
        退出登录
      </van-button>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axiosHelper from "@/helper/axios_helper";
import sessionHelper from "@/helper/session_helper";
import AvatarEdit from "./AvatarEdit.vue";

const user = ref({});
const logoutLoading = ref(false);

/**
 * 初始化
 */
const init = async () => {
  const response = await axiosHelper.get("mobile/my.user.Detail/init");
  if (response.code != 0) {
    showFailToast(response.message);
    return;
  }

  user.value = response.data.user;
};

/**
 * 退出登录
 */
const logout = async () => {
  logoutLoading.value = true;
  let response;
  try {
    response = await axiosHelper.get("mobile/my.user.Detail/logout");
  } finally {
    logoutLoading.value = false;
  }
  if (response.code != 0) {
    showFailToast(response.message);
    return;
  }
  sessionHelper.logout({ reload: true });
};

onMounted(() => {
  init();
});
</script>

<style lang="scss" scoped>
.detail {
  .user {
  }
  .button-wrap {
    padding: var(--padding);
  }
}
</style>
