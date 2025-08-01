<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

// Подключаем стили и скрипты
$APPLICATION->SetAdditionalCSS($this->GetFolder() . '/style.css');
$APPLICATION->AddHeadScript($this->GetFolder() . '/script.js');
?>

<div class="tariffs-catalog">
    <!-- Заголовок -->
    <div class="tariffs-header">
        <h1 class="tariffs-header__title">Тарифы мониторинга транспорта</h1>
        <p class="tariffs-header__description">
            Выберите оптимальный тариф для мониторинга вашего автопарка. 
            Современные решения для контроля и управления транспортом.
        </p>
    </div>

    <!-- Сетка тарифов -->
    <div class="tariffs-grid">
        <?php foreach ($arResult['ITEMS'] as $arItem): ?>
            <div class="tariff-card js-popup-block" data-id="<?= $arItem['ID'] ?>">

                <!-- Скрытые данные для корзины -->
                <div style="display: none;" 
                     data-item='<?= htmlspecialchars(json_encode([
                         "ID" => $arItem['ID'],
                         "IBLOCK_ID" => $arItem['IBLOCK_ID'],
                         "PRODUCT_ID" => $arItem['ID'],
                         "QUANTITY" => $arItem['VEHICLE_COUNT'] ?: 1,
                         "PRICE" => $arItem['PRICE'],
                         "NAME" => $arItem['NAME'],
                         "CURRENCY" => "RUB",
                         "MEASURE_RATIO" => "1",
                         "AVAILABLE_QUANTITY" => $arItem['CATALOG_QUANTITY'],
                         "CHECK_MAX_QUANTITY" => "Y"
                     ]), ENT_QUOTES) ?>'></div>

                <!-- Изображение -->
                <div class="tariff-card__image-wrapper">
                    <?php if ($arItem['PREVIEW_PIC']): ?>
                        <img src="<?= $arItem['PREVIEW_PIC'] ?>" 
                             alt="<?= htmlspecialchars($arItem['NAME']) ?>" 
                             class="tariff-card__image">
                    <?php else: ?>
                        <div class="tariff-card__image-placeholder">
                            <svg class="tariff-card__icon" viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                    
                    <!-- Бейдж -->
                    <?php if ($arItem['CONNECTION_TYPE']): ?>
                        <div class="tariff-card__badge">
                            <?= htmlspecialchars($arItem['CONNECTION_TYPE']) ?>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Основная информация -->
                <div class="tariff-card__content">
                    <!-- Заголовок -->
                    <h3 class="tariff-card__title">
                        <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="tariff-card__title-link">
                            <?= htmlspecialchars($arItem['NAME']) ?>
                        </a>
                    </h3>

                    <!-- Цена -->
                    <div class="tariff-card__price-block">
                        <div class="tariff-card__price">
                            <?php if ($arItem['PRICE'] > 0): ?>
                                <span class="tariff-card__price-value"><?= number_format($arItem['PRICE'], 0, '.', ' ') ?></span>
                                <span class="tariff-card__price-currency">₽</span>
                            <?php else: ?>
                                <span class="tariff-card__price-custom">По договорённости</span>
                            <?php endif; ?>
                        </div>
                        <div class="tariff-card__price-unit">за транспортное средство</div>
                    </div>

                    <!-- Краткое описание -->
                    <?php if ($arItem['PREVIEW_TEXT']): ?>
                        <p class="tariff-card__description">
                            <?= htmlspecialchars($arItem['PREVIEW_TEXT']) ?>
                        </p>
                    <?php endif; ?>

                    <!-- Ключевые особенности -->
                    <div class="tariff-card__features">
                        <?php if ($arItem['HAS_EQUIPMENT']): ?>
                            <div class="tariff-card__feature tariff-card__feature--positive">
                                <span class="tariff-card__feature-icon">✓</span>
                                <span>Оборудование включено</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($arItem['HAS_INSTALLATION']): ?>
                            <div class="tariff-card__feature tariff-card__feature--positive">
                                <span class="tariff-card__feature-icon">✓</span>
                                <span>Установка и настройка</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($arItem['HAS_CAN']): ?>
                            <div class="tariff-card__feature tariff-card__feature--positive">
                                <span class="tariff-card__feature-icon">✓</span>
                                <span>Поддержка CAN-шины</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($arItem['HAS_ENGINE_BLOCK']): ?>
                            <div class="tariff-card__feature tariff-card__feature--highlight">
                                <span class="tariff-card__feature-icon">🔒</span>
                                <span>Блокировка двигателя</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Блок покупки в стиле Aspro -->
                <div class="tariff-card__actions">
                    <div class="buy_block" id="bx_basket_div_<?= $arItem['ID'] ?>">
                        <?php if ($arItem['CATALOG_QUANTITY'] > 0): ?>
                            <!-- Кнопка "В корзину" -->
                            <span class="item-action item-action--basket">
                                <span class="btn btn-primary btn-wide js-item-action" 
                                      data-action="basket" 
                                      data-id="<?= $arItem['ID'] ?>" 
                                      data-ratio="1" 
                                      data-float_ratio="1" 
                                      data-quantity="<?= $arItem['VEHICLE_COUNT'] ?: 1 ?>" 
                                      data-max="<?= $arItem['CATALOG_QUANTITY'] ?>" 
                                      data-bakset_div="bx_basket_div_<?= $arItem['ID'] ?>" 
                                      data-props="" 
                                      data-add_props="N" 
                                      data-part_props="N" 
                                      data-empty_props="Y" 
                                      data-offers="" 
                                      title="В корзину" 
                                      data-title="В корзину" 
                                      data-title_added="В корзине">В корзину</span>
                            </span>
                            
                            <!-- Счетчик количества (показывается когда товар в корзине) -->
                            <div class="btn btn-secondary in_cart" style="display: none;">
                                <span>В корзине</span>
                                <div class="counter">
                                    <span class="counter__btn counter__btn--minus" data-min="1">−</span>
                                    <input type="text" 
                                           value="<?= $arItem['VEHICLE_COUNT'] ?: 1 ?>" 
                                           class="counter__input" 
                                           maxlength="255"
                                           min="1" 
                                           max="<?= $arItem['CATALOG_QUANTITY'] ?>">
                                    <span class="counter__btn counter__btn--plus" data-max="<?= $arItem['CATALOG_QUANTITY'] ?>">+</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <!-- Кнопка "Оставить заявку" -->
                            <a href="javascript:void(0);" 
                               class="btn btn-outline btn-wide" 
                               data-event="jqm" 
                               data-param-id="4">Оставить заявку</a>
                        <?php endif; ?>
                    </div>

                    <!-- Кнопка "Подробнее" -->
                    <a href="<?= $arItem['DETAIL_PAGE_URL'] ?>" class="btn btn-ghost btn-wide">
                        <span>Подробнее</span>
                        <span class="btn__arrow">→</span>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Пустое состояние -->
    <?php if (empty($arResult['ITEMS'])): ?>
        <div class="tariffs-empty">
            <div class="tariffs-empty__icon">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="m9 12 2 2 4-4"/>
                </svg>
            </div>
            <h3 class="tariffs-empty__title">Тарифы временно недоступны</h3>
            <p class="tariffs-empty__description">
                В данный момент нет доступных тарифов. Пожалуйста, обратитесь к менеджеру для получения информации.
            </p>
            <a href="tel:+7-800-000-00-00" class="btn btn-primary">
                <span>Связаться с нами</span>
            </a>
        </div>
    <?php endif; ?>
</div>