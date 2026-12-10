<?php

namespace app\helper;

use app\model\MessageModel;
use think\facade\Db;
use Exception;

class MessageHelper
{
    /**
     * 添加消息并触发消息已添加事件
     * @param $userId
     * @param $title
     * @param $content
     * @param $url
     * @return int
     * @throws Exception
     */
    public function send($userId, $title, $content = '', $url = '')
    {
        if (empty($userId) || $title === '') {
            throw new Exception('接收用户和消息标题不能为空');
        }

        Db::startTrans();
        try {
            $data = [
                'user_id' => $userId,
                'title' => $title,
                'content' => $content,
                'url' => $url,
                'add_time' => time()
            ];
            $messageCrudHelper = new CrudHelper(MessageModel::class);
            $id = $messageCrudHelper->insert($data);

            $data['id'] = $id;
            event('message_add', $data);
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }

        return $id;
    }

    /**
     * 发送多用户消息
     * @param $userIds
     * @param $title
     * @param string $content
     * @param string $url
     * @return int
     * @throws Exception
     */
    public function sends($userIds, $title, $content = '', $url = '')
    {
        if (empty($userIds) || $title === '') {
            throw new Exception('消息接收用户和消息标题不能为空');
        }

        $count = 0;
        Db::startTrans();
        try {
            foreach ($userIds as $userId) {
                $this->send($userId, $title, $content, $url);
                $count ++;
            }
            Db::commit();
        }catch (Exception $exception){
            Db::rollback();
            throw $exception;
        }

        return $count;
    }
}
