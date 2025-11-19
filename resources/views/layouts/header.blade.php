<header class="header">
    <div class="container">
        <div class="header__inner">
            <div class="logo">
                <a href="{{ route('home') }}" class="logo__link">
                    <span class="logo__text">BLISS</span>
                </a>
            </div>

            <nav class="nav">
                <a href="{{ route('home') }}" class="nav__link {{ request()->routeIs('home') ? 'active' : '' }}">
                    Главная
                </a>
                <a href="{{ route('menu') }}" class="nav__link {{ request()->routeIs('menu') ? 'active' : '' }}">
                    Меню
                </a>
                <a href="{{ route('custom-cake') }}" class="nav__link {{ request()->routeIs('custom-cake') ? 'active' : '' }}">
                    Собрать торт
                </a>
                <a href="{{ route('fillings') }}" class="nav__link {{ request()->routeIs('fillings') ? 'active' : '' }}">
                    Начинки
                </a>
                <a href="{{ route('contacts') }}" class="nav__link {{ request()->routeIs('contacts') ? 'active' : '' }}">
                    Контакты
                </a>
            </nav>

            <div class="header__right">
                @auth
                    <a href="{{ route('cart') }}" class="cart-btn {{ request()->routeIs('cart') ? 'active' : '' }}">
                        <i class="fas fa-shopping-cart"></i>
                        Корзина
                    </a>

                    <div class="user-profile">
                        <a href="{{ route('profile') }}" class="profile-link">
                            <i class="fas fa-user"></i>
                            {{ Auth::user()->name }}
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i>
                            </button>
                        </form>
                    </div>
                @else
                    <div class="auth-buttons">
                        <a href="{{ route('login') }}" class="login-btn">Войти</a>
                        <a href="{{ route('register') }}" class="register-btn">Регистрация</a>
                    </div>
                @endauth
            </div>
        </div>
    </div>
</header>
