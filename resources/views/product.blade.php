@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="product-page">
            <div class="container product-container">
                <div class="product-layout">
                    <div class="product-gallery">
                        <div class="product-main-image">
                            <div class="image-placeholder">
                                <span>Торт "Классический бисквитный"</span>
                            </div>
                        </div>
                        <div class="product-thumbnails">
                            <div class="image-placeholder product-thumbnail active">
                                <span>1</span>
                            </div>
                            <div class="image-placeholder product-thumbnail">
                                <span>2</span>
                            </div>
                            <div class="image-placeholder product-thumbnail">
                                <span>3</span>
                            </div>
                            <div class="image-placeholder product-thumbnail">
                                <span>4</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-info">
                        <div class="product-category">Торты</div>
                        <h1 class="product-title">Классический бисквитный торт</h1>
                        <p class="product-description">
                            Нежный бисквит с кремом из взбитых сливок и свежими ягодами.
                            Идеальный выбор для любого праздника - от дня рождения до корпоративного мероприятия.
                        </p>

                        <div class="product-features">
                            <ul class="feature-list">
                                <li class="feature-item">
                                    <i class="fas fa-check"></i> Нежный ванильный бисквит
                                </li>
                                <li class="feature-item">
                                    <i class="fas fa-check"></i> Взбитые сливки 33% жирности
                                </li>
                                <li class="feature-item">
                                    <i class="fas fa-check"></i> Свежие сезонные ягоды
                                </li>
                                <li class="feature-item">
                                    <i class="fas fa-check"></i> Без искусственных красителей
                                </li>
                            </ul>
                        </div>

                        <div class="product-price-section">
                            <div class="product-price">2 500 ₽</div>
                            <div class="product-weight">Вес: 1.5 кг (8-10 персон)</div>
                            <div class="product-actions">
                                <div class="quantity-selector">
                                    <button class="quantity-btn minus">-</button>
                                    <input type="number" class="quantity-input" value="1" min="1" max="10">
                                    <button class="quantity-btn plus">+</button>
                                </div>
                                <button class="add-to-cart-btn">В корзину</button>
                            </div>
                        </div>

                        <div class="product-details">
                            <div class="details-tabs">
                                <button class="details-tab active" data-tab="ingredients">Состав</button>
                                <button class="details-tab" data-tab="nutrition">Пищевая ценность</button>
                                <button class="details-tab" data-tab="delivery">Доставка</button>
                            </div>

                            <div class="tab-content active" id="ingredients-content">
                                <ul class="ingredients-list">
                                    <li class="ingredients-item">Бисквит: мука пшеничная, яйца куриные, сахар, масло сливочное, разрыхлитель, ваниль</li>
                                    <li class="ingredients-item">Крем: сливки 33%, сахарная пудра, желатин</li>
                                    <li class="ingredients-item">Начинка: клубника свежая, черника, малина</li>
                                    <li class="ingredients-item">Декор: ягоды свежие, листья мяты</li>
                                </ul>
                            </div>

                            <div class="tab-content" id="nutrition-content">
                                <ul class="nutrition-list">
                                    <li class="nutrition-item">
                                        <span>Калорийность</span>
                                        <span class="nutrition-value">320 ккал/100г</span>
                                    </li>
                                    <li class="nutrition-item">
                                        <span>Белки</span>
                                        <span class="nutrition-value">5.2 г</span>
                                    </li>
                                    <li class="nutrition-item">
                                        <span>Жиры</span>
                                        <span class="nutrition-value">18.4 г</span>
                                    </li>
                                    <li class="nutrition-item">
                                        <span>Углеводы</span>
                                        <span class="nutrition-value">35.8 г</span>
                                    </li>
                                </ul>
                            </div>

                            <div class="tab-content" id="delivery-content">
                                <p>Доставка осуществляется в течение 2 часов после готовности торта.</p>
                                <p>Стоимость доставки: 300 ₽ в пределах города.</p>
                                <p>Торт требует хранения в холодильнике.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="related-products">
                    <h2 class="section-title">Похожие торты</h2>
                    <div class="related-grid">
                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Торт "Шоколадный"</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Шоколадный ганаш</h3>
                                <p class="product__desc">Влажный шоколадный бисквит с бельгийским шоколадом</p>
                                <p class="product__price">3 200 ₽</p>
                                <button class="product__button">Выбрать</button>
                            </div>
                        </div>

                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Торт "Красный бархат"</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Красный бархат</h3>
                                <p class="product__desc">Знаменитый американский десерт с сырным кремом</p>
                                <p class="product__price">3 800 ₽</p>
                                <button class="product__button">Выбрать</button>
                            </div>
                        </div>

                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Торт "Медовик"</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Медовик классический</h3>
                                <p class="product__desc">Нежные медовые коржи со сметанным кремом</p>
                                <p class="product__price">2 700 ₽</p>
                                <button class="product__button">Выбрать</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const tabs = document.querySelectorAll('.details-tab');
            const tabContents = document.querySelectorAll('.tab-content');

            tabs.forEach(tab => {
                tab.addEventListener('click', function() {
                    const tabId = this.dataset.tab;

                    tabs.forEach(t => t.classList.remove('active'));
                    tabContents.forEach(content => content.classList.remove('active'));

                    this.classList.add('active');
                    document.getElementById(`${tabId}-content`).classList.add('active');
                });
            });

            const minusBtn = document.querySelector('.quantity-btn.minus');
            const plusBtn = document.querySelector('.quantity-btn.plus');
            const quantityInput = document.querySelector('.quantity-input');

            minusBtn.addEventListener('click', function() {
                let value = parseInt(quantityInput.value);
                if (value > 1) {
                    quantityInput.value = value - 1;
                }
            });

            plusBtn.addEventListener('click', function() {
                let value = parseInt(quantityInput.value);
                if (value < 10) {
                    quantityInput.value = value + 1;
                }
            });

            const thumbnails = document.querySelectorAll('.product-thumbnail');
            const mainImage = document.querySelector('.product-main-image .image-placeholder');

            thumbnails.forEach(thumb => {
                thumb.addEventListener('click', function() {
                    thumbnails.forEach(t => t.classList.remove('active'));
                    this.classList.add('active');
                });
            });

            const addToCartBtn = document.querySelector('.add-to-cart-btn');
            addToCartBtn.addEventListener('click', function() {
                const quantity = quantityInput.value;
                alert(`Торт "Классический бисквитный" добавлен в корзину!\nКоличество: ${quantity} шт.`);
            });
        });
    </script>
@endsection
