<?php

namespace app\desktop\controller;

use Exception;
use Sunqianhu\Helper\File;
use app\helper\CrudHelper;
use app\model\FileModel;
use app\validate\FileUploadValidate;
use think\exception\ValidateException;
use think\facade\Filesystem;
use think\Response;

class FileUpload extends Base
{
    public bool $isApiAuth = false;
    private $allowModules = ['rich_editor', 'system_logo'];

    /**
     * 上传
     * @return Response
     * @throws Exception
     */
    public function upload()
    {
        $requestFiles = $this->request->file();
        $module = $this->request->post('module', ''); //权限

        try {
            validate(FileUploadValidate::class)->check($requestFiles);
        } catch (ValidateException $exception) {
            return $this->getErrorResponse($exception->getError());
        }
        if (!in_array($module, $this->allowModules)) {
            return $this->getErrorResponse('模块文件夹不支持上传');
        }

        $requestFile = $requestFiles['file'];
        try{
            $path = Filesystem::putFile($module, $requestFile);
        }catch (Exception $exception){
            return $this->getErrorResponse($exception->getMessage());
        }

        $file = new File();
        $path = str_replace('\\', '/', $path);
        $url = $file->getUrl($path);

        $data = [
            'name' => $requestFile->getOriginalName(),
            'module' => $module,
            'type' => $requestFile->getOriginalMime(),
            'ext' => $requestFile->getOriginalExtension(),
            'size' => $requestFile->getSize(),
            'path' => $path,
            'url' => $url
        ];
        try{
            $fileCrudHelper = new CrudHelper(FileModel::class);
            $data['id'] = $fileCrudHelper->insert([
                'user_id' => $this->request->userId,
                'name' => $data['name'],
                'module' => $data['module'],
                'size' => $data['size'],
                'ext' => $data['ext'],
                'type' => $data['type'],
                'path' => $path,
                'add_time'=>time()
            ]);
        }catch (Exception $exception){
            Filesystem::delete($path);
            return $this->getErrorResponse($exception->getMessage());
        }
        return $this->getSuccessResponse("上传成功", $data);
    }
}
