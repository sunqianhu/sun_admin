<?php

namespace app\helper\user;

use app\model\MessageModel;
use Exception;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;
use think\facade\Queue;

class MessageHelper
{
    /**
     * 得到未读数
     * @param $userId
     * @return int
     */
    public function getNoReadCount($userId)
    {
        return MessageModel::where('user_id', $userId)
            ->where('is_read', 0)
            ->count();
    }

    /**
     * 设置已读
     * @param $userId
     * @param $id
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     * @throws Exception
     */
    public function setRead($userId, $id)
    {
        $messageModel = MessageModel::where('user_id', $userId)
            ->where('id', $id)
            ->find();
        if (empty($messageModel)) {
            throw new Exception('没有找到记录');
        }
        $messageModel->save(['is_read' => 1, 'read_time' => time()]);
    }

    /**
     * 发送已读
     * @param $userId
     * @param $id
     * @return void
     * @throws Exception
     */
    public function sendRead($userId, $id)
    {
        $data = [
            'type' => 'read',
            'data' => [
                'type' => 'read',
                'user_id' => $userId,
                'id' => $id
            ]
        ];
        Queue::push('app\job\message\WebsocketSendJob', $data, 'message_websocket_send');
    }

    /**
     * 设置全部已读
     * @param $userId
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function setAllRead($userId)
    {
        $messageModels = MessageModel::where('user_id', $userId)
            ->select();
        if ($messageModels->isEmpty()) {
            return;
        }
        $messageModels->update(['is_read' => 1, 'read_time' => time()]);
    }

    /**
     * 发送全部已读
     * @param $userId
     * @return void
     */
    public function sendAllRead($userId)
    {
        $data = [
            'type' => 'read',
            'data' => [
                'type' => 'all_read',
                'user_id'=>$userId
            ]
        ];
        Queue::push('app\job\message\WebsocketSendJob', $data, 'message_websocket_send');
    }
}