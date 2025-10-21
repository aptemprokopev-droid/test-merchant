<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EventManager - Продажа билетов на мероприятия</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --accent: #ff6b6b;
            --light: #f8f9fa;
            --dark: #343a40;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: white;
            padding: 100px 0;
            text-align: center;
        }
        
        .feature-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
        }
        
        .feature-icon {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 20px;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            border: none;
            padding: 12px 30px;
            border-radius: 50px;
            font-weight: 600;
            transition: all 0.3s ease;
        }
        
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        
        .navbar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.1);
        }
        
        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: var(--primary);
        }
        
        .testimonial {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin: 20px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .testimonial-img {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            object-fit: cover;
        }
        
        footer {
            background: var(--dark);
            color: white;
            padding: 50px 0 20px;
        }
    </style>
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <i class="fas fa-ticket-alt me-2"></i>EventManager
            </a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="#features">Возможности</a>
                <a class="nav-link" href="#about">О нас</a>
                <a class="nav-link" href="#contact">Контакты</a>
                <a class="btn btn-primary ms-3" href="/auth/login.php">
                    <i class="fas fa-sign-in-alt me-2"></i>Войти
                </a>
            </div>
        </div>
    </nav>

    <!-- Герой секция -->
    <section class="hero-section">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <h1 class="display-4 fw-bold mb-4">Продажа билетов стала проще</h1>
                    <p class="lead mb-5">Современная платформа для организации мероприятий и продажи билетов. Все что нужно в одном месте.</p>
                    <div class="d-flex gap-3 justify-content-center flex-wrap">
                        <a href="/auth/register.php" class="btn btn-light btn-lg">
                            <i class="fas fa-rocket me-2"></i>Начать бесплатно
                        </a>
                        <a href="#features" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-info-circle me-2"></i>Узнать больше
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Статистика -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="row text-center">
                <div class="col-md-3">
                    <div class="stat-number">500+</div>
                    <p class="text-muted">Мероприятий</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number">10K+</div>
                    <p class="text-muted">Билетов продано</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number">95%</div>
                    <p class="text-muted">Довольных клиентов</p>
                </div>
                <div class="col-md-3">
                    <div class="stat-number">24/7</div>
                    <p class="text-muted">Поддержка</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Возможности -->
    <section id="features" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Возможности платформы</h2>
                <p class="lead text-muted">Все что нужно для успешной организации мероприятий</p>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-calendar-plus"></i>
                        </div>
                        <h4>Создание мероприятий</h4>
                        <p>Простая и удобная форма для создания мероприятий с загрузкой изображений и детальным описанием</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <h4>Онлайн-оплата</h4>
                        <p>Интеграция с платежными системами для безопасного приема оплаты за билеты</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Аналитика продаж</h4>
                        <p>Детальная статистика и отчеты по продажам в реальном времени</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-qrcode"></i>
                        </div>
                        <h4>QR-билеты</h4>
                        <p>Автоматическая генерация QR-кодов для быстрой проверки на входе</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email-уведомления</h4>
                        <p>Автоматическая отправка билетов и уведомлений покупателям</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h4>Мобильная версия</h4>
                        <p>Полностью адаптивный дизайн для работы с любого устройства</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Как это работает -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Как это работает</h2>
                <p class="lead text-muted">Всего 3 простых шага до вашего мероприятия</p>
            </div>
            
            <div class="row">
                <div class="col-md-4 text-center">
                    <div class="mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-plus fa-2x"></i>
                        </div>
                    </div>
                    <h4>1. Создайте мероприятие</h4>
                    <p>Заполните простую форму с информацией о вашем мероприятии</p>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-share fa-2x"></i>
                        </div>
                    </div>
                    <h4>2. Поделитесь ссылкой</h4>
                    <p>Отправьте уникальную ссылку на мероприятие вашей аудитории</p>
                </div>
                
                <div class="col-md-4 text-center">
                    <div class="mb-4">
                        <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center" 
                             style="width: 80px; height: 80px;">
                            <i class="fas fa-chart-bar fa-2x"></i>
                        </div>
                    </div>
                    <h4>3. Отслеживайте продажи</h4>
                    <p>Наблюдайте за продажами в реальном времени в личном кабинете</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Отзывы -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold">Что говорят организаторы</h2>
            </div>
            
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://via.placeholder.com/60" alt="Алексей" class="testimonial-img me-3">
                            <div>
                                <h5 class="mb-0">Алексей Петров</h5>
                                <small class="text-muted">Организатор концертов</small>
                            </div>
                        </div>
                        <p class="mb-0">"Используем платформу уже год. Продажи выросли на 40%, а работа с билетами стала в разы проще!"</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://via.placeholder.com/60" alt="Мария" class="testimonial-img me-3">
                            <div>
                                <h5 class="mb-0">Мария Иванова</h5>
                                <small class="text-muted">Event-менеджер</small>
                            </div>
                        </div>
                        <p class="mb-0">"Очень интуитивный интерфейс. Клиенты отмечают удобство покупки билетов. Рекомендую!"</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="testimonial">
                        <div class="d-flex align-items-center mb-3">
                            <img src="https://via.placeholder.com/60" alt="Дмитрий" class="testimonial-img me-3">
                            <div>
                                <h5 class="mb-0">Дмитрий Сидоров</h5>
                                <small class="text-muted">Владелец клуба</small>
                            </div>
                        </div>
                        <p class="mb-0">"Отличная техподдержка и стабильная работа системы. Ни одного сбоя за все время использования."</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA секция -->
    <section class="py-5 bg-primary text-white">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h2 class="display-6 fw-bold mb-4">Готовы начать?</h2>
                    <p class="lead mb-4">Присоединяйтесь к сотням организаторов, которые уже используют нашу платформу</p>
                    <a href="/auth/register.php" class="btn btn-light btn-lg px-5">
                        <i class="fas fa-user-plus me-2"></i>Зарегистрироваться
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Футер -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-md-4">
                    <h5>EventManager</h5>
                    <p>Простая и удобная платформа для продажи билетов на мероприятия</p>
                </div>
                <div class="col-md-2">
                    <h6>Платформа</h6>
                    <ul class="list-unstyled">
                        <li><a href="#features" class="text-white text-decoration-none">Возможности</a></li>
                        <li><a href="#about" class="text-white text-decoration-none">О нас</a></li>
                        <li><a href="#contact" class="text-white text-decoration-none">Контакты</a></li>
                    </ul>
                </div>
                <div class="col-md-2">
                    <h6>Аккаунт</h6>
                    <ul class="list-unstyled">
                        <li><a href="/auth/login.php" class="text-white text-decoration-none">Вход</a></li>
                        <li><a href="/auth/register.php" class="text-white text-decoration-none">Регистрация</a></li>
                    </ul>
                </div>
                <div class="col-md-4">
                    <h6>Контакты</h6>
                    <p><i class="fas fa-envelope me-2"></i> info@eventmanager.ru</p>
                    <p><i class="fas fa-phone me-2"></i> +7 (999) 123-45-67</p>
                </div>
            </div>
            <hr class="my-4">
            <div class="text-center">
                <p>&copy; 2024 EventManager. Все права защищены.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>