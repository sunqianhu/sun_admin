<?php

namespace unit\user;

use app\helper\user\DataScopeHelper;
use PHPUnit\Framework\TestCase;
use think\db\exception\DataNotFoundException;
use think\db\exception\DbException;
use think\db\exception\ModelNotFoundException;

class DataScopeTest extends TestCase
{
    /**
     * 测试访问用户
     * @return void
     * @throws DataNotFoundException
     * @throws DbException
     * @throws ModelNotFoundException
     */
    public function testAccessUser()
    {
        $dataScopeHelper = new DataScopeHelper();
        if($dataScopeHelper->canAccessUser(1, 'global_user_access', 1)){
            $this->assertTrue(true);
        }else{
            $this->assertTrue(false);
        }
    }
}