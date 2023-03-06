<?php

namespace App\Helpers;

use \stdClass;
use Config;
use DateTimeZone;

trait Curl
{


    public static function curl($task, $method, $cookie, $data, $header)
    {
        $res = new stdClass();
        $res->responseCode = '';
        $res->error = '';
        $header[] = "Cookie: " . $cookie;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, Config::get('constants.Constants.host') . $task);
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_HEADER, 1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);

        if ($method == 'POST' || $method == 'PUT' || $method == 'DELETE') {
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
        }

        curl_setopt($ch, CURLOPT_HTTPHEADER, $header);
        $data = curl_exec($ch);

        $size = curl_getinfo($ch, CURLINFO_HEADER_SIZE);

        if (preg_match('/^Set-Cookie:\s*([^;]*)/mi', substr($data, 0, $size), $c) == 1) session(['cookie' => $c[1]]);
        $res->response = substr($data, $size);

        if (!curl_errno($ch)) {
            $res->responseCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        } else {
            $res->responseCode = 400;
            $res->error = curl_error($ch);
        }

        curl_close($ch);
        return $res;
    }
}