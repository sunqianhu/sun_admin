<?php

namespace app\desktop\controller\system\file;

use app\desktop\controller\Base;
use app\model\FileModel;
use app\validate\PaginationValidate;
use think\db\exception\DbException;
use think\exception\ValidateException;
use think\Response;

class Index extends Base
{
    /**
     * 得到分页
     * @return Response
     * @throws DbException
     */
    public function getPaginate()
    {
        $get = $this->request->get(['name' => '', 'module' => '', 'ext' => '', 'path' => '', 'user_keyword' => '', 'size' => '30', 'page' => '1']);

        try {
            validate(PaginationValidate::class)->check($get);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }

        $query = FileModel::alias('f')
            ->leftJoin('user u', 'f.user_id = u.id')
            ->with(['user'])
            ->field('f.id,f.user_id,f.name,f.module,f.size,f.ext,f.type,f.path,f.add_time');
        if ($get['name'] !== '') {
            $query->where('f.name', 'LIKE', '%' . $get['name'] . '%');
        }
        if ($get['module'] !== '') {
            $query->where('f.module', 'LIKE', '%' . $get['module'] . '%');
        }
        if ($get['ext'] !== '') {
            $query->where('f.ext', $get['ext']);
        }
        if ($get['path'] !== '') {
            $query->where('f.path', 'LIKE', '%' . $get['path'] . '%');
        }
        if ($get['user_keyword'] !== '') {
            $query->where('u.name|u.account', 'LIKE', '%' . $get['user_keyword'] . '%');
        }
        $query->order('f.id', 'desc')
            ->append(['url', 'readable_size']);
        $paginateObject = $query->paginate([
            'list_rows' => $get['size'],
            'page' => $get['page'],
        ]);
        $paginate = $paginateObject->toArray();

        return $this->getSuccessResponse('获取成功', $paginate);
    }
}
