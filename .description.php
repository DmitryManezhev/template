<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Localization\Loc;

Loc::loadMessages(__FILE__);

$arComponentDescription = [
    'NAME' => 'Тарифы мониторинга транспорта',
    'DESCRIPTION' => 'Современный каталог тарифов с интеграцией в корзину Aspro LiteShop',
    'SORT' => 100,
    'PATH' => [
        'ID' => 'monitoring',
        'NAME' => 'Мониторинг транспорта',
        'SORT' => 100,
    ],
    'ICON' => '/images/monitoring_tariffs.gif',
    'CACHE_PATH' => 'Y',
    'COMPLEX' => 'N',
];