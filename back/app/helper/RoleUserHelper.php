<?php

namespace app\helper;

use app\model\UserRoleModel;
use Exception;
use think\facade\Db;

class RoleUserHelper
{
    /**
     * 得到角色id列表
     * @param $userId
     * @return array
     */
    public function getRoleIds($userId)
    {
        return UserRoleModel::where('user_id', $userId)
            ->group('role_id')
            ->column('role_id');
    }

    /**
     * 通过角色ID列表设置用户角色关系，空列表清除关系
     * @param $userId
     * @param array $roleIds
     * @return void
     * @throws Exception
     */
    public function updateRelateByRoleIds($userId, array $roleIds): void
    {
        Db::startTrans();
        try {
            $userRoleCrudHelper = new CrudHelper(UserRoleModel::class);
            $userRoleCrudHelper->delete(['user_id' => $userId]);
            foreach (array_unique($roleIds) as $roleId) {
                $userRoleCrudHelper->insert([
                    'user_id' => $userId,
                    'role_id' => $roleId
                ]);
            }
            Db::commit();
        } catch (Exception $exception) {
            Db::rollback();
            throw $exception;
        }
    }
}
