<?php

namespace app\api\controller\employ;

use app\admin\library\Kww;
use app\admin\model\Employee;

class Server
{
    protected $employ;

    public function __construct()
    {
        $this->employ = new Employee();
    }

    /**
     * 再入职补全     * @return \think\response\Json
     * DateTime: 2025/3/4 13:17
     */
    public function putEntry()
    {
        $list = $this->employ
//            ->where('status','!=', 4)
            ->select();

        $params = [];
        foreach ($list as $key => $value) {
            $entryData = Kww::getBaseInfo(['idCard'=>$value['id_card']]);
            if (!empty($entryData['data'])) {
                $params[] = [
                    'id' => $value['id'],
                    'entry_data' => $entryData['data']['empNum'] ?? '',
                ];

            }

        }

        $rs = $this->employ->saveAll($params);
        app_exception('', $rs);
        return json($rs);
    }
}