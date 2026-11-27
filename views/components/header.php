<header>
    <div class="leftsideheader">
    <h1 class="logo">КИБЕР <span class="logored">•</span></h1>
    <nav id="navbarheader" class="nav nav-masthead justify-content-center">
        <a class="nav-link" aria-current="page" href="/">Бронирование</a>
        <a class="nav-link" aria-current="page" href="/rating" disabled>Рейтинг</a>
        <a class="nav-link" aria-current="page" href="/games" disabled>Игры</a>
    </nav>
    </div>
    <div class="usercontent">
        <div class="infoclub">
        <div class="addressclub">
            <img src="images/marker.png" alt="">
            <p class="address">г. Челябинск, Пр-кт Героя России Евгения Родионова, 19</p>
        </div>
        <div class="phoneclub">
            <img src="images/phone.png" />
            <p class="phone">+7 (919) 315-82-91</p>
        </div>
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