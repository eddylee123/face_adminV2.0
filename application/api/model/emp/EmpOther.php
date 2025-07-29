<?php

namespace app\api\model\emp;

use think\Model;

/**
 * 员工其他信息
 */
class EmpOther extends Model
{

    protected $pk = 'id';
    // 开启自动写入时间戳字段
    protected $autoWriteTimestamp = 'datetime';
    // 定义时间戳字段名
    protected $createTime = 'create_time';
    protected $updateTime = 'update_time';

}
