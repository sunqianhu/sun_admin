<?php

namespace app\helper\department;

use app\helper\CrudHelper;
use app\model\DepartmentModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Db;

class PathHelper
{
    /**
     * 设置路径
     * @param $departmentId
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function setPath($departmentId)
    {
        $recursiveTreeDepartmentHelper = new RecursiveTreeDepartmentHelper();
        $path = $recursiveTreeDepartmentHelper->getPath($departmentId);

        $departmentCrudHelper = new CrudHelper(DepartmentModel::class);
        $departmentCrudHelper->updateById($departmentId, ['path' => $path]);
    }

    /**
     * 设置当前和子孙部门路径
     * @param $departmentId
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function setCurrentAndDescendantPath($departmentId)
    {
        $recursiveTreeDepartmentHelper = new RecursiveTreeDepartmentHelper();
        $descendantDepartmentIds = $recursiveTreeDepartmentHelper->getDescendantDepartmentIdsWithCurrentId($departmentId);

        Db::startTrans();
        try{
            foreach($descendantDepartmentIds as $descendantDepartmentId){
                $this->setPath($descendantDepartmentId);
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }
    }

    /**
     * 得到路径
     * @param $departmentId
     * @return string
     */
    public function getPath($departmentId)
    {
        return DepartmentModel::where('id', $departmentId)->value('path') ?? '';
    }
}
