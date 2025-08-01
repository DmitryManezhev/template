<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;

// Подключаем языковые файлы
$componentPath = dirname(__FILE__);
@include_once($componentPath . '/lang/' . LANGUAGE_ID . '/.parameters.php');

// Получение списка инфоблоков
$arIBlocks = [];
if (Loader::includeModule('iblock')) {
    try {
        $res = CIBlock::GetList(['NAME' => 'ASC'], ['ACTIVE' => 'Y']);
        while ($ib = $res->Fetch()) {
            $arIBlocks[$ib['ID']] = '[' . $ib['ID'] . '] ' . $ib['NAME'];
        }
    } catch (Exception $e) {
        // Игнорируем ошибки
    }
}

// Получение типов цен
$arPrices = [];
if (Loader::includeModule('catalog')) {
    try {
        $res = CCatalogGroup::GetList(['SORT' => 'ASC']);
        while ($p = $res->Fetch()) {
            $arPrices[$p['ID']] = '[' . $p['ID'] . '] ' . $p['NAME'];
        }
    } catch (Exception $e) {
        // Игнорируем ошибки
    }
}

// Параметры компонента
$arComponentParameters = [
    'GROUPS' => [
        'SOURCE' => [
            'NAME' => 'Источники данных',
        ],
        'PRICES' => [
            'NAME' => 'Цены',
        ],
        'SEF' => [
            'NAME' => 'ЧПУ',
        ],
        'SEO' => [
            'NAME' => 'SEO',
        ],
        'CACHE' => [
            'NAME' => 'Кеширование',
        ],
    ],
    'PARAMETERS' => [
        // Источники данных
        'IBLOCK_ID' => [
            'PARENT' => 'SOURCE',
            'NAME' => 'Инфоблок тарифов',
            'TYPE' => 'LIST',
            'VALUES' => $arIBlocks,
            'DEFAULT' => '',
            'REFRESH' => 'Y',
            'ADDITIONAL_VALUES' => 'Y',
        ],
        
        // Цены
        'PRICE_CODE' => [
            'PARENT' => 'PRICES',
            'NAME' => 'Тип цены',
            'TYPE' => 'LIST',
            'VALUES' => $arPrices,
            'DEFAULT' => '1',
            'ADDITIONAL_VALUES' => 'Y',
        ],
        
        // ЧПУ
        'SEF_MODE' => [
            'PARENT' => 'SEF',
            'NAME' => 'Включить ЧПУ',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
            'REFRESH' => 'Y',
        ],
        
        'SEF_FOLDER' => [
            'PARENT' => 'SEF',
            'NAME' => 'Каталог ЧПУ',
            'TYPE' => 'STRING',
            'DEFAULT' => '/tariffs/',
        ],
        
        // SEO настройки
        'SET_TITLE' => [
            'PARENT' => 'SEO',
            'NAME' => 'Устанавливать заголовок страницы',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        
        'ADD_SECTIONS_CHAIN' => [
            'PARENT' => 'SEO',
            'NAME' => 'Включать раздел в цепочку навигации',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
        
        'SET_STATUS_404' => [
            'PARENT' => 'SEO',
            'NAME' => 'Устанавливать статус 404',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        
        // Кеширование
        'CACHE_TIME' => [
            'PARENT' => 'CACHE',
            'NAME' => 'Время кеширования (сек.)',
            'TYPE' => 'STRING',
            'DEFAULT' => '3600',
        ],
        
        'CACHE_FILTER' => [
            'PARENT' => 'CACHE',
            'NAME' => 'Кешировать при установленном фильтре',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'N',
        ],
        
        'CACHE_GROUPS' => [
            'PARENT' => 'CACHE',
            'NAME' => 'Учитывать права доступа',
            'TYPE' => 'CHECKBOX',
            'DEFAULT' => 'Y',
        ],
    ],
];

// Добавляем шаблоны URL для SEF режима
if (!empty($arCurrentValues['SEF_MODE']) && $arCurrentValues['SEF_MODE'] === 'Y') {
    $arComponentParameters['PARAMETERS']['SEF_URL_TEMPLATES'] = [
        'PARENT' => 'SEF',
        'NAME' => 'Настройка адресов',
        'TYPE' => 'CUSTOM',
        'JS_FILE' => '/bitrix/components/bitrix/news/settings/settings.js',
        'JS_EVENT' => 'BX.Iblock.PropSettings.init',
        'DEFAULT' => [
            'list' => '',
            'detail' => '#ELEMENT_CODE#/',
        ],
    ];
}

// Предупреждения о недоступности модулей
if (empty($arIBlocks)) {
    $arComponentParameters['PARAMETERS']['_IBLOCK_WARNING'] = [
        'PARENT' => 'SOURCE',
        'NAME' => '',
        'TYPE' => 'CUSTOM',
        'JS_FILE' => '',
        'JS_EVENT' => '',
        'JS_DATA' => '',
        'DEFAULT' => '<div style="color: red; font-weight: bold; padding: 10px; background: #ffe6e6; border: 1px solid #ff9999; border-radius: 4px;">⚠️ Модуль "Информационные блоки" не установлен или нет активных инфоблоков</div>',
    ];
}

if (empty($arPrices)) {
    $arComponentParameters['PARAMETERS']['_PRICE_WARNING'] = [
        'PARENT' => 'PRICES',
        'NAME' => '',
        'TYPE' => 'CUSTOM',
        'JS_FILE' => '',
        'JS_EVENT' => '',
        'JS_DATA' => '',
        'DEFAULT' => '<div style="color: orange; font-weight: bold; padding: 10px; background: #fff4e6; border: 1px solid #ffcc99; border-radius: 4px;">⚠️ Модуль "Торговый каталог" не установлен или нет типов цен</div>',
    ];
}