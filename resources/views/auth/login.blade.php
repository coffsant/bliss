@extends('layouts.app')

@section('content')
    <div class="main-wrapper">
        <section class="auth-page">
            <div class="container auth-container">
                <div class="auth-card">
                    <div class="auth-header">
                        <div class="auth-logo">BLISS</div>
                        <h1 class="auth-title">Вход в аккаунт</h1>
                        <p class="auth-subtitle">Войдите, чтобы управлять заказами и получать персональные предложения</p>
                    </div>

                    @if(session('success'))
                        <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form class="auth-form" method="POST" action="{{ route('login') }}">
                        @csrf
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" id="email" name="email" class="form-input @error('email') error @enderror" value="{{ old('email') }}" placeholder="your@email.com" required>
                            @error('email')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password" class="form-label">Пароль</label>
                            <div class="password-input">
                                <input type="password" id="password" name="password" class="form-input @error('password') error @enderror" placeholder="Введите пароль" required>
                                <button type="button" class="toggle-password" data-target="password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            @error('password')
                            <div class="form-error">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-options">
                            <div class="remember-me">
                                <input type="checkbox" id="remember" name="remember" class="remember-checkbox" {{ old('remember') ? 'checked' : '' }}>
                                <label for="remember" class="remember-label">Запомнить меня</label>
                            </div>
                            <a href="#" class="forgot-password">Забыли пароль?</a>
                        </div>

                        <button type="submit" class="auth-button">Войти</button>
                    </form>

                    <div class="auth-footer">
                        <p>Ещё нет аккаунта? <a href="{{ route('register') }}" class="auth-link">Зарегистрироваться</a></p>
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
        });
    </script>
@endsection
