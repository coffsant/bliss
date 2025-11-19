<footer class="footer">
    <div class="container">
        <div class="footer__content">
            <div class="footer__section">
                <span class="footer__logo">BLISS</span>
                <p class="footer__desc">Кофейня-кондитерская с индивидуальным подходом к каждому клиенту</p>
            </div>
            <div class="footer__section">
                <h3 class="footer__title">Контакты</h3>
                <a href="tel:+79999999999" class="footer__link">
                    <i class="fas fa-phone"></i> +7 (999) 999-99-99
                </a>
                <p class="footer__text">
                    <i class="fas fa-map-marker-alt"></i> г. Магнитогорск, ул. Ленина, 123
                </p>
                <p class="footer__text">
                    <i class="fas fa-clock"></i> Ежедневно с 9:00 до 21:00
                </p>
            </div>
            <div class="footer__section">
                <h3 class="footer__title">Мы в соцсетях</h3>
                <div class="footer__social">
                    <a href="#" class="social__link">
                        <i class="fab fa-instagram"></i> Instagram
                    </a>
                    <a href="#" class="social__link">
                        <i class="fab fa-vk"></i> VK
                    </a>
                    <a href="#" class="social__link">
                        <i class="fab fa-whatsapp"></i> WhatsApp
                    </a>
                </div>
            </div>
            <div class="footer__section">
                <h3 class="footer__title">Навигация</h3>
                <div class="footer__nav">
                    <a href="{{ route('home') }}" class="footer__link">Главная</a>
                    <a href="{{ route('menu') }}" class="footer__link">Меню</a>
                    <a href="{{ route('custom-cake') }}" class="footer__link">Собрать торт</a>
                    <a href="{{ route('fillings') }}" class="footer__link">Начинки</a>
                    <a href="{{ route('delivery') }}" class="footer__link">Доставка</a>
                    <a href="{{ route('contacts') }}" class="footer__link">Контакты</a>
                    @auth
                        <a href="{{ route('profile') }}" class="footer__link">Профиль</a>
                        <a href="{{ route('cart') }}" class="footer__link">Корзина</a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="footer__bottom">
            <p class="footer__copy">© 2025 Кофейня-кондитерская Bliss. Все права защищены.</p>
        </div>
    </div>
</footer>
