<?php

namespace app\helper;

use app\model\RolePermissionModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Db;

class RolePermissionHelper
{
    /**
     * 设置关系
     * @param $roleId
     * @param $permissionIds
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function updateRelateByPermissionIds($roleId, $permissionIds)
    {
        Db::startTrans();
        try {
            $rolePermissionCrudHelper = new CrudHelper(RolePermissionModel::class);
            $rolePermissionCrudHelper->delete(['role_id' => $roleId]);

            $permissionIds = array_values(array_unique($permissionIds));
            if (!empty($permissionIds)) {
                foreach ($permissionIds as $permissionId) {
                    $rolePermissionCrudHelper->insert([
                        'role_id' => $roleId,
                        'permission_id' => $permissionId
                    ]);
                }
            }
            Db::commit();
        } catch (Exception $exception) {
            Db::rollback();
            throw $exception;
        }
    }

}
