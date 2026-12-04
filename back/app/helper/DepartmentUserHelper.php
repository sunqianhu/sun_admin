<?php

namespace app\helper;

use app\model\UserModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Cache;

class DepartmentUserHelper
{
    /**
     * 得到用户列表
     * @param $departmentId
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getUsers($departmentId){
        $userModels = UserModel::field('id,name,department_id')
            ->where('department_id', $departmentId)
            ->select();
        return $userModels->toArray();
    }

    /**
     * 是否存在用户
     * @param $departmentId
     * @return bool
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function isExistUsers($departmentId)
    {
        $userModel = UserModel::field('id')
            ->where('department_id', $departmentId)
            ->limit(0,1)
            ->find();
        if(empty($userModel)){
            return false;
        }
        return true;
    }

    /**
     * 得到部门id
     * @param $userId
     * @return int
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     * @throws Exception
     */
    public function getDepartmentId($userId)
    {
        $cacheKey = 'department_user_department_id_get_'.$userId;
        $cacheTtl = 600;
        $departmentId = Cache::get($cacheKey);
        if ($departmentId !== null) {
            return $departmentId;
        }

        $userModel = UserModel::field('department_id')->find($userId);
        if(empty($userModel)){
            throw new Exception('没有找到用户记录');
        }
        $departmentId = $userModel->department_id;
        Cache::set($cacheKey, $departmentId, $cacheTtl);

        return $departmentId;
    }

    /**
     * 获取基本的部门信息
     * @param $userId
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getBaseDepartment($userId)
    {
        $departmentId = $this->getDepartmentId($userId);
        $departmentHelper = new DepartmentHelper();
        return $departmentHelper->getBaseDepartment($departmentId);
    }

    /**
     * 清除用户部门缓存
     * @param $userId
     * @return void
     */
    public function clearCache($userId)
    {
        Cache::delete('department_user_department_id_get_'.$userId);
    }
}
