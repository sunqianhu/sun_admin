<?php

namespace app\desktop\controller\system\permission;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\helper\PermissionHelper;
use app\model\PermissionModel;
use app\model\RolePermissionModel;
use Sunqianhu\Helper\Arr;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\Response;
use think\facade\Db;
use Exception;

class Index extends Base
{
    /**
     * 得到权限列表
     */
    public function getTreePermission()
    {
        $get = $this->request->get(['name', 'key']);
        $query = PermissionModel::field('id,permission_id,name,key,sort');
        if (isset($get['name'])) {
            $query->where('name', 'LIKE', '%' . $get['name'] . '%');
        }
        if (isset($get['key'])) {
            $query->where('key', 'LIKE', '%' . $get['key'] . '%');
        }
        $query->order('sort', 'asc');
        $permissionModels = $query->select();
        $permissions = $permissionModels->toArray();

        $arr = new Arr();
        $treePermission = $arr->toTree($permissions, 'id', 'permission_id', 'children');

        return $this->getSuccessResponse('获取成功', $treePermission);
    }

    /**
     * 删除
     * @return Response
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function delete(){
        $id = $this->request->post('id', 0);
        if ($id <= 0 || !is_numeric($id)) {
            return $this->getErrorResponse('id参数错误');
        }
        $permissionHelper = new PermissionHelper();
        if($permissionHelper->hasChildrenPermissions($id)){
            return $this->getErrorResponse('存在子权限不能删除');
        }

        Db::startTrans();
        try{
            $permissionCrudHelper = new CrudHelper(PermissionModel::class);
            $permissionCrudHelper->deleteById($id);

            $rolePermissionCrudHelper = new CrudHelper(RolePermissionModel::class);
            $rolePermissionCrudHelper->delete(['permission_id' => $id]);
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('删除成功');
    }
}
