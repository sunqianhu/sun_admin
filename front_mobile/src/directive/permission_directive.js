import permissionHelper from "../helper/permission_helper";

export default {
  //挂载完成后
  mounted(el, binding, vnode, prevVnode) {
    let keys = binding.value;
    if (permissionHelper.hasPermission(keys)) {
      return;
    }

    if (el.parentNode) {
      el.parentNode.removeChild(el);
    } else {
      el.style.display = "none";
    }
  },
};
