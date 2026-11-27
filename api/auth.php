<?php
include '../config.php';
include '../token.php';
$config = new Config();
header('Access-Control-Allow-Origin: *');

session_start();
$login = $_POST['login'];
$password = $_POST['password'];

if(str_contains($login, '+')){
    $login = str_replace("+", "", $login);
}
if(str_starts_with($login, '8')){
    $login = preg_replace('/8/', '7', $login, 1);
}

$url = "https://billing.smartshell.gg/api/graphql";
$headers = [
    'Content-Type: application/json',
];
$post_fields = '{
    "operationName": "login",
    "variables": {
        "input": {"login":"'. $login .'", "password":"'. $password .'", "company_id":'.$config->CLUB_ID.'}
    },
    "query": "mutation login($input: LoginInput!) {\n  login(input: $input) {\n    access_token\n  }\n}\n"
}';
        
$response = GetCurl($url,$headers,$post_fields);
if((isset($response['errors'][0]['message']) && $response['errors'][0]['message'] == 'not permitted') | isset($response['data']['login'])){
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . getToken()['data']['login']['access_token'],
    ];

    $post_fields = '{
        "operationName": "clients",
        "variables": {
            "input": {
                "q": "'.$login.'"
            }
        },
        "query": "query clients($input: ClientsInput, $first: Int, $page: Int) {\n  clients(input: $input, first: $first, page: $page) {\n    paginatorInfo {\n      count\n      currentPage\n      lastPage\n      __typename\n    }\n    data {\n      id\n      uuid\n      nickname\n      phone\n      deposit\n      last_client_activity\n      dob\n      first_name\n      last_name\n      middle_name\n      pausable_info {\n        id\n        duration\n        elapsed\n        expires_at\n        tariff {\n          title\n          __typename\n        }\n        __typename\n      }\n      roles {\n        id\n        alias\n        title\n        __typename\n      }\n      last_comment {\n        text\n        __typename\n      }\n      total_hours\n      created_at\n      banned_at\n      disabled_at\n      user_discount\n      __typename\n    }\n    __typename\n  }\n}\n"
    }';
    $response = GetCurl($url,$headers,$post_fields);

    $_SESSION['user'] = $response['data']['clients']['data'][0];
    $response = [
        'approved' => true,
        'message' => 'Вы успешно авторизовались',
        'color' => 'green'
    ];
    echo json_encode($response);
}
else
{
    if($response['errors'][0]['message'] == 'login not found'){
        $message = 'Вы указали неверный номер телефона';
    }
    elseif($response['errors'][0]['message'] == 'incorrect login or password'){
        $message = 'Вы указали неверные номер телефона или пароль';
    }
    else{
        $message = 'Произошла ошибка. Обратитесь к администратору сайта.';
    }
    $response = [
        'approved' => false,
        'message' => $message,
        'color' => 'red'
    ];
    echo json_encode($response);
}
?>