<?php
// Подключаем конфигурацию базы данных
include_once 'config.php';
include_once 'Product.php';

// Создаем соединение с базой данных
$database = new Database();
$db = $database->getConnection();

// Получаем популярные товары из базы данных
$product = new Product($db);
$featured_products = $product->getFeatured();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sprint Street - Магазин кроссовок</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header -->
    <header>
        <div class="container">
            <div class="header-top">
                <a href="#" class="logo" onclick="showPage('home')">SPRINT <span>STREET</span></a>
                <nav>
                    <ul>
                        <li><a href="#" class="active" onclick="showPage('home')">Главная</a></li>
                        <li><a href="#" onclick="showPage('catalog')">Каталог</a></li>
                        <li><a href="#" onclick="showPage('cart')">Корзина</a></li>
                        <li><a href="#" onclick="showPage('account')" id="account-link">Личный кабинет</a></li>
                    </ul>
                </nav>
                <div class="header-icons">
                    <a href="#" onclick="showPage('account')"><i class="fas fa-user"></i></a>
                    <a href="#" onclick="showPage('cart')">
                        <i class="fas fa-shopping-cart"></i>
                        <span class="cart-count">0</span>
                    </a>
                </div>
            </div>
        </div>
    </header>

    <!-- Notification -->
    <div class="notification" id="notification">
        <i class="fas fa-check-circle"></i>
        <span id="notification-text"></span>
    </div>

    <!-- Main Content -->
    <main>
        <!-- Home Page -->
        <div id="home" class="page-content active">
            <!-- Hero Section -->
            <section class="hero">
                <div class="container">
                    <div class="hero-content">
                        <div class="hero-text">
                            <h1 class="hero-title">Беговые кроссовки <span>премиум-класса</span> для настоящих ценителей</h1>
                            <p class="hero-subtitle">Откройте для себя идеальное сочетание стиля, комфорта и технологий в каждой паре</p>
                            <a href="#" class="hero-btn" onclick="showPage('catalog'); return false;">К покупкам</a>
                        </div>
                        <div class="hero-image">
                            <img src="./img/гланая.jpg" alt="Premium Sneakers">
                        </div>
                    </div>
                    
                    <div class="hero-stats">
                        <div class="stat-item">
                            <div class="stat-number">2000+</div>
                            <div class="stat-label">Довольных клиентов</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">50+</div>
                            <div class="stat-label">Моделей обуви</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">5</div>
                            <div class="stat-label">Брендов</div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-number">3</div>
                            <div class="stat-label">Года на рынке</div>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Features Section -->
            <section class="features">
                <div class="container">
                    <h2 class="section-title">Почему выбирают нас</h2>
                    <div class="features-grid">
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <h3 class="feature-title">Быстрая доставка</h3>
                            <p class="feature-desc">Доставляем заказы по всей России за 2-7 дней</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-shield-alt"></i>
                            </div>
                            <h3 class="feature-title">Гарантия качества</h3>
                            <p class="feature-desc">Все товары являются оригинальной продукцией</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-undo"></i>
                            </div>
                            <h3 class="feature-title">Легкий возврат</h3>
                            <p class="feature-desc">Возврат в течение 14 дней без лишних вопросов</p>
                        </div>
                        
                        <div class="feature-card">
                            <div class="feature-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <h3 class="feature-title">Поддержка 24/7</h3>
                            <p class="feature-desc">Наша служба поддержки всегда готова помочь</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Products Section -->
            <section class="container">
                <h2 class="section-title">Хит продаж</h2>
                <div class="products" id="featured-products">
                    <?php
                    if($featured_products->rowCount() > 0) {
                        while ($row = $featured_products->fetch(PDO::FETCH_ASSOC)) {
                            extract($row);
                            echo '
                            <div class="product-card" onclick="showProductDetail(' . $id . ')">
                                <div class="product-image">
                                    <img src="' . (isset($images[0]['image_url']) ? $images[0]['image_url'] : './img/placeholder.jpg') . '" alt="' . $name . '">
                                </div>
                                <div class="product-info">
                                    <h3 class="product-title">' . $name . '</h3>
                                    <p class="product-price">' . number_format($price, 0, '', ' ') . ' ₽</p>
                                </div>
                            </div>';
                        }
                    } else {
                        echo '<p>Популярные товары не найдены</p>';
                    }
                    ?>
                </div>
            </section>
        </div>

        <!-- Catalog Page -->
        <div id="catalog" class="page-content">
            <div class="container">
                <h2 class="section-title">Каталог</h2>
                <div class="catalog-container">
                    <div class="filters">
                        <div class="filter-group">
                            <h3 class="filter-title">Пол</h3>
                            <ul class="filter-options">
                                <li><label><input type="checkbox" name="gender" value="male"> Мужское</label></li>
                                <li><label><input type="checkbox" name="gender" value="female"> Женское</label></li>
                                <li><label><input type="checkbox" name="gender" value="unisex"> Унисекс</label></li>
                            </ul>
                        </div>
                        
                        <div class="filter-group">
                            <h3 class="filter-title">Бренд</h3>
                            <ul class="filter-options" id="brand-filters">
                                <!-- Бренды будут загружены через JavaScript -->
                            </ul>
                        </div>
                        
                        <div class="filter-group">
                            <h3 class="filter-title">Цена</h3>
                            <div style="display: flex; flex-direction: column;">
                                <input type="range" min="5000" max="50000" step="1000" value="50000" id="price-range" style="width: 100%; margin: 10px 0;">
                                <div style="display: flex; justify-content: space-between;">
                                    <span>5 000 ₽</span>
                                    <span id="price-value">50 000 ₽</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="filter-actions">
                            <button class="apply-filters" onclick="applyFilters()">Применить фильтры</button>
                            <button class="reset-filters" onclick="resetFilters()">Сбросить</button>
                        </div>
                    </div>
                    
                    <div class="catalog-products">
                        <div class="products" id="catalog-products">
                            <!-- Товары будут загружены через JavaScript -->
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Detail Pages -->
        <div id="product-detail" class="page-content">
            <div class="container">
                <div class="product-detail" id="product-detail-content">
                    <!-- Содержимое будет загружено через JavaScript -->
                </div>
            </div>
        </div>

        <!-- Cart Page -->
        <div id="cart" class="page-content">
            <div class="container">
                <h2 class="section-title">Корзина</h2>
                <div class="cart-container">
                    <div class="cart-items" id="cart-items">
                        <p class="empty-cart-message">Ваша корзина пуста</p>
                    </div>
                    
                    <div class="cart-summary">
                        <h3 class="summary-title">Итого</h3>
                        <div class="summary-item">
                            <span>Товары (<span id="cart-items-count">0</span>)</span>
                            <span id="cart-subtotal">0 ₽</span>
                        </div>
                        <div class="summary-item">
                            <span>Доставка</span>
                            <span id="cart-shipping">0 ₽</span>
                        </div>
                        <div class="summary-total">
                            <span>Общая сумма</span>
                            <span id="cart-total">0 ₽</span>
                        </div>
                        
                        <div class="cart-actions">
                            <button class="clear-cart-btn" onclick="clearCart()" id="clear-cart-btn" style="display: none;">
                                <i class="fas fa-trash"></i> Очистить корзину
                            </button>
                            <button class="checkout-btn" onclick="checkout()">Оформить заказ</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Account Page -->
        <div id="account" class="page-content">
            <div class="container">
                <div class="auth-container" id="login-form">
                    <h2 class="auth-title">Вход в личный кабинет</h2>
                    <form class="auth-form" id="loginForm">
                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="password">Пароль</label>
                            <input type="password" id="password" name="password" required>
                        </div>
                        <button type="button" onclick="login()">Войти</button>
                    </form>
                    <div class="auth-switch">
                        Нет аккаунта? <a href="#" onclick="showRegisterForm()">Зарегистрироваться</a>
                    </div>
                </div>
                
                <div class="auth-container" id="register-form" style="display: none;">
                    <h2 class="auth-title">Регистрация</h2>
                    <form class="auth-form" id="registerForm">
                        <div class="form-group">
                            <label for="reg-name">Имя</label>
                            <input type="text" id="reg-name" name="first_name" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-lastname">Фамилия</label>
                            <input type="text" id="reg-lastname" name="last_name" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-email">Email</label>
                            <input type="email" id="reg-email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-password">Пароль</label>
                            <input type="password" id="reg-password" name="password" required>
                        </div>
                        <div class="form-group">
                            <label for="reg-confirm">Подтвердите пароль</label>
                            <input type="password" id="reg-confirm" name="confirm_password" required>
                        </div>
                        <button type="button" onclick="register()">Зарегистрироваться</button>
                    </form>
                    <div class="auth-switch">
                        Уже есть аккаунт? <a href="#" onclick="showLoginForm()">Войти</a>
                    </div>
                </div>

                <!-- User Profile Page -->
                <div class="profile-container" id="user-profile" style="display: none;">
                    <div class="profile-sidebar">
                        <div class="profile-info">
                            <div class="profile-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <h3 class="profile-name" id="profile-name">Иван Иванов</h3>
                            <p class="profile-email" id="profile-email">ivan@example.com</p>
                        </div>
                        <ul class="profile-menu">
                            <li><a href="#" class="active" onclick="showProfileSection('orders')">Мои заказы</a></li>
                            <li><a href="#" onclick="showProfileSection('personal')">Личные данные</a></li>
                            <li><a href="#" onclick="showProfileSection('addresses')">Адреса доставки</a></li>
                            <li><a href="#" onclick="logout()">Выйти</a></li>
                        </ul>
                    </div>
                    <div class="profile-content">
                        <div class="profile-section active" id="orders-section">
                            <h2>История заказов</h2>
                            <table class="order-history">
                                <thead>
                                    <tr>
                                        <th>Номер заказа</th>
                                        <th>Дата</th>
                                        <th>Сумма</th>
                                        <th>Статус</th>
                                    </tr>
                                </thead>
                                <tbody id="orders-list">
                                    <!-- Orders will be populated dynamically -->
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="profile-section" id="personal-section">
                            <h2>Личные данные</h2>
                            <form class="auth-form" id="profileForm">
                                <div class="form-group">
                                    <label for="profile-firstname">Имя</label>
                                    <input type="text" id="profile-firstname" name="first_name" placeholder="Введите ваше имя">
                                </div>
                                <div class="form-group">
                                    <label for="profile-lastname">Фамилия</label>
                                    <input type="text" id="profile-lastname" name="last_name" placeholder="Введите вашу фамилию">
                                </div>
                                <div class="form-group">
                                    <label for="profile-email">Email</label>
                                    <input type="email" id="profile-email" name="email" placeholder="Введите ваш email">
                                </div>
                                <div class="form-group">
                                    <label for="profile-phone">Телефон</label>
                                    <input type="tel" id="profile-phone" name="phone" placeholder="+7 (XXX) XXX-XX-XX">
                                </div>
                                <button type="button" onclick="saveProfileChanges()">Сохранить изменения</button>
                            </form>
                        </div>
                        
                        <div class="profile-section" id="addresses-section">
                            <h2>Адреса доставки</h2>
                            <div class="address-form-container" id="address-form-container" style="display: none;">
                                <h3 id="address-form-title">Добавить новый адрес</h3>
                                <form class="auth-form" id="address-form">
                                    <input type="hidden" id="edit-address-index">
                                    <div class="form-group">
                                        <label for="address-name">Название адреса</label>
                                        <input type="text" id="address-name" placeholder="Например: Дом, Работа" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="address-country">Страна</label>
                                        <input type="text" id="address-country" value="Россия" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="address-city">Город</label>
                                        <input type="text" id="address-city" placeholder="Введите город" required>
                                    </div>
                                    <div class="form-group">
                                        <label for="address-street">Улица</label>
                                        <input type="text" id="address-street" placeholder="Введите улицу" required>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group">
                                            <label for="address-house">Дом</label>
                                            <input type="text" id="address-house" placeholder="Номер дома" required>
                                        </div>
                                        <div class="form-group">
                                            <label for="address-apartment">Квартира/Офис</label>
                                            <input type="text" id="address-apartment" placeholder="Номер квартиры">
                                        </div>
                                    </div>
                                    <div class="form-group">
                                        <label for="address-zip">Почтовый индекс</label>
                                        <input type="text" id="address-zip" placeholder="Почтовый индекс">
                                    </div>
                                    <div class="form-group">
                                        <label for="address-phone">Телефон для доставки</label>
                                        <input type="tel" id="address-phone" placeholder="+7 (XXX) XXX-XX-XX" required>
                                    </div>
                                    <div class="form-group">
                                        <label>
                                            <input type="checkbox" id="address-default"> Сделать основным адресом
                                        </label>
                                    </div>
                                    <div class="form-actions">
                                        <button type="button" onclick="saveAddress()">Сохранить адрес</button>
                                        <button type="button" class="cancel-btn" onclick="cancelEditAddress()">Отмена</button>
                                    </div>
                                </form>
                            </div>

                            <div class="addresses-list" id="addresses-list">
                                <!-- Адреса будут добавляться динамически -->
                            </div>

                            <div class="add-address-btn-container">
                                <button class="add-address-btn" onclick="showAddAddressForm()">
                                    <i class="fas fa-plus"></i> Добавить новый адрес
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>О нас</h3>
                    <p>Sprint Street - это магазин качественных кроссовок от ведущих мировых брендов. Мы предлагаем только оригинальную продукцию с гарантией качества.</p>
                </div>
                
                <div class="footer-column">
                    <h3>Контакты</h3>
                    <p>г. Красноярск, ул. Мира 70</p>
                    <p>+7 (495) 123-45-67</p>
                    <p>info@sprintstreet.ru</p>
                </div>
                
                <div class="footer-column">
                    <h3>Мы в соцсетях</h3>
                    <a href="#"><i class="fab fa-vk"></i> ВКонтакте</a>
                    <a href="#"><i class="fab fa-telegram"></i> Telegram</a>
                    <a href="#"><i class="fab fa-instagram"></i> Instagram</a>
                </div>
            </div>
            
            <div class="footer-bottom">
                <p>&copy; 2025 Sprint Street. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script>
        // Глобальные переменные
        let cart = [];
        let cartCount = document.querySelector('.cart-count');
        let isLoggedIn = false;
        let currentUser = null;
        let userOrders = [];
        let allProducts = [];
        let brands = [];

        // Инициализация при загрузке страницы
        document.addEventListener('DOMContentLoaded', function() {
            loadProducts();
            loadBrands();
            loadUserData();
        });

        // Загрузка товаров
        async function loadProducts() {
            try {
                const response = await fetch('api/products.php');
                const data = await response.json();
                if (data.products) {
                    allProducts = data.products;
                    displayCatalogProducts(allProducts);
                }
            } catch (error) {
                console.error('Ошибка загрузки товаров:', error);
            }
        }

        // Загрузка брендов
        async function loadBrands() {
            try {
                const response = await fetch('api/brands.php');
                const data = await response.json();
                if (data.brands) {
                    brands = data.brands;
                    displayBrandFilters();
                }
            } catch (error) {
                console.error('Ошибка загрузки брендов:', error);
            }
        }

        // Отображение фильтров брендов
        function displayBrandFilters() {
            const brandFilters = document.getElementById('brand-filters');
            brandFilters.innerHTML = brands.map(brand => 
                `<li><label><input type="checkbox" name="brand" value="${brand.id}"> ${brand.name}</label></li>`
            ).join('');
        }

        // Отображение товаров в каталоге
        function displayCatalogProducts(products) {
            const catalogProducts = document.getElementById('catalog-products');
            catalogProducts.innerHTML = products.map(product => `
                <div class="product-card" data-gender="${product.gender}" data-brand="${product.brand_id}" data-price="${product.price}" onclick="showProductDetail(${product.id})">
                    <div class="product-image">
                        <img src="${product.images && product.images.length > 0 ? product.images[0].image_url : './img/placeholder.jpg'}" alt="${product.name}">
                    </div>
                    <div class="product-info">
                        <h3 class="product-title">${product.name}</h3>
                        <p class="product-price">${Number(product.price).toLocaleString()} ₽</p>
                    </div>
                </div>
            `).join('');
        }

        // Показать детали товара
        async function showProductDetail(productId) {
            try {
                const response = await fetch(`api/product.php?id=${productId}`);
                const product = await response.json();
                
                if (product) {
                    const detailContent = document.getElementById('product-detail-content');
                    detailContent.innerHTML = `
                        <div class="product-gallery">
                            <div class="main-image">
                                <img id="main-product-image" src="${product.images && product.images.length > 0 ? product.images[0].image_url : './img/placeholder.jpg'}" alt="${product.name}">
                                <div class="gallery-nav">
                                    <div class="nav-arrow prev" onclick="navigateGallery(-1)">
                                        <i class="fas fa-chevron-left"></i>
                                    </div>
                                    <div class="nav-arrow next" onclick="navigateGallery(1)">
                                        <i class="fas fa-chevron-right"></i>
                                    </div>
                                </div>
                            </div>
                            <div class="thumbnail-container">
                                ${product.images && product.images.length > 0 ? product.images.map((image, index) => `
                                    <div class="thumbnail ${index === 0 ? 'active' : ''}" onclick="changeImage(${index})">
                                        <img src="${image.image_url}" alt="Thumbnail ${index + 1}">
                                    </div>
                                `).join('') : ''}
                            </div>
                        </div>
                        
                        <div class="product-info-detail">
                            <h1 id="product-detail-title">${product.name}</h1>
                            <p class="product-price-detail">${Number(product.price).toLocaleString()} ₽</p>
                            
                            <div class="size-selector">
                                <p class="size-title">Выберите размер:</p>
                                <div class="sizes">
                                    ${product.sizes && product.sizes.length > 0 ? product.sizes.map(size => `
                                        <div class="size" onclick="selectSize(this)">${size.size}</div>
                                    `).join('') : '<p>Нет в наличии</p>'}
                                </div>
                            </div>
                            
                            <button class="add-to-cart" onclick="addToCart(${product.id})" ${!product.sizes || product.sizes.length === 0 ? 'disabled' : ''}>Добавить в корзину</button>
                            
                            <div class="product-description">
                                <h3>Описание</h3>
                                <p>${product.description || 'Описание товара скоро появится.'}</p>
                            </div>
                            
                            <a href="#" class="back-to-catalog" onclick="showPage('catalog')">
                                <i class="fas fa-arrow-left"></i> Вернуться к каталогу
                            </a>
                        </div>
                    `;
                    
                    // Сохраняем данные товара для использования в функциях галереи
                    window.currentProduct = product;
                    window.currentImageIndex = 0;
                    
                    showPage('product-detail');
                }
            } catch (error) {
                console.error('Ошибка загрузки деталей товара:', error);
                showNotification('Ошибка загрузки товара', 'error');
            }
        }

        // Функции галереи
        function changeImage(index) {
            if (window.currentProduct && window.currentProduct.images) {
                const mainImage = document.getElementById('main-product-image');
                mainImage.src = window.currentProduct.images[index].image_url;
                window.currentImageIndex = index;
                
                // Обновляем активные миниатюры
                document.querySelectorAll('.thumbnail').forEach((thumb, i) => {
                    thumb.classList.toggle('active', i === index);
                });
            }
        }

        function navigateGallery(direction) {
            if (window.currentProduct && window.currentProduct.images) {
                let newIndex = window.currentImageIndex + direction;
                if (newIndex < 0) newIndex = window.currentProduct.images.length - 1;
                if (newIndex >= window.currentProduct.images.length) newIndex = 0;
                changeImage(newIndex);
            }
        }

        // Остальные функции JavaScript остаются такими же, как в вашем оригинальном файле
        // (showPage, selectSize, addToCart, updateCartCount, updateCartDisplay, removeFromCart, 
        // showNotification, checkout, login, register, и все функции для работы с профилем)

        // Для экономии места я не дублирую весь JavaScript код, но он должен быть включен
        // из вашего оригинального файла, за исключением измененных функций выше

    </script>

    <!-- Включите остальной JavaScript код из вашего оригинального файла -->
    <script src="js/app.js"></script>
</body>
</html>