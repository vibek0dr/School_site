<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Контакты — Школа №1 г. Ярославля</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php
// Подключение к БД
$host = 'localhost';
$dbname = 'school_db';
$username = 'root';
$password = '';

$success_msg = '';
$error_msg = '';

// Обработка отправки формы
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['send_message'])) {
    $name = trim(htmlspecialchars($_POST['name']));
    $email = trim(htmlspecialchars($_POST['email']));
    $message = trim(htmlspecialchars($_POST['message']));
    
    $errors = [];
    
    if (empty($name)) {
        $errors[] = "Введите ваше имя";
    }
    
    if (empty($email)) {
        $errors[] = "Введите ваш email";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Введите корректный email";
    }
    
    if (empty($message)) {
        $errors[] = "Введите сообщение";
    }
    
    if (empty($errors)) {
        try {
            $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            
            $sql = "INSERT INTO messages (name, email, message, created_at) VALUES (:name, :email, :message, NOW())";
            $stmt = $pdo->prepare($sql);
            $stmt->execute([
                ':name' => $name,
                ':email' => $email,
                ':message' => $message
            ]);
            
            $success_msg = "Спасибо! Ваше сообщение отправлено. Мы свяжемся с вами в ближайшее время.";
            
        } catch(PDOException $e) {
            $error_msg = "Ошибка базы данных. Попробуйте позже.";
        }
    } else {
        $error_msg = implode(", ", $errors);
    }
}
?>

<div class="page-wrapper">
    <header class="main-header">
        <div class="container top-bar">
            <div class="logo">
                <img src="images/logo.png" alt="Логотип школы">
                <div>
                    <div class="school-name">Школа №1</div>
                    <div class="school-tagline">Традиции и инновации</div>
                </div>
            </div>
            <div class="address">
            📍 г. Ярославль, Первомайский бульвар, д. 7
            </div>
        </div>
        
        <nav class="main-nav">
            <div class="container">
                <div class="burger">
                    <span></span>
                    <span></span>
                    <span></span>
                </div>
                <div class="nav-list">
                    <a href="index.html" class="nav-link">Главная</a>
                    <a href="news.html" class="nav-link">Новости</a>
                    <a href="schedule.php" class="nav-link">Расписание</a>
                    <a href="contacts.php" class="nav-link active">Контакты</a>
                    <a href="achievements.html" class="nav-link">Достижения</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="news-header">
            <h2 class="page-title">Контакты</h2>
            <p class="page-subtitle">Как нас найти и связаться с нами</p>
        </div>

        <!-- Сообщения об успехе/ошибке -->
        <?php if ($success_msg): ?>
            <div class="alert success">
                <?php echo $success_msg; ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_msg): ?>
            <div class="alert error">
                Ошибка: <?php echo $error_msg; ?>
            </div>
        <?php endif; ?>

        <div class="contacts-grid">
            <!-- Левая колонка - контактная информация -->
            <div class="contact-info-modern">
                <div class="contact-section-title">Как с нами связаться</div>
                
                <div class="contact-details">
                    <!-- Адрес -->
                    <div class="contact-detail-item">
                        <div class="contact-detail-label">АДРЕС</div>
                        <div class="contact-detail-value">
                            г. Ярославль, Первомайский бульвар, д. 7
                        </div>
                    </div>
                    
                    <!-- Телефон -->
                    <div class="contact-detail-item">
                        <div class="contact-detail-label">ТЕЛЕФОН</div>
                        <div class="contact-detail-value">
                            <a href="tel:+74251435657">+7 (425) 143-56-57</a>
                        </div>
                    </div>
                    
                    <!-- Email -->
                    <div class="contact-detail-item">
                        <div class="contact-detail-label">ЭЛЕКТРОННАЯ ПОЧТА</div>
                        <div class="contact-detail-value">
                            <a href="mailto:school1@gmail.com">school1@gmail.com</a>
                        </div>
                    </div>
                    
                    <!-- Директор -->
                    <div class="contact-detail-item">
                        <div class="contact-detail-label">ДИРЕКТОР ШКОЛЫ</div>
                        <div class="contact-detail-value">
                            Иванова Мария Александровна
                        </div>
                    </div>
                    
                    <!-- Приемная -->
                    <div class="contact-detail-item">
                        <div class="contact-detail-label">ПРИЕМНАЯ</div>
                        <div class="contact-detail-value">
                            <a href="tel:+74251435658">+7 (425) 143-56-58</a>
                        </div>
                    </div>
                </div>
                
                <!-- Режим работы -->
                <div class="working-hours">
                    <div class="working-hours-title">Режим работы</div>
                    <div class="working-hours-item">
                        <span class="working-hours-day">Понедельник - Пятница</span>
                        <span class="working-hours-time">08:00 – 18:00</span>
                    </div>
                    <div class="working-hours-item">
                        <span class="working-hours-day">Суббота</span>
                        <span class="working-hours-time">09:00 – 14:00</span>
                    </div>
                    <div class="working-hours-item">
                        <span class="working-hours-day">Воскресенье</span>
                        <span class="working-hours-time">Выходной</span>
                    </div>
                    <div class="working-hours-note">
                        Прием родителей: вторник, четверг с 15:00 до 17:00
                    </div>
                </div>
            </div>

            <!-- Правая колонка - форма обратной связи -->
            <div class="contact-form">
                <div class="contact-section-title">Написать нам</div>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="name">Ваше имя</label>
                        <input type="text" id="name" name="name" placeholder="Иванов Иван" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="ivan@example.com" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Сообщение</label>
                        <textarea id="message" name="message" rows="4" placeholder="Ваш вопрос или предложение..." required></textarea>
                    </div>
                    <button type="submit" name="send_message" class="btn">Отправить сообщение</button>
                </form>
            </div>
        </div>

        <!-- Карта с точным адресом -->
        <div class="map-container">
            <h3>Мы на карте: г. Ярославль, Первомайский бульвар, д. 7</h3>
            <iframe 
                src="https://yandex.ru/map-widget/v1/?um=constructor%3A1a2b3c4d5e6f7g8h9i0j&ll=39.887209%2C57.626390&z=17&pt=39.887209,57.626390,pm2rdm"
                allowfullscreen="true"
                loading="lazy">
            </iframe>
            <div style="padding: 12px 20px; background: white; border-top: 1px solid #eef2f6;">
                <a href="https://yandex.ru/maps/?rtext=~57.626390,39.887209&rtt=mt" target="_blank" class="route-link">
                    Построить маршрут
                </a>
            </div>
        </div>
    </main>
</div>

<footer class="main-footer">
    <div class="container footer-content">
        <div class="footer-info">
            <strong>Школа №1</strong> 2025-2026
        </div>
        <div class="footer-contacts">
            <a href="tel:+74251435657" class="contact-item">+7 (425) 143-56-57</a>
            <a href="mailto:school1@gmail.com" class="contact-item">school1@gmail.com</a>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
</body>
</html>