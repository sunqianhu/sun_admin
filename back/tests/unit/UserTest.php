<?php

namespace unit;

use app\helper\UserHelper;
use Exception;
use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /**
     * 测试姓名获取
     * @return void
     */
    public function testNameGet()
    {
        $userHelper = new UserHelper();
        try{
            $name = $userHelper->getName(1);
            $this->assertTrue(true);
        }catch (Exception $exception){
            $this->assertTrue(false);
        }
    }
}