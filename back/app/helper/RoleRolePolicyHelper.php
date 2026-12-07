<?php

namespace app\helper;

use app\model\RolePolicyModel;
use Exception;
use think\facade\Db;

class RoleRolePolicyHelper
{
    /**
     * 通过策略id列表添加
     * @param $roleId
     * @param array $policyIds
     * @return void
     * @throws Exception
     */
    public function updateRelateByPolicyIds($roleId, $policyIds)
    {
        Db::startTrans();
        try {
            $rolePolicyCrudHelper = new CrudHelper(RolePolicyModel::class);
            $rolePolicyCrudHelper->delete(['role_id' => $roleId]);
            foreach ($policyIds as $policyId) {
                $rolePolicyCrudHelper->insert([
                    'role_id' => $roleId,
                    'policy_id' => $policyId
                ]);
            }

            Db::commit();
        } catch (Exception $exception) {
            Db::rollback();
            throw $exception;
        }
    }

}
