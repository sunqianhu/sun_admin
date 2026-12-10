<?php

namespace app\job\message;

use app\helper\message\WebsocketHelper;
use Exception;
use think\facade\Log;
use think\queue\Job;

class WebsocketSendJob
{
    /**
     * 消费队列
     * @throws Exception
     */
    public function fire(Job $job, $data)
    {
        if (empty($data) || !isset($data['type']) || !isset($data['data'])) {
            throw new Exception('消息任务数据不完整');
        }

        $data = $data['data'];
        switch ($data['type']) {
            case 'message':
                $this->sendMessage($data);
                break;
            case 'read':
                $this->sendRead($data);
                break;
            case 'all_read':
                $this->sendAllRead($data);
                break;
            default:
                throw new Exception('未知的消息类型');
        }
        $job->delete();
    }

    public function failed($data, $exception)
    {
        $message = '消息任务执行失败：' . $exception->getMessage();
        $message .= '，任务数据：' . json_encode($data, JSON_UNESCAPED_UNICODE);
        Log::write($message, 'message_error');
    }

    /**
     * 发送消息
     * @param $data
     * @return void
     * @throws Exception
     */
    public function sendMessage($data)
    {
        if (empty($data['id']) || !isset($data['add_time'])) {
            throw new Exception('消息推送任务缺少已入库消息数据');
        }
        $userIds = $data['user_ids'];
        unset($data['user_ids']);
        $websocketHelper = new WebsocketHelper();
        $websocketHelper->send($userIds, $data);
    }

    /**
     * 发送已读
     * @param $data
     * @return void
     * @throws Exception
     */
    public function sendRead($data)
    {
        if(empty($data['user_id']) || empty($data['id'])){
            throw new Exception('用户ID或消息ID不能为空');
        }
        $userId = $data['user_id'];
        $id = $data['id'];
        $data = [
            'type' => 'read',
            'id' => $id
        ];
        $websocketHelper = new WebsocketHelper();
        $websocketHelper->send([$userId], $data);
    }

    /**
     * 发送全部已读
     * @param $data
     * @return void
     * @throws Exception
     */
    public function sendAllRead($data)
    {
        if(empty($data['user_id'])){
            throw new Exception('用户ID不能为空');
        }
        $userId = $data['user_id'];
        $data = [
            'type' => 'all_read'
        ];
        $websocketHelper = new WebsocketHelper();
        $websocketHelper->send([$userId], $data);
    }
}
