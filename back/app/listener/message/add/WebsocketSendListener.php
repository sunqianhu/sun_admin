<?php

namespace app\listener\message\add;

use Exception;
use think\facade\Log;
use think\facade\Queue;

class WebsocketSendListener
{
    /**
     * 处理
     * @param array $data
     * @return void
     * @throws Exception
     */
    public function handle(array $data): void
    {
        if (empty($data['id']) || empty($data['user_id']) || !isset($data['title'], $data['add_time']) || $data['title'] === '') {
            throw new Exception('系统消息发送参数不完整');
        }

        $messageId = $data['id'];
        $data = [
            'type' => 'message',
            'data' => [
                'type' => 'message',
                'user_ids' => [$data['user_id']],
                'id' => $messageId,
                'title' => $data['title'],
                'content' => $data['content'] ?? '',
                'url' => $data['url'] ?? '',
                'add_time' => $data['add_time']
            ]
        ];
        try {
            $result = Queue::push(WebsocketSendListener::class, $data, 'message_websocket_send');
            if ($result === false) {
                throw new Exception('队列任务写入失败');
            }
        } catch (Exception $exception) {
            Log::write('WebSocket 消息推送任务入队失败，消息ID：' . $messageId . '，错误：' . $exception->getMessage(), 'message_error');
        }
    }
}
