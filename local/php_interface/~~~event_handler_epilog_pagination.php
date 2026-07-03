<?php

// Ставим событие на Эпилог - можно в init.php
AddEventHandler('main', 'OnEpilog', 'OnEpilogHandler');
 
function OnEpilogHandler() {
    global $APPLICATION;
    // ставим > 1, чтобы для 1 страницы не показывать номер
    if (!empty($_GET['PAGEN_1']) && intval($_GET['PAGEN_1'])>1)
    {
        //$title = $APPLICATION->GetPageProperty("title");
        $title = $APPLICATION->GetPageProperty("title_h1");
         
        if(empty($title))
            $title = $APPLICATION->GetTitle(); // еще вариант
        //    $title = $APPLICATION->GetPageProperty("CATALOG_SECTION_NAME");
        
            $description = $APPLICATION->GetPageProperty("description");
        

		    $NavPageNomer = intval($_GET['PAGEN_1']);
		//$NavPageCount = intval($APPLICATION->GetPageProperty("NavPageCount"));

        if(!empty($title))
            //$APPLICATION->SetPageProperty('title', $title.' - страница '.$NavPageNomer.' из '.$NavPageCount);
			$APPLICATION->SetPageProperty('title', 'Каталог товаров "' . $title . '" страница '.$NavPageNomer.' фабрики мягкой мебели Geniuspark Москва');

        if(!empty($description))
            //$APPLICATION->SetPageProperty('description', $description.' - страница '.$NavPageNomer.' из '.$NavPageCount);
			$APPLICATION->SetPageProperty('description', $NavPageNomer.' страница онлайн каталога ~' . $title .'~ фабрики мягкой мебели Джениуспарк Москва');
    }
}