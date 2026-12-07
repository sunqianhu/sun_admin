<?php

namespace app\helper;

use app\model\RoleDesktopRouteModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Db;

class RoleDesktopRouteHelper
{
    /**
     * 设置关系
     * @param $roleId
     * @param $routeIds
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function updateRelateByRouteIds($roleId, $routeIds)
    {
        Db::startTrans();
        try{
            $roleDesktopRouteCrudHelper = new CrudHelper(RoleDesktopRouteModel::class);
            $roleDesktopRouteCrudHelper->delete(['role_id' => $roleId]);

            if (!empty($routeIds)) {
                foreach ($routeIds as $routeId) {
                    $roleDesktopRouteCrudHelper->insert([
                        'role_id' => $roleId,
                        'route_id' => $routeId
                    ]);
                }
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }
    }

}
