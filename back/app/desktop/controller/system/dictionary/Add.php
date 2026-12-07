<?php

namespace app\desktop\controller\system\dictionary;

use app\desktop\controller\Base;
use app\helper\CrudHelper;
use app\helper\DictionaryHelper;
use app\model\DictionaryModel;
use app\validate\DictionaryValidate;
use Exception;
use think\exception\ValidateException;

class Add extends Base
{
    /**
     * 保存
     */
    public function save()
    {
        $post = $this->request->post(['type', 'key', 'value', 'sort']);

        try {
            validate(DictionaryValidate::class)->scene('add')->check($post);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        try {
            $dictionaryCrudHelper = new CrudHelper(DictionaryModel::class);
            $dictionaryCrudHelper->insert($post);

            $dictionaryHelper = new DictionaryHelper();
            $dictionaryHelper->clearCache();
        } catch (Exception $exception) {
            return $this->getErrorResponse($exception->getMessage());
        }

        return $this->getSuccessResponse('添加成功');
    }
}
