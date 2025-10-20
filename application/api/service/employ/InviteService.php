<?php


namespace app\api\service\employ;


use app\admin\library\Hro;
use app\admin\library\Kww;
use app\admin\model\EmpExam;
use app\admin\model\EmpFile;
use app\admin\model\EmpImg;
use app\admin\model\Employee;
use app\admin\model\Manager;
use app\api\library\Base;
use app\api\library\constant\ErrConstant;
use app\api\service\api\CommonService;
use app\api\service\BaseService;
use PhpOffice\PhpSpreadsheet\Reader\Csv;
use PhpOffice\PhpSpreadsheet\Reader\Xls;
use PhpOffice\PhpSpreadsheet\Reader\Xlsx;
use think\Db;
use think\Exception;

class InviteService extends BaseService
{
    protected $empModel;
    protected $fileModel;
    protected $examModel;
    protected $imgModel;

    public function __construct()
    {
        $this->empModel =  new Employee();
        $this->fileModel =  new EmpFile();
        $this->examModel =  new EmpExam();
        $this->imgModel =  new EmpImg();
    }

    public function empList(string $orgId, array $param)
    {
        $object = $this->initEmpModel($orgId, $param);

        $list = $object
            ->order('status,create_time', 'asc')
            ->paginate(['list_rows' => $param['page_size'], 'page' => $param['page']])
            ->toArray();

        return $list;
    }

    public function initEmpModel(string $orgId, array $param)
    {
        $object = $this->empModel
            ->field('emp_id_3,card_id,card_id_enc', true)
            ->where('org_id', $orgId)
            ->where('status', 'egt' , 0);

        if (!empty($param['emp_id'])) {
            $object->where('emp_id','like', '%'.$param['emp_id'].'%');
        }
        if (!empty($param['emp_id_2'])) {
            $object->where('emp_id_2','like', '%'.$param['emp_id_2'].'%');
        }
        if (isset($param['status']) && is_numeric($param['status'])) {
            $object->where('status', $param['status']);
        }
        if (!empty($param['emp_name'])) {
            $object->where('emp_name','like', '%'.$param['emp_name'].'%');
        }
        if (!empty($param['id_card'])) {
            $object->where('id_card', $param['id_card']);
        }
        if (!empty($param['emp_source'])) {
            $object->where('emp_source', $param['emp_source']);
        }
        if (!empty($param['tel'])) {
            $object->where('tel', $param['tel']);
        }
        if (!empty($param['sex'])) {
            $object->where('sex', $param['sex']);
        }
        if (!empty($param['come_start'])) {
            $object->where("come_date", '>=', format_time($param['come_start']));
        }
        if (!empty($param['come_end'])) {
            $object->where("come_date", '<=', format_time($param['come_end']));
        }
        if (!empty($param['kq_start'])) {
            $object->where("kq_date", '>=', format_time($param['kq_start']));
        }
        if (!empty($param['kq_end'])) {
            $object->where("kq_date", '<=', format_time($param['kq_end']));
        }
        if (!empty($param['exam_start'])) {
            $rsExam = $this->examModel
                ->where('create_time','>=', strtotime($param['exam_start']))
                ->column('emp_id_2');
            $object->whereIn('emp_id_2', array_keys($rsExam));
        }
        if (!empty($param['exam_end'])) {
            $rsExam = $this->examModel
                ->where('create_time','<=', strtotime($param['exam_end'].' 23:59:59'))
                ->column('emp_id_2');
            $object->whereIn('emp_id_2', array_keys($rsExam));
        }

        return $object;
    }

    public function empAdd(string $orgId, array $params)
    {
        if (empty($orgId)) {
            app_exception('该账号未绑定基地信息，无法新增');
        }
        try {
            $exist = $this->empModel
                ->where(['id_card' => $params['id_card']])
                ->value('id');
            if ($exist) {
                app_exception('员工信息已存在，请勿重复注册');
            }
            //黑名单查询
            $blackData = Kww::blacklist(['no'=>$params['id_card']]);
            if ($blackData['total'] > 0) {
                app_exception('黑名单用户，暂无法报名');
            }
            //旧数据比对
//            $rs = Hro::checkEmpStatus($params['id_card'], $params['id_date'], $params['id_validity']);
//            if (!in_array($rs['code'], [100, 200])) {
//                app_exception($rs['msg']);
//            }
            //生成临时工号
            $params['emp_id_2'] = $this->empModel->getTempId($orgId);
            //长期身份证设置失效日期
            $params['id_validity'] == '长期' && $params['id_validity'] = '2099-01-01';
            //更新操作步骤
            $params['status'] = 1;
            $params['org_id'] = $orgId;

            $result = $this->empModel->insert($params);
            if ($result === false) {
                app_exception('操作失败，请稍后再试');
            }

            return ['emp_id_2'=>$params['emp_id_2']];
        } catch (Exception $e) {
            app_exception($e->getMessage());
        }
    }

    public function empEdit(string $emp2, array $params)
    {
        try {
            $row = $this->empModel->where(['id_card'=>$params['id_card']])->find();
            if (!$row){
                app_exception('数据不存在');
            }
            if ($row['status'] == 0) {
                //黑名单查询
                $blackData = Kww::blacklist(['no'=>$row['id_card']]);
                if ($blackData['total'] > 0) {
                    app_exception('黑名单用户，暂无法报名');
                }
            }
            $params['is_new'] = 0;

            $result = $row->save($params);
            if ($result === false) {
                app_exception('操作失败，请稍后再试');
            }

            return ['emp_id_2'=>$emp2];
        } catch (Exception $e) {
            app_exception($e->getMessage());
        }
    }

    public function empImage(string $empId)
    {
        return $this->empModel->empImage($empId);
    }

    public function saveImage(string $emp2,array $param)
    {
        $data = [];
        !empty($param['img_url']) && $data['img_url'] = $param['img_url'];
        !empty($param['dis_img_url']) && $data['dis_img_url'] = $param['dis_img_url'];

        if (empty($data)) {
            app_exception('照片不能为空');
        }
        if (empty($emp2)) {
            app_exception('临时工号异常');
        }
        $row = $this->empModel->where(['emp_id_2'=>$emp2])->find();
        if (empty($row)) {
            app_exception('员工信息异常');
        }
        $info = $this->fileModel->where('emp_id_2', $emp2)->find();
        if (empty($info['img_url'])) {
            if (empty($param['img_url'])) {
                app_exception('照片1不能为空');
            }
        }
        //更新照片
        if (!empty($info)) {
            $rs  = $info->allowField(true)->save($data);
        } else {
            $data['emp_id_2'] = $emp2;
            $rs = $this->fileModel->allowField(true)->save($data);
        }
        if ($rs === false) {
            app_exception('上传失败');
        }
        //更新操作步骤
        $emp_info = $this->empModel->where(['emp_id_2'=>$emp2,'status'=>1])->find();
        if ($emp_info) {
            $rs1 = $emp_info->save(['status'=>2]);
            if ($rs1 === false) {
                app_exception('操作失败，请稍后再试');
            }
        }

        return $rs;
    }

    public function infoByIdCard(string $orgId,string $idCard)
    {
        $empInfo = $this->empModel->where(['id_card'=>$idCard])->find();
        return $this->empInfo($orgId, $empInfo);
    }
    public function infoByNo2(string $orgId,string $emp2)
    {
        $empInfo = $this->empModel->where(['emp_id_2'=>$emp2])->find();
        return $this->empInfo($orgId, $empInfo);
    }

    public function empInfo(string $orgId, $empInfo)
    {
        //基础信息
        if (!$empInfo){
            app_exception('数据不存在');
        }

        //人脸信息
        $img = $this->fileModel
            ->where(['emp_id_2'=>$empInfo['emp_id_2']])
            ->field('img_url,dis_img_url')
            ->find();

        //体检信息
        $exam = $this->examModel
            ->field('username,age,id_card,tel,sex,create_id,delete_time,update_time', true)
            ->where(['emp_id_2' => $empInfo['emp_id_2']])
            ->order('id desc')
            ->find();
        if (!empty($exam)) {
            $exam['username'] = $empInfo['emp_name'] ?? '';
            $exam['id_card'] = $empInfo['id_card'] ?? '';
            $exam['tel'] = $empInfo['tel'] ?? '';
            $exam['sex'] = $empInfo['sex'] ?? '';
            $exam['sex'] = $empInfo['sex'] ?? '';
            $exam['age'] = get_age($empInfo['birthday']);
        }

        //权限
        $role = [
            'kq_list' => [],
            'cs_list' => [],
        ];
        $roleConf = ConfigService::instance()->levelList($orgId);
        if ($empInfo['kq_level'] > 0) {
            $role['kq_list'] = split_param($empInfo['kq_level'], $roleConf['kq_list']);
        }
        if ($empInfo['cs_level'] > 0) {
            $role['cs_list'] = split_param($empInfo['cs_level'], $roleConf['cs_list']);
        }

        //部门编码
        $deptList = $this->empModel->getDept($orgId);
        $dept = $deptList['Data'] ?? [];

        return compact('empInfo','img','exam','role','dept');
    }

    public function empImg(string $emp2)
    {
        if (empty($emp2)) {
            app_exception('临时工号异常');
        }
        return $this->fileModel->where('emp_id_2', $emp2)->find();
    }

    public function setRole(array $params)
    {
        $emp2 = $params['emp_id_2'];
        $row = $this->empModel->where(['emp_id_2'=>$emp2])->find();
        if (!$row) {
            app_exception('数据不存在');
        }

        $data = [
            'cs_level' => -1,
            'kq_level' => -1,
            'is_new' => 0,
        ];
        if (!empty($params['cs_list'])) {
            $data['cs_level'] = array_sum($params['cs_list']);
        }
        if (!empty($params['kq_list'])) {
            $data['kq_level'] = array_sum($params['kq_list']);
        }
        $res = $row->save($data);
        if ($res === false) {
            app_exception('操作失败，请稍后再试');
        }

        return $res;
    }

    public function sign(string $idCard, string $orgId, array $params)
    {
        try {
            //基础信息
            $row = $this->empModel
                ->field('status,org_id,emp_source,emp_name')
                ->where(['id_card'=>$idCard,'status'=>0])
                ->find();
            if (empty($row)) {
                app_exception('该身份证号暂无报名信息，请核对后再试');
            }
            //黑名单查询
            $blackData = Kww::blacklist(['no'=>$idCard]);
            if ($blackData['total'] > 0) {
                app_exception('黑名单用户，暂无法报名');
            }
            if (empty($row['come_date'])) $row['come_date'] = date('Y-m-d');
            if (!empty($orgId)) {
                $params['org_id'] = $orgId;
            }
            $params['status'] = 1;

            $result = $row->allowField(true)->save($params);
            if ($result !== false) {
                return $idCard;
            } else {
                app_exception($row->getError());
            }
        } catch (Exception $e) {
            app_exception($e->getMessage());
        }
    }

    public function report(string $idCard, array $params)
    {
        try {
            //基础信息
            $row = $this->empModel
                ->field('id,status,org_id,emp_source,emp_name,emp_id_2')
                ->where(['id_card'=>$idCard])
                ->where('status','>', '0')
                ->order('id', 'desc')
                ->find();
            if (!$row) {
                app_exception('员工未报名');
            }
            if (!in_array($row['status'], [3])){
                $errMsg = ErrConstant::reportMsg;
                app_exception($errMsg[$row['status']] ?? '员工状态异常,请联系管理员');
            }

            $empInfo = $this->empModel->get($row['id']);
            $examInfo = $this->examModel->where(['emp_id_2'=>$row['emp_id_2']])->order('id desc')->find();

            //合同日期更新
            if (!empty($params['contract_date'])) {
                $empInfo['contract_date'] = $params['contract_date'];
                $empInfo['contract_validate'] = $params['contract_validate'];
            }
            $empData = (new Manager())->initInsert($empInfo, $examInfo, true);
            if (empty($empData['data'])) {
                app_exception($empData['errorMessage']);
            }
            //获取工号
            $params['emp_id'] = $empData['data'];
            $params['status'] = 31;
            $params['kq_date'] = date('Y-m-d');

            $emp2 = $row['emp_id_2'];
            $result = $row->allowField(true)->save($params);
            if ($result !== false) {
                //旧系统同步员工数据
//                $rs1 = $this->addOldEmp($emp2);
                //住宿通知
//                if ($empInfo['transport'] == '住宿') {
//                    $rs2 = $this->addCheckin($params, $empInfo['org_id']);
//                }
                return $idCard;
            } else {
                app_exception($row->getError());
            }
        } catch (Exception $e) {
            app_exception($e->getMessage());
        }
    }

    public function export(string $orgId, array $param)
    {
        $object = $this->initEmpModel($orgId, $param);

        $list = $object
            ->order('status,create_time', 'asc')
            ->select();
        $list = collection($list)->toArray();

        if (!empty($list)) {
            $armyList = $this->empModel->getArmyList();
            $emp2Str = "'".join("','", array_column($list, 'emp_id_2'))."'";

            //体检信息
            $query1 = "SELECT id,emp_id_2,status,cert_date,cert_validity FROM fa_emp_exam WHERE (emp_id_2,id) IN (
                SELECT emp_id_2,MAX(id) FROM fa_emp_exam WHERE emp_id_2 IN ($emp2Str) GROUP BY emp_id_2)";
            $exam = Db::query($query1);
            $examArr = array_group_by($exam, 'emp_id_2');

            $introSource = $this->empModel->introSource();

            $data = [];
            foreach ($list as $v) {
                $exam = '不合格';
                $cert_date = $cert_validity = '';

                if (!empty($examArr[$v['emp_id_2']])) {
                    $examInfo = reset($examArr[$v['emp_id_2']]);
                    $exam = $examInfo['status'] == 1 ? '合格' : '不合格';
                    $cert_date = $examInfo['cert_date'];
                    $cert_validity = $examInfo['cert_validity'];
                }

                $data[] = [
                    $v['emp_id'],
                    $v['emp_name'],
                    $v['sex'],
                    $v['id_card'],
                    $v['address'],
                    $v['age'],
                    $v['tel'],
                    $v['folk'],
                    $v['urgency_man'],
                    $v['urgency_tel'],
                    $v['urgency_relation'],
                    $v['shoe'],
                    $v['marry'],
                    $v['id_date'],
                    $v['id_validity'],
                    $v['education'],
                    $v['emp_source'],
                    $exam,
                    $v['emp_id_2'],
                    $v['position'],
                    $v['remark'],
                    $v['serv_company'],
                    $cert_date,
                    $cert_validity,
                    $armyList[$v['army']] ?? '',
                    $introSource[$v['intro_source']] ?? '',
                    $v['intro_name'],
                    $v['intro_emp_id'],
                    $v['intro_rel']
                ];
            }
            //上传excel
            $header = ['工号','姓名','性别','身份证号码','身份证住址','年龄','电话','民族','紧急联系人','紧急联系人电话','与本人关系','鞋码','婚否','身份证开始日期','身份证有效期',
                '学历','员工类型','体检结果','临时工号','意向岗位','口味王工作经验','劳务公司','健康证日期','健康证结束日期','是否退伍','招聘渠道','介绍人/单位','介绍人工号','介绍人关系'];
            return CommonService::instance()->putExcel($header, $data, '招聘人员');
        }
    }

    public function delete(string $emp2)
    {
        $rs = $this->empModel->where('emp_id_2',$emp2)->delete();
        if ($rs === false) {
            app_exception('删除失败');
        }

        return ['msg'=>'删除成功'];
    }

    public function addOldEmp(string $emp2)
    {
        //旧系统同步员工数据
        $empNew = $this->empModel
            ->where('emp_id_2',$emp2)
            ->find()
            ->toArray();
        unset($empNew['id']);
        unset($empNew['self_leave']);
        unset($empNew['sex_text']);
        unset($empNew['emp_source_text']);
        unset($empNew['marry_text']);
        $empNew = array_filter($empNew, function ($it) {
            return !empty($it);
        });
        $rs1 = Db::connect('srv_kwwsys')
            ->table('fa_employee')
            ->insert($empNew);

        return true;
    }

    public function addCheckin(array $empInfo, string $orgId)
    {
        $data = [
            'empNo' => $empInfo['emp_id'],
            'orgId' => $orgId,
            'beginTime' => strtotime($empInfo['kq_date']) * 1000,
            'endTime' => '',
            'roomType' => '',
        ];

        $rs = Base::toCheckin($data, $orgId);
        return true;
    }

    public function importEmp(string $file,  string $orgId)
    {
        $filePath = CommonService::instance()->getObject($file);

        if (!is_file($filePath)) {
            app_exception('上传文件未找到');
        }
        //实例化reader
        $ext = pathinfo($filePath, PATHINFO_EXTENSION);
        if (!in_array($ext, ['csv', 'xls', 'xlsx'])) {
            app_exception('未知的文件格式');
        }
        if ($ext === 'csv') {
            $fileO = fopen($filePath, 'r');
            $filePath = tempnam(sys_get_temp_dir(), 'import_csv');
            $fp = fopen($filePath, "w");
            $n = 0;
            while ($line = fgets($fileO)) {
                $line = rtrim($line, "\n\r\0");
                $encoding = mb_detect_encoding($line, ['utf-8', 'gbk', 'latin1', 'big5']);
                if ($encoding != 'utf-8') {
                    $line = mb_convert_encoding($line, 'utf-8', $encoding);
                }
                if ($n == 0 || preg_match('/^".*"$/', $line)) {
                    fwrite($fp, $line . "\n");
                } else {
                    fwrite($fp, '"' . str_replace(['"', ','], ['""', '","'], $line) . "\"\n");
                }
                $n++;
            }
            fclose($fileO) || fclose($fp);

            $reader = new Csv();
        } elseif ($ext === 'xls') {
            $reader = new Xls();
        } else {
            $reader = new Xlsx();
        }

        //操作条数
        $error = $success = $all = 0;

        //加载文件
        if (!$PHPExcel = $reader->load($filePath)) {
            app_exception('未知的文件格式');
        }
        $currentSheet = $PHPExcel->getSheet(0);  //读取文件中的第一个工作表
        $allRow = $currentSheet->getHighestRow(); //取得一共有多少行
        $highestColumn = $currentSheet->getHighestDataColumn();
        $headerRow = $currentSheet->rangeToArray('A' . 1 . ':' . $highestColumn . 1, NULL, TRUE, FALSE);
        $header = array_shift($headerRow); // 从结果数组中提取第一行数据作为表头

        $time = time();
        $dataArr = $errArr = [];
        for ($currentRow = 2; $currentRow <= $allRow; $currentRow++) {
            $emp_name = trim($currentSheet->getCellByColumnAndRow(1, $currentRow)->getValue());
            $education = trim($currentSheet->getCellByColumnAndRow(2, $currentRow)->getValue());
            $folk = trim($currentSheet->getCellByColumnAndRow(3, $currentRow)->getValue());
            $marry = trim($currentSheet->getCellByColumnAndRow(4, $currentRow)->getValue());
            $id_card = trim($currentSheet->getCellByColumnAndRow(5, $currentRow)->getValue());
            $tel = trim($currentSheet->getCellByColumnAndRow(6, $currentRow)->getValue());
            $address = trim($currentSheet->getCellByColumnAndRow(7, $currentRow)->getValue());
            $urgency_man = trim($currentSheet->getCellByColumnAndRow(8, $currentRow)->getValue());
            $urgency_relation = trim($currentSheet->getCellByColumnAndRow(9, $currentRow)->getValue());
            $urgency_tel = trim($currentSheet->getCellByColumnAndRow(10, $currentRow)->getValue());
            $shoe = trim($currentSheet->getCellByColumnAndRow(11, $currentRow)->getValue());
            $serv_company = trim($currentSheet->getCellByColumnAndRow(12, $currentRow)->getValue());
            $birthday = trim($currentSheet->getCellByColumnAndRow(13, $currentRow)->getValue());
            $age = trim($currentSheet->getCellByColumnAndRow(14, $currentRow)->getValue());
            $transport = trim($currentSheet->getCellByColumnAndRow(15, $currentRow)->getValue());
            $sex = trim($currentSheet->getCellByColumnAndRow(16, $currentRow)->getValue());
            $all++;

            if (!is_id_number($id_card)) {
                continue;
            }
            !empty($birthday) && $birthday = format_time($birthday);

            $rowArr = compact('emp_name', 'education', 'folk', 'marry', 'id_card', 'tel', 'address',
                'urgency_man', 'urgency_relation', 'urgency_tel', 'shoe', 'serv_company','birthday', 'age', 'transport', 'sex');

            //判断去重
            $is = $this->examModel
                ->where(['id_card'=>$id_card])
                ->where('status','=',0)
                ->value('id');

            if (!empty($is)) {
                $errArr[] = $rowArr;
                $error++;
                continue;
            }

            $status = 0;
            //生成临时工号
            $emp_id_2 = $this->empModel->getTempId($orgId);;
            $emp_source = '劳务工';
            $org_id = $orgId;
            $dataArr[] = array_merge($rowArr,compact('status','emp_id_2','emp_source','org_id'));
            $success++;
        }
        if (!empty($dataArr)) {
            $rs1 = $this->empModel->saveAll($dataArr);
            if ($rs1 === false) {
                app_exception('导入失败，请联系管理员');
            }
        }

        //删除上传文件
        unlink($filePath);

        //导出失败记录
        $errData = [];
        if (!empty($errArr)) {
//            $header = ['姓名','身份证号','手机号','鞋码'];
            $errData = CommonService::instance()->putExcel($header, $errArr, '导入失败记录');
        }

        $msg = sprintf("本次上传共%d条，成功%d条，失败%d条", $all, $success, $error);
        return array_merge(['msg'=>$msg], $errData);
        return true;

    }
}