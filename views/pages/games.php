<?php
    include 'config.php';
    $dynamic = new Config();
?>
<!doctype html>
<html lang="ru" class="h-100">
  <head>
    <?php require_once 'views/components/head.php'; ?>

    <link href="css/cover.css" rel="stylesheet">
    <link href="css/games.css" rel="stylesheet">
    <title><?php echo $dynamic->PROJECT_NAME; ?> Игры</title>
  </head>
  <body class="d-flex text-center text-white bg-dark <?php echo isset($_SESSION['user']) ? 'authorized' : 'unauthorized'; ?>">



    <div class="preloader">
        <img src="images/loader.gif" class="preloader__image" />
    </div>

    <header>
      <div class="leftsideheader">
        <h1 class="logo">КИБЕР <span class="logored">•</span></h1>
        <nav id="navbarheader" class="nav nav-masthead justify-content-center">
          <a class="nav-link" aria-current="page" href="/">Бронирование</a>
          <a class="nav-link" aria-current="page" href="/rating">Рейтинг</a>
          <a class="nav-link active" aria-current="page" href="/games">Игры</a>
        </nav>
      </div>
      <div class="usercontent">
          <div class="phoneclub">
              <img src="images/phone.png" />
              <p class="phone">+7 (919) 315-82-91</p>
          </div>
          <?php if(!isset($_SESSION['user'])) { ?>
           <button type="button" class="btn btn-outline-light" data-bs-toggle="modal" data-bs-target="#modalSignin">Авторизоваться</button>
          <? } else { ?>
            <button type="button" class="btn btn-primary booking" data-bs-toggle="modal" data-bs-target="#modalSignin" hidden>Забронировать</button>
            <a href="api/logout.php" class="text-decoration-none"><button type="button" class="btn btn-outline-light">Выйти</button></a>
            <div class="profile">
              <div class="username">
                <img src="images/user.png" alt="" class="user-icon" />
                <p class="userauthtext"><?php echo $_SESSION['user']['nickname']; ?></p>
              </div>
              <div class="userbalance">
                <img src="images/money.png" alt="" class="money-icon" />
                <span id="balance"><?php echo $_SESSION['user']['deposit']; ?> RUB</span>  
              </div>
            </div>
          <? } ?>
      </div>
    </header>


    <section id="games">
      <content>
        <div class="gameaction">
          <button type="button" class="btn btn-primary" onclick="UpdateGames('GAME')">Игры</button>
          <button type="button" class="btn btn-secondary" onclick="UpdateGames('APPLICATION')">Программы</button>
          <button type="button" class="btn btn-outline-primary">Добавить игру</button>
        </div>
        <div class="gamesgrid">
        </div>
      </content>
    </section>

    <?php require_once 'views/components/footer.php'; ?>

    <div id="vk_community_messages"></div>
    <script type="text/javascript">
      VK.Widgets.CommunityMessages("vk_community_messages", 187076268, {disableButtonTooltip: 1, disableExpandChatSound: 1});
    </script>

    <?php include 'modals/auth.php'; ?>
    <?php include 'toasts/toasts.php'; ?>
    
    <script src="https://cdn.jsdelivr.net/npm/marked/marked.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.10.2/dist/umd/popper.min.js" integrity="sha384-7+zCNj/IqJ95wo16oMtfsKbZ9ccEh31eOz1HGyDuCQ6wgnyJNSYdrPa03rtR1zdB" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.min.js" integrity="sha384-QJHtvGhmr9XOIpI6YVutG+2QOK9T+ZnN4kzFN1RtK3zEFEIsxhlmWl5/YESvpZ13" crossorigin="anonymous"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="js/frontend.js" type="text/javascript" crossorigin="anonymous"></script>
    <script src="js/games.js" type="text/javascript" crossorigin="anonymous"></script>
  </body>
</html>