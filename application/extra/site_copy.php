<?php

return array (
    'name' => '基地综合管理平台',
    'beian' => '',
    'cdnurl' => '',
    'version' => '1.0.10',
    'timezone' => 'Asia/Shanghai',
    'forbiddenip' => '',
    'languages' =>
        array (
            'backend' => 'zh-cn',
            'frontend' => 'zh-cn',
        ),
    'fixedpage' => 'dashboard',
    'configgroup' =>
        array (
            'basic' => 'Basic',
            'dictionary' => 'Dictionary',
            'system' => '参数配置',
            'emp' => '员工配置',
            'doc' => '文档配置',
        ),
    'emp_source' =>
        array (
            '合同工' => '合同工',
            '劳务工' => '劳务工',
        ),
    'org_list' =>
        array (
            13 => '槟榔城',
            '01' => '集团(万达)',
            '02' => '向家堤',
            '03' => '经开区',
            '04' => '黄家湖',
            '05' => '桃江基地',
            '06' => '邵阳基地',
            '07' => '东澳基地',
            '08' => '后安',
            '09' => '沧水铺',
        ),
    'role_status' =>
        array (
            1 => '待拍照',
            2 => '待体检',
            3 => '待报道',
        ),
    'role_view' =>
        array (
            'add' => '基础资料录入',
            'edit' => '基础资料编辑',
            'sign' => '报名',
            'photo' => '拍照',
            'exam' => '体检',
            'roles' => '权限',
        ),
    'role_urls' =>
        array (
            'photo' => '/employee/photo?emp2=%s',
            'exam' => '/employee/exam?emp2=%s',
            'roles' => '/employee/roles?emp2=%s',
        ),
    'role_params' =>
        array (
            'photo' => 'emp_id_2',
            'exam' => 'emp_id_2',
            'roles' => 'emp_id_2',
        ),
    'exam_doc06' => '<h1 style="margin-bottom: 4pt; line-height: 2; color: rgb(0, 0, 0); text-align: center;"><span style="font-family: 宋体; font-size: 36px;"><b>体检、入职通知单</b></span></h1><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-family: 宋体; font-size: 12pt;"><font face="宋体"><span style="font-size: 18px;">亲爱的</span></font><span style="font-size: 18px;">%s</span><font face="宋体"><span style="font-size: 18px;">家人</span></font><span style="font-size: 18px;">:</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><font face="宋体" style="font-family: 宋体; font-size: 12pt; text-align: center;"><span style="font-size: 18px;">欢迎您加入口味王</span></font><span style="font-family: 宋体; font-size: 18px; text-align: center;">!关于您的体检/入职手续流程安排如下：</span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 18px;"><b>体检安排：</b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><font face="宋体" style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">请于</span></font><span style="font-family: 宋体; font-size: 18px;">%s自行前往邵阳市第二人民医院分院(</span><u style="font-family: 宋体; font-size: 12pt;"><b><span style="font-size: 18px;">长城大酒店对面社会福利院9楼</span></b></u><span style="font-family: 宋体; font-size: 18px;">，服务电话:</span><u style="font-family: 宋体; font-size: 12pt;"><b><span style="font-size: 18px;">5228899</span></b></u><span style="font-family: 宋体; font-size: 18px;">)体检。(注意：必须到二人民医院分院进行体检，否则重新体检!!!)</span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><font face="宋体" style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">市内乘车路线：</span></font><u style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">33</span></u><span style="font-family: 宋体; font-size: 18px;">路、</span><u style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">802</span></u><span style="font-family: 宋体; font-size: 18px;">路、</span><u style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">101</span></u><span style="font-family: 宋体; font-size: 18px;">路坐车到</span><u style="font-family: 宋体; font-size: 12pt;"><b><span style="font-size: 18px;">社会福利院</span></b></u><span style="font-family: 宋体; font-size: 18px;">下，</span><u style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">104</span></u><span style="font-family: 宋体; font-size: 18px;">路在</span><u style="font-family: 宋体; font-size: 12pt;"><b><span style="font-size: 18px;">柏林国际站</span></b></u><span style="font-family: 宋体; font-size: 18px;">下&nbsp;</span><b style="font-family: 宋体; font-size: 12pt;"><span style="font-size: 18px;">体检套餐：□一线员工(100元)□35岁以上一线员工(118元)</span></b></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-family: 宋体; font-size: 12pt;"><b><font face="宋体"><span style="font-size: 18px;">体检注意事项：</span></font></b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 12pt; text-align: center;"><b><span style="font-size: 18px;">1、请携带本人有效二代身份证</span></b><span style="font-size: 18px;">，空腹、</span><b><span style="font-size: 18px;">留便检验(不要解大手)。</span></b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 12pt; text-align: center;"><b><span style="font-size: 18px;">2、</span></b><span style="font-size: 18px;">体检合格且工作满三个月，体检费将在第三个月工资内返还100元；</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 10.5pt;"><b><span style="font-size: 18px;">3、</span></b><span style="font-size: 18px;">体检结果及健康证由医院统一发送至公司。</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-family: 宋体; font-size: 18px;"><b>特别提醒：</b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 18px; text-align: center;"><b>1、体检不合格，则不能为您办理入职手续，体检费用自行承担。</b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><b><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 18px;">2、已办理过退休人员、与前单位未解除劳动合同或保险处于购置状态不得参加报名及入职体检，若未告知实情，所产生的相关费用及后果，须自行承担。</span></b></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><b><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 18px;">3、入职当天将进行体能测试及评估，测试未通过者不予录用，体检费需自行承担。</span></b></p><p class="MsoNormal" align="justify" style="margin-right: 0pt; margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-family: 宋体; font-size: 12pt;"><font face="宋体"><span style="font-size: 18px;"><b>入职安排：</b></span></font><span style="font-size: 18px;">请于%s</span><b><span style="font-size: 18px;">8:30</span></b><span style="font-size: 18px;">(</span><b><span style="font-size: 18px;">注意:</span></b><span style="font-size: 18px;">不能迟到，否者等下个培训日再过来)</span><u><span style="font-size: 18px;">至公司大门口集合</span></u><span style="font-size: 18px;">办理入职手续，并注意以下：</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 18px;"><b>1、体检必须合格!!!</b></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 12pt; text-align: center;"><b><span style="font-size: 18px;">2、</span></b><span style="font-size: 18px;">携带本人有效身份证及正反面复印件5张(如为退伍军人需复印退伍证)。</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 12pt;"><b><span style="font-size: 18px;">3、</span></b><span style="font-size: 18px;">蓝底一寸照片6张、黑色签字笔1支。</span></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-size: 18px;">&nbsp;&nbsp;&nbsp;&nbsp;</span><span style="font-family: 宋体; font-size: 12pt; text-align: center;"><b><span style="font-size: 18px;">4、</span></b><span style="font-size: 18px;">持本人身份证开户的建设/工商。(同一张纸复印银行卡和身份证正面。</span></span></p><p class="MsoNormal" align="justify" style="margin-right: 0pt; margin-bottom: 4pt; text-align: justify; line-height: 1.6;"><span style="font-family: 宋体; font-size: 12pt;"><font face="宋体"><span style="font-size: 18px;">温馨提示：口味王食堂为您提供免费早、中、晚餐，如需住宿的伙伴请于入职当天携带住宿用品</span></font><span style="font-size: 18px;">!军训时，建议您着运动裤、运动鞋。如果您因为特殊情况不能按时进行入职手续的办理，请来电告知：17378125080。</span></span><span style="font-family: 宋体; font-size: 11pt;"><o:p></o:p></span></p><p class="MsoNormal" align="center" style="margin-bottom: 4pt; text-align: center; line-height: 2;"><span style="font-family: 宋体; font-size: 16pt;"><b><font face="宋体"><span style="font-size: 24px;">期待您的到来</span></font><span style="font-size: 24px;">!</span></b></span><span style="font-family: 宋体; font-size: 11pt;"><o:p></o:p></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; margin-left: 297.65pt; text-align: right;"><span style="font-family: 宋体; font-size: 18px;">人力资源部</span><span style="font-family: 宋体; font-size: 11pt;"><o:p></o:p></span></p><p class="MsoNormal" align="justify" style="margin-bottom: 4pt; margin-left: 297.65pt; text-align: right;"><span style="font-family: 宋体; font-size: 18px;">%s</span></p>',
);
