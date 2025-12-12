<?php

namespace app\admin\model;

use app\admin\library\Kww;


class Manager
{

    public $fieldMap = [
        'name' => '',
        'empNum' => '',
        'tmpEmpNo' => '',
        'idCard' => '',
        'education' => '',
        'ethnicity' => '',
        'contactPhone' => '',
        'hireDate' => '',
        'jobLevel' => '',
        'marriageStatus' => '',
        'orgId' => '',
        'deptId' => '',
        'status' => '',
        'storage' => true,
        'seqId' => '',
        'supHeadEmpId' => '直接上级',
        'other' => [
        ],
        'sex' => '性别',
        'address' => '家庭地址',
        'IDDepartment' => '发证机关',
        'IDValidity' => '有效期',
        'IDDate' => '发证日期',
        'Native' => '籍贯',
        'Major' => '专业',
        'Academy' => '院校',
        'Political' => '政治面貌',
        'UrgencyMan' => '紧急联系人',
        'urgencyTel' => '紧急联系电话',
        'UrgencyRelation' => '紧急联系关系',
        'PayMode' => '计薪方式',
        'AttenceMode' => '班别',
        'startTimeLD' => '合同开始日期',
        'endTimeLD' => '合同终止日期',
        'startTimeJKZ' => '健康证办理日',
        'endTimeJKZ' => '健康证到期日',
        'TryDate' => '转正日期',
        'KQDate' => '考勤日期',
        'charityFund' => '爱心基金标准',
        'IsTry' => '工种',
        'Email' => '邮箱',
        'position' => '',
        'transport' => '交通方式',
        'empSource' => '员工来源',
        'Station' => '职务',
        'introducer' => '介绍人工号',
        'introducerUser' => '介绍人姓名',
        'introducerdept' => '介绍人部门',
        'introducerRemark' => '介绍人说明',
        'workExperience' => '工作经验',
        'empType' => '工作经验',
    ];

    /**
     * 新增正式工
     * @param $info
     * @param $exam
     * @param bool $api
     * @return array|bool|mixed
     * DateTime: 2025/4/8 17:06
     */
    public function initInsert($info, $exam=array(), bool $api=false)
    {

        $base = [
            'name' => $info['emp_name'],
            'empNum' => $info['emp_id'],
            'tmpEmpNo' => $info['emp_id_2'],
            'idCard' => $info['id_card'],
            'education' => $info['education'],
            'ethnicity' => $info['folk'],
            'contactPhone' => $info['tel'],
            'hireDate' => time() * 1000,
            'jobLevel' => '一线员工',
            'marriageStatus' => $this->getMarry($info['marry']),
            'orgId' => $info['org_id'],
            'deptId' => $info['dept_id'],
//            'status' => 'FORMAL',
            'status' => 'ON_TRIAL', //报道后为试用期
            'empType' => $info['emp_source'] == '合同工' ? '正式工' : $info['emp_source'],
            'storage' => true,
            'seqId' => 1,
            'supHeadEmpId' => $info['org_id'] == '06' ? 'EA05240506090702998803' : '', //邵阳默认直接上级
        ];

        $other = [
            'sex' => $info['sex'],
            'address' => $info['address'],
            'IDDepartment' => $info['id_department'],
            'IDValidity' => $info['id_validity'],
            'IDDate' => $info['id_date'],
            'Native' => $info['native_place'],
            'Major' => '',
            'Academy' => '',
            'Political' => $info['stand'],
            'UrgencyMan' => $info['urgency_man'],
            'urgencyTel' => $info['urgency_tel'],
            'UrgencyRelation' => $info['urgency_relation'],
            'PayMode' => '',
            'AttenceMode' => '',
            'startTimeLD' => $info['contract_date'],
            'endTimeLD' => $info['contract_validate'],
            'startTimeJKZ' => $exam['cert_date'] ?? '',
            'endTimeJKZ' => $exam['cert_validity'] ?? '',
            'TryDate' => '',
            'KQDate' => '',
            'charityFund' => '',
            'IsTry' => '',
            'Email' => '',
            'position' => '',
            'transport' => $info['transport'],
            'empSource' => '',
            'Station' => '',
            'introducer' => $info['intro_emp_id'],
            'introducerUser' => $info['intro_name'],
            'introducerdept' => '',
            'introducerRemark' => '',
            'workExperience' => $info['work_exp'],
        ];

        $base['other'] = $this->postOtherField($other);
        if ($api) {
            //接口内网新增
            $base['orgId'] = Kww::orgMap[$info['org_id']] ?? '5';
            unset($base['empNum']);
            unset($base['deptId']);
            return Kww::saveGetId($base);
        } else {
            $rs = Kww::modify($base);
            if ($rs['success'] == true) {
                //住宿队列通知
//            if ($info['transport'] == '住宿') {
//                DormMq::producer([
//                    'emp_id' => $info['emp_id'],
//                    'emp_name' => $info['emp_name'],
//                    'kq_date' => $info['kq_date'],
//                ]);
//            }
                return true;
            }
            return false;
        }
    }


    private function getMarry($state)
    {
        $marry = '';
        if ($state == '未婚') {
            $marry = 'UNMARRIED';
        } elseif ($state == '已婚') {
            $marry = 'MARRIED';
        } elseif ($state == '离婚') {
            $marry = 'DIVORCE';
        }
        return $marry;
    }

    public function postOtherField($otherArr)
    {
        $other = [];
        foreach ($otherArr as $k=>$v) {
            if (empty($v)) continue;
            if (empty($this->fieldMap[$k])) continue;

            $other[] = [
                'field_label' => $this->fieldMap[$k],
                'field_name' => $k,
                'field_value' => $v,
            ];
        }

        return $other;
    }

}
