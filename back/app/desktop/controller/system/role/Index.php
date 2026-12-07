<?php

namespace app\desktop\controller\system\role;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\helper\user\DataScopeHelper;
use app\model\RoleDesktopMenuModel;
use app\model\RoleDesktopRouteModel;
use app\model\RoleModel;
use app\model\RolePermissionModel;
use app\model\RolePolicyModel;
use app\model\UserRoleModel;
use app\validate\PaginationValidate;
use Exception;
use think\exception\ValidateException;
use think\facade\Db;
use think\Response;

class Index extends Base
{
    /**
     * 得到分页
     */
    public function getPaginate()
    {
        $get = $this->request->get(['name' => '', 'size' => '30', 'page' => '1']);

        try {
            validate(PaginationValidate::class)->check($get);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        $query = RoleModel::field('id,name');
        if ($get['name'] !== '') {
            $query->where('name', 'LIKE', '%' . $get['name'] . '%');
        }
        $query->order('id', 'asc');
        $paginateObject = $query->paginate([
            'list_rows' => $get['size'],
            'page' => $get['page'],
        ]);
        $paginate = $paginateObject->toArray();

        return $this->getSuccessResponse('获取成功', $paginate);
    }

    /**
     * 删除
     * @return Response
     */
    public function delete(){
        $id = $this->request->post('id', 0);
        if ($id <= 0 || !is_numeric($id)) {
            return $this->getErrorResponse('id参数错误');
        }

        Db::startTrans();
        try{
            $roleCrudHelper = new CrudHelper(RoleModel::class);
            $roleCrudHelper->deleteById($id);

            $rolePermissionCrudHelper = new CrudHelper(RolePermissionModel::class);
            $rolePermissionCrudHelper->delete(['role_id' => $id]);

            $roleDesktopMenuCrudHelper = new CrudHelper(RoleDesktopMenuModel::class);
            $roleDesktopMenuCrudHelper->delete(['role_id' => $id]);

            $roleDesktopRouteCrudHelper = new CrudHelper(RoleDesktopRouteModel::class);
            $roleDesktopRouteCrudHelper->delete(['role_id' => $id]);

            $rolePolicyCrudHelper = new CrudHelper(RolePolicyModel::class);
            $rolePolicyCrudHelper->delete(['role_id' => $id]);

            $userRoleCrudHelper = new CrudHelper(UserRoleModel::class);
            $userRoleCrudHelper->delete(['role_id' => $id]);

            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        $dataScopeHelper = new DataScopeHelper();
        $dataScopeHelper->clearCache();

        return $this->getSuccessResponse('删除成功');
    }
}
