<?php
include '../config.php';
include '../token.php';
$config = new Config();
header('Access-Control-Allow-Origin: *');
date_default_timezone_set('Asia/Yekaterinburg');
session_start();

$url = "https://billing.smartshell.gg/api/graphql";
$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . getToken()['data']['login']['access_token'],
];

$post_fields = '{
    "operationName": "clients",
    "variables": {
        "first": 10,
        "input": {
            "q": "",
            "sort": {
                "field": "total_hours",
                "direction": "DESC"
            }
        }
    },
    "query": "query clients($input: ClientsInput, $first: Int, $page: Int) { clients(input: $input, first: $first, page: $page) { data { nickname total_hours last_client_activity created_at } } }"
}';
$response = GetCurl($url,$headers,$post_fields)['data']['clients']['data'];
foreach($response as &$item){
    if(mb_strlen($item['nickname']) == 11 && is_numeric($item['nickname'])){
        $item['nickname'] = substr_replace($item['nickname'], '+7 (***) *** ', 0, -4);
    }
}
$response = [
    'me' => json_encode([]),
    'data' => $response
];
echo json_encode($response);

?>