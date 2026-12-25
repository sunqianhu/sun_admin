<template>
  <el-dialog
    :model-value="true"
    title="修改密码"
    width="500"
    :draggable="true"
    @close="close"
  >
    <div class="password-edit">
      <el-form
        :model="UserPassword"
        :rules="rules"
        ref="UserPasswordRef"
        label-width="120px"
      >
        <el-form-item label="原密码" prop="old_password">
          <el-input
            type="password"
            show-password
            v-model="UserPassword.old_password"
          />
        </el-form-item>
        <el-form-item label="新密码" prop="new_password1">
          <el-input
            type="password"
            show-password
            v-model="UserPassword.new_password1"
          />
        </el-form-item>
        <el-form-item label="确认新密码" prop="new_password2">
          <el-input
            type="password"
            show-password
            v-model="UserPassword.new_password2"
          />
        </el-form-item>
      </el-form>
    </div>
    <template #footer>
      <el-button @click="close">取消</el-button>
      <el-button type="primary" :loading="submitLoading" @click="submitForm">
        提交
      </el-button>
    </template>
  </el-dialog>
</template>

<script setup>
import { ref } from "vue";
import axiosHelper from "@/helper/axios_helper";

const emits = defineEmits(["close", "submited"]);
const UserPassword = ref({});
const UserPasswordRef = ref();
const submitLoading = ref(false);
const rules = {
  old_password: [
    { required: true, message: "原密码不能为空", trigger: "blur" },
  ],
  new_password1: [
    { required: true, message: "新密码不能为空", trigger: "blur" },
    { min: 10, message: "密码长度不能小于10位", trigger: "blur" },
    {
      pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9\s]).+$/,
      message: "密码必须包含大小写字母、数字和特殊符号",
      trigger: "blur",
    },
  ],
  new_password2: [
    { required: true, message: "确认新密码不能为空", trigger: "blur" },
  ],
};

/**
 * 关闭
 */
const close = () => {
  emits("close", true);
};

/**
 * 提交表单
 */
const submitForm = async () => {
  await UserPasswordRef.value.validate();

  submitLoading.value = true;
  let response;
  try {
    response = await axiosHelper.post(
      "desktop/layouts.main.user.PasswordEdit/save",
      UserPassword.value,
    );
  } finally {
    submitLoading.value = false;
  }
  if (response.code != 0) {
    ElMessage({
      message: response.message,
      type: "error",
    });
    return;
  }

  ElMessage({
    message: response.message,
    type: "success",
  });
  emits("submited", true);
};
</script>
<style lang="scss" scoped>
.password-edit {
  padding-right: 50px;
}
</style>
