<?php
// 事件定义文件
return [
    'bind'      => [
    ],

    'listen'    => [
        'AppInit'  => [],
        'HttpRun'  => [],
        'HttpEnd'  => [],
        'LogLevel' => [],
        'LogWrite' => [],
        'message_add' => [
            \app\listener\message\add\WebsocketSendListener::class
        ],
    ],

    'subscribe' => [
    ],
];
