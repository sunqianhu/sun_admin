<?php
declare (strict_types = 1);

namespace app\command;

use app\helper\MessageHelper;
use think\console\Command;
use think\console\Input;
use think\console\Output;

class Test extends Command
{
    protected function configure()
    {
        // 指令配置
        $this->setName('test')
            ->setDescription('the test command');
    }

    protected function execute(Input $input, Output $output)
    {
        $messageHelper = new MessageHelper();
        $id = $messageHelper->send(1, '消息标题', '消息内容', 'https://www.baidu.com');
        $output->writeln('消息已添加，ID：' . $id);
    }
}
