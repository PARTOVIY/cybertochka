<?php
    print_r("test");
    $entityBody = json_decode(file_get_contents('php://input'), true);
    // file_put_contents("post.log", print_r($entityBody, true));
    // echo '0f834b59';

    $botToken="6865567568:AAElx0yJrylCxpvUq-2d6YQKJOuil-_ZOgU";
    $website="https://api.telegram.org/bot".$botToken;
    $chatId="-1001960359734";  //Receiver Chat Id

    $items = $entityBody['object']['preview_order_items'];
    $items_str = "";
    foreach($items as $item){
        $items_str .= " + <b><a href='https://vk.com/club{$entityBody['group_id']}?w=product{$item['owner_id']}_{$item['item_id']}'>{$item['item']['title']}</a></b> ({$item['quantity']})\n";
    }
    $delivery = "";
    if(mb_strlen($entityBody['object']['delivery']['address']) != 0) $delivery = " + {$entityBody['object']['delivery']['address']}\n";

    $params=[
        'chat_id'=>$chatId,
        'parse_mode'=>'HTML',
        'link_preview_options'=>json_encode(['is_disabled'=>true]),
        'message_thread_id' => 6,
        'reply_markup' => json_encode(array(
            'inline_keyboard' => array(
                array(
                    array(
                        'text' => "\xF0\x9F\x93\xA6 Собирается",
                        'callback_data' => 'collected',
                    ),
                )
            ),
        )),

        'text'=>"<b>Новая заказ из сообщества ВК! \xF0\x9F\x93\x8C</b>\n\n".
        "<code>Товары ({$entityBody['object']['items_count']})</code>\n{$items_str}\n".
        "<code>Клиент</code>\n".
        " + " . $entityBody['object']['recipient']['name'] . "\n". 
        " + {$entityBody['object']['recipient']['phone']}\n".
        " + <a href='https://vk.com/id{$entityBody['object']['user_id']}'>Ссылка на профиль ВКонтакте</a>\n\n".
        "<code>Доставка</code> [{$entityBody['object']['delivery']['type']}]\n".
        $delivery.
        "\n".
        "<code>Статус</code>\n{$entityBody['object']['payment']['status']}\n".
        "\n\n",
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

    header("HTTP/1.1 200 OK");
    echo 'ok';
?>