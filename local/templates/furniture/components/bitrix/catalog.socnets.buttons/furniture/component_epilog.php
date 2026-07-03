<? if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Page\Asset;
/**
 * @var array $templateData
 * @var array $arParams
 * @var string $templateFolder
 * @global CMain $APPLICATION
 * @var CatalogSectionComponent $component
 */

global $APPLICATION;

$request = \Bitrix\Main\Context::getCurrent()->getRequest();
if ($request->isAjaxRequest() && ($request->getPost('ajax_view') === 'y'))
{
    ?>
        <script>
            BX.loadCSS('<?=$templateFolder.'/style.css'?>',document);
        </script>

    <?
}


