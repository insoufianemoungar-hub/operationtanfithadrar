<?php
// =============================================
//  إعدادات قاعدة البيانات - InfinityFree
//  ⚠️ غيّر هذه القيم بمعلوماتك من لوحة تحكم InfinityFree
// =============================================

$DB_HOST = 'sql210.infinityfree.com';   // ← من MySQL Details في لوحة التحكم
$DB_NAME = 'if0_41825808_adrar';        // ← اسم قاعدة البيانات
$DB_USER = 'if0_41825808';              // ← اسم المستخدم
$DB_PASS = 'FeGxKRXDCr';        // ← كلمة المرور

// =============================================
//  لا تعدّل تحت هذا السطر
// =============================================

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

try {
    $pdo = new PDO(
        "mysql:host=$DB_HOST;dbname=$DB_NAME;charset=utf8mb4",
        $DB_USER,
        $DB_PASS,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8mb4"
        ]
    );
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'فشل الاتصال بقاعدة البيانات: ' . $e->getMessage()]);
    exit;
}

function getInput() {
    return json_decode(file_get_contents('php://input'), true) ?? [];
}
?>
