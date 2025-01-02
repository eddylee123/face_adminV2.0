<?php

namespace app\api\controller\employ;

use app\admin\model\Employee;
use app\api\controller\BaseController;

class Server extends BaseController
{
    protected $empModel;

    public function __construct()
    {
        parent::_initialize();
        $this->empModel = new Employee();
    }
    public function upBirth()
    {
        $upMap = [];
        $list = $this->empModel->field('id,id_card')
            ->limit(501,500)->order('id desc')->select();
        foreach ($list as $val) {
            $id_card = $val['id_card'];
            $card = substr($id_card, 6, 8);
            $birth = date('Y-m-d', strtotime($card));
            $upMap[] = [
                'id' => $val['id'],
                'birthday' => $birth
            ];
        }
//        var_dump($upMap);exit();

        if ($upMap) {
            $this->empModel->saveAll($upMap);
        }
    }
}