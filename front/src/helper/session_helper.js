import router from "@/router";
import permissionStore from "@/stores/permission_store";
import routeStore from "@/stores/route_store";
import routeCacheHelper from "@/helper/route_cache_helper";
import permissionCacheHelper from "@/helper/permission_cache_helper";
import watermarkCacheHelper from "@/helper/watermark_cache_helper";

/**
 * 登录
 * @param {string} token 会话令牌
 */
const login = (token) => {
  localStorage.setItem("token", token);
  location.replace("./");
};

/**
 * 退出登录
 */
const logout = () => {
  permissionStore.use().clear();
  routeStore.use().clear();

  localStorage.removeItem("token");

  permissionCacheHelper.clear();
  routeCacheHelper.clear();
  watermarkCacheHelper.clear();

  router.replace("/login");
};

export default {
  login,
  logout,
};
