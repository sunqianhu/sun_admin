<?php

namespace app\desktop\controller\components;

use app\desktop\controller\Base;
use app\helper\user\MessageHelper;
use app\validate\IdValidate;
use Exception;
use think\exception\ValidateException;
use think\facade\Db;
use think\Response;

class PopupMessage extends Base
{
    public bool $isApiAuth = false;

    /**
     * 设置已读
     * @return Response
     */
    public function setRead()
    {
        $post = $this->request->post(['id']);

        try {
            validate(IdValidate::class)->check($post);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        $messageHelper = new MessageHelper();
        Db::startTrans();
        try{
            $messageHelper->setRead($this->request->userId, $post['id']);
            $messageHelper->sendRead($this->request->userId, $post['id']);
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('设置成功');
    }
}