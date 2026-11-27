<?php

    header('Access-Control-Allow-Origin: *');

    $account = $_GET['account'];

    $merchant_id = 26769;
    $secret_word = 'f@$c3@u@7!D]QtN';
    $order_id = '';
    $order_amount = $_GET['sum'];
    $currency = 'RUB';
    $sign = md5($merchant_id.':'.$order_amount.':'.$secret_word.':'.$currency.':'.$order_id);
    
    echo "https://pay.freekassa.ru?m=$merchant_id&o=$order_id&oa=$order_amount&".htmlspecialchars('currency')."=$currency&us_account=$account&s=$sign";

?>