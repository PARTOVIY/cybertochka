<?php
    include 'config.php';
    $dynamic = new Config();
?>
<!doctype html>
<html lang="ru" class="h-100">
  <head>
    <?php require_once 'views/components/head.php'; ?>

    <link href="css/cover.css" rel="stylesheet">
    <link href="css/rating.css" rel="stylesheet">
    <title><?php echo $dynamic->PROJECT_NAME; ?> Рейтинг</title>
  </head>
  <body class="d-flex text-center text-white bg-dark <?php echo isset($_SESSION['user']) ? 'authorized' : 'unauthorized'; ?>">

    <?php require_once 'views/components/preloader.php'; ?>
    <?php require_once 'views/components/header.php'; ?>


    <section id="rating">
      <content>
        <div class="mystats">
          <p>Моя статистика</p>
          <hr />
        </div>
        <div class="ratingtable">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Пользователь</th>
                        <th>Зарегистрировался</th>
                        <th>Последний визит</th>
                        <th>Активность</th>
                    </tr>
                </thead>
                <tbody>
                </tbody>
            </table>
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
    <script src="js/rating.js" type="text/javascript" crossorigin="anonymous"></script>
  </body>
</html>