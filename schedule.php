<?php date_default_timezone_set('Europe/Moscow'); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLYZONE | Расписание - Алиса Жидкова 241-351</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Шапка (такая же как на главной) -->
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

    <!-- Меню (такое же, но активная страница - Расписание) -->
    <nav class="menu">
        <div class="container">
            <a href="index.php" class="menu-item">Главная</a>
            <a href="schedule.php" class="menu-item active">Расписание</a>
            <a href="coaches.php" class="menu-item">Тренеры</a>
        </div>
    </nav>

    <main class="content">
        <div class="container">
            <h1>Расписание тренировок</h1>
            
            <p>Мы предлагаем удобное расписание для всех возрастных групп. Занятия проходят ежедневно с 9:00 до 22:00. Выберите удобное время и направление!</p>
            
            <h2>Детские группы (4-12 лет)</h2>
            
            <!-- Таблица с расписанием (2 строки × 3 колонки) -->
            <table class="modern-table">
                <!-- Первая строка через PHP -->
                <?php echo '<tr><th>День</th><th>Время</th><th>Направление</th></tr>'; ?>
                <!-- Вторая строка с PHP в ячейках -->
                <tr>
                    <td><?php echo 'Понедельник'; ?></td>
                    <td><?php echo '16:00 - 17:30'; ?></td>
                    <td><?php echo 'Акродорожка'; ?></td>
                </tr>
            </table>
            
            <h2>Подростковые группы (13-17 лет)</h2>
            
            <table class="modern-table">
                <?php echo '<tr><th>День</th><th>Время</th><th>Направление</th></tr>'; ?>
                <tr>
                    <td><?php echo 'Вторник'; ?></td>
                    <td><?php echo '17:30 - 19:00'; ?></td>
                    <td><?php echo 'Батуты'; ?></td>
                </tr>
            </table>
            
            <h2>Взрослые группы (18+)</h2>
            
            <table class="modern-table">
                <?php echo '<tr><th>День</th><th>Время</th><th>Направление</th></tr>'; ?>
                <tr>
                    <td><?php echo 'Среда'; ?></td>
                    <td><?php echo '19:00 - 20:30'; ?></td>
                    <td><?php echo 'Воздушная гимнастика'; ?></td>
                </tr>
            </table>
            
            <!-- Фотографии (меняются от секунды) -->
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="fotos/<?php echo (date('s') % 2 == 0) ? 'kids-training.jpg' : 'teens-training.jpg'; ?>" alt="Детская тренировка">
                </div>
                <div class="gallery-item">
                    <img src="fotos/<?php echo 'schedule-' . (date('s') % 2 + 1) . '.jpg'; ?>" alt="Взрослая группа">
                </div>
            </div>
        </div>
    </main>

    <!-- Подвал (с датой) -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <p>© 2026 FLYZONE | Алиса Жидкова 241-351</p>
                <p class="footer-date">
                    Сформировано <?php echo date('d.m.Y') . ' в ' . date('H-i:s'); ?>
                </p>
            </div>
        </div>
    </footer>
</body>
</html>