@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="menu-hero">
            <div class="container">
                <div class="menu-hero__content">
                    <h1 class="menu-hero__title">Собрать торт мечты</h1>
                    <p class="menu-hero__subtitle">Создайте уникальный торт из любимых ингредиентов</p>
                </div>
            </div>
        </section>

        <section class="cake-constructor">
            <div class="container">
                <div class="constructor-wrapper">
                    <div class="constructor-preview">
                        <div class="preview-card">
                            <div class="preview-image">
                                <div class="image-placeholder small">
                                    <span>Ваш торт</span>
                                </div>
                            </div>
                            <div class="preview-info">
                                <h3 class="preview-title">Индивидуальный торт</h3>
                                <div class="preview-details">
                                    <div class="detail">
                                        <span class="detail-label">Размер:</span>
                                        <span class="detail-value" id="preview-size">2 кг</span>
                                    </div>
                                    <div class="detail">
                                        <span class="detail-label">Бисквит:</span>
                                        <span class="detail-value" id="preview-biscuit">Ванильный</span>
                                    </div>
                                    <div class="detail">
                                        <span class="detail-label">Крем:</span>
                                        <span class="detail-value" id="preview-cream">Сливочный</span>
                                    </div>
                                    <div class="detail">
                                        <span class="detail-label">Начинка:</span>
                                        <span class="detail-value" id="preview-filling">Клубника</span>
                                    </div>
                                </div>
                                <div class="preview-price">
                                    <span class="price-total" id="preview-price">3 500 ₽</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="constructor-steps">
                        <div class="constructor-step active" data-step="size">
                            <h3 class="step-title">
                                <i class="fas fa-ruler-combined"></i> 1. Выберите размер
                            </h3>
                            <div class="options-grid">
                                <div class="option-card" data-value="1" data-price="2500">
                                    <div class="option-content">
                                        <span class="option-name">Маленький</span>
                                        <span class="option-desc">1-1.5 кг, 6-8 персон</span>
                                        <span class="option-price">2 500 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card active" data-value="2" data-price="3500">
                                    <div class="option-content">
                                        <span class="option-name">Средний</span>
                                        <span class="option-desc">2-2.5 кг, 10-12 персон</span>
                                        <span class="option-price">3 500 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="3" data-price="5000">
                                    <div class="option-content">
                                        <span class="option-name">Большой</span>
                                        <span class="option-desc">3-4 кг, 15-20 персон</span>
                                        <span class="option-price">5 000 ₽</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="constructor-step" data-step="biscuit">
                            <h3 class="step-title">
                                <i class="fas fa-bread-slice"></i> 2. Выберите бисквит
                            </h3>
                            <div class="options-grid">
                                <div class="option-card" data-value="vanilla" data-price="0">
                                    <div class="option-content">
                                        <span class="option-name">Ванильный</span>
                                        <span class="option-desc">Классический нежный бисквит</span>
                                        <span class="option-price">+ 0 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card active" data-value="chocolate" data-price="300">
                                    <div class="option-content">
                                        <span class="option-name">Шоколадный</span>
                                        <span class="option-desc">Насыщенный какао-вкус</span>
                                        <span class="option-price">+ 300 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="red-velvet" data-price="500">
                                    <div class="option-content">
                                        <span class="option-name">Красный бархат</span>
                                        <span class="option-desc">Нежный с какао и пищевым красителем</span>
                                        <span class="option-price">+ 500 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="carrot" data-price="400">
                                    <div class="option-content">
                                        <span class="option-name">Морковный</span>
                                        <span class="option-desc">С морковью и грецким орехом</span>
                                        <span class="option-price">+ 400 ₽</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="constructor-step" data-step="cream">
                            <h3 class="step-title">
                                <i class="fas fa-whipping-cream"></i> 3. Выберите крем
                            </h3>
                            <div class="options-grid">
                                <div class="option-card" data-value="buttercream" data-price="0">
                                    <div class="option-content">
                                        <span class="option-name">Сливочный</span>
                                        <span class="option-desc">Нежный крем на основе сливок</span>
                                        <span class="option-price">+ 0 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card active" data-value="cheese" data-price="400">
                                    <div class="option-content">
                                        <span class="option-name">Сырный</span>
                                        <span class="option-desc">Крем-чиз на основе маскарпоне</span>
                                        <span class="option-price">+ 400 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="ganache" data-price="500">
                                    <div class="option-content">
                                        <span class="option-name">Шоколадная ганаша</span>
                                        <span class="option-desc">На основе бельгийского шоколада</span>
                                        <span class="option-price">+ 500 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="caramel" data-price="300">
                                    <div class="option-content">
                                        <span class="option-name">Карамельный</span>
                                        <span class="option-desc">С карамелью и морской солью</span>
                                        <span class="option-price">+ 300 ₽</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="constructor-step" data-step="filling">
                            <h3 class="step-title">
                                <i class="fas fa-fill-drip"></i> 4. Выберите начинку
                            </h3>
                            <div class="options-grid">
                                <div class="option-card" data-value="strawberry" data-price="300">
                                    <div class="option-content">
                                        <span class="option-name">Клубника</span>
                                        <span class="option-desc">Свежие ягоды клубники</span>
                                        <span class="option-price">+ 300 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card active" data-value="chocolate" data-price="200">
                                    <div class="option-content">
                                        <span class="option-name">Шоколадная</span>
                                        <span class="option-desc">Шоколадный мусс с какао</span>
                                        <span class="option-price">+ 200 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="berry-mix" data-price="400">
                                    <div class="option-content">
                                        <span class="option-name">Ягодный микс</span>
                                        <span class="option-desc">Смесь сезонных ягод</span>
                                        <span class="option-price">+ 400 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="caramel-nut" data-price="500">
                                    <div class="option-content">
                                        <span class="option-name">Карамельно-ореховый</span>
                                        <span class="option-desc">Карамель с грецким орехом</span>
                                        <span class="option-price">+ 500 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="none" data-price="0">
                                    <div class="option-content">
                                        <span class="option-name">Без начинки</span>
                                        <span class="option-desc">Только бисквит и крем</span>
                                        <span class="option-price">+ 0 ₽</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="constructor-step" data-step="decor">
                            <h3 class="step-title">
                                <i class="fas fa-paint-brush"></i> 5. Дополнительный декор
                            </h3>
                            <div class="options-grid">
                                <div class="option-card" data-value="none" data-price="0">
                                    <div class="option-content">
                                        <span class="option-name">Без декора</span>
                                        <span class="option-desc">Классическое оформление</span>
                                        <span class="option-price">+ 0 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="flowers" data-price="800">
                                    <div class="option-content">
                                        <span class="option-name">Цветочный декор</span>
                                        <span class="option-desc">Съедобные цветы и листья</span>
                                        <span class="option-price">+ 800 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="text" data-price="300">
                                    <div class="option-content">
                                        <span class="option-name">Надпись</span>
                                        <span class="option-desc">Поздравительная надпись</span>
                                        <span class="option-price">+ 300 ₽</span>
                                    </div>
                                </div>
                                <div class="option-card" data-value="figures" data-price="1000">
                                    <div class="option-content">
                                        <span class="option-name">Фигурки</span>
                                        <span class="option-desc">Съедобные фигурки по теме</span>
                                        <span class="option-price">+ 1 000 ₽</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="constructor-actions">
                            <button class="constructor-btn prev-btn" disabled>Назад</button>
                            <button class="constructor-btn next-btn">Далее</button>
                            <button class="constructor-btn complete-btn" style="display: none;">Заказать торт</button>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const steps = document.querySelectorAll('.constructor-step');
            const prevBtn = document.querySelector('.prev-btn');
            const nextBtn = document.querySelector('.next-btn');
            const completeBtn = document.querySelector('.complete-btn');
            let currentStep = 0;

            const cakeData = {
                size: { value: '2', price: 3500, name: 'Средний' },
                biscuit: { value: 'chocolate', price: 300, name: 'Шоколадный' },
                cream: { value: 'cheese', price: 400, name: 'Сырный' },
                filling: { value: 'chocolate', price: 200, name: 'Шоколадная' },
                decor: { value: 'none', price: 0, name: 'Без декора' }
            };

            function updatePreview() {
                const totalPrice = Object.values(cakeData).reduce((sum, item) => sum + item.price, 0);

                document.getElementById('preview-size').textContent = cakeData.size.name;
                document.getElementById('preview-biscuit').textContent = cakeData.biscuit.name;
                document.getElementById('preview-cream').textContent = cakeData.cream.name;
                document.getElementById('preview-filling').textContent = cakeData.filling.name;
                document.getElementById('preview-price').textContent = `${totalPrice.toLocaleString()} ₽`;
            }

            document.querySelectorAll('.option-card').forEach(card => {
                card.addEventListener('click', function() {
                    const step = this.closest('.constructor-step').dataset.step;
                    const value = this.dataset.value;
                    const price = parseInt(this.dataset.price);
                    const name = this.querySelector('.option-name').textContent;

                    this.closest('.options-grid').querySelectorAll('.option-card').forEach(c => {
                        c.classList.remove('active');
                    });

                    this.classList.add('active');

                    cakeData[step] = { value, price, name };
                    updatePreview();
                });
            });

            function showStep(stepIndex) {
                steps.forEach((step, index) => {
                    step.classList.toggle('active', index === stepIndex);
                });

                prevBtn.disabled = stepIndex === 0;
                nextBtn.style.display = stepIndex < steps.length - 1 ? 'block' : 'none';
                completeBtn.style.display = stepIndex === steps.length - 1 ? 'block' : 'none';

                currentStep = stepIndex;
            }

            prevBtn.addEventListener('click', () => {
                if (currentStep > 0) {
                    showStep(currentStep - 1);
                }
            });

            nextBtn.addEventListener('click', () => {
                if (currentStep < steps.length - 1) {
                    showStep(currentStep + 1);
                }
            });

            completeBtn.addEventListener('click', () => {
                const totalPrice = Object.values(cakeData).reduce((sum, item) => sum + item.price, 0);
                alert(`Торт успешно собран!\nИтоговая стоимость: ${totalPrice.toLocaleString()} ₽\n\nМы свяжемся с вами для уточнения деталей заказа.`);
            });
            updatePreview();
            showStep(0);
        });
    </script>
@endsection
