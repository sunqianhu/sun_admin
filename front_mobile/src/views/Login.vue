<template>
  <div class="login">
    <van-form
      scroll-to-error
      required
      @submit="submitForm"
      class="form"
    >
      <van-field
        v-model="loginForm.account"
        name="account"
        label="账号"
        placeholder="账号"
        :rules="[{ required: true, message: '账号不能为空' }]"
        clearable
      />
      <van-field
        v-model="loginForm.password"
        type="password"
        name="password"
        label="密码"
        placeholder="密码"
        :rules="[{ required: true, message: '密码不能为空' }]"
        clearable
      />

      <div class="button-wrap">
        <van-button
          type="primary"
          :loading="submitLoading"
          round
          block
          native-type="submit"
        >
          登录
        </van-button>
      </div>
    </van-form>
  </div>
</template>

<script setup>
import { ref } from "vue";
import axiosHelper from "@/helper/axios_helper";
import sessionHelper from "@/helper/session_helper";

const loginForm = ref({});
const submitLoading = ref(false);

/**
 * 提交表单
 */
const submitForm = async () => {
  submitLoading.value = true;
  let response;
  try {
    response = await axiosHelper.post("mobile/login/login", loginForm.value);
  } finally {
    submitLoading.value = false;
  }
  if (response.code != 0) {
    showFailToast(response.message);
    return;
  }

  sessionHelper.login(response.data);
};
</script>

<style lang="scss" scoped>
.login {
  .form {
    .button-wrap {
      padding: var(--padding);
    }
  }
}
</style>
