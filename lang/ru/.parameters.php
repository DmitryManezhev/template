<?php
if (!defined('B_PROLOG_INCLUDED') || B_PROLOG_INCLUDED !== true) die();

$MESS['T_IBLOCK_DESC_LIST_PAGE'] = 'Страница списка тарифов';
$MESS['T_IBLOCK_DESC_DETAIL_PAGE'] = 'Детальная страница тарифа';

// Группы параметров
$MESS['MONITORING_TARIFFS_GROUP_SOURCE'] = 'Источники данных';
$MESS['MONITORING_TARIFFS_GROUP_PRICES'] = 'Цены';
$MESS['MONITORING_TARIFFS_GROUP_SEF'] = 'ЧПУ';
$MESS['MONITORING_TARIFFS_GROUP_SEO'] = 'SEO';
$MESS['MONITORING_TARIFFS_GROUP_CACHE'] = 'Настройки кеширования';

// Параметры источников данных
$MESS['MONITORING_TARIFFS_IBLOCK_ID'] = 'Инфоблок тарифов';
$MESS['MONITORING_TARIFFS_IBLOCK_ID_TIP'] = 'Выберите инфоблок, в котором хранятся тарифы мониторинга';

// Параметры цен
$MESS['MONITORING_TARIFFS_PRICE_CODE'] = 'Тип цены';
$MESS['MONITORING_TARIFFS_PRICE_CODE_TIP'] = 'Выберите тип цены для отображения стоимости тарифов';

// SEF параметры
$MESS['MONITORING_TARIFFS_SEF_MODE'] = 'Включить ЧПУ';
$MESS['MONITORING_TARIFFS_SEF_MODE_TIP'] = 'Включить режим ЧПУ (человекопонятные URL)';
$MESS['MONITORING_TARIFFS_SEF_FOLDER'] = 'Каталог ЧПУ';
$MESS['MONITORING_TARIFFS_SEF_FOLDER_TIP'] = 'Укажите каталог для размещения страниц тарифов';
$MESS['MONITORING_TARIFFS_SEF_URL_TEMPLATES'] = 'Настройка адресов';
$MESS['MONITORING_TARIFFS_SEF_URL_TEMPLATES_TIP'] = 'Настройка шаблонов URL для страниц компонента';

// SEO параметры
$MESS['MONITORING_TARIFFS_SET_TITLE'] = 'Устанавливать заголовок страницы';
$MESS['MONITORING_TARIFFS_SET_TITLE_TIP'] = 'Автоматически устанавливать заголовок страницы на основе названия тарифа';
$MESS['MONITORING_TARIFFS_ADD_SECTIONS_CHAIN'] = 'Включать раздел в цепочку навигации';
$MESS['MONITORING_TARIFFS_ADD_SECTIONS_CHAIN_TIP'] = 'Добавлять ссылки на разделы каталога в хлебные крошки';
$MESS['MONITORING_TARIFFS_SET_STATUS_404'] = 'Устанавливать статус 404';
$MESS['MONITORING_TARIFFS_SET_STATUS_404_TIP'] = 'Устанавливать HTTP статус 404 для несуществующих тарифов';

// Кеширование
$MESS['MONITORING_TARIFFS_CACHE_TIME'] = 'Время кеширования (сек.)';
$MESS['MONITORING_TARIFFS_CACHE_TIME_TIP'] = 'Время кеширования результатов компонента в секундах';
$MESS['MONITORING_TARIFFS_CACHE_FILTER'] = 'Кешировать при установленном фильтре';
$MESS['MONITORING_TARIFFS_CACHE_FILTER_TIP'] = 'Кешировать результаты при использовании фильтрации';
$MESS['MONITORING_TARIFFS_CACHE_GROUPS'] = 'Учитывать права доступа';
$MESS['MONITORING_TARIFFS_CACHE_GROUPS_TIP'] = 'Учитывать права доступа пользователей при кешировании';

// Дополнительные параметры для возможного расширения
$MESS['MONITORING_TARIFFS_ELEMENTS_COUNT'] = 'Количество элементов на странице';
$MESS['MONITORING_TARIFFS_ELEMENTS_COUNT_TIP'] = 'Максимальное количество тарифов для показа на одной странице';

$MESS['MONITORING_TARIFFS_SORT_BY'] = 'Сортировать по';
$MESS['MONITORING_TARIFFS_SORT_BY_TIP'] = 'Поле для сортировки тарифов';
$MESS['MONITORING_TARIFFS_SORT_ORDER'] = 'Порядок сортировки';
$MESS['MONITORING_TARIFFS_SORT_ORDER_TIP'] = 'Направление сортировки (по возрастанию или убыванию)';

$MESS['MONITORING_TARIFFS_SHOW_DESCRIPTION'] = 'Показывать описание';
$MESS['MONITORING_TARIFFS_SHOW_DESCRIPTION_TIP'] = 'Отображать краткое описание тарифа в списке';

$MESS['MONITORING_TARIFFS_SHOW_PRICE'] = 'Показывать цену';
$MESS['MONITORING_TARIFFS_SHOW_PRICE_TIP'] = 'Отображать стоимость тарифа';

$MESS['MONITORING_TARIFFS_SHOW_FEATURES'] = 'Показывать характеристики';
$MESS['MONITORING_TARIFFS_SHOW_FEATURES_TIP'] = 'Отображать список характеристик тарифа';

// Сообщения об ошибках
$MESS['MONITORING_TARIFFS_ERROR_IBLOCK_NOT_FOUND'] = 'Инфоблок не найден';
$MESS['MONITORING_TARIFFS_ERROR_ELEMENT_NOT_FOUND'] = 'Тариф не найден';
$MESS['MONITORING_TARIFFS_ERROR_ACCESS_DENIED'] = 'Доступ запрещен';

// Названия полей для сортировки
$MESS['MONITORING_TARIFFS_SORT_NAME'] = 'Название';
$MESS['MONITORING_TARIFFS_SORT_SORT'] = 'Индекс сортировки';
$MESS['MONITORING_TARIFFS_SORT_TIMESTAMP'] = 'Дата создания';
$MESS['MONITORING_TARIFFS_SORT_ACTIVE_FROM'] = 'Дата начала активности';
$MESS['MONITORING_TARIFFS_SORT_ACTIVE_TO'] = 'Дата окончания активности';
$MESS['MONITORING_TARIFFS_SORT_PRICE'] = 'Цена';

// Направления сортировки
$MESS['MONITORING_TARIFFS_SORT_ASC'] = 'По возрастанию';
$MESS['MONITORING_TARIFFS_SORT_DESC'] = 'По убыванию';