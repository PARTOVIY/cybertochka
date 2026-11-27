<?php

class Config {

    public $PROJECT_NAME;
    public $PROJECT_FAVICON;
    public $PROJECT_DESCRIPTION;
    public $PROJECT_KEYWORDS;
    public $PROJECT_LINK;
    public $PROJECT_ID;
    public $VK_TOKEN;

    public $CLUB_ID;
    public $LOGIN;
    public $PASSWORD;

    function __construct(){
        $this->PROJECT_NAME = 'КИБЕР •';
        $this->PROJECT_DESCRIPTION = 'Официальный сайт компьютерного клуба';
        $this->PROJECT_KEYWORDS = 'кибер., киберикс, компьютерный клуб челябинск, cybertochka, кибер точка, киберточка';
        $this->PROJECT_FAVICON = 'images/favicon.png';
        $this->CLUB_ID = 1640;
        $this->LOGIN = '79227521668';
        $this->PASSWORD = '19283746A';
    }
}

?>