<?php

namespace app;

class Msg {

    function __construct() {

    }

    public function sendSMS($mobileNumber, $message)
    {
        $isError = 0;
        $errorMessage = true;

        $token = "itvHbVz0X7s50Avbs7svjKfDGyDA33lQYMfFoxSi-JG7sT6EOt_K0GHUzsLwD1Zk";
        $brand_name = "SMSPoh";

        $data_msg = [
            "to" => $mobileNumber,
            "message" => $message,
            "sender" => $brand_name
        ];

        $ch = curl_init("https://smspoh.com/api/v2/send");
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data_msg));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $token,
            'Content-Type: application/json'
        ]);

        //Ignore SSL certificate verification
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);

        $output = curl_exec($ch);

        if(curl_errno($ch)){
            $isError = true;
            $errorMessage = curl_error($ch);
        }
        curl_close($ch);
        if($isError){
            return array('error' => 1, 'message' => $errorMessage);
        }else{
            return array('error' => 0);
        }
    }
}
