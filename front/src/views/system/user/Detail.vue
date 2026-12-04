<template>
  <el-drawer
    :model-value="true"
    title="用户详情"
    direction="rtl"
    size="min(1100px, 100%)"
    append-to-body
    class="detail"
    @close="close"
  >
    <div v-loading="initLoading">
      <panel title="用户信息" class="panel">
        <attribute-list>
          <attribute label="用户ID" :md="8">
            {{ user.id }}
          </attribute>
          <attribute label="账号" :md="8">
            {{ user.account }}
          </attribute>
          <attribute label="姓名" :md="8">
            <a :href="user.big_avatar_url" target="_blank">
              <el-avatar :size="20" :src="user.avatar_url" class="avatar" />
            </a>
            {{ user.name }}
          </attribute>
          <attribute label="手机号码" :md="8">
            {{ user.phone }}
          </attribute>
          <attribute label="部门" :md="8">
            {{ user.department?.name }}
          </attribute>
          <attribute label="角色" :md="8">
            {{ user.role_name_string }}
          </attribute>
          <attribute label="状态" :md="8">
            {{ user.status_name }}
          </attribute>
          <attribute label="添加时间" :md="8">
            {{ dayjs.unix(user.add_time).format("YYYY-MM-DD HH:mm:ss") }}
          </attribute>
          <attribute label="最后修改时间" :md="8">
            {{ dayjs.unix(user.edit_time).format("YYYY-MM-DD HH:mm:ss") }}
          </attribute>
          <attribute label="最后登录时间" :md="8">
            {{ dayjs.unix(user.last_login_time).format("YYYY-MM-DD HH:mm:ss") }}
          </attribute>
          <attribute label="最后登录ip" :md="8">
            {{ user.last_login_ip }}
          </attribute>
        </attribute-list>
      </panel>

      <panel title="登录日志" class="panel">
        <template #action>
          <el-link href="/system/login-log" type="primary" target="_blank">
            更多
          </el-link>
        </template>
        <el-table :data="loginLogs" row-key="id" style="width: 100%">
          <el-table-column label="登录时间" v-slot="{ row }">
            {{ dayjs.unix(row.time).format("YYYY-MM-DD HH:mm:ss") }}
          </el-table-column>
          <el-table-column prop="terminal_name" label="终端" />
          <el-table-column prop="ip" label="登录ip" />
        </el-table>
      </panel>

      <panel title="操作日志" class="panel">
        <template #action>
          <el-link href="/system/operation-log" type="primary" target="_blank">
            更多
          </el-link>
        </template>
        <el-table :data="operationLogs" row-key="id" style="width: 100%">
          <el-table-column label="操作时间" v-slot="{ row }" width="180">
            {{ dayjs.unix(row.time).format("YYYY-MM-DD HH:mm:ss") }}
          </el-table-column>
          <el-table-column
            v-slot="{ row }"
            label="业务码"
            width="110"
            show-overflow-tooltip
          >
            <el-tag
              :type="row.response_business_code == 0 ? 'success' : 'danger'"
            >
              {{ row.response_business_code_name }}
            </el-tag>
          </el-table-column>
          <el-table-column v-slot="{ row }" label="耗时" width="90">
            {{ row.duration + "ms" }}
          </el-table-column>
          <el-table-column prop="request_method" label="请求方法" width="90" />
          <el-table-column
            prop="api"
            label="请求接口"
            min-width="200"
            show-overflow-tooltip
          />
          <el-table-column
            prop="ip"
            label="操作ip"
            min-width="130"
            show-overflow-tooltip
          />
          <el-table-column v-slot="{ row }" label="操作" fixed="right" width="90">
            <el-button size="small" @click="openOperationLogDetail(row.id)">
              详情
            </el-button>
          </el-table-column>
        </el-table>
      </panel>
    </div>
    <template #footer>
      <el-button @click="close">关闭</el-button>
    </template>

    <operation-log-detail
      :id="operationLogId"
      append-to-body
      @close="operationLogDetailFlag = false"
      v-if="operationLogDetailFlag"
    ></operation-log-detail>
  </el-drawer>
</template>

<script setup>
import { ref, onMounted } from "vue";
import { useRoute, useRouter } from "vue-router";
import axios from "@/helper/axios";
import AttributeList from "@/components/AttributeList.vue";
import Attribute from "@/components/Attribute.vue";
import OperationLogDetail from "@/views/system/operation_log/Detail.vue";
import dayjs from "dayjs";

const props = defineProps(["id"]);
const emits = defineEmits(["close"]);
const route = useRoute();
const router = useRouter();
const user = ref({});
const loginLogs = ref([]);
const operationLogs = ref([]);
const initLoading = ref(true);
const operationLogId = ref(0);
const operationLogDetailFlag = ref(false);

/**
 * 初始化
 */
const init = async () => {
  initLoading.value = true;
  let response;
  try {
    response = await axios.get("desktop/system.user.Detail/init", {
      params: { id: props.id ?? route.params.id },
    });
  } finally {
    initLoading.value = false;
  }
  if (response.code != 0) {
    ElMessage({
      message: response.message,
      type: "error",
    });
    return;
  }
  user.value = response.data.user;
  loginLogs.value = response.data.login_logs;
  operationLogs.value = response.data.operation_logs;
};

/**
 * 打开操作日志详情
 * @param {number} id
 */
const openOperationLogDetail = (id) => {
  operationLogId.value = id;
  operationLogDetailFlag.value = true;
};

/**
 * 关闭详情
 */
const close = () => {
  emits("close");
  if (props.id == null) {
    router.replace("/system/user");
  }
};

onMounted(() => {
  init();
});
</script>

<style lang="scss" scoped>
.detail {
  .panel {
    margin-top: var(--margin);
    &:first-child {
      margin-top: 0px;
    }
    .avatar {
      vertical-align: middle;
      cursor: pointer;
    }
  }
}

@media (max-width: 767px) {
  .detail :deep(.attribute) {
    flex: 0 0 100%;
    max-width: 100%;
  }
}
</style>
