import axios from "axios";
import sessionHelper from "@/helper/session_helper";

const instance = axios.create({
  baseURL: import.meta.env.VITE_API_PREFIX,
  timeout: 1000 * 30,
});

//请求拦截器
instance.interceptors.request.use(
  function (config) {
    //token
    let token = localStorage.getItem("token");
    if (token) {
      config.headers.token = token;
    }

    return config;
  },
  function (error) {
    showToast(error.message);
    return Promise.reject(error);
  },
);

//响应拦截器
instance.interceptors.response.use(
  function (response) {
    const data = response.data;
    if (data && data.code == 2) {
      if (localStorage.getItem("token")) {
        showToast(data.message);
        sessionHelper.logout();
      }
      return Promise.reject(data);
    }

    return data;
  },
  function (error) {
    showToast(error.message);
    return Promise.reject(error);
  },
);

export default { ...instance };
