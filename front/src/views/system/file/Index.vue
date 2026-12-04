<template>
  <div class="index">
    <page-header>
      文件管理
      <template #subtitle>查看管理上传的文件</template>
    </page-header>
    <div class="query-bar">
      <el-form
        :model="query"
        :inline="true"
        ref="queryRef"
        @submit.prevent="submitQuery"
      >
        <el-form-item label="文件名称" prop="name">
          <el-input v-model="query.name" />
        </el-form-item>
        <el-form-item label="所属模块" prop="module">
          <el-input v-model="query.module" />
        </el-form-item>
        <el-form-item label="扩展名" prop="ext">
          <el-input v-model="query.ext" />
        </el-form-item>
        <el-form-item label="文件路径" prop="path">
          <el-input v-model="query.path" />
        </el-form-item>
        <el-form-item label="上传用户" prop="user_keyword">
          <el-input v-model="query.user_keyword" placeholder="姓名或账号" />
        </el-form-item>
        <el-form-item>
          <el-button type="primary" :icon="Search" native-type="submit">
            查询
          </el-button>
          <el-button :icon="RefreshLeft" @click="resetQuery">重置</el-button>
        </el-form-item>
      </el-form>
    </div>

    <div class="list">
      <el-table
        :data="files"
        v-loading="paginateLoading"
        row-key="id"
        table-layout="auto"
        class="table"
      >
        <el-table-column prop="id" label="ID" width="80" />
        <el-table-column
          v-slot="{ row }"
          prop="name"
          label="文件名称"
          min-width="220"
          show-overflow-tooltip
        >
          <el-link
            :href="row.url"
            type="primary"
            target="_blank"
            rel="noopener noreferrer"
          >
            {{ row.name }}
          </el-link>
        </el-table-column>
        <el-table-column
          v-slot="{ row }"
          label="上传用户"
          min-width="160"
          show-overflow-tooltip
        >
          <span v-if="row.user">
            {{ row.user.name }}（{{ row.user.account }}）
          </span>
        </el-table-column>
        <el-table-column prop="module" label="所属模块" min-width="140" />
        <el-table-column prop="readable_size" label="文件大小" width="120" />
        <el-table-column prop="ext" label="扩展名" width="100" />
        <el-table-column
          prop="path"
          label="文件路径"
          min-width="240"
          show-overflow-tooltip
        />
        <el-table-column label="上传时间" v-slot="{ row }" width="180">
          {{ dayjs.unix(row.add_time).format("YYYY-MM-DD HH:mm:ss") }}
        </el-table-column>
      </el-table>
    </div>

    <div class="pagination">
      <el-pagination
        background
        layout="total,->,sizes,jumper,prev, pager, next"
        :page-sizes="[10, 30, 50, 100, 200, 300]"
        :page-size="query.size"
        :current-page="query.page"
        :total="total"
        @size-change="changePaginationSize"
        @current-change="changePaginationCurrent"
      />
    </div>
  </div>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { Search, RefreshLeft } from "@element-plus/icons-vue";
import axios from "@/helper/axios";
import dayjs from "dayjs";

const queryRef = ref();
const query = ref({
  name: "",
  module: "",
  ext: "",
  path: "",
  user_keyword: "",
  size: 30,
  page: 1,
});
const files = ref([]);
const paginateLoading = ref(true);
const total = ref(0);

/**
 * 得到分页
 */
const getPaginate = async () => {
  paginateLoading.value = true;
  let response;
  try {
    response = await axios.get("desktop/system.file.Index/getPaginate", {
      params: query.value,
    });
  } finally {
    paginateLoading.value = false;
  }
  if (response.code != 0) {
    ElMessage({
      message: response.message,
      type: "error",
    });
    return;
  }

  total.value = response.data.total;
  files.value = response.data.data;
};

/**
 * 提交查询
 */
const submitQuery = () => {
  query.value.page = 1;
  getPaginate();
};

/**
 * 重置查询
 */
const resetQuery = () => {
  queryRef.value.resetFields();
  submitQuery();
};

/**
 * 改变分页显示条数
 * @param {number} size
 */
const changePaginationSize = (size) => {
  query.value.size = size;
  query.value.page = 1;
  getPaginate();
};

/**
 * 处理分页当前页改变
 * @param {number} page
 */
const changePaginationCurrent = (page) => {
  query.value.page = page;
  getPaginate();
};

onMounted(() => {
  getPaginate();
});
</script>

<style lang="scss" scoped>
.index {
  background-color: var(--background-color-page);
  padding: var(--padding);
  border-radius: var(--border-radius);
  .query-bar {
    margin-top: var(--margin);
    .el-input,
    .el-select {
      width: 200px;
    }
  }
  .list {
    margin-top: var(--margin);
    .table {
      width: 100%;
    }
  }
  .pagination {
    margin-top: var(--margin);
  }
}
</style>
