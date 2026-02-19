<?php date_default_timezone_set('Europe/Moscow'); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLYZONE | Тренеры и цены - Алиса Жидкова 241-351</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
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

    <nav class="menu">
        <div class="container">
            <a href="index.php" class="menu-item">Главная</a>
            <a href="schedule.php" class="menu-item">Расписание</a>
            <a href="coaches.php" class="menu-item active">Тренеры</a>
        </div>
    </nav>

    <main class="content">
        <div class="container">
            <h1>Наши тренеры и абонементы</h1>
            
            <p>В FLYZONE работают только опытные тренеры с профильным образованием и большим стажем. Каждый найдет наставника по душе!</p>
            
            <h2>Тренерский состав</h2>
            
            <table class="modern-table">
                <?php echo '<tr><th>Имя</th><th>Направление</th><th>Стаж</th></tr>'; ?>
                <tr>
                    <td><?php echo 'Анна Петрова'; ?></td>
                    <td><?php echo 'Воздушная гимнастика'; ?></td>
                    <td><?php echo '8 лет'; ?></td>
                </tr>
            </table>
            
            <h2>Стоимость абонементов</h2>
            
            <table class="modern-table">
                <?php echo '<tr><th>Тип абонемента</th><th>Количество занятий</th><th>Цена</th></tr>'; ?>
                <tr>
                    <td><?php echo 'Пробный'; ?></td>
                    <td><?php echo '1'; ?></td>
                    <td><?php echo '500 ₽'; ?></td>
                </tr>
            </table>
            
            <!-- Фотографии тренеров -->
            <div class="gallery-grid">
                <div class="gallery-item">
                    <img src="fotos/<?php echo (date('s') % 2 == 0) ? 'coach-anna.jpg' : 'coach-dmitry.jpg'; ?>" alt="Тренер Анна">
                </div>
                <div class="gallery-item">
                    <img src="fotos/<?php echo 'coach-' . (date('s') % 2 + 1) . '.jpg'; ?>" alt="Тренер Дмитрий">
                </div>
            </div>
        </div>
    </main>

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