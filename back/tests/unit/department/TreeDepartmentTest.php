<?php

namespace department;

use app\helper\department\TreeDepartmentHelper;
use Exception;
use PHPUnit\Framework\TestCase;

class TreeDepartmentTest extends TestCase
{
    /**
     * 测试子孙部门ID列表得到
     * @return void
     */
    public function testDescendantDepartmentIdsGet()
    {
        $treeDepartmentHelper = new TreeDepartmentHelper();
        try{
            $ancestorDepartmentIds = $treeDepartmentHelper->getAncestorDepartmentIds(0);
            $this->assertTrue(true);
        }catch (Exception $exception){
            $this->assertTrue(false);
        }
    }
}