<?php
    include 'config.php';
    $dynamic = new Config();
?>
<!doctype html>
<html lang="ru" class="h-100">
  <head>
    <?php require_once 'views/components/head.php'; ?>

    <link href="css/error.css" rel="stylesheet">
    <title><?php echo $dynamic->PROJECT_NAME; ?> Бронирование</title>
  </head>
  <body class="d-flex text-center text-white">

    <div class="errorcontent">
        <h1>Страница не найдена!</h1>
        <a href="https://cybertochka.ru" class="text-decoration-none backbooking">Вернуться на страницу бронирования</a>
    </div>

    <footer>
        <a href="https://vk.com/altcommand" class="text-decoration-none watermark">
        Сайт разработан <span>ALT:IT</span>
        </a>
    </footer>

    <div id="vk_community_messages"></div>
    <script type="text/javascript">
      VK.Widgets.CommunityMessages("vk_community_messages", 187076268, {disableButtonTooltip: 1, disableExpandChatSound: 1});
    </script>
  </body>
</html>