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
    "operationName": "shortcuts",
    "variables": {},
    "query": "query shortcuts { shortcuts { id type title sort main_picture sort only_for_registered age_rating } }"
}';
$response = GetCurl($url,$headers,$post_fields);

echo json_encode($response);
?>