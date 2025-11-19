@extends('layouts.app')

@section('content')
    <section class="profile-page">
        <div class="container profile-container">
            @if(session('success'))
                <div class="alert alert-success" style="background: #d4edda; color: #155724; padding: 12px; border-radius: 6px; margin-bottom: 20px;">
                    {{ session('success') }}
                </div>
            @endif

            <div class="profile-layout">
                <aside class="profile-sidebar">
                    <div class="profile-user">
                        <div class="profile-avatar">
                            @if(Auth::user()->avatar)
                                <img src="{{ Auth::user()->avatar_url }}" alt="Аватар" id="avatar-preview">
                            @else
                                <div class="avatar-placeholder" id="avatar-preview">
                                    <i class="fas fa-user"></i>
                                </div>
                            @endif
                            <div class="avatar-actions">
                                <label for="avatar-upload" class="avatar-upload-btn">
                                    <i class="fas fa-camera"></i>
                                </label>
                                @if(Auth::user()->avatar)
                                    <button type="button" class="avatar-delete-btn" id="delete-avatar">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                @endif
                            </div>
                        </div>
                        <div class="profile-name">{{ Auth::user()->full_name }}</div>
                        <div class="profile-email">{{ Auth::user()->email }}</div>
                        <div class="profile-phone">{{ Auth::user()->phone }}</div>
                    </div>

                    <ul class="profile-menu">
                        <li class="profile-menu-item">
                            <a href="#orders" class="profile-menu-link active" data-section="orders">
                                <span class="profile-menu-icon"><i class="fas fa-box"></i></span>
                                Мои заказы
                            </a>
                        </li>
                        <li class="profile-menu-item">
                            <a href="#favorites" class="profile-menu-link" data-section="favorites">
                                <span class="profile-menu-icon"><i class="fas fa-heart"></i></span>
                                Избранное
                            </a>
                        </li>
                        <li class="profile-menu-item">
                            <a href="#addresses" class="profile-menu-link" data-section="addresses">
                                <span class="profile-menu-icon"><i class="fas fa-home"></i></span>
                                Адреса доставки
                            </a>
                        </li>
                        <li class="profile-menu-item">
                            <a href="#settings" class="profile-menu-link" data-section="settings">
                                <span class="profile-menu-icon"><i class="fas fa-cog"></i></span>
                                Настройки
                            </a>
                        </li>
                        <li class="profile-menu-item">
                            <form method="POST" action="{{ route('logout') }}" class="d-inline">
                                @csrf
                                <button type="submit" class="profile-menu-link" style="background: none; border: none; width: 100%; text-align: left; cursor: pointer;">
                                    <span class="profile-menu-icon"><i class="fas fa-sign-out-alt"></i></span>
                                    Выйти
                                </button>
                            </form>
                        </li>
                    </ul>
                </aside>

                <main class="profile-content">
                    <section class="profile-section active" id="orders-section">
                    </section>

                    <section class="profile-section" id="favorites-section">
                    </section>

                    <section class="profile-section" id="addresses-section">
                    </section>

                    <section class="profile-section" id="settings-section">
                        <div class="section-header">
                            <h2 class="section-title">Настройки профиля</h2>
                        </div>

                        <form class="settings-form" method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf

                            <input type="file" id="avatar-upload" name="avatar" accept="image/*" style="display: none;">

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="last_name" class="form-label">Фамилия</label>
                                    <input type="text" id="last_name" name="last_name" class="form-input" value="{{ old('last_name', Auth::user()->last_name) }}" required>
                                </div>
                                <div class="form-group">
                                    <label for="first_name" class="form-label">Имя</label>
                                    <input type="text" id="first_name" name="first_name" class="form-input" value="{{ old('first_name', Auth::user()->first_name) }}" required>
                                </div>
                            </div>

                            <div class="form-group">
                                <label for="middle_name" class="form-label">Отчество</label>
                                <input type="text" id="middle_name" name="middle_name" class="form-input" value="{{ old('middle_name', Auth::user()->middle_name) }}">
                            </div>

                            <div class="form-group">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email" class="form-input" value="{{ old('email', Auth::user()->email) }}" required>
                            </div>

                            <div class="form-group">
                                <label for="phone" class="form-label">Телефон</label>
                                <input type="tel" id="phone" name="phone" class="form-input" value="{{ old('phone', Auth::user()->phone) }}" required>
                            </div>

                            <div class="settings-actions">
                                <button type="submit" class="action-btn primary">Сохранить изменения</button>
                                <button type="button" class="action-btn">Сменить пароль</button>
                            </div>
                        </form>
                    </section>
                </main>
            </div>
        </div>
    </section>

    <form id="delete-avatar-form" method="POST" action="{{ route('profile.avatar.delete') }}" style="display: none;">
        @csrf
        @method('POST')
    </form>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const menuLinks = document.querySelectorAll('.profile-menu-link[data-section]');
            const sections = document.querySelectorAll('.profile-section');
            const avatarUpload = document.getElementById('avatar-upload');
            const avatarPreview = document.getElementById('avatar-preview');
            const deleteAvatarBtn = document.getElementById('delete-avatar');
            const deleteAvatarForm = document.getElementById('delete-avatar-form');

            menuLinks.forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    const targetSection = this.getAttribute('data-section');

                    menuLinks.forEach(l => l.classList.remove('active'));
                    sections.forEach(s => s.classList.remove('active'));

                    this.classList.add('active');
                    document.getElementById(`${targetSection}-section`).classList.add('active');
                });
            });

            if (avatarUpload) {
                avatarUpload.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();

                        reader.onload = function(e) {
                            if (avatarPreview.classList.contains('avatar-placeholder')) {
                                const img = document.createElement('img');
                                img.src = e.target.result;
                                img.alt = 'Аватар';
                                img.style.width = '100%';
                                img.style.height = '100%';
                                img.style.borderRadius = '50%';
                                img.style.objectFit = 'cover';

                                avatarPreview.innerHTML = '';
                                avatarPreview.classList.remove('avatar-placeholder');
                                avatarPreview.appendChild(img);
                            } else {
                                avatarPreview.querySelector('img').src = e.target.result;
                            }
                        };

                        reader.readAsDataURL(file);

                        setTimeout(() => {
                            avatarUpload.closest('form').submit();
                        }, 1000);
                    }
                });
            }

            if (deleteAvatarBtn) {
                deleteAvatarBtn.addEventListener('click', function() {
                    if (confirm('Вы уверены, что хотите удалить аватарку?')) {
                        deleteAvatarForm.submit();
                    }
                });
            }

            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', function(e) {
                    let x = e.target.value.replace(/\D/g, '').match(/(\d{0,1})(\d{0,3})(\d{0,3})(\d{0,2})(\d{0,2})/);
                    e.target.value = '+7' + (x[2] ? ' (' + x[2] : '') + (x[3] ? ') ' + x[3] : '') + (x[4] ? '-' + x[4] : '') + (x[5] ? '-' + x[5] : '');
                });
            }

            @if($errors->any())
            document.querySelector('[data-section="settings"]').click();
            @endif
        });
    </script>
@endsection
