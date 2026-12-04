<?php

namespace app\helper;

use app\model\FileModel;
use Exception;

class FileHelper
{
    /**
     * 添加文件记录
     * @param array $data
     * @return int
     * @throws Exception
     */
    public function add($data)
    {
        $fileModel = new FileModel();
        $fileModel->save($data);
        return $fileModel->id;
    }
}
