<?php
header('Access-Control-Allow-Origin: *');
include 'config.php';
include 'token.php';
$config = new Config();

########## Получаем полный список хостов
$url = "https://billing.smartshell.gg/api/graphql";
$headers = [
    'Authorization: Bearer ' . getToken()['data']['login']['access_token'],
    'Content-Type: application/json',
];
$post_fields = '{
    "operationName":"hostGroups",
    "variables":{},
    "query":"query hostGroups {hostGroups { title hosts {id group_id alias in_service position bookings { id from to client { uuid nickname }} info { processor ram video disc } coord_x coord_y client_sessions { id client { id nickname uuid deposit user_discount } started_at finished_at duration elapsed }}}}"
}';    
$hosts = GetCurl($url,$headers,$post_fields);
###################################################################


$realhosts = [
    'size_x' => 0,
    'size_y' => 0,
    'hosts' => []
];

foreach($hosts['data']['hostGroups'] as $i => $a){
    foreach($a['hosts'] as $z){
        for($r = 0; $r < count($z['bookings']); $r++){
            $time = new DateTimeImmutable($z['bookings'][$r]['from']);
            $z['bookings'][$r]['from'] = $time->format('H:i d.m.Y');
            $time = new DateTimeImmutable($z['bookings'][$r]['to']);
            $z['bookings'][$r]['to'] = $time->format('H:i d.m.Y');
        }
        $z['group'] = $a['title'];
        $realhosts['hosts'][] = $z;
    }
}

usort($realhosts['hosts'], function($a, $b) {
    return $b['coord_x'] <=> $a['coord_x'];
});
$realhosts['size_x'] = $realhosts['hosts'][0]['coord_x'] - $realhosts['hosts'][count($realhosts['hosts']) - 1]['coord_x'];

usort($realhosts['hosts'], function($a, $b) {
    return $b['coord_y'] <=> $a['coord_y'];
});
$realhosts['size_y'] = $realhosts['hosts'][0]['coord_y'] - $realhosts['hosts'][count($realhosts['hosts']) - 1]['coord_y'];

/*echo '<pre>';
print_r($realhosts);
echo '</pre>';*/

echo json_encode($realhosts);
?>