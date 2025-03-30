<?php
namespace app\api\library\constant;

class ErrConstant
{
    const reportMsg = [
        1 => '员工未拍照，无法报道',
        2 => '体检结果未出，无法报道',
        21 => '体检不合格，无法报道',
        31 => '员工待分配车间',
        4 => '员工已报道，请勿重复操作',
    ];
}