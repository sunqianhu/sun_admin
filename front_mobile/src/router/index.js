import { createRouter, createWebHistory } from "vue-router";
import permissionStore from "@/stores/permission_store";
import NProgress from "nprogress";
import "nprogress/nprogress.css";
import axiosHelper from "@/helper/axios_helper";

const writeList = ["/login", "/404", "/test"];
const staticRoutes = [
  {
    path: "/",
    name: "index",
    component: () => import("../views/Index.vue"),
    meta: {
      name: "首页",
    },
    children: [],
  },
  {
    path: "/login",
    name: "login",
    component: () => import("../views/Login.vue"),
    meta: {
      name: "登录",
    },
  },
  {
    path: "/my/user/detail",
    name: "my_user_detail",
    component: () => import("../views/my/user/Detail.vue"),
    meta: {
      name: "个人信息",
    },
    children: [],
  },
  {
    path: "/my/user/avatar-crop",
    name: "my_user_avatar_crop",
    component: () => import("../views/my/user/AvatarCrop.vue"),
    meta: {
      name: "裁剪头像",
    },
  },
  {
    path: "/test",
    name: "test",
    component: () => import("../views/Test.vue"),
    meta: {
      name: "测试页面",
    },
  },
  {
    path: "/:pathMatch(.*)*",
    name: "404",
    component: () => import("../views/404.vue"),
    meta: {
      name: "页面没有找到",
    },
  },
];

/**
 * 得到登录路由路径
 * @returns
 */
const getLoginRoutePath = () => {
  return "/login";
};

/**
 * 设置权限
 * @returns
 */
const setPermissions = async () => {
  const permissionState = permissionStore.use();
  const response = await axiosHelper.get("mobile/Frame/getPermissions");
  if (response.code != 0) {
    throw new Error(response.message);
  }
  permissionState.set(response.data);
};

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: staticRoutes,
});

//前置守卫
router.beforeEach(async (to, from) => {
  NProgress.start();

  //白名单
  if (writeList.includes(to.path)) {
    return true;
  }

  //登录
  const token = localStorage.getItem("token");
  if (!token) {
    return getLoginRoutePath();
  }

  //权限
  try {
    await setPermissions();
  } catch (error) {
    return getLoginRoutePath();
  }

  return true;
});

//后置钩子
router.afterEach((to, from) => {
  NProgress.done();
  document.title = to.meta.name;
});

export default router;
