<?php

namespace app\desktop\controller\system\user;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\model\UserModel;
use app\model\UserRoleModel;
use app\helper\UserHelper;
use Sunqianhu\Helper\IdsValidator;
use app\validate\UserValidate;
use Exception;
use Exception;
use think\facade\Db;

class Add extends Base
{
    /**
     * 保存
     */
    public function save()
    {
        $post = $this->request->post(['account', 'password', 'name', 'phone', 'department_id', 'role_ids', 'status']);

        try {
            validate(UserValidate::class)->scene('add')->check($post);
            $idsValidator = new IdsValidator();
            $idsValidator->check('角色', $post['role_ids']);
        } catch (Exception $exception) {
            return $this->getErrorResponse($exception->getMessage());
        }
        $userModel = UserModel::where('account', $post['account'])->find();
        if (!empty($userModel)) {
            return $this->getErrorResponse('此账号已经存在');
        }

        Db::startTrans();
        try{
            $post['password'] = password_hash($post['password'], PASSWORD_DEFAULT);
            $userCrudHelper = new CrudHelper(UserModel::class);
            $id = $userCrudHelper->insert($post);

            if (!empty($post['role_ids'])) {
                $userRoleCrudHelper = new CrudHelper(UserRoleModel::class);
                foreach ($post['role_ids'] as $roleId){
                    $userRoleCrudHelper->insert([
                        'user_id' => $id,
                        'role_id' => $roleId
                    ]);
                }
            }

            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('添加成功');
    }
}
