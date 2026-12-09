<?php

namespace app\helper\user;

use app\helper\RoleUserHelper;
use app\model\PermissionModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;

class PermissionHelper
{
    /**
     * 得到接口列表
     * @param $userId
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getApis($userId){
        $roleUserHelper = new RoleUserHelper();
        $roleIds = $roleUserHelper->getRoleIds($userId);
        if(empty($roleIds)){
            return [];
        }

        $permissionModels = PermissionModel::alias('p')
            ->join('role_permission rp', 'p.id = rp.permission_id')
            ->field('p.apis_string')
            ->whereIn('rp.role_id', $roleIds)
            ->where('p.apis_string', '<>', '')
            ->group('p.id')
            ->append(['apis'])
            ->select();
        if ($permissionModels->isEmpty()) {
            return [];
        }
        $allApis = [];
        foreach ($permissionModels as $permissionModel) {
            $apis = $permissionModel->apis;
            $allApis = array_merge($allApis, $apis);
        }
        return array_unique($allApis);
    }

    /**
     * API认证
     * @param $userId
     * @param $api
     * @return true
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     * @throws Exception
     */
    public function apiAuth($userId, $api){
        if (!$this->hasPermissionByApi($userId, $api)) {
            throw new Exception('无权限');
        }
        return true;
    }

    /**
     * 得到key列表
      * @param $userId
     * @return array
     */
    public function getKeys($userId){
        $roleUserHelper = new RoleUserHelper();
        $roleIds = $roleUserHelper->getRoleIds($userId);
        if(empty($roleIds)){
            return [];
        }

        $keys = PermissionModel::alias('p')
            ->join('role_permission rp', 'p.id = rp.permission_id')
            ->field('p.key')
            ->where('rp.role_id', 'in', $roleIds)
            ->orderRaw('MIN(p.sort) asc')
            ->group('p.key')
            ->column('p.key');
        return array_unique($keys);
    }

    /**
     * 是否有权限
     * @param $userId
     * @param $key
     * @return bool
     */
    public function hasPermission($userId, $key){
        $keys = $this->getKeys($userId);
        if(in_array($key, $keys)){
            return true;
        }
        return false;
    }

    /**
     * 通过api判断是否有权限
     * @param $userId
     * @param $api
     * @return bool
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function hasPermissionByApi($userId, $api)
    {
        if (empty($userId)) {
            throw new Exception('用户ID不能为空');
        }
        if ($api === '') {
            throw new Exception('接口不能为空');
        }
        $apis = $this->getApis($userId);
        if(empty($apis)){
            return false;
        }

        $api = strtolower($api);
        $apis = array_map('strtolower', $apis);
        if (in_array($api, $apis, true)) {
            return true;
        }
        return false;
    }
}
