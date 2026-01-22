<?php

namespace Ketmon\Dateformatter\Handler\Main;

use Bitrix\Main\Application;
use Bitrix\Main\Config\Option;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Page\Asset;
use Bitrix\Main\UI\Extension;
use Bitrix\Main\Web\Json;

class Kanban
{
    /**
     * @throws LoaderException
     */
    public static function onBeforeProlog(): void
    {
        $request = Application::getInstance()->getContext()->getRequest();
        $url = $request->getRequestUri();
        if (str_starts_with($url, '/crm/lead/kanban') || str_starts_with($url, '/crm/deal/kanban/')) {
            $asset = Asset::getInstance();
            $dateFormat = Option::get('ketmon.dateformatter', 'date_format');

            $params = ['dateFormat' => $dateFormat ?: 'classic'];
            $jsParams = Json::encode($params);
            Extension::load('ketmon.kanban');
            ob_start(); ?>
            <script>
                BX.ready(function () {
                    BX.Ketmon.Kanban.getInstance().initialize(<?=$jsParams?>);
                });
            </script>
            <?php
            $js = ob_get_clean();
            $asset->addString($js);
        }
    }
}