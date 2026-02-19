<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLYZONE | Главная - Алиса Жидкова 241-351</title>
    <!-- Подключаем современный шрифт Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Шапка сайта с логотипом и названием -->
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <span class="logo-icon">🪽</span>
                    <span class="logo-text">FLYZONE</span>
                </div>
                <div class="student-info">
                    Алиса Жидкова | 241-351
                </div>
            </div>
        </div>
    </header>

    <!-- Навигационное меню -->
    <nav class="menu">
        <div class="container">
            <a href="index.php" class="menu-item active">Главная</a>
            <a href="schedule.php" class="menu-item">Расписание</a>
            <a href="coaches.php" class="menu-item">Тренеры</a>
        </div>
    </nav>

    <main class="content">
        <div class="container">
            <!-- Герой-секция с приветствием -->
            <section class="hero">
                <h1>Лети выше с FLYZONE</h1>
                <p class="hero-text">Первый в Москве центр профессиональной акробатики и воздушной гимнастики. Тренировки для детей и взрослых любого уровня подготовки.</p>
            </section>

            <!-- Секция с направлениями -->
            <section class="directions">
                <h2>Наши направления</h2>
                <div class="direction-cards">
                    <div class="card">
                        <div class="card-icon">🏃‍♀️</div>
                        <h3>Акродорожка</h3>
                        <p>Прыжки и акробатические элементы на профессиональной 25-метровой дорожке</p>
                    </div>
                    <div class="card">
                        <div class="card-icon">🤸‍♀️</div>
                        <h3>Батуты</h3>
                        <p>Серия батутов с поролоновой ямой для отработки сложных элементов</p>
                    </div>
                    <div class="card">
                        <div class="card-icon">✨</div>
                        <h3>Воздушная гимнастика</h3>
                        <p>Полотна, кольцо и петли для грациозных номеров</p>
                    </div>
                    <div class="card">
                        <div class="card-icon">🏅</div>
                        <h3>Спортивная гимнастика</h3>
                        <p>Классические снаряды: брусья, бревно, вольные упражнения</p>
                    </div>
                </div>
            </section>

            <!-- Таблица с расписанием по возрастам (2 строки × 3 колонки) -->
            <section class="schedule-section">
                <h2>Расписание по возрастным группам</h2>
                <table class="modern-table">
                    <!-- Первая строка выводится через PHP -->
                    <?php echo '<tr><th>Возраст</th><th>Направления</th><th>Тренер</th></tr>'; ?>
                    <!-- Вторая строка с PHP внутри ячеек -->
                    <tr>
                        <td><?php echo 'Дети (4-12 лет)'; ?></td>
                        <td><?php echo 'Акродорожка, Батуты'; ?></td>
                        <td><?php echo 'Анна Петрова'; ?></td>
                    </tr>
                </table>
            </section>

            <!-- Секция с фотографиями (будут меняться от секунды) -->
            <section class="gallery">
                <h2>Атмосфера FLYZONE</h2>
                <div class="gallery-grid">
                    <!-- Фото 1: меняется в зависимости от четности секунды -->
                    <div class="gallery-item">
                        <img src="fotos/<?php 
                            // Если секунда четная - показываем фото зала, если нечетная - фото тренировки
                            if(date('s') % 2 == 0) {
                                echo 'hall-main.jpg';
                            } else {
                                echo 'training-action.jpg';
                            }
                        ?>" alt="Зал FLYZONE">
                    </div>
                    <!-- Фото 2: тоже меняется -->
                    <div class="gallery-item">
                        <img src="fotos/<?php 
                            echo 'gallery-' . (date('s') % 2 + 1) . '.jpg';
                        ?>" alt="Тренировка">
                    </div>
                </div>
            </section>

            <!-- Секция с преимуществами -->
            <section class="features">
                <h2>Почему выбирают нас</h2>
                <div class="features-list">
                    <div class="feature">
                        <span class="feature-number">01</span>
                        <h3>Профессиональное оборудование</h3>
                        <p>Сертифицированные снаряды от мировых производителей</p>
                    </div>
                    <div class="feature">
                        <span class="feature-number">02</span>
                        <h3>Опытные тренеры</h3>
                        <p>Мастера спорта с педагогическим образованием</p>
                    </div>
                    <div class="feature">
                        <span class="feature-number">03</span>
                        <h3>Группы любого уровня</h3>
                        <p>От новичков до профессиональных спортсменов</p>
                    </div>
                </div>
            </section>
        </div>
    </main>

    <!-- Подвал с динамической датой -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>© 2026 FLYZONE | Алиса Жидкова 241-351</p>
                <p class="footer-date">
                    <!-- Выводим текущую дату и время через PHP -->
                    <!-- Выводим текущую дату и время через PHP -->
Сформировано <?php 
    date_default_timezone_set('Europe/Moscow');  // устанавливаем часовой пояс
    echo date('d.m.Y') . ' в ' . date('H-i:s');  // выводим дату
?>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>