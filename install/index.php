<?php

use Bitrix\Main\Diag\Debug;
use Bitrix\Main\EventManager;
use Bitrix\Main\Loader;
use Bitrix\Main\LoaderException;
use Bitrix\Main\Localization\Loc;
use Bitrix\Main\ModuleManager;
use Ketmon\Dateformatter\Handler\Main\Kanban;

class ketmon_dateformatter extends CModule #NOSONAR
{
    private static array $tables = [];

    public function __construct()
    {
        $arModuleVersion = [];
        include __DIR__ . '/version.php'; #NOSONAR

        $this->MODULE_ID = 'ketmon.dateformatter';
        $this->MODULE_VERSION = $arModuleVersion['VERSION'] ?? '1.0.0';
        $this->MODULE_VERSION_DATE = $arModuleVersion['VERSION_DATE'] ?? date('Y-m-d');
        $this->MODULE_NAME = Loc::getMessage('DF_MODULE_NAME');
        $this->MODULE_DESCRIPTION = Loc::getMessage('DF_MODULE_DESC');
    }

    public function DoInstall(): void
    {
        global $USER;

        if (!$USER->IsAdmin())
        {
            return;
        }

        ModuleManager::registerModule($this->MODULE_ID);

        $this->InstallDB();
        $this->InstallFiles();
    }

    public function DoUninstall(): void
    {
        global $USER;

        if (!$USER->IsAdmin())
        {
            return;
        }

        $this->UnInstallFiles();
        $this->UnInstallDB();

        ModuleManager::unRegisterModule($this->MODULE_ID);
    }

    /**
     * @throws LoaderException
     */
    public function InstallDB(): void
    {
        // метод приведен для примера
        // зарегистрировать зависимости на события модулей
        Loader::includeModule($this->MODULE_ID);
        $eventManager = EventManager::getInstance();
        $eventManager->registerEventHandler(
            'main',
            'OnBeforeProlog',
            $this->MODULE_ID,
            Kanban::class,
            'onBeforeProlog'
        );

//        // добавить агенты
//        \CAgent::AddAgent(...);
//
//        // добавить пользовательские поля
//        $userType = new \CUserTypeEntity();
//        $userType->Add(...);
    }

    /**
     * @throws LoaderException
     */
    public function UnInstallDB(): void
    {
        Loader::includeModule($this->MODULE_ID);
        // метод приведен для примера
        // удалить все зависимости на событиях
        $eventManager = EventManager::getInstance();
        $eventManager->unRegisterEventHandler(
            'main',
            'OnBeforeProlog',
            $this->MODULE_ID,
            Kanban::class,
            'onBeforeProlog'
        );

//        // удалить пользовательские поля
//        $userType = new \CUserTypeEntity();
//        $userType->Delete(...);
    }

    public function InstallFiles(): void
    {
        CopyDirFiles($_SERVER['DOCUMENT_ROOT'] . '/local/modules/ketmon/install/js', $_SERVER['DOCUMENT_ROOT'] . '/local/js', true, true);
    }

    public function UnInstallFiles(): true
    {
        DeleteDirFilesEx('/local/components/ketmon');
        return true;
    }
}
