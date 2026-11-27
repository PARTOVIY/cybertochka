<?php

include 'config.php';

function getToken(){
    $config = new Config();

    $url = "https://billing.smartshell.gg/api/graphql";
    $headers = [
        'Content-Type: application/json',
    ];
    $post_fields = '{
        "operationName": "login",
        "variables": {
            "input": {"login":"'.$config->LOGIN.'","password":"'.$config->PASSWORD.'","company_id":'.$config->CLUB_ID.'}
        },
        "query": "mutation login($input: LoginInput!) {\n  login(input: $input) {\n    access_token\n  }\n}\n"
    }';
            
    $token = GetCurl($url,$headers,$post_fields);
    return $token;

    /*if(!isset($token['data']['login']['access_token']) OR $token['data']['login']['access_token'] == '') {
        Logs("проблемы с получением Токена SmartShell", 1);
    }
        
    file_put_contents('token.php', '<?php $token = "'.$token['data']['login']['access_token'].'"; ?>');

    if (file_exists("token.php")) {
        Logs("Токен обновлен!",1); 
    } else {  
        Logs("Проблемы с созданием файла token.php",1); 
    }*/
}

function Logs($log, $die = 0) {
    $data = date('Y-m-d H:i:s')." ";
    $data .= $log;
    $data .= "\r\n";

    file_put_contents('log.txt', $data, FILE_APPEND);
    if($die == 1) die($log);
}

function GetCurl($url,$headers,$post_fields = null) {

    $ch = curl_init();
    $timeout = 15;
    curl_setopt($ch, CURLOPT_URL, $url);

    if (!empty($post_fields)) {

        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_fields);
    }

    if (!empty($headers))
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);


    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
    curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, $timeout);
    $data = curl_exec($ch);

    if (curl_errno($ch)) {
        Logs("Проблемы с curl ".curl_error($ch)." ".$url." ".var_dump($headers)." ".var_dump($post_fields), 1);
    }

    curl_close($ch);
  

    $data = json_decode($data, true);
    return  $data;
}


?>