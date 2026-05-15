<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Расписание — Школа №1 г. Ярославля</title>
    <link rel="stylesheet" href="css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>

<?php
require_once 'db_timetable.php';

// Получаем список классов
function getClasses() {
    global $host, $dbname, $username, $password;
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $stmt = $pdo->query("SELECT id, class_name FROM classes WHERE is_active = 1 ORDER BY sort_order");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Получаем расписание для класса и дня
function getScheduleForClass($class_id, $day_of_week) {
    global $host, $dbname, $username, $password;
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $sql = "SELECT 
                    sl.lesson_number,
                    s.subject_name,
                    t.full_name as teacher_name,
                    sl.classroom,
                    tm.start_time,
                    tm.end_time
                FROM schedule_lessons sl
                LEFT JOIN subjects s ON sl.subject_id = s.id
                LEFT JOIN teachers t ON sl.teacher_id = t.id
                LEFT JOIN timetable tm ON sl.lesson_number = tm.lesson_number
                WHERE sl.class_id = ? AND sl.day_of_week = ?
                ORDER BY sl.lesson_number";
        
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$class_id, $day_of_week]);
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Получаем расписание звонков
$timetable_result = getTimetable();
if ($timetable_result['success'] && !empty($timetable_result['data'])) {
    $timetable = $timetable_result['data'];
} else {
    $timetable = getDefaultTimetable();
}

$classes = getClasses();

// Получаем выбранный класс из GET или устанавливаем первый
$selected_class_id = isset($_GET['class_id']) ? (int)$_GET['class_id'] : (!empty($classes) ? $classes[0]['id'] : 0);
$selected_day = isset($_GET['day']) ? (int)$_GET['day'] : 1;

$schedule = getScheduleForClass($selected_class_id, $selected_day);

// Дни недели
$days = [
    1 => 'Понедельник',
    2 => 'Вторник',
    3 => 'Среда',
    4 => 'Четверг',
    5 => 'Пятница',
    6 => 'Суббота'
];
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
                    <a href="schedule.php" class="nav-link active">Расписание</a>
                    <a href="contacts.php" class="nav-link">Контакты</a>
                    <a href="achievements.html" class="nav-link">Достижения</a>
                </div>
            </div>
        </nav>
    </header>

    <main class="container">
        <div class="news-header">
            <h2 class="page-title">Расписание уроков</h2>
            <p class="page-subtitle">Выберите класс и день недели</p>
        </div>

        <div class="schedule-controls">
            <select id="classSelect">
                <?php foreach ($classes as $class): ?>
                    <option value="<?php echo $class['id']; ?>" <?php echo $selected_class_id == $class['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($class['class_name']); ?> класс
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="day-buttons">
            <?php foreach ($days as $num => $name): ?>
                <button class="day-btn <?php echo $selected_day == $num ? 'active' : ''; ?>" data-day="<?php echo $num; ?>">
                    <?php echo $name; ?>
                </button>
            <?php endforeach; ?>
        </div>

        <div class="schedule-table">
            <?php if (!empty($schedule)): ?>
                <table>
                    <thead>
                        <tr>
                            <th>Урок</th>
                            <th>Время</th>
                            <th>Предмет</th>
                            <th>Учитель</th>
                            <th>Кабинет</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($schedule as $lesson): ?>
                            <tr>
                                <td class="lesson-number"><?php echo $lesson['lesson_number']; ?>-й</td>
                                <td class="lesson-time">
                                    <?php 
                                        if ($lesson['start_time']) {
                                            echo substr($lesson['start_time'], 0, 5) . ' – ' . substr($lesson['end_time'], 0, 5);
                                        } else {
                                            echo '—';
                                        }
                                    ?>
                                </td>
                                <td class="lesson-subject">
                                    <?php echo htmlspecialchars($lesson['subject_name'] ?? '—'); ?>
                                </td>
                                <td class="lesson-teacher">
                                    <?php echo htmlspecialchars($lesson['teacher_name'] ?? '—'); ?>
                                </td>
                                <td>
                                    <span class="lesson-room"><?php echo htmlspecialchars($lesson['classroom'] ?? '—'); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php else: ?>
                <div class="no-schedule">
                    <p>📭 Расписание для выбранного класса и дня не найдено</p>
                    <p style="font-size: 0.9rem; margin-top: 10px;">Попробуйте выбрать другой день или класс</p>
                </div>
            <?php endif; ?>
        </div>

        <!-- Расписание звонков -->
        <div class="news-header" style="padding: 40px 0 20px;">
            <h2 class="page-title" style="font-size: 1.8rem;">Расписание звонков</h2>
        </div>
        <section class="stats-grid" style="padding-bottom: 60px;">
            <?php foreach ($timetable as $lesson): ?>
                <div class="card" style="text-align: center;">
                    <h3><?php echo $lesson['lesson_number']; ?>-й урок</h3>
                    <p style="font-size: 1.2rem; margin-top: 10px; color: var(--primary); font-weight: 600;">
                        <?php 
                            $start = substr($lesson['start_time'], 0, 5);
                            $end = substr($lesson['end_time'], 0, 5);
                            echo $start . ' – ' . $end;
                        ?>
                    </p>
                </div>
            <?php endforeach; ?>
        </section>
    </main>
</div>

<footer class="main-footer">
    <div class="container footer-content">
        <div class="footer-info">
            <strong>Школа №1</strong> © 2025-2026
        </div>
        <div class="footer-contacts">
            <a href="tel:+74251435657" class="contact-item">📞 +7 (425) 143-56-57</a>
            <a href="mailto:school1@gmail.com" class="contact-item">✉️ school1@gmail.com</a>
        </div>
    </div>
</footer>

<script src="js/script.js"></script>
<script>
    // JavaScript для переключения класса и дня
    const classSelect = document.getElementById('classSelect');
    const dayBtns = document.querySelectorAll('.day-btn');
    
    function updateSchedule() {
        const classId = classSelect.value;
        const activeDayBtn = document.querySelector('.day-btn.active');
        const day = activeDayBtn ? activeDayBtn.dataset.day : 1;
        window.location.href = `schedule.php?class_id=${classId}&day=${day}`;
    }
    
    classSelect.addEventListener('change', updateSchedule);
    
    dayBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const day = this.dataset.day;
            const classId = classSelect.value;
            window.location.href = `schedule.php?class_id=${classId}&day=${day}`;
        });
    });
</script>
</body>
</html>