import permissionStore from "@/stores/permission_store";

/**
 * 是否拥有权限
 * @param {*} key
 * @returns
 */
const hasPermission = (keys) => {
  const permissions = permissionStore.use().permissions;
  if (!permissions) {
    return false;
  }

  return keys.every((key) => permissions.includes(key));
};

export default {
  hasPermission,
};
