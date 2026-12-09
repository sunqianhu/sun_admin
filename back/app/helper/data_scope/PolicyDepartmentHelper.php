<?php

namespace app\helper\data_scope;

use app\helper\CrudHelper;
use app\model\data_scope\PolicyDepartmentModel;
use Exception;
use think\facade\Db;

class PolicyDepartmentHelper
{
    /**
     * 通过部门ID列表设置策略部门关系，空列表清除关系
     * @param $policyId
     * @param array $departmentIds
     * @return void
     * @throws Exception
     */
    public function updateRelateByDepartmentIds($policyId, array $departmentIds): void
    {
        Db::startTrans();
        try {
            $policyDepartmentCrudHelper = new CrudHelper(PolicyDepartmentModel::class);
            $policyDepartmentCrudHelper->delete(['policy_id' => $policyId]);
            $departmentIds = array_unique($departmentIds);
            foreach ($departmentIds as $departmentId) {
                $policyDepartmentCrudHelper->insert([
                    'policy_id' => $policyId,
                    'department_id' => $departmentId
                ]);
            }
            Db::commit();
        } catch (Exception $exception) {
            Db::rollback();
            throw $exception;
        }
    }
}
