<?php
include '../config.php';
include '../token.php';
$config = new Config();
header('Access-Control-Allow-Origin: *');
date_default_timezone_set('Asia/Yekaterinburg');
session_start();

$response = [
    'approved' => true,
    'message' => 'Тестовая версия сайта.',
    'color' => 'green'
];
echo json_encode($response);

$url = "https://billing.smartshell.gg/api/graphql";
$headers = [
    'Content-Type: application/json',
    'Authorization: Bearer ' . getToken()['data']['login']['access_token'],
];
$from = $_POST['from'];
$duraction = $_POST['duraction'];
$host = $_POST['host'];
$comment = $_POST['comment'];
$dateform = new DateTimeImmutable($from);
$date = new DateTimeImmutable('now');
$to = $dateform->modify('+ '.$duraction.' hour')->format('Y-m-d H:i:s');

$post_fields = '{
    "operationName": "getBookings",
    "variables": {
        "from": "'.$from.'",
        "to": "'.$to.'",
        "hostIds": ['.$host.']
    },
    "query": "query getBookings($hostIds: [Int!], $status: String, $from: DateTime, $to: DateTime) { getBookings(hostIds: $hostIds, status: $status, from: $from, to: $to) { data { id status from to client { uuid nickname } } } }"
}';
$responsee = GetCurl($url,$headers,$post_fields);
$hosts = json_decode(file_get_contents('https://cybertochka.ru/hosts.php'), true)['hosts'];
$host = array_search($host, array_column($hosts, 'id'));

//////////////////////////////// Validation
if($dateform < $date){
    $response = [
        'approved' => false,
        'message' => 'Укажите дату и время не позже текущей',
        'color' => 'red'
    ];
    echo json_encode($response);
    return;
}
if($duraction < 1 && $duraction > 5){
    $response = [
        'approved' => false,
        'message' => 'Минимальная длительность бронирования - 1 час, максимальная - 5 часов',
        'color' => 'red'
    ];
    echo json_encode($response);
    return;
}
if($host === false){
    $response = [
        'approved' => false,
        'message' => 'Хост не найден',
        'color' => 'red'
    ];
    echo json_encode($response);
    return;
}

for($i = 0; $i < count($responsee['data']['getBookings']['data']); $i++){
    if($responsee['data']['getBookings']['data'][$i]['status'] == 'CANCELED') { 
        unset($responsee['data']['getBookings']['data'][$i]); 
    }
}
if(count($responsee['data']['getBookings']['data']) != 0){
    $response = [
        'approved' => false,
        'message' => 'Выберите свободную дату и время',
        'color' => 'red'
    ];
    echo json_encode($response);
    return;
}
//////////////////////////////// Validation

$post_fields = '{
    "operationName": "createBooking",
    "variables": {
        "input": {
            "from": "'.$from.'",
            "to": "'.$to.'",
            "hosts": ['.$hosts[$host]['id'].'],
            "comment": "Бронь с сайта. '.$comment.'",
            "client": "'.$_SESSION['user']['id'].'"
        }
    },
    "query": "mutation createBooking($input: BookingInput!) { createBooking(input: $input) { id } }"
}';
$response = GetCurl($url,$headers,$post_fields);

$response = [
    'approved' => true,
    'message' => 'Вы успешно забронировали.',
    'color' => 'green'
];
echo json_encode($response);


$botToken="5857571363:AAGADfGB3DehJqmhGKvB7wi6pAwEHxKKAmg";
$website="https://api.telegram.org/bot".$botToken;
$chatId="@cyberstatuschannel";  //Receiver Chat Id
$host = $hosts[$host];
$params=[
    'chat_id'=>$chatId,
    'parse_mode'=>'HTML',
    'text'=>"<b>Новая бронь! \xF0\x9F\x93\x8C</b>\n\n".
    "<code>Хост</code>\n{$host['alias']} (Место: {$host['position']})\n\n".
    "<code>Начало брони</code>\n$from\n\n".
    "<code>Конец брони</code>\n$to\n\n".
    "<code>Клиент</code>\n{$_SESSION['user']['nickname']} ({$_SESSION['user']['phone']})\n\n".
    "<code>Комментарий</code> $comment",
];
// 'text'=>"<b>Новая бронь! \xF0\x9F\x93\x8C</b>\n\n<code>Начало брони".str_repeat(" ", 5)."</code>\n$from\n\n<code>Конец брони</code>\n$to\n\n<code>Клиент</code>\n{$_SESSION['user']['nickname']} ({$_SESSION['user']['phone']})\n\n<code>Комментарий</code> $comment",
$ch = curl_init($website . '/sendMessage');
curl_setopt($ch, CURLOPT_HEADER, false);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, ($params));
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$result = curl_exec($ch);
curl_close($ch);
?>