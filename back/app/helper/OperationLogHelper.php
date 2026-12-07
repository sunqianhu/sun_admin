<?php

namespace app\helper;

use app\model\OperationLogModel;
use Exception;

class OperationLogHelper
{
    /**
     * 按操作时间段删除日志，包含起止时间
     * @param int $startTime
     * @param int $endTime
     * @return bool 删除记录数
     * @throws Exception
     */
    public function deleteByTimeRange($startTime, $endTime)
    {
        return OperationLogModel::whereBetween('time', [$startTime, $endTime])->delete();
    }
}
