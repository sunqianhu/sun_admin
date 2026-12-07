<?php

namespace app\helper;

use app\model\UserModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;

class UserHelper
{
    /**
     * 得到id
     * @param $name
     * @return string
     * @throws Exception
     */
    public function getId($name)
    {
        $userModel = UserModel::field('id')
            ->where('name', $name)
            ->find();
        if(empty($userModel)){
            throw new Exception('没有找到用户记录');
        }
        return $userModel->id;
    }

    /**
     * 得到姓名
     * @param $id
     * @return string
     * @throws Exception
     */
    public function getName($id)
    {
        $userModel = UserModel::field('name')->find($id);
        if(empty($userModel)){
            throw new Exception('没有找到用户记录');
        }
        return $userModel->name;
    }

    /**
     * 获取基础用户信息
     * @param $id
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getBaseUser($id)
    {
        $userModel = UserModel::field('id,name,account,phone,department_id')->find($id);
        if(empty($userModel)){
            throw new Exception('没有找到用户记录');
        }
        return $userModel->toArray();
    }
}
