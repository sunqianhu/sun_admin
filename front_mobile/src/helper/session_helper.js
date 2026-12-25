import router from "@/router";

/**
 * 登录
 * @param {string} token 会话令牌
 */
const login = (token) => {
  localStorage.setItem("token", token);
  router.push("/");
};

/**
 * 退出登录
 * @param {object} options 退出选项
 * @param {boolean} options.reload 是否重新加载登录页
 */
const logout = ({ reload = false } = {}) => {
  localStorage.removeItem("token");
  if (reload) {
    window.location.replace(router.resolve("/login").href);
    return;
  }
  router.replace("/login");
};

export default {
  login,
  logout,
};
