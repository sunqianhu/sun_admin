<?php

namespace app\desktop\controller\system\message;

use app\desktop\controller\Base;
use app\model\MessageModel;
use app\helper\user\MessageHelper;
use app\validate\PaginationValidate;
use Exception;
use think\exception\ValidateException;
use think\facade\Db;
use think\Response;

class Index extends Base
{
    public bool $isApiAuth = false;

    /**
     * 得到分页
     */
    public function getPaginate()
    {
        $get = $this->request->get(['times' =>[], 'size' => '30', 'page' => '1']);

        try {
            validate(PaginationValidate::class)->check($get);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        $query = MessageModel::field('id, add_time,title,url,content,is_read');
        if (!empty($get['times']) && count($get['times']) == 2) {
            $query->whereBetweenTime('add_time', intval($get['times'][0]), intval($get['times'][1]));
        }
        $query->where('user_id', $this->request->userId)
            ->order('id', 'desc');
        $paginateObject = $query->paginate([
            'list_rows' => $get['size'],
            'page' => $get['page'],
        ]);
        $paginate = $paginateObject->toArray();

        return $this->getSuccessResponse('获取成功', $paginate);
    }

    /**
     * 设置全部已读
     * @return Response
     */
    public function setAllRead()
    {
        $messageHelper = new MessageHelper();
        Db::startTrans();
        try{
            $messageHelper->setAllRead($this->request->userId);
            $messageHelper->sendAllRead($this->request->userId);
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('设置成功');
    }
}
