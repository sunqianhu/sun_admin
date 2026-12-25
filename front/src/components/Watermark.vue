<template>
  <div class="watermark" v-if="show">
    <div class="watermark__item" v-for="index in 100">
      <div class="watermark__name">{{ data.user_name + data.user_id }}</div>
      <div class="watermark__time">{{ data.date_time }}</div>
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import axiosHelper from "@/helper/axios_helper";
import watermarkCacheHelper from "@/helper/watermark_cache_helper";

const data = ref({});
const show = ref(false);

/**
 * 初始化
 */
const init = async () => {
  show.value = false;
  let watermark = watermarkCacheHelper.get();
  if (!watermark) {
    const response = await axiosHelper.get("desktop/Frame/getWatermark");
    if (response.code != 0) {
      return;
    }
    watermark = response.data;
    watermarkCacheHelper.set(watermark);
  }
  show.value = true;
  data.value = watermark;
};

onMounted(() => {
  init();
});
</script>

<style lang="scss" scoped>
.watermark {
  pointer-events: none;
  position: fixed;
  left: 0px;
  top: 0px;
  right: 0px;
  bottom: 0px;
  z-index: 3002;
  color: #ffffff;
  mix-blend-mode: difference;
  overflow: hidden;
  .watermark__item {
    float: left;
    margin: 50px;
    text-align: center;
    opacity: 0.2;
    transform: rotate(-30deg);
    .watermark__name {
      font-size: var(--font-size-lg);
    }
  }
}
</style>
