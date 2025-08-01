<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

use Bitrix\Main\Loader;
use Bitrix\Main\Data\Cache;
use Bitrix\Catalog\PriceTable;
use Bitrix\Main\SystemException;
use Bitrix\Main\LoaderException;
use Bitrix\Main\ArgumentException;

class MonitoringTariffsSimple extends CBitrixComponent
{
    /**
     * Ошибки выполнения
     * @var array
     */
    protected $errors = [];

    /**
     * Обработка параметров компонента
     * @param array $arParams
     * @return array
     */
    public function onPrepareComponentParams($arParams)
    {
        // Базовые параметры
        $arParams['IBLOCK_ID'] = (int)($arParams['IBLOCK_ID'] ?? 0);
        $arParams['PRICE_CODE'] = (int)($arParams['PRICE_CODE'] ?? 1);
        $arParams['CACHE_TIME'] = (int)($arParams['CACHE_TIME'] ?? 3600);
        
        // SEF параметры
        $arParams['SEF_MODE'] = ($arParams['SEF_MODE'] ?? 'Y') === 'Y' ? 'Y' : 'N';
        $arParams['SEF_FOLDER'] = rtrim($arParams['SEF_FOLDER'] ?? '/tariffs/', '/') . '/';
        
        // SEO параметры
        $arParams['SET_TITLE'] = ($arParams['SET_TITLE'] ?? 'Y') === 'Y' ? 'Y' : 'N';
        $arParams['ADD_SECTIONS_CHAIN'] = ($arParams['ADD_SECTIONS_CHAIN'] ?? 'Y') === 'Y' ? 'Y' : 'N';
        $arParams['SET_STATUS_404'] = ($arParams['SET_STATUS_404'] ?? 'N') === 'Y' ? 'Y' : 'N';
        
        // Кеширование
        $arParams['CACHE_FILTER'] = ($arParams['CACHE_FILTER'] ?? 'N') === 'Y' ? 'Y' : 'N';
        $arParams['CACHE_GROUPS'] = ($arParams['CACHE_GROUPS'] ?? 'Y') === 'Y' ? 'Y' : 'N';
        
        // Проверяем время кеширования
        if ($arParams['CACHE_TIME'] < 0) {
            $arParams['CACHE_TIME'] = 3600;
        }
        
        return $arParams;
    }

    /**
     * Проверка необходимых модулей
     * @return bool
     * @throws LoaderException
     */
    private function checkModules()
    {
        if (!Loader::includeModule('iblock')) {
            throw new LoaderException('Модуль "Информационные блоки" не установлен');
        }
        
        if (!Loader::includeModule('catalog')) {
            throw new LoaderException('Модуль "Торговый каталог" не установлен');
        }
        
        return true;
    }

    /**
     * Проверка параметров компонента
     * @return bool
     * @throws SystemException
     */
    private function checkParams()
    {
        if ($this->arParams['IBLOCK_ID'] <= 0) {
            throw new SystemException('Не указан инфоблок тарифов');
        }
        
        // Проверяем существование инфоблока
        $rsIBlock = CIBlock::GetList([], ['ID' => $this->arParams['IBLOCK_ID'], 'ACTIVE' => 'Y']);
        if (!$rsIBlock->Fetch()) {
            throw new SystemException('Указанный инфоблок не найден или неактивен');
        }
        
        return true;
    }

    /**
     * Основная логика компонента
     */
    public function executeComponent()
    {
        global $APPLICATION;
        
        try {
            // Проверяем модули
            $this->checkModules();
            
            // Проверяем параметры
            $this->checkParams();

            // Определяем текущую страницу и переменные
            $page = 'list';
            $arVariables = [];
            
            if ($this->arParams['SEF_MODE'] === 'Y') {
                $page = $this->processSef($arVariables);
            }

            // Инициализируем результат
            $this->arResult = [
                'ITEMS' => [],
                'ITEM' => null,
                'VARIABLES' => $arVariables,
                'FOLDER' => $this->arParams['SEF_FOLDER'],
                'URL_TEMPLATES' => [
                    'list' => $this->arParams['SEF_FOLDER'],
                    'detail' => $this->arParams['SEF_FOLDER'] . '#ELEMENT_CODE#/',
                ]
            ];

            // Обработка страниц
            if ($page === 'detail') {
                $this->processDetailPage($arVariables['ELEMENT_CODE'] ?? '');
            } else {
                $this->processListPage();
            }

            // Подключаем шаблон
            $this->includeComponentTemplate($page);
            
        } catch (LoaderException $e) {
            $this->errors[] = $e->getMessage();
            ShowError($e->getMessage());
        } catch (SystemException $e) {
            $this->errors[] = $e->getMessage();
            ShowError($e->getMessage());
        } catch (Exception $e) {
            $this->errors[] = 'Системная ошибка: ' . $e->getMessage();
            ShowError('Произошла ошибка при выполнении компонента');
            
            // Логируем подробную ошибку для разработчика
            if (defined('SITE_DEBUG') && SITE_DEBUG) {
                AddMessage2Log($e->getMessage() . "\n" . $e->getTraceAsString(), 'monitoring.tariffs');
            }
        }
    }

    /**
     * Обработка SEF режима
     * @param array &$arVariables
     * @return string
     */
    private function processSef(&$arVariables)
    {
        $engine = new CComponentEngine($this);
        
        $arUrlTemplates = [
            'list' => '',
            'detail' => '#ELEMENT_CODE#/',
        ];
        
        $page = $engine->guessComponentPath(
            $this->arParams['SEF_FOLDER'],
            $arUrlTemplates,
            $arVariables
        );
        
        if ($page === 'detail' && !empty($arVariables['ELEMENT_CODE'])) {
            return 'detail';
        }
        
        return 'list';
    }

    /**
     * Обработка списка тарифов
     */
    private function processListPage()
    {
        global $APPLICATION;
        
        // SEO для списка
        if ($this->arParams['SET_TITLE'] === 'Y') {
            $APPLICATION->SetTitle('Тарифы мониторинга транспорта');
        }

        if ($this->arParams['ADD_SECTIONS_CHAIN'] === 'Y') {
            $APPLICATION->AddChainItem('Тарифы');
        }

        // Получаем данные
        $this->arResult['ITEMS'] = $this->getItems();
        $this->arResult['ITEM'] = null;
    }

    /**
     * Обработка детальной страницы
     * @param string $elementCode
     */
    private function processDetailPage($elementCode)
    {
        global $APPLICATION;
        
        $this->arResult['ITEMS'] = [];
        $this->arResult['ITEM'] = $this->getItem($elementCode);
        
        if (!$this->arResult['ITEM']) {
            // Тариф не найден
            if ($this->arParams['SET_STATUS_404'] === 'Y') {
                @define('ERROR_404', 'Y');
                CHTTP::SetStatus('404 Not Found');
            }
            
            // Показываем список вместо детальной страницы
            $this->processListPage();
            return;
        }

        // SEO для детальной страницы
        if ($this->arParams['SET_TITLE'] === 'Y') {
            $APPLICATION->SetTitle($this->arResult['ITEM']['NAME']);
        }
        
        if ($this->arParams['ADD_SECTIONS_CHAIN'] === 'Y') {
            $APPLICATION->AddChainItem('Тарифы', $this->arParams['SEF_FOLDER']);
            $APPLICATION->AddChainItem($this->arResult['ITEM']['NAME']);
        }
        
        // Устанавливаем мета-описание
        if (!empty($this->arResult['ITEM']['PREVIEW_TEXT'])) {
            $APPLICATION->SetPageProperty('description', 
                strip_tags($this->arResult['ITEM']['PREVIEW_TEXT']));
        }
    }

    /**
     * Получение списка тарифов
     * @return array
     */
    private function getItems()
    {
        $cache = Cache::createInstance();
        $cacheId = 'monitoring_tariffs_list_' . $this->arParams['IBLOCK_ID'] . '_' . $this->arParams['PRICE_CODE'] . '_' . SITE_ID;
        
        if ($cache->initCache($this->arParams['CACHE_TIME'], $cacheId)) {
            return $cache->getVars();
        }

        $arSelect = [
            'ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 
            'DETAIL_TEXT', 'DETAIL_PICTURE', 'CATALOG_QUANTITY', 'ACTIVE',
            'PROPERTY_CONNECTION_TYPE', 'PROPERTY_HAS_EQUIPMENT', 'PROPERTY_EQUIPMENT_TYPE',
            'PROPERTY_TRACKER_FEATURES', 'PROPERTY_HAS_CAN', 'PROPERTY_HAS_ENGINE_BLOCK', 
            'PROPERTY_HAS_INSTALLATION', 'PROPERTY_EQUIPMENT_COST', 'PROPERTY_INSTALLATION_COST', 
            'PROPERTY_SUBSCRIPTION_COST', 'PROPERTY_TOTAL_COST_PER_UNIT', 'PROPERTY_VEHICLE_COUNT', 
            'PROPERTY_HAS_CONSULTATION', 'PROPERTY_PACKAGE_DESCRIPTION'
        ];
        
        $arFilter = [
            'IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 
            'ACTIVE' => 'Y'
        ];
        
        $items = [];
        $res = CIBlockElement::GetList(['SORT' => 'ASC', 'NAME' => 'ASC'], $arFilter, false, false, $arSelect);

        $cache->startDataCache();

        while ($ob = $res->GetNextElement()) {
            $f = $ob->GetFields();
            $p = $ob->GetProperties();

            $item = $this->formatItem($f, $p);
            if ($item) {
                $items[] = $item;
            }
        }

        $cache->endDataCache($items);
        return $items;
    }

    /**
     * Получение данных тарифов из БД
     * @return array
     */
    private function fetchItems()
    {
        $arSelect = [
            'ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'PREVIEW_PICTURE', 
            'DETAIL_TEXT', 'DETAIL_PICTURE', 'CATALOG_QUANTITY', 'ACTIVE', 'SORT',
            'PROPERTY_CONNECTION_TYPE', 'PROPERTY_HAS_EQUIPMENT', 'PROPERTY_EQUIPMENT_TYPE',
            'PROPERTY_TRACKER_FEATURES', 'PROPERTY_HAS_CAN', 'PROPERTY_HAS_ENGINE_BLOCK', 
            'PROPERTY_HAS_INSTALLATION', 'PROPERTY_EQUIPMENT_COST', 'PROPERTY_INSTALLATION_COST', 
            'PROPERTY_SUBSCRIPTION_COST', 'PROPERTY_TOTAL_COST_PER_UNIT', 'PROPERTY_VEHICLE_COUNT', 
            'PROPERTY_HAS_CONSULTATION', 'PROPERTY_PACKAGE_DESCRIPTION'
        ];
        
        $arFilter = [
            'IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 
            'ACTIVE' => 'Y'
        ];
        
        $arOrder = ['SORT' => 'ASC', 'NAME' => 'ASC'];
        
        $items = [];
        $res = CIBlockElement::GetList($arOrder, $arFilter, false, false, $arSelect);

        while ($ob = $res->GetNextElement()) {
            $fields = $ob->GetFields();
            $props = $ob->GetProperties();

            $item = $this->formatItem($fields, $props);
            if ($item) {
                $items[] = $item;
            }
        }

        return $items;
    }

    /**
     * Получение одного тарифа по коду
     * @param string $code
     * @return array|null
     */
    private function getItem($code)
    {
        $code = trim($code);
        if ($code === '') return null;

        // Кеширование детальной страницы
        $cacheTime = $this->arParams['CACHE_TIME'];
        $cacheId = 'monitoring_tariff_detail_' . md5($code) . '_' . $this->arParams['IBLOCK_ID'];
        $cachePath = '/monitoring/tariffs/' . $this->arParams['IBLOCK_ID'] . '/detail/';
        
        $cache = Cache::createInstance();
        
        if ($cache->initCache($cacheTime, $cacheId, $cachePath)) {
            return $cache->getVars();
        }

        $cache->startDataCache();

        try {
            $item = $this->fetchItem($code);
            $cache->endDataCache($item);
            return $item;
        } catch (Exception $e) {
            $cache->abortDataCache();
            throw $e;
        }
    }

    /**
     * Получение одного тарифа из БД
     * @param string $code
     * @return array|null
     */
    private function fetchItem($code)
    {
        $arFilter = [
            'IBLOCK_ID' => $this->arParams['IBLOCK_ID'], 
            'ACTIVE' => 'Y', 
            '=CODE' => $code
        ];
        
        $arSelect = [
            'ID', 'IBLOCK_ID', 'NAME', 'CODE', 'PREVIEW_TEXT', 'DETAIL_TEXT', 
            'PREVIEW_PICTURE', 'DETAIL_PICTURE', 'CATALOG_QUANTITY', 'ACTIVE',
            'PROPERTY_CONNECTION_TYPE', 'PROPERTY_HAS_EQUIPMENT', 'PROPERTY_EQUIPMENT_TYPE',
            'PROPERTY_TRACKER_FEATURES', 'PROPERTY_HAS_CAN', 'PROPERTY_HAS_ENGINE_BLOCK', 
            'PROPERTY_HAS_INSTALLATION', 'PROPERTY_EQUIPMENT_COST', 'PROPERTY_INSTALLATION_COST', 
            'PROPERTY_SUBSCRIPTION_COST', 'PROPERTY_TOTAL_COST_PER_UNIT', 'PROPERTY_VEHICLE_COUNT', 
            'PROPERTY_HAS_CONSULTATION', 'PROPERTY_PACKAGE_DESCRIPTION'
        ];

        $res = CIBlockElement::GetList([], $arFilter, false, false, $arSelect);
        if ($ob = $res->GetNextElement()) {
            $fields = $ob->GetFields();
            $props = $ob->GetProperties();
            return $this->formatItem($fields, $props);
        }
        
        return null;
    }

    /**
     * Форматирование элемента
     * @param array $fields
     * @param array $properties
     * @return array
     */
    private function formatItem($fields, $properties)
    {
        try {
            // Получаем цену
            $price = $this->getItemPrice($fields['ID']);

            // Обработка свойств с проверками
            $connectionType = $this->getPropertyValue($properties, 'CONNECTION_TYPE');
            $equipmentType = $this->getPropertyValue($properties, 'EQUIPMENT_TYPE');
            $trackerFeatures = $this->getPropertyMultiValue($properties, 'TRACKER_FEATURES');

            // Обработка HTML-текста пакета
            $packageDescription = $this->getPropertyHtmlValue($properties, 'PACKAGE_DESCRIPTION');

            return [
                'ID' => (int)$fields['ID'],
                'IBLOCK_ID' => (int)$fields['IBLOCK_ID'],
                'NAME' => $fields['NAME'],
                'CODE' => $fields['CODE'],
                'PREVIEW_TEXT' => $fields['PREVIEW_TEXT'],
                'DETAIL_TEXT' => $fields['DETAIL_TEXT'],
                'PREVIEW_PIC' => CFile::GetPath($fields['PREVIEW_PICTURE']),
                'DETAIL_PIC' => CFile::GetPath($fields['DETAIL_PICTURE']),
                'PRICE' => $price,
                'CATALOG_QUANTITY' => (float)($fields['CATALOG_QUANTITY'] ?? 0),
                'DETAIL_PAGE_URL' => $this->arParams['SEF_FOLDER'] . $fields['CODE'] . '/',
                
                // Свойства тарифа
                'CONNECTION_TYPE' => $connectionType,
                'HAS_EQUIPMENT' => $this->getBoolProperty($properties, 'HAS_EQUIPMENT'),
                'EQUIPMENT_TYPE' => $equipmentType,
                'TRACKER_FEATURES' => $trackerFeatures,
                'HAS_CAN' => $this->getBoolProperty($properties, 'HAS_CAN'),
                'HAS_ENGINE_BLOCK' => $this->getBoolProperty($properties, 'HAS_ENGINE_BLOCK'),
                'HAS_INSTALLATION' => $this->getBoolProperty($properties, 'HAS_INSTALLATION'),
                'HAS_CONSULTATION' => $this->getBoolProperty($properties, 'HAS_CONSULTATION'),
                
                // Стоимостные показатели
                'EQUIPMENT_COST' => (float)$this->getPropertyValue($properties, 'EQUIPMENT_COST', 0),
                'INSTALLATION_COST' => (float)$this->getPropertyValue($properties, 'INSTALLATION_COST', 0),
                'SUBSCRIPTION_COST' => (float)$this->getPropertyValue($properties, 'SUBSCRIPTION_COST', 0),
                'TOTAL_COST_PER_UNIT' => (float)$this->getPropertyValue($properties, 'TOTAL_COST_PER_UNIT', 0),
                'VEHICLE_COUNT' => (int)$this->getPropertyValue($properties, 'VEHICLE_COUNT', 1),
                
                'PACKAGE_DESCRIPTION' => $packageDescription,
            ];
            
        } catch (Exception $e) {
            // Логируем ошибку форматирования
            if (defined('SITE_DEBUG') && SITE_DEBUG) {
                AddMessage2Log('Error formatting tariff item ID ' . $fields['ID'] . ': ' . $e->getMessage(), 'monitoring.tariffs');
            }
            return null;
        }
    }

    /**
     * Получение цены товара
     * @param int $productId
     * @return float
     */
    private function getItemPrice($productId)
    {
        if (!$this->arParams['PRICE_CODE']) {
            return 0;
        }

        try {
            $priceRow = PriceTable::getList([
                'filter' => [
                    'PRODUCT_ID' => $productId, 
                    'CATALOG_GROUP_ID' => $this->arParams['PRICE_CODE']
                ],
                'select' => ['PRICE']
            ])->fetch();
            
            return $priceRow ? (float)$priceRow['PRICE'] : 0;
        } catch (Exception $e) {
            return 0;
        }
    }

    /**
     * Получение значения свойства
     * @param array $properties
     * @param string $code
     * @param mixed $default
     * @return mixed
     */
    private function getPropertyValue($properties, $code, $default = '')
    {
        if (!isset($properties[$code])) {
            return $default;
        }

        $value = $properties[$code]['VALUE'];
        
        if (is_array($value)) {
            return !empty($value) ? $value[0] : $default;
        }
        
        return $value ?: $default;
    }

    /**
     * Получение множественного значения свойства
     * @param array $properties
     * @param string $code
     * @return array
     */
    private function getPropertyMultiValue($properties, $code)
    {
        if (!isset($properties[$code])) {
            return [];
        }

        $value = $properties[$code]['VALUE'];
        
        if (is_array($value)) {
            return array_filter($value);
        }
        
        return $value ? [$value] : [];
    }

    /**
     * Получение булевого значения свойства
     * @param array $properties
     * @param string $code
     * @return bool
     */
    private function getBoolProperty($properties, $code)
    {
        if (!isset($properties[$code])) {
            return false;
        }

        $xmlId = $properties[$code]['VALUE_XML_ID'];
        return $xmlId === 'yes' || $xmlId === 'Y' || $xmlId === '1';
    }

    /**
     * Получение HTML значения свойства
     * @param array $properties
     * @param string $code
     * @return string
     */
    private function getPropertyHtmlValue($properties, $code)
    {
        if (!isset($properties[$code])) {
            return '';
        }

        // Пробуем получить необработанное значение
        if (!empty($properties[$code]['~VALUE'])) {
            $value = $properties[$code]['~VALUE'];
            
            if (is_array($value) && isset($value['TEXT'])) {
                return $value['TEXT'];
            }
            
            if (is_string($value)) {
                return $value;
            }
        }

        // Fallback к обычному значению
        return $this->getPropertyValue($properties, $code);
    }

    /**
     * Получение списка ошибок
     * @return array
     */
    public function getErrors()
    {
        return $this->errors;
    }
}