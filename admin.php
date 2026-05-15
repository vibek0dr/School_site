<?php
session_start();

$admin_password = 'admin123';

// Проверка авторизации
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    if (isset($_POST['password']) && $_POST['password'] === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        ?>
        <!DOCTYPE html>
        <html>
        <head>
            <meta charset="UTF-8">
            <title>Вход в админ-панель</title>
            <style>
                body { font-family: Arial, sans-serif; background: #f0f0f0; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
                .login { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); min-width: 300px; }
                h3 { margin-bottom: 20px; color: #004a80; }
                input, button { padding: 8px 12px; margin: 5px 0; width: 100%; box-sizing: border-box; }
                button { background: #004a80; color: white; border: none; cursor: pointer; border-radius: 4px; }
                button:hover { background: #d4a017; }
                .note { font-size: 12px; margin-top: 10px; color: #666; text-align: center; }
            </style>
        </head>
        <body>
            <div class="login">
                <h3>Вход в админ-панель</h3>
                <form method="POST">
                    <input type="password" name="password" placeholder="Введите пароль" required>
                    <button type="submit">Войти</button>
                </form>
            </div>
        </body>
        </html>
        <?php
        exit();
    }
}

// Выход
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: admin.php");
    exit();
}

// Подключение к БД
$host = 'localhost';
$dbname = 'school_db';
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Ошибка подключения: " . $e->getMessage());
}

// ========== ОБРАБОТКА СООБЩЕНИЙ ==========
// Отметить прочитанным
if (isset($_GET['mark_read'])) {
    $id = (int)$_GET['mark_read'];
    $stmt = $pdo->prepare("UPDATE messages SET is_read = 1 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit();
}

// Удалить сообщение
if (isset($_GET['delete_msg'])) {
    $id = (int)$_GET['delete_msg'];
    $stmt = $pdo->prepare("DELETE FROM messages WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit();
}

// ========== ОБРАБОТКА РАСПИСАНИЯ ==========
// Добавление урока
if (isset($_POST['add_lesson'])) {
    $class_id = $_POST['class_id'];
    $day = $_POST['day_of_week'];
    $lesson = $_POST['lesson_number'];
    $subject_id = $_POST['subject_id'];
    $teacher_id = $_POST['teacher_id'];
    $classroom = $_POST['classroom'];
    
    $sql = "INSERT INTO schedule_lessons (class_id, day_of_week, lesson_number, subject_id, teacher_id, classroom) 
            VALUES (?, ?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$class_id, $day, $lesson, $subject_id, $teacher_id, $classroom]);
    header("Location: admin.php");
    exit();
}

// Удаление урока
if (isset($_GET['delete_lesson'])) {
    $id = $_GET['delete_lesson'];
    $stmt = $pdo->prepare("DELETE FROM schedule_lessons WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: admin.php");
    exit();
}

// Редактирование урока
if (isset($_POST['edit_lesson'])) {
    $id = $_POST['id'];
    $classroom = $_POST['classroom'];
    $subject_id = $_POST['subject_id'];
    $teacher_id = $_POST['teacher_id'];
    
    $sql = "UPDATE schedule_lessons SET classroom = ?, subject_id = ?, teacher_id = ? WHERE id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$classroom, $subject_id, $teacher_id, $id]);
    header("Location: admin.php");
    exit();
}

// ========== ПОЛУЧЕНИЕ ДАННЫХ ==========
// Сообщения
$messages = $pdo->query("SELECT * FROM messages ORDER BY created_at DESC")->fetchAll();
$unread_count = 0;
foreach ($messages as $msg) {
    if (!$msg['is_read']) $unread_count++;
}

// Данные для расписания
$classes = $pdo->query("SELECT id, class_name FROM classes ORDER BY sort_order")->fetchAll();
$subjects = $pdo->query("SELECT id, subject_name FROM subjects")->fetchAll();
$teachers = $pdo->query("SELECT id, full_name FROM teachers")->fetchAll();
$days = [1 => 'Понедельник', 2 => 'Вторник', 3 => 'Среда', 4 => 'Четверг', 5 => 'Пятница', 6 => 'Суббота'];

$schedule = $pdo->query("
    SELECT sl.*, c.class_name, s.subject_name, t.full_name as teacher_name 
    FROM schedule_lessons sl
    LEFT JOIN classes c ON sl.class_id = c.id
    LEFT JOIN subjects s ON sl.subject_id = s.id
    LEFT JOIN teachers t ON sl.teacher_id = t.id
    ORDER BY c.sort_order, sl.day_of_week, sl.lesson_number
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Админ-панель — Школа №1</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 20px; }
        .container { max-width: 1400px; margin: 0 auto; }
        .header { background: #004a80; color: white; padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { font-size: 1.3rem; }
        .logout { color: white; text-decoration: none; background: #dc3545; padding: 5px 12px; border-radius: 4px; font-size: 0.8rem; }
        .section { background: white; border-radius: 8px; padding: 20px; margin-bottom: 30px; }
        .section h2 { font-size: 1.2rem; margin-bottom: 15px; color: #004a80; border-bottom: 1px solid #ddd; padding-bottom: 8px; }
        .stats { display: flex; gap: 15px; margin-bottom: 20px; }
        .stat { background: #f8f9fa; padding: 10px 15px; border-radius: 6px; }
        .stat .number { font-size: 1.5rem; font-weight: bold; color: #004a80; }
        .stat .label { font-size: 0.8rem; color: #666; }
        
        /* Таблица сообщений */
        .msg-card { border: 1px solid #ddd; padding: 15px; margin-bottom: 15px; border-radius: 6px; }
        .msg-card.read { opacity: 0.6; background: #f9f9f9; }
        .msg-header { display: flex; justify-content: space-between; margin-bottom: 10px; flex-wrap: wrap; }
        .msg-sender { font-weight: bold; color: #004a80; }
        .msg-date { color: #999; font-size: 0.8rem; }
        .msg-text { margin: 10px 0; padding: 10px; background: #f8f9fa; border-radius: 4px; }
        .msg-actions a { margin-right: 10px; text-decoration: none; padding: 3px 8px; border-radius: 3px; font-size: 0.8rem; }
        .read-btn { background: #28a745; color: white; }
        .delete-btn { background: #dc3545; color: white; }
        
        /* Формы и таблица расписания */
        select, input { padding: 5px 8px; margin-right: 8px; margin-bottom: 8px; }
        .add-form { margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 6px; }
        .add-form input, .add-form select { margin-right: 10px; }
        button { background: #004a80; color: white; border: none; padding: 5px 12px; cursor: pointer; border-radius: 3px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { border: 1px solid #ddd; padding: 6px; text-align: left; font-size: 0.85rem; }
        th { background: #004a80; color: white; }
        .edit-link { color: #d4a017; text-decoration: none; margin-right: 8px; }
        .delete-link { color: #dc3545; text-decoration: none; }
        .edit-row { background: #f0f0f0; }
        .edit-row td { padding: 10px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Панель администратора</h1>
            <a href="?logout=1" class="logout" onclick="return confirm('Выйти?')">Выйти</a>
        </div>
        
        <!-- ===== РАЗДЕЛ СООБЩЕНИЙ ===== -->
        <div class="section">
            <h2>Сообщения с сайта</h2>
            <div class="stats">
                <div class="stat"><div class="number"><?php echo count($messages); ?></div><div class="label">Всего</div></div>
                <div class="stat"><div class="number"><?php echo $unread_count; ?></div><div class="label">Непрочитанных</div></div>
            </div>
            
            <?php if (empty($messages)): ?>
                <p>Нет сообщений</p>
            <?php else: ?>
                <?php foreach ($messages as $msg): ?>
                    <div class="msg-card <?php echo $msg['is_read'] ? 'read' : ''; ?>">
                        <div class="msg-header">
                            <span class="msg-sender"><?php echo htmlspecialchars($msg['name']); ?> (<?php echo htmlspecialchars($msg['email']); ?>)</span>
                            <span class="msg-date"><?php echo date('d.m.Y H:i', strtotime($msg['created_at'])); ?></span>
                        </div>
                        <div class="msg-text"><?php echo nl2br(htmlspecialchars($msg['message'])); ?></div>
                        <div class="msg-actions">
                            <?php if (!$msg['is_read']): ?>
                                <a href="?mark_read=<?php echo $msg['id']; ?>" class="read-btn">Отметить прочитанным</a>
                            <?php endif; ?>
                            <a href="?delete_msg=<?php echo $msg['id']; ?>" class="delete-btn" onclick="return confirm('Удалить?')">Удалить</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
        
        <!-- ===== РАЗДЕЛ РАСПИСАНИЯ ===== -->
        <div class="section">
            <h2>Редактирование расписания</h2>
            
            <!-- Форма добавления урока -->
            <div class="add-form">
                <form method="POST">
                    <select name="class_id" required>
                        <option value="">Класс</option>
                        <?php foreach ($classes as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo $c['class_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="day_of_week" required>
                        <option value="">День</option>
                        <?php foreach ($days as $num => $name): ?>
                            <option value="<?php echo $num; ?>"><?php echo $name; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="number" name="lesson_number" placeholder="№ урока" min="1" max="8" style="width: 60px;">
                    <select name="subject_id" required>
                        <option value="">Предмет</option>
                        <?php foreach ($subjects as $s): ?>
                            <option value="<?php echo $s['id']; ?>"><?php echo $s['subject_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <select name="teacher_id" required>
                        <option value="">Учитель</option>
                        <?php foreach ($teachers as $t): ?>
                            <option value="<?php echo $t['id']; ?>"><?php echo $t['full_name']; ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input type="text" name="classroom" placeholder="Кабинет" style="width: 80px;">
                    <button type="submit" name="add_lesson">Добавить</button>
                </form>
            </div>
            
            <!-- Таблица расписания -->
            <table>
                <thead>
                    <tr><th>ID</th><th>Класс</th><th>День</th><th>Урок</th><th>Предмет</th><th>Учитель</th><th>Кабинет</th><th>Действия</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($schedule as $row): ?>
                        <tr>
                            <td><?php echo $row['id']; ?></td>
                            <td><?php echo $row['class_name']; ?></td>
                            <td><?php echo $days[$row['day_of_week']]; ?></td>
                            <td><?php echo $row['lesson_number']; ?></td>
                            <td><?php echo htmlspecialchars($row['subject_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['teacher_name']); ?></td>
                            <td><?php echo $row['classroom']; ?></td>
                            <td>
                                <a href="#" onclick="toggleEdit(<?php echo $row['id']; ?>)" class="edit-link">Ред.</a>
                                <a href="?delete_lesson=<?php echo $row['id']; ?>" class="delete-link" onclick="return confirm('Удалить урок?')">Удалить</a>
                            </td>
                        </tr>
                        <tr id="edit-<?php echo $row['id']; ?>" style="display: none;" class="edit-row">
                            <td colspan="8">
                                <form method="POST" style="padding: 8px;">
                                    <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                                    <select name="subject_id">
                                        <?php foreach ($subjects as $s): ?>
                                            <option value="<?php echo $s['id']; ?>" <?php echo $s['id'] == $row['subject_id'] ? 'selected' : ''; ?>>
                                                <?php echo $s['subject_name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <select name="teacher_id">
                                        <?php foreach ($teachers as $t): ?>
                                            <option value="<?php echo $t['id']; ?>" <?php echo $t['id'] == $row['teacher_id'] ? 'selected' : ''; ?>>
                                                <?php echo $t['full_name']; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                    <input type="text" name="classroom" value="<?php echo $row['classroom']; ?>" style="width: 80px;">
                                    <button type="submit" name="edit_lesson">Сохранить</button>
                                    <button type="button" onclick="toggleEdit(<?php echo $row['id']; ?>)">Отмена</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
    
    <script>
        function toggleEdit(id) {
            var row = document.getElementById('edit-' + id);
            row.style.display = row.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>
</body>
</html>