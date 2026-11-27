<?php
    require 'config.php';
    $mysql = new PDO('mysql:dbname=' . Config::DB_DATABASE . ';charset=utf8;host=' . Config::DB_HOST, Config::DB_USER, Config::DB_PASS);
    $merchant_secret = 'Ac7MKXIb4/0jY(E';

    function getIP() {
        if(isset($_SERVER['HTTP_X_REAL_IP'])) return $_SERVER['HTTP_X_REAL_IP'];
        return $_SERVER['REMOTE_ADDR'];
    }

    if (!in_array(getIP(), array('168.119.157.136', '168.119.60.227', '138.201.88.124', '178.154.197.79'))) die("hacking attempt!");

    $sign = md5($_REQUEST['MERCHANT_ID'].':'.$_REQUEST['AMOUNT'].':'.$merchant_secret.':'.$_REQUEST['MERCHANT_ORDER_ID']);

    if ($sign != $_REQUEST['SIGN']) die('wrong sign');

    //Так же, рекомендуется добавить проверку на сумму платежа и не была ли эта заявка уже оплачена или отменена

    //Оплата прошла успешно, можно проводить операцию.
    $update = $mysql->prepare("UPDATE users u JOIN projects p ON p.project_id = u.project_id SET u.balance = u.balance + ? WHERE u.steam64 = ? AND p.project_id = ?");
    $update->execute([$_REQUEST['AMOUNT'], $_REQUEST['us_account'], 2]);

    die('YES');

?>