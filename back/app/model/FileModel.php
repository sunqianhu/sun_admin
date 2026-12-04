<?php

namespace app\model;

use Sunqianhu\Helper\File;
use Exception;
use think\model\relation\BelongsTo;

class FileModel extends BaseModel
{
    protected $name = 'file';

    /**
     * 上传用户
     * @return BelongsTo
     */
    public function user()
    {
        return $this->belongsTo(UserModel::class, 'user_id', 'id')
            ->field('id,name,account');
    }

    /**
     * 得到文件访问地址
     * @param $value
     * @param $data
     * @return string
     * @throws Exception
     */
    public function getUrlAttr($value, $data)
    {
        $file = new File();
        return $file->getUrl($data['path']);
    }

    /**
     * 得到可读的文件大小
     * @param $value
     * @param $data
     * @return string
     * @throws Exception
     */
    public function getReadableSizeAttr($value, $data)
    {
        $file = new File();
        return $file->getReadableSize($data['size']);
    }
}
