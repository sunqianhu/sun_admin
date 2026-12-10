<?php

namespace app\listener\message\add;

use app\helper\CrudHelper;
use app\job\message\WebsocketSendJob;
use app\model\MessageModel;
use Exception;
use think\facade\Log;
use think\facade\Queue;

class WebsocketSendListener
{
    /**
     * 处理
     * @param int $messageId 消息ID
     * @return void
     * @throws Exception
     */
    public function handle(int $messageId): void
    {
        try {
            $messageCrudHelper = new CrudHelper(MessageModel::class);
            $message = $messageCrudHelper->selectById($messageId);
            if (empty($message)) {
                throw new Exception('没有找到系统消息');
            }

            $data = [
                'type' => 'message',
                'data' => [
                    'type' => 'message',
                    'user_ids' => [$message['user_id']],
                    'id' => $messageId,
                    'title' => $message['title'],
                    'content' => $message['content'],
                    'url' => $message['url'],
                    'add_time' => $message['add_time']
                ]
            ];
            $result = Queue::push(WebsocketSendJob::class, $data, 'message_websocket_send');
            if ($result === false) {
                throw new Exception('队列任务写入失败');
            }
        } catch (Exception $exception) {
            Log::write('WebSocket 消息推送任务入队失败，消息ID：' . $messageId . '，错误：' . $exception->getMessage(), 'message_error');
            throw $exception;
        }
    }
}
