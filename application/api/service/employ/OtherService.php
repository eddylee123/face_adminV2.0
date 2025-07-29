<?php
namespace app\api\service\employ;

use app\admin\model\Employee;
use app\api\model\emp\EmpOther;
use app\api\service\BaseService;

class OtherService extends BaseService
{
    protected $empModel;
    protected $otherModel;

    public function __construct()
    {
        $this->empModel = new Employee();
        $this->otherModel = new EmpOther();
    }

    const otherMap = [

    ];
    public function setOtherField($field, $value)
    {
        $row =  self::otherMap[$field] ?? [
            'show_name' => '',
            'field_name' => '',
            'field_value' => '',
        ];
        $row['field_value'] = $value;

        return $row;
    }

    public function getOtherField($empId, $field='')
    {
        $obj = $this->otherModel->where('emp_id',$empId);
        if (!empty($field)) {
            $obj->where('field_name',$field);
        }
        return $obj->select();
    }
}