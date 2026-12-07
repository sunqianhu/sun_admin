<?php

namespace app\desktop\controller\system\dictionary;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\helper\DictionaryHelper;
use app\model\DictionaryModel;
use app\validate\DictionaryValidate;
use app\validate\IdValidate;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\exception\ValidateException;
use think\Response;

class Edit extends Base
{
    /**
     * 初始化
     * @return Response
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function init()
    {
        $get = $this->request->get(['id'=>0]);
        try {
            validate(IdValidate::class)->check($get);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }
        $id = $get['id'];

        $dictionaryModel = DictionaryModel::field('id,type,key,value,sort')->find($id);
        if (empty($dictionaryModel)) {
            return $this->getErrorResponse('没有找到记录');
        }
        $dictionary = $dictionaryModel->toArray();

        return $this->getSuccessResponse('获取成功', $dictionary);
    }

    /**
     * 保存
     */
    public function save()
    {
        $post = $this->request->post(['id', 'type', 'key', 'value', 'sort']);

        try {
            validate(DictionaryValidate::class)->scene('edit')->check($post);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        try {
            $dictionaryCrudHelper = new CrudHelper(DictionaryModel::class);
            $dictionaryCrudHelper->updateById($post['id'], $post);

            $dictionaryHelper = new DictionaryHelper();
            $dictionaryHelper->clearCache();
        } catch (Exception $exception) {
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('修改成功');
    }
}
