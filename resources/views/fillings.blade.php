@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="menu-hero">
            <div class="container">
                <div class="menu-hero__content">
                    <h1 class="menu-hero__title">Начинки для тортов</h1>
                    <p class="menu-hero__subtitle">Более 30 видов начинок из натуральных ингредиентов для создания идеального торта</p>
                </div>
            </div>
        </section>

        <section class="filling-categories">
            <div class="container">
                <div class="filling-categories__nav">
                    <button class="filling-category-btn active" data-category="fruit">
                        <i class="fas fa-apple-alt"></i> Фруктовые
                    </button>
                    <button class="filling-category-btn" data-category="chocolate">
                        <i class="fas fa-cookie"></i> Шоколадные
                    </button>
                    <button class="filling-category-btn" data-category="cream">
                        <i class="fas fa-ice-cream"></i> Кремовые
                    </button>
                    <button class="filling-category-btn" data-category="caramel">
                        <i class="fas fa-candy-cane"></i> Карамельные
                    </button>
                    <button class="filling-category-btn" data-category="nut">
                        <i class="fas fa-seedling"></i> Ореховые
                    </button>
                </div>
            </div>
        </section>

        <section class="fillings-page">
            <div class="container">
                <div class="filling-category active" id="fruit-category">
                    <h2 class="filling-category__title">Фруктовые начинки</h2>
                    <p class="filling-category__desc">Свежие и консервированные фрукты, ягоды и цитрусовые для легких и освежающих тортов</p>

                    <div class="fillings-grid">
                        <div class="filling-card">
                            <div class="filling-card__image">
                                <div class="image-placeholder small">
                                    <span><i class="fas fa-stroopwafel"></i> Клубника со сливками</span>
                                </div>
                            </div>
                            <div class="filling-card__content">
                                <div class="filling-card__header">
                                    <h3 class="filling-card__title">Клубника со сливками</h3>
                                    <div class="filling-card__icon"><i class="fas fa-strawberry"></i></div>
                                </div>
                                <p class="filling-card__desc">Нежный бисквит со свежей клубникой и взбитыми сливками. Идеально для летних тортов.</p>

                                <div class="filling-card__features">
                                    <div class="feature-tags">
                                        <span class="feature-tag">Сезонная</span>
                                        <span class="feature-tag">Нежная</span>
                                        <span class="feature-tag">Фруктовая</span>
                                    </div>
                                </div>

                                <div class="filling-card__composition">
                                    <div class="composition-title">Состав:</div>
                                    <div class="composition-list">клубника свежая, сливки 33%, сахарная пудра, желатин</div>
                                </div>

                                <div class="filling-card__actions">
                                    <span class="filling-price">+ 300 ₽</span>
                                    <button class="select-filling-btn">Выбрать начинку</button>
                                </div>
                            </div>
                        </div>

                        <div class="filling-card">
                            <div class="filling-card__image">
                                <div class="image-placeholder small">
                                    <span><i class="fas fa-stroopwafel"></i> Манго-маракуйя</span>
                                </div>
                            </div>
                            <div class="filling-card__content">
                                <div class="filling-card__header">
                                    <h3 class="filling-card__title">Манго-маракуйя</h3>
                                    <div class="filling-card__icon"><i class="fas fa-tropical-fruit"></i></div>
                                </div>
                                <p class="filling-card__desc">Тропический мусс с ярким сочетанием спелого манго и кисловатой маракуйи.</p>

                                <div class="filling-card__features">
                                    <div class="feature-tags">
                                        <span class="feature-tag">Экзотическая</span>
                                        <span class="feature-tag">Яркая</span>
                                        <span class="feature-tag">Фруктовая</span>
                                    </div>
                                </div>

                                <div class="filling-card__composition">
                                    <div class="composition-title">Состав:</div>
                                    <div class="composition-list">пюре манго, пюре маракуйи, белый шоколад, сливки, желатин</div>
                                </div>

                                <div class="filling-card__actions">
                                    <span class="filling-price">+ 400 ₽</span>
                                    <button class="select-filling-btn">Выбрать начинку</button>
                                </div>
                            </div>
                        </div>

                        <div class="filling-card">
                            <div class="filling-card__image">
                                <div class="image-placeholder small">
                                    <span><i class="fas fa-stroopwafel"></i> Ягодный микс</span>
                                </div>
                            </div>
                            <div class="filling-card__content">
                                <div class="filling-card__header">
                                    <h3 class="filling-card__title">Ягодный микс</h3>
                                    <div class="filling-card__icon"><i class="fas fa-berries"></i></div>
                                </div>
                                <p class="filling-card__desc">Смесь сезонных ягод: черника, малина, ежевика и смородина в легком муссе.</p>

                                <div class="filling-card__features">
                                    <div class="feature-tags">
                                        <span class="feature-tag">Сезонная</span>
                                        <span class="feature-tag">Ягодная</span>
                                        <span class="feature-tag">Ароматная</span>
                                    </div>
                                </div>

                                <div class="filling-card__composition">
                                    <div class="composition-title">Состав:</div>
                                    <div class="composition-list">смесь ягод, сливки, сахар, лимонный сок, желатин</div>
                                </div>

                                <div class="filling-card__actions">
                                    <span class="filling-price">+ 350 ₽</span>
                                    <button class="select-filling-btn">Выбрать начинку</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="filling-category" id="chocolate-category">
                    <h2 class="filling-category__title">Шоколадные начинки</h2>
                    <p class="filling-category__desc">Насыщенные шоколадные начинки из бельгийского шоколада для истинных ценителей</p>

                    <div class="fillings-grid">
                        <div class="filling-card">
                            <div class="filling-card__image">
                                <div class="image-placeholder small">
                                    <span><i class="fas fa-stroopwafel"></i> Шоколадная ганаша</span>
                                </div>
                            </div>
                            <div class="filling-card__content">
                                <div class="filling-card__header">
                                    <h3 class="filling-card__title">Шоколадная ганаша</h3>
                                    <div class="filling-card__icon"><i class="fas fa-cookie-bite"></i></div>
                                </div>
                                <p class="filling-card__desc">Классическая ганаша из темного бельгийского шоколада с идеальной текстурой.</p>

                                <div class="filling-card__features">
                                    <div class="feature-tags">
                                        <span class="feature-tag">Классика</span>
                                        <span class="feature-tag">Насыщенная</span>
                                        <span class="feature-tag">Шоколадная</span>
                                    </div>
                                </div>

                                <div class="filling-card__composition">
                                    <div class="composition-title">Состав:</div>
                                    <div class="composition-list">темный шоколад 70%, сливки 33%, масло сливочное, мед</div>
                                </div>

                                <div class="filling-card__actions">
                                    <span class="filling-price">+ 200 ₽</span>
                                    <button class="select-filling-btn">Выбрать начинку</button>
                                </div>
                            </div>
                        </div>

                        <div class="filling-card">
                            <div class="filling-card__image">
                                <div class="image-placeholder small">
                                    <span><i class="fas fa-stroopwafel"></i> Шоколадный мусс</span>
                                </div>
                            </div>
                            <div class="filling-card__content">
                                <div class="filling-card__header">
                                    <h3 class="filling-card__title">Шоколадный мусс</h3>
                                    <div class="filling-card__icon"><i class="fas fa-mortar-pestle"></i></div>
                                </div>
                                <p class="filling-card__desc">Воздушный шоколадный мусс с какао и взбитыми сливками для нежной текстуры.</p>

                                <div class="filling-card__features">
                                    <div class="feature-tags">
                                        <span class="feature-tag">Воздушная</span>
                                        <span class="feature-tag">Нежная</span>
                                        <span class="feature-tag">Шоколадная</span>
                                    </div>
                                </div>

                                <div class="filling-card__composition">
                                    <div class="composition-title">Состав:</div>
                                    <div class="composition-list">молочный шоколад, сливки, яйца, сахар, какао-порошок</div>
                                </div>

                                <div class="filling-card__actions">
                                    <span class="filling-price">+ 250 ₽</span>
                                    <button class="select-filling-btn">Выбрать начинку</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <section class="filling-combinations">
                    <h2 class="section-title">Популярные сочетания</h2>
                    <div class="combinations-grid">
                        <div class="combination-card">
                            <h3 class="combination-card__title">
                                <i class="fas fa-crown"></i> Классическое
                            </h3>
                            <div class="combination-card__items">
                                <span class="combination-item">Ванильный бисквит</span>
                                <span class="combination-item">Клубничная начинка</span>
                                <span class="combination-item">Сливочный крем</span>
                            </div>
                            <p class="combination-card__desc">Идеально для детских праздников и летних тортов</p>
                        </div>

                        <div class="combination-card">
                            <h3 class="combination-card__title">
                                <i class="fas fa-gem"></i> Шоколадное наслаждение
                            </h3>
                            <div class="combination-card__items">
                                <span class="combination-item">Шоколадный бисквит</span>
                                <span class="combination-item">Шоколадная ганаша</span>
                                <span class="combination-item">Карамельный крем</span>
                            </div>
                            <p class="combination-card__desc">Для настоящих ценителей шоколада</p>
                        </div>

                        <div class="combination-card">
                            <h3 class="combination-card__title">
                                <i class="fas fa-umbrella-beach"></i> Тропический рай
                            </h3>
                            <div class="combination-card__items">
                                <span class="combination-item">Кокосовый бисквит</span>
                                <span class="combination-item">Манго-маракуйя</span>
                                <span class="combination-item">Кокосовый крем</span>
                            </div>
                            <p class="combination-card__desc">Экзотическое сочетание для особых случаев</p>
                        </div>
                    </div>
                </section>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryBtns = document.querySelectorAll('.filling-category-btn');
            const categories = document.querySelectorAll('.filling-category');

            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    categories.forEach(category => category.classList.remove('active'));

                    const category = this.getAttribute('data-category');
                    const targetCategory = document.getElementById(`${category}-category`);
                    if (targetCategory) {
                        targetCategory.classList.add('active');

                        targetCategory.scrollIntoView({
                            behavior: 'smooth',
                            block: 'start'
                        });
                    }
                });
            });

            const selectButtons = document.querySelectorAll('.select-filling-btn');
            selectButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    const card = this.closest('.filling-card');
                    const fillingName = card.querySelector('.filling-card__title').textContent;
                    const fillingPrice = card.querySelector('.filling-price').textContent;

                    alert(`Начинка "${fillingName}" выбрана!\nДоплата: ${fillingPrice}\n\nПерейдите в конструктор торта для сборки.`);
                });
            });
        });
    </script>
@endsection
