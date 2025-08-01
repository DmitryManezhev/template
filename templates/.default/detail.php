<?php
if (!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED !== true) die();

$arItem = $arResult['ITEM'];
if (!$arItem) { 
    echo '<div class="tariff-not-found">
            <h2>Тариф не найден</h2>
            <p>Запрашиваемый тариф не существует или временно недоступен.</p>
            <a href="' . $arParams['SEF_FOLDER'] . '" class="btn btn-primary">Вернуться к списку тарифов</a>
          </div>'; 
    return; 
}

// Подключаем стили и скрипты
$APPLICATION->SetAdditionalCSS($this->GetFolder() . '/style.css');
$APPLICATION->AddHeadScript($this->GetFolder() . '/script.js');
?>

<div class="tariff-detail">
    <!-- Навигация -->
    <nav class="tariff-detail__nav">
        <a class="tariff-detail__back-link" href="<?= $arParams['SEF_FOLDER'] ?>">
            <span class="tariff-detail__back-icon">←</span>
            <span>Все тарифы</span>
        </a>
    </nav>

    <!-- Основной контент -->
    <div class="tariff-detail__container">
        
        <!-- Заголовок -->
        <header class="tariff-detail__header">
            <h1 class="tariff-detail__title"><?= htmlspecialchars($arItem['NAME']) ?></h1>
            
            <?php if ($arItem['CONNECTION_TYPE']): ?>
                <div class="tariff-detail__connection-type">
                    <span class="tariff-detail__connection-icon">🔗</span>
                    <span><?= htmlspecialchars($arItem['CONNECTION_TYPE']) ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($arItem['PREVIEW_TEXT']): ?>
                <p class="tariff-detail__description"><?= htmlspecialchars($arItem['PREVIEW_TEXT']) ?></p>
            <?php endif; ?>
        </header>

        <!-- Основная сетка -->
        <div class="tariff-detail__grid">
            
            <!-- Левая колонка -->
            <div class="tariff-detail__left">
                
                <!-- Изображение -->
                <div class="tariff-detail__image-block">
                    <?php if ($arItem['DETAIL_PIC']): ?>
                        <img class="tariff-detail__image" 
                             src="<?= $arItem['DETAIL_PIC'] ?>" 
                             alt="<?= htmlspecialchars($arItem['NAME']) ?>">
                    <?php elseif ($arItem['PREVIEW_PIC']): ?>
                        <img class="tariff-detail__image" 
                             src="<?= $arItem['PREVIEW_PIC'] ?>" 
                             alt="<?= htmlspecialchars($arItem['NAME']) ?>">
                    <?php else: ?>
                        <div class="tariff-detail__image-placeholder">
                            <svg viewBox="0 0 24 24" fill="currentColor">
                                <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/>
                            </svg>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Характеристики -->
                <div class="tariff-detail__features-card">
                    <h3 class="tariff-detail__features-title">Что входит в тариф</h3>
                    <div class="tariff-detail__features-grid">
                        
                        <div class="feature-item <?= $arItem['HAS_EQUIPMENT'] ? 'feature-item--included' : 'feature-item--not-included' ?>">
                            <div class="feature-item__icon">
                                <?= $arItem['HAS_EQUIPMENT'] ? '✓' : '✗' ?>
                            </div>
                            <div class="feature-item__content">
                                <div class="feature-item__title">Оборудование</div>
                                <div class="feature-item__description">
                                    <?= $arItem['HAS_EQUIPMENT'] 
                                        ? ($arItem['EQUIPMENT_TYPE'] ? htmlspecialchars($arItem['EQUIPMENT_TYPE']) : 'Включено') 
                                        : 'Не включено' ?>
                                </div>
                            </div>
                        </div>

                        <div class="feature-item <?= $arItem['HAS_CAN'] ? 'feature-item--included' : 'feature-item--not-included' ?>">
                            <div class="feature-item__icon">
                                <?= $arItem['HAS_CAN'] ? '✓' : '✗' ?>
                            </div>
                            <div class="feature-item__content">
                                <div class="feature-item__title">CAN-шина</div>
                                <div class="feature-item__description">
                                    <?= $arItem['HAS_CAN'] ? 'Поддерживается' : 'Не поддерживается' ?>
                                </div>
                            </div>
                        </div>

                        <div class="feature-item <?= $arItem['HAS_ENGINE_BLOCK'] ? 'feature-item--included' : 'feature-item--not-included' ?>">
                            <div class="feature-item__icon">
                                <?= $arItem['HAS_ENGINE_BLOCK'] ? '🔒' : '✗' ?>
                            </div>
                            <div class="feature-item__content">
                                <div class="feature-item__title">Блокировка двигателя</div>
                                <div class="feature-item__description">
                                    <?= $arItem['HAS_ENGINE_BLOCK'] ? 'Доступна' : 'Недоступна' ?>
                                </div>
                            </div>
                        </div>

                        <div class="feature-item <?= $arItem['HAS_INSTALLATION'] ? 'feature-item--included' : 'feature-item--not-included' ?>">
                            <div class="feature-item__icon">
                                <?= $arItem['HAS_INSTALLATION'] ? '✓' : '✗' ?>
                            </div>
                            <div class="feature-item__content">
                                <div class="feature-item__title">Установка и настройка</div>
                                <div class="feature-item__description">
                                    <?= $arItem['HAS_INSTALLATION'] ? 'Включена' : 'Не включена' ?>
                                </div>
                            </div>
                        </div>

                        <div class="feature-item <?= $arItem['HAS_CONSULTATION'] ? 'feature-item--included' : 'feature-item--not-included' ?>">
                            <div class="feature-item__icon">
                                <?= $arItem['HAS_CONSULTATION'] ? '💬' : '✗' ?>
                            </div>
                            <div class="feature-item__content">
                                <div class="feature-item__title">Консультация</div>
                                <div class="feature-item__description">
                                    <?= $arItem['HAS_CONSULTATION'] ? 'Бесплатная' : 'Не предоставляется' ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Правая колонка - блок покупки -->
            <div class="tariff-detail__right">
                
                <div class="purchase-card" data-entity="basket-item" data-id="<?= $arItem['ID'] ?>">
                    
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

                    <!-- Цена -->
                    <div class="purchase-card__price-block">
                        <div class="purchase-card__price">
                            <?php if ($arItem['PRICE'] > 0): ?>
                                <span class="purchase-card__price-value"><?= number_format($arItem['PRICE'], 0, '.', ' ') ?></span>
                                <span class="purchase-card__price-currency">₽</span>
                            <?php else: ?>
                                <span class="purchase-card__price-custom">По договорённости</span>
                            <?php endif; ?>
                        </div>
                        <div class="purchase-card__price-unit">за транспортное средство</div>
                    </div>

                    <!-- Выбор количества -->
                    <?php if ($arItem['PRICE'] > 0): ?>
                        <div class="purchase-card__quantity">
                            <label class="purchase-card__quantity-label">
                                Количество транспортных средств:
                            </label>
                            <div class="quantity-selector">
                                <button type="button" class="quantity-selector__btn quantity-selector__btn--minus" data-action="minus">−</button>
                                <input type="number" 
                                       class="quantity-selector__input" 
                                       value="<?= $arItem['VEHICLE_COUNT'] ?: 1 ?>" 
                                       min="1" 
                                       max="<?= $arItem['CATALOG_QUANTITY'] ?>"
                                       data-entity="basket-item-quantity-field">
                                <button type="button" class="quantity-selector__btn quantity-selector__btn--plus" data-action="plus">+</button>
                            </div>
                            
                            <!-- Общая стоимость -->
                            <div class="purchase-card__total">
                                <span class="purchase-card__total-label">Общая стоимость:</span>
                                <span class="purchase-card__total-value" data-price="<?= $arItem['PRICE'] ?>">
                                    <?= number_format($arItem['PRICE'] * ($arItem['VEHICLE_COUNT'] ?: 1), 0, '.', ' ') ?> ₽
                                </span>
                            </div>
                        </div>
                    <?php endif; ?>

                    <!-- Кнопки действий -->
                    <div class="purchase-card__actions">
                        <div class="buy_block" id="bx_basket_div_<?= $arItem['ID'] ?>">
                            <?php if ($arItem['CATALOG_QUANTITY'] > 0): ?>
                                <span class="item-action item-action--basket">
                                    <span class="btn btn-primary btn-large js-item-action" 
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
                                          title="Добавить в корзину" 
                                          data-title="В корзину" 
                                          data-title_added="В корзине">Добавить в корзину</span>
                                </span>
                            <?php else: ?>
                                <a href="javascript:void(0);" 
                                   class="btn btn-primary btn-large" 
                                   data-event="jqm" 
                                   data-param-id="4">Оставить заявку</a>
                            <?php endif; ?>
                        </div>
                        
                        <a href="tel:+7-800-000-00-00" class="btn btn-outline btn-large">
                            <span>Бесплатная консультация</span>
                        </a>
                    </div>

                    <!-- Преимущества -->
                    <div class="purchase-card__benefits">
                        <div class="benefit-item">
                            <span class="benefit-item__icon">✓</span>
                            <span class="benefit-item__text">Гарантия качества</span>
                        </div>
                        <div class="benefit-item">
                            <span class="benefit-item__icon">✓</span>
                            <span class="benefit-item__text">Техподдержка 24/7</span>
                        </div>
                        <div class="benefit-item">
                            <span class="benefit-item__icon">✓</span>
                            <span class="benefit-item__text">Быстрый запуск</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Дополнительные блоки -->
        <div class="tariff-detail__sections">
            
            <!-- Детализация стоимости -->
            <?php if ($arItem['EQUIPMENT_COST'] > 0 || $arItem['INSTALLATION_COST'] > 0 || $arItem['SUBSCRIPTION_COST'] > 0): ?>
                <section class="info-section">
                    <h2 class="info-section__title">
                        <span class="info-section__icon">💰</span>
                        Структура стоимости
                    </h2>
                    <div class="price-breakdown">
                        <?php if ($arItem['EQUIPMENT_COST'] > 0): ?>
                            <div class="price-breakdown__item">
                                <span class="price-breakdown__label">Оборудование</span>
                                <span class="price-breakdown__value"><?= number_format($arItem['EQUIPMENT_COST'], 0, '.', ' ') ?> ₽</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($arItem['INSTALLATION_COST'] > 0): ?>
                            <div class="price-breakdown__item">
                                <span class="price-breakdown__label">Установка и настройка</span>
                                <span class="price-breakdown__value"><?= number_format($arItem['INSTALLATION_COST'], 0, '.', ' ') ?> ₽</span>
                            </div>
                        <?php endif; ?>
                        
                        <?php if ($arItem['SUBSCRIPTION_COST'] > 0): ?>
                            <div class="price-breakdown__item">
                                <span class="price-breakdown__label">Абонентская плата</span>
                                <span class="price-breakdown__value"><?= number_format($arItem['SUBSCRIPTION_COST'], 0, '.', ' ') ?> ₽/год</span>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Состав пакета -->
            <?php if ($arItem['PACKAGE_DESCRIPTION']): ?>
                <section class="info-section">
                    <h2 class="info-section__title">
                        <span class="info-section__icon">📦</span>
                        Состав тарифа
                    </h2>
                    <div class="info-section__content">
                        <?= $arItem['PACKAGE_DESCRIPTION'] ?>
                    </div>
                </section>
            <?php endif; ?>

            <!-- Подробное описание -->
            <?php if ($arItem['DETAIL_TEXT']): ?>
                <section class="info-section">
                    <h2 class="info-section__title">
                        <span class="info-section__icon">📄</span>
                        Подробное описание
                    </h2>
                    <div class="info-section__content">
                        <?= $arItem['DETAIL_TEXT'] ?>
                    </div>
                </section>
            <?php endif; ?>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    // Обработка количества товара
    const quantityField = document.querySelector("[data-entity='basket-item-quantity-field']");
    const totalValue = document.querySelector(".purchase-card__total-value");
    const minusBtn = document.querySelector("[data-action='minus']");
    const plusBtn = document.querySelector("[data-action='plus']");
    
    if (quantityField && totalValue) {
        const price = parseFloat(totalValue.getAttribute("data-price")) || 0;
        const maxQuantity = parseInt(quantityField.getAttribute("max")) || 999999;
        
        function updateTotal() {
            let quantity = parseInt(quantityField.value) || 1;
            if (quantity < 1) quantity = 1;
            if (quantity > maxQuantity) quantity = maxQuantity;
            
            quantityField.value = quantity;
            const total = price * quantity;
            totalValue.textContent = total.toLocaleString("ru-RU") + " ₽";
            
            // Обновляем data-quantity для кнопки корзины
            const basketBtn = document.querySelector("[data-action='basket']");
            if (basketBtn) {
                basketBtn.setAttribute('data-quantity', quantity);
            }
        }
        
        // Обработчики событий
        quantityField.addEventListener("input", updateTotal);
        quantityField.addEventListener("change", updateTotal);
        
        if (minusBtn) {
            minusBtn.addEventListener("click", function() {
                let val = parseInt(quantityField.value) || 1;
                if (val > 1) {
                    quantityField.value = val - 1;
                    updateTotal();
                }
            });
        }
        
        if (plusBtn) {
            plusBtn.addEventListener("click", function() {
                let val = parseInt(quantityField.value) || 1;
                if (val < maxQuantity) {
                    quantityField.value = val + 1;
                    updateTotal();
                }
            });
        }
        
        // Инициализация
        updateTotal();
    }
    
    // Инициализация кнопки корзины
    setTimeout(function() {
        const basketBtn = document.querySelector("[data-action='basket']");
        if (basketBtn && typeof JItemAction !== 'undefined') {
            JItemAction.factory(basketBtn);
        }
        
        // Обновляем состояния
        if (typeof JItemAction !== 'undefined') {
            JItemAction.markItems();
            JItemAction.markBadges();
        }
    }, 100);
});
</script>