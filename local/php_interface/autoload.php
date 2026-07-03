<?php

use \Bitrix\Main\Loader;

//Автозагрузка наших классов
Loader::registerAutoLoadClasses(null, [
    'Custom\Property\TypeE' => APP_CLASS_FOLDER . 'property/customtypee.php',
]);
