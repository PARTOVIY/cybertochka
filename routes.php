<?php

require_once('router.php');

Router::page('/', 'booking');
Router::page('/games', 'games');
Router::page('/rating', 'rating');
Router::enable();

?>