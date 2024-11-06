<?php
namespace app\api\controller\external;

use app\api\controller\BaseController;
use app\api\service\external\NormalService;
use app\api\validate\EmpValidate;

class Normal extends BaseController
{
    protected $empValid;
    protected $normalSer;

    public function __construct()
    {
        parent::_initialize();
        $this->empValid = new EmpValidate();
        $this->normalSer = new NormalService();
    }
    public function leave()
    {
        $param = $this->Data;
        if (empty($param['EMP_NO'])) {
            app_exception('工号不能为空');
        }
        $rs = $this->normalSer->leaveHandle($param['EMP_NO']);

        app_response(200, $rs);
    }
}