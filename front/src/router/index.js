import { createRouter, createWebHistory } from "vue-router";
import NProgress from "nprogress";
import "nprogress/nprogress.css";
import axiosHelper from "@/helper/axios_helper";
import permissionStore from "@/stores/permission_store";
import routeStore from "@/stores/route_store";
import routeCacheHelper from "@/helper/route_cache_helper";
import permissionCacheHelper from "@/helper/permission_cache_helper";
import quickNavigationStore from "@/stores/quick_navigation_store";

const writeList = ["/login", "/404", "/test"];
const staticRoutes = [
  {
    path: "/",
    name: "main",
    component: () => import("../layouts/Main.vue"),
    meta: {
      name: "主布局",
    },
    children: [],
  },
  {
    path: "/blank",
    name: "blank",
    component: () => import("../layouts/Blank.vue"),
    meta: {
      name: "空白布局",
    },
    children: [],
  },
  {
    path: "/login",
    name: "login",
    component: () => import("../views/Login.vue"),
    meta: {
      name: "系统登录",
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
      name: "没有找到页面",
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
  if (permissionState.isSet) {
    return;
  }
  let permissions = permissionCacheHelper.get();
  if (permissions === null) {
    const response = await axiosHelper.get("desktop/frame/getPermissions");
    if (response.code != 0) {
      throw new Error(response.message);
    }
    permissions = response.data;
    permissionCacheHelper.set(permissions);
  }
  permissionState.set(permissions);
};

/**
 * 设置路由
 * @returns
 */
const setRoutes = async () => {
  const routeState = routeStore.use();
  if (routeState.isSet) {
    return false;
  }

  let childRoutes = routeCacheHelper.get();
  if (!childRoutes) {
    const response = await axiosHelper.get("desktop/frame/getRoutes");
    if (response.code != 0) {
      throw new Error(response.message);
    }
    childRoutes = response.data;
    routeCacheHelper.set(childRoutes);
  }
  routeState.set(childRoutes);

  let mainRoute = staticRoutes.find((route) => route.name == "main");
  let blankRoute = staticRoutes.find((route) => route.name == "blank");
  const componentFilePaths = import.meta.glob("@/views/**/*.vue");

  mainRoute.children = [];
  blankRoute.children = [];
  for (const childRoute of childRoutes) {
    if (!childRoute.component_path) {
      continue;
    }
    childRoute.component =
      componentFilePaths["/src/views/" + childRoute.component_path];
    if (!childRoute.component) {
      console.error("没有找到组件：" + childRoute.component_path);
      continue;
    }

    if (childRoute.meta.layout == "main") {
      mainRoute.children.push(childRoute);
    } else if (childRoute.meta.layout == "blank") {
      blankRoute.children.push(childRoute);
    }
  }

  //系统消息
  let messageRoute = {
    path: "/system/message",
    name: "system_message",
    component: () => import("../views/system/message/Index.vue"),
    meta: {
      name: "系统消息",
      layout: "main",
    },
  };
  mainRoute.children.push(messageRoute);

  router.addRoute(mainRoute);
  router.addRoute(blankRoute);

  return true; //加载了路由
};

/**
 * 得到主布局默认跳转子路由
 * @param {*} currentRoutePath
 * @returns
 */
const getMainRouteDefaultRedirect = (currentRoutePath) => {
  if (currentRoutePath !== "/") {
    return null;
  }
  let mainRoute = staticRoutes.find((route) => route.name == "main");
  if (!mainRoute.children?.length) {
    return null;
  }
  let path = mainRoute.children[0]?.path;
  if (path === "") {
    return null;
  }
  return { path: path, replace: true }; //跳转到指定地址，同时替换当前历史记录
};

/**
 * 路由前置守卫处理
 * @param {*} to
 * @param {*} from
 * @returns
 */
const beforeHandle = async (to, from) => {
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

  //权限+路由
  try {
    await setPermissions();
    if (await setRoutes()) {
      return to.fullPath; //路由设置成功后，让vue重新执行路由流程，重新执行路由守卫。
    }
  } catch (error) {
    console.error(error);
    return getLoginRoutePath();
  }

  //默认跳转
  let redirect = getMainRouteDefaultRedirect(to.path);
  if (redirect) {
    return redirect;
  }

  return true;
};

/**
 * 路由后置守卫处理
 * @param {*} to
 * @param {*} from
 */
const afterHandle = (to, from) => {
  NProgress.done();
  document.title = to.meta.name || "sun admin";

  //快速导航
  quickNavigationStore.use().upsert(to);
};

//路由对象
const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: staticRoutes,
});
router.beforeEach(beforeHandle);
router.afterEach(afterHandle);

export default router;
