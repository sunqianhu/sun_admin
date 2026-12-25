<template>
  <el-checkbox-group v-model="keys">
    <el-checkbox
      v-for="item in dictionary"
      :label="item.value"
      :value="props.keyType === 'int' ? parseInt(item.key) : item.key"
    />
  </el-checkbox-group>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axiosHelper from "@/helper/axios_helper";

const props = defineProps({
  type: {
    type: String,
    required: true,
  },
  keyType: {
    type: String,
    default: "int",
  },
});
const keys = defineModel({
  type: Array,
  default: [],
});
const dictionary = ref([]);

/**
 * 初始化
 */
const init = async () => {
  const response = await axiosHelper.get(
    "desktop/components.DictionaryCheckboxGroup/getDictionary",
    {
      params: {
        type: props.type,
      },
    },
  );
  if (response.code != 0) {
    ElMessage({
      message: response.message,
      type: "error",
    });
    return;
  }
  dictionary.value = response.data;
};

onMounted(() => {
  init();
});
</script>

<style lang="scss" scoped></style>
