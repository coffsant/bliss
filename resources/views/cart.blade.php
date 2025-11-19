@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="cart-page">
            <div class="container cart-container">
                <div class="cart-header">
                    <h1 class="cart-title">Корзина</h1>
                    <p class="cart-subtitle">Проверьте состав заказа перед оформлением</p>
                </div>

                <div class="cart-layout">
                    <div class="cart-items">
                        <div class="cart-items-list" id="cartItems">
                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <div class="image-placeholder small">
                                        <span>Индивидуальный торт</span>
                                    </div>
                                </div>
                                <div class="cart-item-info">
                                    <div class="cart-item-name">Индивидуальный торт "Клубничная мечта"</div>
                                    <div class="cart-item-details">
                                        Размер: 2 кг<br>
                                        Бисквит: шоколадный<br>
                                        Крем: сливочный<br>
                                        Начинка: клубничная
                                    </div>
                                    <div class="cart-item-actions">
                                        <button class="cart-item-remove" data-item="1">Удалить</button>
                                        <button class="cart-item-remove">В избранное</button>
                                    </div>
                                </div>
                                <div class="cart-item-controls">
                                    <div class="cart-item-price">3 800 ₽</div>
                                    <div class="quantity-controls">
                                        <button class="quantity-btn minus" data-item="1">-</button>
                                        <input type="number" class="quantity-input" value="1" min="1" max="10" data-item="1">
                                        <button class="quantity-btn plus" data-item="1">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <div class="image-placeholder small">
                                        <span>Красный бархат</span>
                                    </div>
                                </div>
                                <div class="cart-item-info">
                                    <div class="cart-item-name">Красный бархат</div>
                                    <div class="cart-item-details">
                                        Классический рецепт с кремом из маскарпоне
                                    </div>
                                    <div class="cart-item-actions">
                                        <button class="cart-item-remove" data-item="2">Удалить</button>
                                        <button class="cart-item-remove">В избранное</button>
                                    </div>
                                </div>
                                <div class="cart-item-controls">
                                    <div class="cart-item-price">3 200 ₽</div>
                                    <div class="quantity-controls">
                                        <button class="quantity-btn minus" data-item="2">-</button>
                                        <input type="number" class="quantity-input" value="1" min="1" max="10" data-item="2">
                                        <button class="quantity-btn plus" data-item="2">+</button>
                                    </div>
                                </div>
                            </div>

                            <div class="cart-item">
                                <div class="cart-item-image">
                                    <div class="image-placeholder small">
                                        <span>Эклеры ассорти</span>
                                    </div>
                                </div>
                                <div class="cart-item-info">
                                    <div class="cart-item-name">Эклеры ассорти</div>
                                    <div class="cart-item-details">
                                        6 шт: шоколадные, ванильные, кофейные
                                    </div>
                                    <div class="cart-item-actions">
                                        <button class="cart-item-remove" data-item="3">Удалить</button>
                                        <button class="cart-item-remove">В избранное</button>
                                    </div>
                                </div>
                                <div class="cart-item-controls">
                                    <div class="cart-item-price">450 ₽</div>
                                    <div class="quantity-controls">
                                        <button class="quantity-btn minus" data-item="3">-</button>
                                        <input type="number" class="quantity-input" value="1" min="1" max="10" data-item="3">
                                        <button class="quantity-btn plus" data-item="3">+</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="cart-empty" id="emptyCart" style="display: none;">
                            <div class="cart-empty-icon">
                                <i class="fas fa-shopping-cart"></i>
                            </div>
                            <h3 class="cart-empty-title">Корзина пуста</h3>
                            <p class="cart-empty-desc">Добавьте товары из меню, чтобы сделать заказ</p>
                            <a href="{{ route('menu') }}" class="action-btn primary">Перейти в меню</a>
                        </div>

                    <aside class="cart-summary">
                        <h3 class="summary-title">Ваш заказ</h3>

                        <div class="summary-list">
                            <div class="summary-item">
                                <span>3 товара</span>
                                <span class="summary-value">7 450 ₽</span>
                            </div>
                            <div class="summary-item">
                                <span>Скидка</span>
                                <span class="summary-value">- 500 ₽</span>
                            </div>
                            <div class="summary-item">
                                <span>Доставка</span>
                                <span class="summary-value">300 ₽</span>
                            </div>
                            <div class="summary-item total">
                                <span>Итого</span>
                                <span class="summary-value">7 250 ₽</span>
                            </div>
                        </div>

                        <div class="delivery-options">
                            <div class="delivery-title">Способ доставки</div>

                            <label class="delivery-option selected">
                                <input type="radio" name="delivery" class="delivery-radio" value="courier" checked>
                                <div class="delivery-info">
                                    <div class="delivery-name">Курьерская доставка</div>
                                    <div class="delivery-desc">Доставка в течение 2 часов</div>
                                </div>
                                <div class="delivery-price">300 ₽</div>
                            </label>

                            <label class="delivery-option">
                                <input type="radio" name="delivery" class="delivery-radio" value="pickup">
                                <div class="delivery-info">
                                    <div class="delivery-name">Самовывоз</div>
                                    <div class="delivery-desc">ул. Примерная, 123</div>
                                </div>
                                <div class="delivery-price">0 ₽</div>
                            </label>
                        </div>

                        <button class="checkout-btn" id="checkoutBtn">Перейти к оформлению</button>
                        <a href="{{ route('menu') }}" class="continue-shopping">Продолжить покупки</a>
                    </aside>
                </div>

                <section class="cart-recommendations">
                    <h2 class="section-title">Добавьте к заказу</h2>
                    <div class="recommendations-grid">
                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Чизкейк Нью-Йорк</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Чизкейк Нью-Йорк</h3>
                                <p class="product__desc">Классический чизкейк с нежной текстурой</p>
                                <p class="product__price">350 ₽</p>
                                <button class="product__button">В корзину</button>
                            </div>
                        </div>

                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Круассан миндальный</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Круассан миндальный</h3>
                                <p class="product__desc">Слоеное тесто с миндальным кремом</p>
                                <p class="product__price">150 ₽</p>
                                <button class="product__button">В корзину</button>
                            </div>
                        </div>

                        <div class="product-card">
                            <div class="product__image">
                                <div class="image-placeholder small">
                                    <span>Латте классический</span>
                                </div>
                            </div>
                            <div class="product__info">
                                <h3 class="product__title">Латте классический</h3>
                                <p class="product__desc">Эспрессо с молоком и молочной пенкой</p>
                                <p class="product__price">220 ₽</p>
                                <button class="product__button">В корзину</button>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const cartItems = document.getElementById('cartItems');
            const emptyCart = document.getElementById('emptyCart');
            const checkoutBtn = document.getElementById('checkoutBtn');

            function updateCartSummary() {
                console.log('Корзина обновлена');
            }

            document.querySelectorAll('.quantity-btn').forEach(btn => {
                btn.addEventListener('click', function() {
                    const itemId = this.getAttribute('data-item');
                    const input = document.querySelector(`.quantity-input[data-item="${itemId}"]`);
                    let value = parseInt(input.value);

                    if (this.classList.contains('minus')) {
                        if (value > 1) {
                            input.value = value - 1;
                        }
                    } else if (this.classList.contains('plus')) {
                        if (value < 10) {
                            input.value = value + 1;
                        }
                    }

                    updateCartSummary();
                });
            });

            document.querySelectorAll('.cart-item-remove').forEach(btn => {
                btn.addEventListener('click', function() {
                    if (this.textContent === 'Удалить') {
                        const itemId = this.getAttribute('data-item');
                        const item = document.querySelector(`.cart-item:has(.quantity-input[data-item="${itemId}"])`);

                        if (item) {
                            item.style.opacity = '0';
                            setTimeout(() => {
                                item.remove();
                                checkEmptyCart();
                            }, 300);
                        }
                    } else if (this.textContent === 'В избранное') {
                        alert('Товар добавлен в избранное!');
                    }
                });
            });

            function checkEmptyCart() {
                const items = document.querySelectorAll('.cart-item');
                if (items.length === 0) {
                    cartItems.style.display = 'none';
                    emptyCart.style.display = 'block';
                    checkoutBtn.disabled = true;
                    checkoutBtn.textContent = 'Корзина пуста';
                    checkoutBtn.style.opacity = '0.6';
                    checkoutBtn.style.cursor = 'not-allowed';
                }
            }

            document.querySelectorAll('.delivery-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.delivery-option').forEach(option => {
                        option.classList.remove('selected');
                    });
                    this.closest('.delivery-option').classList.add('selected');
                    updateCartSummary();
                });
            });

            checkoutBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    window.location.href = "{{ route('checkout') }}";
                }
            });

            document.querySelectorAll('.recommendations-grid .product__button').forEach(btn => {
                btn.addEventListener('click', function() {
                    const productCard = this.closest('.product-card');
                    const productName = productCard.querySelector('.product__title').textContent;
                    const productPrice = productCard.querySelector('.product__price').textContent;

                    alert(`Товар "${productName}" добавлен в корзину!`);
                });
            });

            updateCartSummary();
        });
    </script>
@endsection
