@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="checkout-page">
            <div class="container checkout-container">
                <div class="checkout-steps">
                    <div class="checkout-step completed">
                        <div class="step-number">1</div>
                        <span>Корзина</span>
                    </div>
                    <div class="checkout-step active">
                        <div class="step-number">2</div>
                        <span>Оформление</span>
                    </div>
                    <div class="checkout-step">
                        <div class="step-number">3</div>
                        <span>Подтверждение</span>
                    </div>
                </div>

                <div class="checkout-layout">
                    <div class="checkout-main">
                        <div class="checkout-section">
                            <h3 class="section-title">Контактная информация</h3>
                            <form class="delivery-form">
                                <div class="form-row">
                                    <div class="form-group">
                                        <label for="firstName" class="form-label">Имя *</label>
                                        <input type="text" id="firstName" class="form-input" value="Анна" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="lastName" class="form-label">Фамилия *</label>
                                        <input type="text" id="lastName" class="form-input" value="Иванова" required>
                                    </div>
                                </div>

                                <div class="form-group">
                                    <label for="phone" class="form-label">Телефон *</label>
                                    <input type="tel" id="phone" class="form-input" value="+7 (999) 999-99-99" required>
                                </div>

                                <div class="form-group">
                                    <label for="email" class="form-label">Email *</label>
                                    <input type="email" id="email" class="form-input" value="anna@example.com" required>
                                </div>
                            </form>
                        </div>

                        <div class="checkout-section">
                            <h3 class="section-title">Адрес доставки</h3>
                            <div class="delivery-address">
                                <div class="address-fields">
                                    <div class="form-group">
                                        <label for="address" class="form-label">Адрес *</label>
                                        <input type="text" id="address" class="form-input" value="г. Владивосток, ул. Примерная, 123" required>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="apartment" class="form-label">Квартира/Офис</label>
                                            <input type="text" id="apartment" class="form-input" value="45">
                                        </div>
                                        <div class="form-group">
                                            <label for="entrance" class="form-label">Подъезд</label>
                                            <input type="text" id="entrance" class="form-input" value="3">
                                        </div>
                                    </div>

                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="floor" class="form-label">Этаж</label>
                                            <input type="text" id="floor" class="form-input" value="5">
                                        </div>
                                        <div class="form-group">
                                            <label for="intercom" class="form-label">Домофон</label>
                                            <input type="text" id="intercom" class="form-input" value="45">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-section">
                            <h3 class="section-title">Время доставки</h3>
                            <div class="delivery-time">
                                <div class="time-options">
                                    <div class="time-option selected">
                                        <div class="time-slot">Как можно скорее</div>
                                        <div class="time-desc">~ 2 часа</div>
                                    </div>
                                    <div class="time-option">
                                        <div class="time-slot">14:00 - 16:00</div>
                                        <div class="time-desc">Сегодня</div>
                                    </div>
                                    <div class="time-option">
                                        <div class="time-slot">16:00 - 18:00</div>
                                        <div class="time-desc">Сегодня</div>
                                    </div>
                                    <div class="time-option">
                                        <div class="time-slot">18:00 - 20:00</div>
                                        <div class="time-desc">Сегодня</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="checkout-section">
                            <h3 class="section-title">Способ оплаты</h3>
                            <div class="payment-methods">
                                <label class="payment-method selected">
                                    <input type="radio" name="payment" class="payment-radio" value="card" checked>
                                    <div class="payment-icon">
                                        <i class="fas fa-credit-card"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Банковская карта</div>
                                        <div class="payment-desc">Visa, Mastercard, Мир</div>
                                    </div>
                                </label>

                                <label class="payment-method">
                                    <input type="radio" name="payment" class="payment-radio" value="cash">
                                    <div class="payment-icon">
                                        <i class="fas fa-money-bill-wave"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Наличными</div>
                                        <div class="payment-desc">Оплата при получении</div>
                                    </div>
                                </label>

                                <label class="payment-method">
                                    <input type="radio" name="payment" class="payment-radio" value="online">
                                    <div class="payment-icon">
                                        <i class="fas fa-wallet"></i>
                                    </div>
                                    <div class="payment-info">
                                        <div class="payment-name">Онлайн-кошелек</div>
                                        <div class="payment-desc">ЮMoney, QIWI</div>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <div class="checkout-section">
                            <h3 class="section-title">Комментарий к заказу</h3>
                            <div class="comment-field">
                                <textarea class="comment-textarea" placeholder="Укажите дополнительные пожелания к заказу..."></textarea>
                            </div>
                        </div>
                    </div>

                    <aside class="order-summary">
                        <h3 class="section-title">Ваш заказ</h3>

                        <div class="order-items">
                            <div class="order-item">
                                <div class="order-item-info">
                                    <div class="order-item-name">Индивидуальный торт "Клубничная мечта"</div>
                                    <div class="order-item-details">2 кг × 1</div>
                                </div>
                                <div class="order-item-price">3 800 ₽</div>
                            </div>

                            <div class="order-item">
                                <div class="order-item-info">
                                    <div class="order-item-name">Красный бархат</div>
                                    <div class="order-item-details">1.8 кг × 1</div>
                                </div>
                                <div class="order-item-price">3 200 ₽</div>
                            </div>

                            <div class="order-item">
                                <div class="order-item-info">
                                    <div class="order-item-name">Эклеры ассорти</div>
                                    <div class="order-item-details">6 шт × 1</div>
                                </div>
                                <div class="order-item-price">450 ₽</div>
                            </div>
                        </div>

                        <div class="order-totals">
                            <div class="order-total-item">
                                <span>Товары (3)</span>
                                <span>7 450 ₽</span>
                            </div>
                            <div class="order-total-item">
                                <span>Скидка</span>
                                <span>- 500 ₽</span>
                            </div>
                            <div class="order-total-item">
                                <span>Доставка</span>
                                <span>300 ₽</span>
                            </div>
                            <div class="order-total-item final">
                                <span>Итого</span>
                                <span>7 250 ₽</span>
                            </div>
                        </div>

                        <button class="place-order-btn" id="placeOrderBtn">Оформить заказ</button>
                        <div class="security-notice">
                            <i class="fas fa-shield-alt"></i> Ваши данные защищены
                        </div>
                    </aside>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const phoneInput = document.getElementById('phone');
            phoneInput.addEventListener('input', function(e) {
                let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                e.target.value = '+7' + (x[2] ? ' (' + x[2] : '') + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
            });

            document.querySelectorAll('.time-option').forEach(option => {
                option.addEventListener('click', function() {
                    document.querySelectorAll('.time-option').forEach(opt => {
                        opt.classList.remove('selected');
                    });
                    this.classList.add('selected');
                });
            });

            document.querySelectorAll('.payment-radio').forEach(radio => {
                radio.addEventListener('change', function() {
                    document.querySelectorAll('.payment-method').forEach(method => {
                        method.classList.remove('selected');
                    });
                    this.closest('.payment-method').classList.add('selected');
                });
            });

            const placeOrderBtn = document.getElementById('placeOrderBtn');
            placeOrderBtn.addEventListener('click', function() {
                const requiredFields = document.querySelectorAll('input[required]');
                let isValid = true;

                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        isValid = false;
                        field.style.borderColor = '#e74c3c';
                    } else {
                        field.style.borderColor = '#D4C9BC';
                    }
                });

                if (isValid) {
                    alert('Заказ успешно оформлен! Ожидайте звонка для подтверждения.');
                } else {
                    alert('Пожалуйста, заполните все обязательные поля (отмечены *)');
                }
            });
        });
    </script>
@endsection
