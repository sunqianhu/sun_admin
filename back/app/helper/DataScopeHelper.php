<?php

namespace app\helper;

use app\model\data_scope\PolicyModel;
use app\model\DataScopeModel;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;

class DataScopeHelper
{
    /**
     * 得到所有数据权限及策略
     * @return array
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function getDataScopes()
    {
        return DataScopeModel::with(['policies'])
            ->field('id,name,key')
            ->order('sort', 'asc')
            ->select()
            ->toArray();
    }

    /**
     * 得到数据权限的策略ID列表
     * @param $id
     * @return array
     */
    public function getPolicyIds($id)
    {
        return PolicyModel::where('data_scope_id', $id)->column('id');
    }

}
