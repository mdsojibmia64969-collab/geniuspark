<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();                        
if(\Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") == \Bitrix\Main\Loader::MODULE_DEMO_EXPIRED || 
   \Bitrix\Main\Loader::includeSharewareModule("krayt.furniture") ==  \Bitrix\Main\Loader::MODULE_NOT_FOUND
    )
{ return false;}

$allows = ['video', 'image'];
if ($arResult['COMMENTS']) {
    foreach ($arResult['COMMENTS'] as $commentKey => $comment) {
        $mediaFiles = array_map(function($fileId) {
            $arFile = (CFile::GetByID($fileId))->Fetch();
            if ($arFile) {
                $arFile['PATH'] = CFile::GetPath($fileId);
                return $arFile;
            }
        }, (array) $comment['UF_MEDIA']);

        $arResult['COMMENTS'][$commentKey]['MEDIA'] = [];
        foreach ($mediaFiles as $mediaFIle) {
            foreach ($allows as $allow) {
                if (mb_substr($mediaFIle['CONTENT_TYPE'], 0, mb_strlen($allow) + 1) === $allow . '/') {

                    $mediaFIle['SMALL_PATH'] =
                        $allow === 'image'
                            ? (CFile::ResizeImageGet($mediaFIle['ID'], ['width' => 250, 'height' => 150], BX_RESIZE_IMAGE_EXACT)['src'] ?: $mediaFIle['PATH'])
                            : $mediaFIle['PATH'];

                    $arResult['COMMENTS'][$commentKey]['MEDIA'][mb_strtoupper($allow)][] = $mediaFIle;
                }
            }
        }
        // Сначала видео
        krsort($arResult['COMMENTS'][$commentKey]['MEDIA']);
    }
}