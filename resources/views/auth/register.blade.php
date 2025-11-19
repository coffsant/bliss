@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="auth-page">
            <div class="container auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-logo">BLISS</div>
                        <h1 class="auth-title">Регистрация</h1>
                        <p class="auth-subtitle">Создайте аккаунт для управления заказами и получения скидок</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form class="auth-form" method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="form-row">
                            <div class="form-group">
                                <label for="last_name" class="form-label">Фамилия *</label>
                                <input type="text" id="last_name" name="last_name" class="form-input @error('last_name') error @enderror" value="{{ old('last_name') }}" placeholder="Иванов" required>
                                @error('last_name')
                                <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label for="first_name" class="form-label">Имя *</label>
                                <input type="text" id="first_name" name="first_name" class="form-input @error('first_name') error @enderror" value="{{ old('first_name') }}" placeholder="Иван" required>
                                @error('first_name')
                                <div class="form-error">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="middle_name" class="form-label">Отчество</label>
                            <input type="text" id="middle_name" name="middle_name" class="form-input @error('middle_name') error @enderror" value="{{ old('middle_name') }}" placeholder="Иванович">
                            @error('middle_name')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="form-label">Email *</label>
                            <input type="email" id="email" name="email" class="form-input @error('email') error @enderror" value="{{ old('email') }}" placeholder="your@email.com" required>
                            @error('email')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="phone" class="form-label">Телефон *</label>
                            <input type="tel" id="phone" name="phone" class="form-input @error('phone') error @enderror" value="{{ old('phone') }}" placeholder="+7 (999) 999-99-99" required>
                            @error('phone')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль *</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password" class="form-input @error('password') error @enderror" placeholder="Придумайте пароль" required>
                                <button type="button" class="toggle-password" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Подтверждение пароля *</label>
                            <div class="password-input">
                                <input type="password" id="password_confirmation" name="password_confirmation" class="form-input" placeholder="Повторите пароль" required>
                                <button type="button" class="toggle-password" data-target="password_confirmation">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <div class="form-group">
                            <div class="remember-me">
                                <input type="checkbox" id="agreement" name="agreement" class="remember-checkbox" {{ old('agreement') ? 'checked' : '' }} required>
                                <label for="agreement" class="remember-label">
                                    Я соглашаюсь с <a href="#" style="color: #8B7355;">правилами обработки персональных данных</a>
                                </label>
                            </div>
                            @error('agreement')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="auth-button">Зарегистрироваться</button>
                    </form>

                    <div class="auth-footer">
                        <p>Уже есть аккаунт? <a href="{{ route('login') }}" class="auth-link">Войти</a></p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const togglePasswordButtons = document.querySelectorAll('.toggle-password');

            togglePasswordButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    const icon = this.querySelector('i');

                    if (passwordInput.type === 'password') {
                        passwordInput.type = 'text';
                        icon.classList.remove('fa-eye');
                        icon.classList.add('fa-eye-slash');
                    } else {
                        passwordInput.type = 'password';
                        icon.classList.remove('fa-eye-slash');
                        icon.classList.add('fa-eye');
                    }
                });
            });

            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                    e.target.value = '+7' + (x[2] ? ' (' + x[2] : '') + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
                });
            }
        });
    </script>
@endsection
