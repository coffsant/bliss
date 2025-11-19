@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="menu-hero">
            <div class="container">
                <div class="menu-hero__content">
                    <h1 class="menu-hero__title">Меню кофейни Bliss</h1>
                    <p class="menu-hero__subtitle">Широкий выбор десертов, напитков и выпечки из натуральных ингредиентов</p>
                </div>
            </div>
        </section>

        <section class="menu-categories">
            <div class="container">
                <div class="menu-categories__nav">
                    <button class="category-btn active" data-category="cakes">Торты</button>
                    <button class="category-btn" data-category="desserts">Десерты</button>
                    <button class="category-btn" data-category="pastries">Выпечка</button>
                    <button class="category-btn" data-category="drinks">Напитки</button>
                </div>
            </div>
        </section>

        <section class="menu-items active" id="cakes-category">
            <div class="container">
                <h2 class="section-title">Торты</h2>
                <div class="menu__grid">
                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Классический"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Классический бисквитный</h3>
                            <p class="menu-item__desc">Нежный бисквит с кремом из взбитых сливок и свежими ягодами</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">2 500 ₽</span>
                                <span class="menu-item__weight">1.5 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Шоколадный"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Шоколадный ганаш</h3>
                            <p class="menu-item__desc">Влажный шоколадный бисквит с бельгийским шоколадом и орехами</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">3 200 ₽</span>
                                <span class="menu-item__weight">2 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Красный бархат"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Красный бархат</h3>
                            <p class="menu-item__desc">Знаменитый американский десерт с сырным кремом и ягодами</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">3 800 ₽</span>
                                <span class="menu-item__weight">1.8 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Морковный"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Морковный с грецким орехом</h3>
                            <p class="menu-item__desc">Пряный бисквит с морковью, орехами и сливочным сыром</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">2 900 ₽</span>
                                <span class="menu-item__weight">1.6 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Медовик"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Медовик классический</h3>
                            <p class="menu-item__desc">Нежные медовые коржи со сметанным кремом</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">2 700 ₽</span>
                                <span class="menu-item__weight">1.7 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Торт "Птичье молоко"</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Птичье молоко</h3>
                            <p class="menu-item__desc">Нежное суфле на основе сгущенного молока и шоколадная глазурь</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">3 100 ₽</span>
                                <span class="menu-item__weight">1.4 кг</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-items" id="desserts-category">
            <div class="container">
                <h2 class="section-title">Десерты</h2>
                <div class="menu__grid">
                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Чизкейк Нью-Йорк</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Чизкейк Нью-Йорк</h3>
                            <p class="menu-item__desc">Классический чизкейк с нежной текстурой и песочной основой</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">350 ₽</span>
                                <span class="menu-item__weight">150 г</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Тирамису</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Тирамису классический</h3>
                            <p class="menu-item__desc">Итальянский десерт с кофейной пропиткой и кремом маскарпоне</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">320 ₽</span>
                                <span class="menu-item__weight">120 г</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Эклеры</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Эклеры ассорти</h3>
                            <p class="menu-item__desc">Заварные пирожные с шоколадной, ванильной и кофейной начинкой</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">180 ₽</span>
                                <span class="menu-item__weight">80 г</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-items" id="pastries-category">
            <div class="container">
                <h2 class="section-title">Выпечка</h2>
                <div class="menu__grid">
                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Круассаны</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Круассан с миндальным кремом</h3>
                            <p class="menu-item__desc">Слоеное тесто с нежной миндальной начинкой</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">150 ₽</span>
                                <span class="menu-item__weight">90 г</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Пирог с ягодами</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Пирог с сезонными ягодами</h3>
                            <p class="menu-item__desc">Песочная основа с кремом и свежими ягодами</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">280 ₽</span>
                                <span class="menu-item__weight">200 г</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="menu-items" id="drinks-category">
            <div class="container">
                <h2 class="section-title">Напитки</h2>
                <div class="menu__grid">
                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Кофе латте</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Латте классический</h3>
                            <p class="menu-item__desc">Эспрессо с молоком и нежной молочной пенкой</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">220 ₽</span>
                                <span class="menu-item__weight">300 мл</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>

                    <div class="menu-item">
                        <div class="menu-item__image">
                            <div class="image-placeholder small">
                                <span>Капучино</span>
                            </div>
                        </div>
                        <div class="menu-item__info">
                            <h3 class="menu-item__title">Капучино с корицей</h3>
                            <p class="menu-item__desc">Идеальный баланс эспрессо, молока и воздушной пенки</p>
                            <div class="menu-item__bottom">
                                <span class="menu-item__price">200 ₽</span>
                                <span class="menu-item__weight">250 мл</span>
                                <button class="menu-item__button">В корзину</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const categoryBtns = document.querySelectorAll('.category-btn');
            const menuSections = document.querySelectorAll('.menu-items');

            categoryBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    categoryBtns.forEach(b => b.classList.remove('active'));
                    this.classList.add('active');

                    menuSections.forEach(section => section.classList.remove('active'));

                    const category = this.getAttribute('data-category');
                    const targetSection = document.getElementById(`${category}-category`);
                    if (targetSection) {
                        targetSection.classList.add('active');
                    }
                });
            });
        });
    </script>
@endsection
