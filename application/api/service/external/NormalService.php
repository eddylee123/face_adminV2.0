<?php
namespace app\api\service\external;

use app\admin\model\Employee;
use app\api\service\BaseService;

class NormalService extends BaseService
{
    protected $empModel;

    public function __construct()
    {
        $this->empModel = new Employee();
    }

    public function leaveHandle(string $empNo)
    {
        $emp = $this->empModel->where('emp_id',$empNo)->find();
        if (empty($emp)) {
            app_exception('报名信息不存在');
        }
        $rs = $emp->delete();
        if ($rs === false) {
            app_exception('操作失败');
        }

        return ['msg'=>'操作成功'];
    }
}