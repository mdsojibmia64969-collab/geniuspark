<?php
//Константы
require dirname(__FILE__) . '/constants.php';

//Автозагрузка классов
require dirname(__FILE__) . '/autoload.php';

//Обработка событий
require dirname(__FILE__) . '/event_handler.php';

//
// require dirname(__FILE__) . '/event_handler_epilog_pagination.php';


putenv("BITRIX_VA_VER=7.4-3");


CModule::AddAutoloadClasses("", array(
    'Pict' => '/local/php_interface/class/Pict.class.php',
));