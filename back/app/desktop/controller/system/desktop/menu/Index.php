<?php

namespace app\desktop\controller\system\desktop\menu;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\helper\desktop\MenuHelper;
use app\model\desktop\MenuModel;
use app\model\RoleDesktopMenuModel;
use Sunqianhu\Helper\Arr;
use think\Response;
use think\facade\Db;
use Exception;

class Index extends Base
{
    /**
     * 树得到菜单
     */
    public function getTreeMenu()
    {
        $get = $this->request->get(['name']);
        $query = MenuModel::field('id,menu_id,name,url,icon,sort');
        if (isset($get['name'])) {
            $query->where('name', 'LIKE', '%' . $get['name'] . '%');
        }
        $query->order('sort', 'asc');
        $menuModels = $query->select();
        $menus = $menuModels->toArray();

        $arr = new Arr();
        $treeMenu = $arr->toTree($menus, 'id', 'menu_id', 'children');

        return $this->getSuccessResponse('获取成功', $treeMenu);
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
        $menuHelper = new MenuHelper();
        if($menuHelper->hasChildrenMenus($id)){
            return $this->getErrorResponse('存在子菜单，不能删除');
        }

        Db::startTrans();
        try{
            $menuCrudHelper = new CrudHelper(MenuModel::class);
            $menuCrudHelper->deleteById($id);

            $roleDesktopMenuCrudHelper = new CrudHelper(RoleDesktopMenuModel::class);
            $roleDesktopMenuCrudHelper->delete(['menu_id' => $id]);

            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('删除成功');
    }
}
