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
        $result = $this->empValid->scene('leave')->check($this->Data);
        if (!$result) {
            app_exception($this->empValid->getError());
        }
        $rs = $this->normalSer->leaveHandle($this->Data['emp_id']);

        app_response(200, $rs);
    }
}