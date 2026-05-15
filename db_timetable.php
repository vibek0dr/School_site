<?php
$host = 'localhost';
$dbname = 'school_db';
$username = 'root';
$password = '';

function getTimetable() {
    global $host, $dbname, $username, $password;
    
    try {
        $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $stmt = $pdo->query("SELECT lesson_number, start_time, end_time FROM timetable ORDER BY lesson_number ASC");
        $timetable = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        return [
            'success' => true,
            'data' => $timetable
        ];
    } catch(PDOException $e) {
        return [
            'success' => false,
            'error' => $e->getMessage()
        ];
    }
}
function getDefaultTimetable() {
    return [
        ['lesson_number' => 1, 'start_time' => '08:30:00', 'end_time' => '09:15:00'],
        ['lesson_number' => 2, 'start_time' => '09:25:00', 'end_time' => '10:10:00'],
        ['lesson_number' => 3, 'start_time' => '10:20:00', 'end_time' => '11:05:00'],
        ['lesson_number' => 4, 'start_time' => '11:15:00', 'end_time' => '12:00:00'],
        ['lesson_number' => 5, 'start_time' => '12:10:00', 'end_time' => '12:55:00'],
        ['lesson_number' => 6, 'start_time' => '13:05:00', 'end_time' => '13:50:00']
    ];
}
?>