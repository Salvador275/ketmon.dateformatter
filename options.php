<?php
global $APPLICATION;

use Bitrix\Main\Config\Option;
use Bitrix\Main\HttpApplication;
use Bitrix\Main\Loader;
use Bitrix\Main\Localization\Loc;

$request = HttpApplication::getInstance()->getContext()->getRequest();
$module_id = htmlspecialcharsbx($request["mid"] != "" ? $request["mid"] : $request["id"]);

Loader::includeModule($module_id);

$aTabs = array(
    array(
        "DIV" => "date_formatter",
        "TAB" => "Форматирование дат в CRM",
        "TITLE" => "Форматирование дат в CRM",
        "OPTIONS" => array(
            array(
                "date_format",
                "Формат даты",
                "Y",
                array(
                    "selectbox",
                    array(
                        'classic' => 'дд.мм.гггг чч:мм',
                        'custom' => '22 секунды назад'
                    )
                ),
            ),
        )
    ),
);
if ($request->isPost() && check_bitrix_sessid()) {
    foreach ($aTabs as $aTab) {
        foreach ($aTab["OPTIONS"] as $arOption) {
            if (!is_array($arOption)) {
                continue;
            }
            if ($request["Update"]) {
                $optionValue = $request->getPost($arOption[0]);

                Option::set($module_id, $arOption[0], is_array($optionValue) ? implode(",", $optionValue) : $optionValue);
            }
            if ($request["default"]) {
                Option::set($module_id, $arOption[0], $arOption[2]);
            }
        }
    }
}

$tabControl = new CAdminTabControl(
    "tabControl",
    $aTabs
);

$tabControl->Begin();
?>
    <form action="<?= ($APPLICATION->GetCurPage()); ?>?mid=<?= ($module_id); ?>&lang=<?= (LANG); ?>" method="post">
        <?php
        foreach ($aTabs as $aTab) {
            if ($aTab["OPTIONS"]) {
                $tabControl->BeginNextTab();
                __AdmSettingsDrawList($module_id, $aTab["OPTIONS"]);
            }
        }
        $tabControl->BeginNextTab();
        $tabControl->Buttons();
        echo (bitrix_sessid_post());
        ?>
        <input class="adm-btn-save" type="submit" name="Update" value="Применить" />
        <input type="submit" name="default" value="По умолчанию" />
    </form>
<?php
$tabControl->End();
