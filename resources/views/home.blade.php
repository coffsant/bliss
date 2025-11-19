@extends('layouts.app')

@section('content')
    <section class="hero">
        <div class="hero__image">
            <div class="image-placeholder">
                <span>Индивидуальные торты от кофейни Bliss</span>
            </div>
            <div class="container">
                <div class="hero__content">
                    <h1 class="hero__title">Индивидуальные торты<br>от кофейни Bliss</h1>
                    <p class="hero__subtitle">Создаём элегантные десерты из натуральных ингредиентов. Более 30 видов начинок, авторский декор и быстрая доставка</p>
                    <div class="hero__buttons">
                        <a href="{{ route('custom-cake') }}" class="hero__button primary">Собрать торт</a>
                        <a href="{{ route('menu') }}" class="hero__button secondary">Смотреть каталог</a>
                    </div>
                    <div class="hero__stats">
                        <div class="stat">
                            <span class="stat__number">8</span>
                            <span class="stat__text">лет на рынке</span>
                        </div>
                        <div class="stat">
                            <span class="stat__number">2</span>
                            <span class="stat__text">часа изготовление</span>
                        </div>
                        <div class="stat">
                            <span class="stat__number">{{ \App\Models\Filling::where('is_active', true)->count() }}+</span>
                            <span class="stat__text">видов начинок</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="features">
        <div class="container">
            <div class="features__grid">
                <div class="feature">
                    <div class="feature__icon">
                        <i class="fas fa-leaf"></i>
                    </div>
                    <h3 class="feature__title">Натуральные ингредиенты</h3>
                    <p class="feature__desc">Используем только свежие продукты от проверенных поставщиков</p>
                </div>
                <div class="feature">
                    <div class="feature__icon">
                        <i class="fas fa-palette"></i>
                    </div>
                    <h3 class="feature__title">Авторский декор</h3>
                    <p class="feature__desc">Создаём уникальный дизайн для каждого торта</p>
                </div>
                <div class="feature">
                    <div class="feature__icon">
                        <i class="fas fa-shipping-fast"></i>
                    </div>
                    <h3 class="feature__title">Быстрая доставка</h3>
                    <p class="feature__desc">Приготовим и доставим торт в течение 2 часов</p>
                </div>
            </div>
        </div>
    </section>

    <section class="catalog">
        <div class="container">
            <h2 class="section-title">Популярные категории</h2>
            <div class="catalog__grid">
                @php
                    $categories = \App\Models\Category::where('is_active', true)
                        ->withCount(['products' => function($query) {
                            $query->where('is_active', true);
                        }])
                        ->orderBy('sort_order')
                        ->take(4)
                        ->get();
                @endphp

                @foreach($categories as $category)
                    @php
                        $categoryProducts = \App\Models\Product::where('category_id', $category->id)
                            ->where('is_active', true)
                            ->orderBy('sort_order')
                            ->take(3)
                            ->get();

                        $minPrice = \App\Models\Product::where('category_id', $category->id)
                            ->where('is_active', true)
                            ->min('price');
                    @endphp

                    <div class="product-card">
                        <div class="product__image">
                            @if($categoryProducts->isNotEmpty() && $categoryProducts->first()->image)
                                <img src="{{ asset('storage/' . $categoryProducts->first()->image) }}" alt="{{ $category->name }}" style="width: 100%; height: 160px; object-fit: cover; border-radius: 6px;">
                            @else
                                <div class="image-placeholder small">
                                    <span>{{ $category->name }}</span>
                                </div>
                            @endif
                        </div>
                        <div class="product__info">
                            <h3 class="product__title">{{ $category->name }}</h3>
                            <p class="product__desc">{{ $category->description }}</p>
                            <p class="product__price">от {{ number_format($minPrice, 0, ',', ' ') }} ₽</p>
                            <a href="{{ route('menu') }}?category={{ $category->slug }}" class="product__button">Выбрать</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="fillings">
        <div class="container">
            <h2 class="section-title">Популярные начинки</h2>
            <div class="fillings__grid">
                @php
                    $popularFillings = \App\Models\Filling::where('is_active', true)
                        ->orderBy('sort_order')
                        ->take(4)
                        ->get();
                @endphp

                @foreach($popularFillings as $filling)
                    <div class="filling">
                        <h3 class="filling__title">
                            <i class="fas
                                @if($filling->category == 'fruit') fa-ice-cream
                                @elseif($filling->category == 'chocolate') fa-cookie
                                @elseif($filling->category == 'caramel') fa-candy-cane
                                @else fa-seedling @endif
                            "></i>
                            {{ $filling->name }}
                        </h3>
                        <p class="filling__desc">{{ $filling->description }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="gallery">
        <div class="container">
            <h2 class="section-title">Наши работы</h2>
            <div class="gallery__grid">
                @php
                    $galleryItems = \App\Models\Gallery::where('is_active', true)
                        ->orderBy('sort_order')
                        ->take(4)
                        ->get();
                @endphp

                @foreach($galleryItems as $item)
                    <div class="gallery-item">
                        @if($item->image_path)
                            <img src="{{ asset('storage/' . $item->image_path) }}" alt="{{ $item->title }}" style="width: 100%; height: 100%; object-fit: cover;">
                        @else
                            <div class="image-placeholder gallery">
                                <span>{{ $item->title }}</span>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="process">
        <div class="container">
            <h2 class="section-title">Как мы работаем</h2>
            <div class="process__steps">
                <div class="process-step">
                    <div class="step-number">01</div>
                    <h3 class="step-title">Консультация</h3>
                    <p class="step-desc">Обсуждаем ваши пожелания, выбираем дизайн и начинку</p>
                </div>
                <div class="process-step">
                    <div class="step-number">02</div>
                    <h3 class="step-title">Изготовление</h3>
                    <p class="step-desc">Готовим торт из свежих ингредиентов по выбранному рецепту</p>
                </div>
                <div class="process-step">
                    <div class="step-number">03</div>
                    <h3 class="step-title">Доставка</h3>
                    <p class="step-desc">Аккуратно доставляем торт в удобное для вас время и место</p>
                </div>
            </div>
        </div>
    </section>

    <section class="reviews">
        <div class="container">
            <h2 class="section-title">Отзывы клиентов</h2>
            <div class="reviews__grid">
                <div class="review">
                    <div class="review__content">
                        <p class="review__text">"Заказывала торт на юбилей мужа. Вкус потрясающий, дизайн именно такой, как хотели. Все гости были в восторге! Обязательно буду заказывать ещё."</p>
                        <div class="review__author">
                            <span class="review__name">Анна Петрова</span>
                            <span class="review__date">15 декабря 2023</span>
                        </div>
                    </div>
                </div>
                <div class="review">
                    <div class="review__content">
                        <p class="review__text">"Свадебный торт от Bliss превзошёл все ожидания! Не только красиво, но и невероятно вкусно. Спасибо за профессионализм и внимание к деталям."</p>
                        <div class="review__author">
                            <span class="review__name">Мария и Алексей</span>
                            <span class="review__date">8 декабря 2023</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="cta">
        <div class="container">
            <div class="cta__content">
                <h2 class="cta__title">Готовы заказать торт мечты?</h2>
                <p class="cta__subtitle">Оставьте заявку и мы свяжемся с вами в течение 15 минут для уточнения деталей</p>
                <form class="cta__form">
                    <input type="tel" class="cta__input" placeholder="Ваш телефон" required>
                    <button type="submit" class="cta__button">Заказать консультацию</button>
                </form>
            </div>
        </div>
    </section>
@endsection
