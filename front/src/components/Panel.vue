<template>
  <div class="panel">
    <div class="panel__header">
      <div class="panel__title-col">
        <div class="panel__title">{{ title }}</div>
        <div class="panel__sub-title">{{ subTitle }}</div>
      </div>
      <div class="panel__action-col">
        <slot name="action"></slot>
      </div>
    </div>

    <div class="panel__body">
      <slot name="default"></slot>
    </div>
  </div>
</template>

<script setup>
const props = defineProps({
  title: {
    type: String,
    default: "",
  },
  subTitle: {
    type: String,
    default: "",
  },
});
</script>

<style lang="scss" scoped>
.panel {
  .panel__header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    .panel__title-col {
      display: flex;
      align-items: center;
      .panel__title {
        color: var(--color-primary);
        position: relative;
        font-size: var(--font-size-lg);
        font-weight: var(--font-weight-bold);
        &::before {
          content: "";
          display: inline-block;
          vertical-align: -3px;
          width: 4px;
          height: 20px;
          background-color: var(--color-primary);
          margin-right: var(--margin-sm);
          border-radius: 2px;
        }
      }
      .panel__sub-title {
        flex: 1;
        margin-left: var(--margin);
        color: var(--font-color-secondary);
        font-size: var(--font-size-sm);
      }
    }
    .panel__action-col {
      margin-left: auto;
      margin-right: var(--margin);
    }
  }
  .panel__body {
    margin-top: var(--margin-sm);
  }
}
</style>
