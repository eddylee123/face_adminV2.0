<?php


namespace app\api\library;


use think\Env;

class Base
{
    public static function toCheckin(array $param, string $orgId)
    {
        if (Env::get('app.master')) {
            $url = "http://10.245.0.23:8810/external/normal/toCheckin";
        } else {
            $url = "http://10.254.30.36:8810/external/normal/toCheckin";
        }
        $body = [
            "traceId" => "619fecbd-6849-4cd9-a12b-4be4c1aaac49",
            "userInfo" => [
                'orgCode' => $orgId
            ],
            "data" => json_encode($param)
        ];
        $rs = curl_request($url, 'POST', $body);

        $data = [];
        if ($rs) {
            $data = json_decode($rs, true);
        }

        return $data;
    }
}